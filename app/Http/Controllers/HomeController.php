<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** Marketing landing page — intentionally shows no books. */
    public function index()
    {
        return view('home.index');
    }

    /** The book catalogue. */
    public function catalogue(Request $request)
    {
        $format = $request->input('format');

        $books = Book::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('author', 'like', $term));
            })
            ->when(in_array($format, ['hard', 'pdf', 'cd'], true), fn ($query) => $query->where('format', $format))
            ->when($request->filled('category'), fn ($query) => $query->whereRelation('category', 'slug', $request->input('category')))
            ->orderBy('title')
            ->get();

        $categories = Category::withCount('books')->orderBy('name')->get();

        // how many titles exist in each format (respecting search + shelf, but not the format filter itself)
        $formatCounts = Book::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('author', 'like', $term));
            })
            ->when($request->filled('category'), fn ($query) => $query->whereRelation('category', 'slug', $request->input('category')))
            ->selectRaw('format, count(*) as total')->groupBy('format')->pluck('total', 'format');

        // maps of book_id => order, for owned / pending digital editions
        $owned = collect();
        $pending = collect();
        if ($user = $request->user()) {
            $user->orders()->where('type', 'digital')->whereHas('items')->with('items', 'payment')->get()
                ->each(function ($order) use (&$owned, &$pending) {
                    $map = $order->status === 'paid' ? $owned : $pending;
                    foreach ($order->items as $item) {
                        $map[$item->book_id] = $order;
                    }
                });
        }

        return view('catalogue.index', compact('books', 'categories', 'owned', 'pending', 'formatCounts'));
    }
}
