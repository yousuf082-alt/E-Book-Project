<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Payment $payment)
    {
        abort_unless($payment->user_id === auth()->id(), 403);
        abort_unless($payment->status === 'pending', 404);

        $payment->load('order.items.book');
        $book = $payment->order->items->first()?->book;

        return view('payments.pay', [
            'payment' => $payment,
            'order' => $payment->order,
            'book' => $book,
        ]);
    }

    public function process(Request $request, Payment $payment)
    {
        abort_unless($payment->user_id === auth()->id() && $payment->status === 'pending', 403);

        $request->merge(['card_number' => preg_replace('/\D+/', '', (string) $request->input('card_number'))]);

        $request->validate([
            'card_name' => ['required', 'string', 'min:2', 'max:120'],
            'card_number' => ['required', 'digits:16'],
            'card_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'card_cvc' => ['required', 'regex:/^\d{3,4}$/'],
        ]);

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
            'card_last4' => substr($request->input('card_number'), -4),
        ]);
        $payment->order->update(['status' => 'paid']);

        $book = $payment->order->items()->with('book')->first()?->book;

        return redirect()->route('library')
            ->with('toast', 'Payment received — your '.($book?->isCd() ? 'audio edition' : 'PDF edition').' is unlocked.');
    }
}