<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'orders' => Order::count(),
            'revenue' => (float) Order::where('status', '!=', 'pending')->sum('total'),
            'pending' => Order::where('status', 'pending')->count(),
            'customers' => User::where('role', '!=', 'admin')->count(),
            'books' => Book::count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recent = Order::with('user', 'items')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }

    public function orders(Request $request)
    {
        $orders = Order::with('user', 'items')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.trim($request->input('q')).'%';
                $query->where(function ($w) use ($term) {
                    $w->where('order_no', 'like', $term)
                        ->orWhere('tracking_id', 'like', $term)
                        ->orWhere('recipient_name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term));
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        $order->load('user', 'items.book', 'payment');

        return view('admin.orders.show', compact('order'));
    }

    public function users(Request $request)
    {
        $users = User::withCount('orders')
            ->withSum('orders', 'total')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.trim($request->input('q')).'%';
                // Administrator emails are hidden, so they are not searchable either.
                $query->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere(fn ($e) => $e->where('email', 'like', $term)->where('role', '!=', 'admin')));
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function showUser(User $user)
    {
        $orders = $user->orders()->with('items')->latest()->get();

        return view('admin.users.show', compact('user', 'orders'));
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return redirect()->route('admin.users.index')->with('toast', 'You cannot delete your own account.');
        }

        $name = $user->name;

        $user->tokens()->delete();
        $user->delete(); // orders, order items and payments are removed by the database cascade

        return redirect()->route('admin.users.index')->with('toast', "User \"{$name}\" deleted.");
    }
}
