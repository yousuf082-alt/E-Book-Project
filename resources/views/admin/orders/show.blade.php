@extends('layouts.admin')
@section('title', 'Order '.$order->order_no)

@section('content')
<header class="masthead">
    <div><h1>{{ $order->order_no }}</h1></div>

</header>

<div class="detail-grid mt-4">
    <section class="panel">
        <div class="panel-title">Order summary</div>
        <dl class="kv">
            <dt>Order number</dt><dd class="mono">{{ $order->order_no }}</dd>
            <dt>Tracking ID</dt><dd class="mono">{{ $order->tracking_id }}</dd>
            <dt>Type</dt><dd>{{ ucfirst($order->type) }}</dd>
            <dt>Status</dt><dd><span class="bdg {{ $order->status === 'pending' ? 'bdg-pending' : 'bdg-paid' }}">{{ ucfirst($order->status) }}</span></dd>
            <dt>Placed</dt><dd>{{ $order->created_at->format('j M Y, H:i') }}</dd>
            <dt>Last updated</dt><dd>{{ $order->updated_at->format('j M Y, H:i') }}</dd>
        </dl>
    </section>

    <section class="panel">
        <div class="panel-title">Customer</div>
        @if ($order->user)
            <dl class="kv">
                <dt>Name</dt><dd><a href="{{ route('admin.users.show', $order->user) }}">{{ $order->user->name }}</a></dd>
                <dt>Email</dt><dd><a href="mailto:{{ $order->user->email }}">{{ $order->user->email }}</a></dd>
                <dt>Member since</dt><dd>{{ $order->user->created_at->format('j M Y') }}</dd>
            </dl>
        @else
            <p class="dim mb-0">This user account no longer exists.</p>
        @endif
    </section>

    <section class="panel">
        <div class="panel-title">Delivery details</div>
        @if ($order->type === 'physical')
            <dl class="kv">
                <dt>Recipient</dt><dd>{{ $order->recipient_name }}</dd>
                <dt>Phone</dt><dd class="mono">{{ $order->phone ?: '—' }}</dd>
                <dt>Street address</dt><dd>{{ $order->address }}</dd>
                <dt>City</dt><dd>{{ $order->city ?: '—' }}</dd>
                <dt>Postal code</dt><dd>{{ $order->zip ?: '—' }}</dd>
                <dt>Country</dt><dd>{{ $order->country ?: '—' }}</dd>
            </dl>
        @else
            <p class="dim mb-0">Digital edition — no delivery address.</p>
        @endif
    </section>

    <section class="panel">
        <div class="panel-title">Payment</div>
        @if ($order->payment)
            <dl class="kv">
                <dt>Status</dt><dd><span class="bdg {{ $order->payment->status === 'paid' ? 'bdg-paid' : 'bdg-pending' }}">{{ ucfirst($order->payment->status) }}</span></dd>
                <dt>Method</dt><dd>{{ ucfirst($order->payment->method) }}@if ($order->payment->card_last4) · ···· {{ $order->payment->card_last4 }}@endif</dd>
                <dt>Amount</dt><dd class="mono">${{ $order->payment->amount }}</dd>
                <dt>Paid on</dt><dd>{{ $order->payment->paid_at?->format('j M Y, H:i') ?? '—' }}</dd>
            </dl>
        @else
            <p class="dim mb-0">No online payment record for this order.</p>
        @endif
    </section>
</div>

<div class="panel mt-4">
    <div class="panel-title">Items</div>
    <div class="table-responsive">
        <table class="table table-mg align-middle mb-0">
            <thead><tr><th>Title</th><th>Format</th><th>Unit price</th><th>Qty</th><th class="text-end">Line total</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td><strong>{{ $item->title }}</strong>@if ($item->book)<div class="small dim">{{ $item->book->author }}</div>@endif</td>
                    <td>{{ $item->format }}</td>
                    <td class="mono">${{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->qty }}</td>
                    <td class="mono text-end">${{ number_format($item->unit_price * $item->qty, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="text-end dim">Shipping</td><td class="mono text-end">{{ (float) $order->shipping_fee ? '$'.number_format($order->shipping_fee, 2) : 'FREE' }}</td></tr>
                <tr><td colspan="4" class="text-end"><strong>Total</strong></td><td class="mono text-end"><strong>${{ $order->total }}</strong></td></tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="mt-4"><a class="btn btn-line" href="{{ route('admin.orders.index') }}">&larr; All orders</a></div>
@endsection
