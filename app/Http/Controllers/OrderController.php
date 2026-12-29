<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Services\EditionPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items', 'payment')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('items.book', 'payment');

        return view('orders.show', compact('order'));
    }

    public function checkout(Book $book)
    {
        abort_unless($book->isPhysical() && ($book->stock ?? 0) > 0, 404);

        return view('orders.checkout', compact('book'));
    }

    public function store(Request $request, Book $book)
    {
        abort_unless($book->isPhysical(), 404);

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:6'],
            'recipient_name' => ['required', 'string', 'min:2', 'max:120'],
            'address' => ['required', 'string', 'min:4', 'max:200'],
            'phone' => ['required', 'string', 'min:7', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', Rule::in(config('countries'))],
        ]);

        if (($book->stock ?? 0) < $data['qty']) {
            return back()->with('toast', 'Not enough stock available — please choose a smaller quantity.');
        }

        $shipping = $book->price * $data['qty'] >= 60 ? 0 : 4.5;

        $order = Order::create([
            'order_no' => $this->orderNo(),
            'tracking_id' => Order::generateTrackingId(),
            'user_id' => $request->user()->id,
            'type' => 'physical',
            'status' => 'processing',
            'shipping_fee' => $shipping,
            'total' => round($book->price * $data['qty'] + $shipping, 2),
            'recipient_name' => $data['recipient_name'],
            'address' => $data['address'],
            'city' => $data['city'] ?? null,
            'zip' => $data['zip'] ?? null,
            'country' => $data['country'] ?? null,
            'phone' => $data['phone'],
        ]);

        $order->items()->create([
            'book_id' => $book->id,
            'title' => $book->title,
            'format' => 'Hard Copy',
            'unit_price' => $book->price,
            'qty' => $data['qty'],
        ]);

        $book->decrement('stock', $data['qty']);

        return redirect()->route('orders.show', $order)
            ->with('placed', true)
            ->with('toast', "Order {$order->order_no} placed successfully. Your tracking ID is {$order->tracking_id}.");
    }

    public function purchase(Request $request, Book $book)
    {
        abort_unless($book->isDigital() && ($book->isCd() ? $book->audio_path : true), 404);

        // resume an existing pending purchase instead of duplicating it
        $order = $request->user()->orders()
            ->where('type', 'digital')->where('status', 'pending')
            ->whereHas('items', fn ($q) => $q->where('book_id', $book->id))
            ->first();

        if (! $order) {
            $order = Order::create([
                'order_no' => $this->orderNo(),
                'tracking_id' => Order::generateTrackingId(),
                'user_id' => $request->user()->id,
                'type' => 'digital',
                'status' => 'pending',
                'shipping_fee' => 0,
                'total' => $book->price,
            ]);

            $order->items()->create([
                'book_id' => $book->id,
                'title' => $book->title,
                'format' => $book->isCd() ? 'Audio Edition' : 'PDF Edition',
                'unit_price' => $book->price,
                'qty' => 1,
            ]);

            $order->payment()->create([
                'user_id' => $request->user()->id,
                'amount' => $book->price,
                'method' => 'card',
                'status' => 'pending',
            ]);
        }

        return redirect()->route('payments.pay', $order->payment)
            ->with('toast', 'Pending payment — complete checkout to unlock your '.($book->isCd() ? 'audio.' : 'PDF.'));
    }

    public function library(Request $request)
    {
        // My Library belongs to members, not the admin desk.
        if ($request->user()->role === 'admin') {
            return redirect()->route('admin.books.index');
        }

        // Short-summary PDFs and full-story audio: digital orders (incl. unpaid ones so they
        // can be completed). Audio orders placed before audio went digital are kept too.
        $orders = $request->user()->orders()
            ->where(function ($q) {
                $q->where('type', 'digital')
                    ->orWhere(fn ($p) => $p->where('type', 'physical')
                        ->where('status', '!=', 'cancelled')
                        ->whereHas('items.book', fn ($b) => $b->where('format', 'cd')->whereNotNull('audio_path')));
            })
            ->with('items.book', 'payment')->latest()->get();

        return view('library.index', compact('orders'));
    }

    public function read(Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->type === 'digital' && $order->status === 'paid', 403);

        $book = $order->items->first()?->book;
        abort_unless($book, 404);

        return view('orders.read', ['order' => $order, 'book' => $book, 'payment' => $order->payment]);
    }

    public function downloadPdf(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->type === 'digital' && $order->status === 'paid', 403);

        $book = $order->items->first()?->book;
        abort_unless($book, 404);

        $slug = Str::slug($book->title);

        // the real uploaded file, when the admin attached one
        if ($book->pdf_path && Storage::exists($book->pdf_path)) {
            return Storage::download($book->pdf_path, "ebook-{$slug}.pdf");
        }

        // otherwise: a receipt edition generated on the fly
        return response(EditionPdf::build($book, $order, $request->user()), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ebook-'.$slug.'.pdf"',
        ]);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }

    private function orderNo(): string
    {
        return 'MG-'.now()->format('ymd').'-'.strtoupper(Str::random(3));
    }
}