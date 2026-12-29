@extends('layouts.app')
@section('title', 'Orders')

@section('content')
@php $spent = $orders->sum(fn ($o) => (float) $o->total); @endphp
<header class="masthead">
    <h1>Orders</h1>
</header>

@forelse ($orders as $order)
    @php
        $statusClass = $order->status === 'paid' ? 'bdg-paid' : 'bdg-pending';
        $statusLabel = $order->type === 'digital' && $order->status === 'pending' ? 'Pending payment' : ucfirst($order->status);
    @endphp
    <article class="order">
        <header class="d-flex justify-content-between align-items-baseline flex-wrap gap-2">
            <div>
                <span class="oid">{{ $order->order_no }}</span>
                <span class="kicker ms-2">placed {{ $order->created_at->format('j M Y') }}</span>
                <div class="kicker mt-1">Tracking ID · <span class="mono">{{ $order->tracking_id }}</span></div>
            </div>
            <div class="d-flex align-items-baseline gap-3 flex-wrap">
                <span class="bdg bdg-{{ $order->type === 'digital' ? 'pdf' : 'hard' }}">{{ ucfirst($order->type) }}</span>
                <span class="bdg {{ $statusClass }}">{{ $statusLabel }}</span>
                <span class="price">${{ $order->total }}</span>
                <a class="btn btn-line" href="{{ route('orders.show', $order) }}">View Order</a>
            </div>
        </header>
        <div class="o-items">
            @foreach ($order->items as $item)
                <div class="o-line"><span>{{ $item->title }} <span class="dim">· {{ $item->format }} · × {{ $item->qty }}</span></span><span class="mono">${{ number_format($item->unit_price * $item->qty, 2) }}</span></div>
            @endforeach
            <div class="o-line"><span class="dim">Shipping</span><span class="mono dim">{{ (float) $order->shipping_fee ? '$'.number_format($order->shipping_fee, 2) : 'FREE' }}</span></div>
        </div>
        @if ($order->type === 'physical')
            <div class="o-addr"><span class="kicker me-1">Ship to</span>{{ $order->recipient_name }}, {{ $order->address }}, {{ collect([$order->city, $order->zip, $order->country])->filter()->implode(', ') }}</div>
        @endif
    </article>
@empty
    <div class="empty mt-4">
        @include('partials.icon', ['name' => 'package'])
        <p>No orders yet. Once you place an order, its details and tracking ID will appear here.</p>
        <a class="btn btn-ink" href="{{ route('catalogue') }}">Browse the catalogue</a>
    </div>
@endforelse
@endsection