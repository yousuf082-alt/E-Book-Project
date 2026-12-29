<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public const PALETTE = ['#9c3b22', '#33513d', '#8a6b2a', '#2f3d4c', '#5a3a4d', '#26302a'];

    /** Allowed audio uploads (browser-playable formats). Size limit is in KB (50 MB). */
    public const AUDIO_MIMES = 'mp3,wav,ogg,oga,m4a,aac,flac,weba';
    public const AUDIO_MAX_KB = 51200;
    public const PDF_MAX_KB = 20480;

    public function index(Request $request)
    {
        $format = $request->input('format');

        $books = Book::with('category')
            ->ofFormat($format)
            ->orderByDesc('created_at')
            ->get();

        $units = (int) Book::whereNotNull('stock')->sum('stock');

        // counts per format for the filter tabs (independent of the active filter)
        $counts = Book::selectRaw('format, count(*) as total')->groupBy('format')->pluck('total', 'format');

        return view('books.index', compact('books', 'units', 'counts', 'format'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', ['categories' => $categories, 'palette' => self::PALETTE]);
    }

    public function store(Request $request)
    {
        $request->merge(['cover_color' => $request->input('cover_color') ?: null]);

        $data = $request->validate($this->rules());

        $attrs = [
            'title' => $data['title'],
            'author' => $data['author'],
            'price' => $data['price'],
            'format' => $data['format'],
            'year' => $data['year'] ?? now()->year,
            'stock' => in_array($data['format'], ['pdf', 'cd'], true) ? null : ($data['stock'] ?? 0),
            'category_id' => $data['category_id'] ?? null,
            'cover_color' => $data['cover_color'] ?? null,
            'description' => $data['description'] ?? 'No description yet — it will appear exactly as left.',
            'cover_image_path' => $request->hasFile('cover_image') ? $request->file('cover_image')->store('covers', 'public') : null,
        ];

        // Only keep the file that belongs to the chosen format.
        if ($data['format'] === 'pdf' && $request->hasFile('pdf')) {
            $attrs += $this->storePdf($request);
        }
        if ($data['format'] === 'cd' && $request->hasFile('audio')) {
            $attrs += $this->storeAudio($request);
        }

        $book = Book::create($attrs);

        return redirect()->route('admin.books.index')->with('toast', '“'.$book->title.'” added to the catalogue.');
    }

    /** Book details page. */
    public function show(Book $book)
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', ['book' => $book, 'categories' => $categories, 'palette' => self::PALETTE]);
    }

    public function update(Request $request, Book $book)
    {
        $request->merge(['cover_color' => $request->input('cover_color') ?: null]);

        $data = $request->validate($this->rules($book));

        $attrs = [
            'title' => $data['title'],
            'author' => $data['author'],
            'price' => $data['price'],
            'format' => $data['format'],
            'year' => $data['year'] ?? $book->year,
            'stock' => in_array($data['format'], ['pdf', 'cd'], true) ? null : ($data['stock'] ?? 0),
            'category_id' => $data['category_id'] ?? null,
            'cover_color' => $data['cover_color'] ?? null,
            'description' => $data['description'] ?? $book->description,
        ];

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image_path) {
                Storage::disk('public')->delete($book->cover_image_path);
            }
            $attrs['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($data['format'] === 'pdf' && $request->hasFile('pdf')) {
            if ($book->pdf_path) {
                Storage::delete($book->pdf_path);
            }
            $attrs += $this->storePdf($request);
        }

        if ($data['format'] === 'cd') {
            if ($request->boolean('remove_audio') && ! $request->hasFile('audio') && $book->audio_path) {
                Storage::delete($book->audio_path);
                $attrs += ['audio_path' => null, 'audio_name' => null, 'audio_mime' => null, 'audio_size' => null];
            }
            if ($request->hasFile('audio')) {
                if ($book->audio_path) {
                    Storage::delete($book->audio_path);
                }
                $attrs += $this->storeAudio($request);
            }
        }

        $book->update($attrs);

        return redirect()->route('admin.books.index')->with('toast', '“'.$book->title.'” updated.');
    }

    public function destroy(Book $book)
    {
        $book->deleteStoredFiles();
        $book->delete();

        return redirect()->route('admin.books.index')->with('toast', 'Title withdrawn from the list.');
    }

    /**
     * Stream the full-story audio of a title (supports HTTP Range, so the browser's
     * player can seek). Files live on the private disk, never in /public.
     * Only buyers (via My Library) and admins (previewing in the admin desk) may listen.
     */
    public function audio(Request $request, Book $book)
    {
        abort_unless($book->isCd() && $book->audio_path && Storage::exists($book->audio_path), 404);
        abort_unless($request->user()->isadmin() || $request->user()->hasPurchased($book), 403);

        return response()->file(Storage::path($book->audio_path), [
            'Content-Type' => $book->audio_mime ?: 'audio/mpeg',
            'Content-Disposition' => 'inline; filename="'.Str::slug($book->title).'.'.pathinfo($book->audio_path, PATHINFO_EXTENSION).'"',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /** Admin: download the stored original (PDF or audio) to check what was uploaded. */
    public function file(Book $book, string $type)
    {
        abort_unless(in_array($type, ['pdf', 'audio'], true), 404);

        $path = $type === 'pdf' ? $book->pdf_path : $book->audio_path;
        $name = $type === 'pdf' ? $book->pdf_name : $book->audio_name;
        abort_unless($path && Storage::exists($path), 404);

        return Storage::download($path, $name ?: basename($path));
    }

    private function rules(?Book $book = null): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'author' => ['required', 'string', 'min:2', 'max:120'],
            'price' => ['required', 'numeric', 'min:0.5'],
            'format' => ['required', 'in:hard,pdf,cd'],
            'year' => ['nullable', 'integer', 'between:1900,2030'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'cover_color' => ['nullable', 'in:'.implode(',', self::PALETTE)],
            'description' => ['nullable', 'string', 'max:400'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            // PDF editions need a real PDF (a new one on create; optional on edit when one is already stored)
            'pdf' => [
                $book && $book->pdf_path ? 'nullable' : 'required_if:format,pdf',
                'nullable', 'file', 'mimes:pdf', 'max:'.self::PDF_MAX_KB,
            ],
            // Audio editions are sold digitally, so they need an audio file (optional on edit when one is already stored)
            'audio' => [
                $book && $book->audio_path ? 'nullable' : 'required_if:format,cd',
                'nullable', 'file', 'mimes:'.self::AUDIO_MIMES, 'max:'.self::AUDIO_MAX_KB,
            ],
            'remove_audio' => ['nullable', 'boolean'],
        ];
    }

    private function storePdf(Request $request): array
    {
        $file = $request->file('pdf');

        return [
            'pdf_path' => $file->store('editions'),
            'pdf_name' => $file->getClientOriginalName(),
            'pdf_size' => $file->getSize(),
        ];
    }

    private function storeAudio(Request $request): array
    {
        $file = $request->file('audio');

        return [
            'audio_path' => $file->store('audio'),
            'audio_name' => $file->getClientOriginalName(),
            'audio_mime' => $file->getMimeType(),
            'audio_size' => $file->getSize(),
        ];
    }
}
