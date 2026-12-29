@extends('layouts.app')
@section('title', 'Order '.$order->order_no)

@section('content')
@if (session('placed'))
    <div class="order-success mt-2">
        <div class="os-title">Thank you! Your order has been placed.</div>
        <div class="os-sub">Save your tracking ID to follow this order at any time.</div>
    </div>
@endif
<header class="masthead">
    <div><h1>{{ $order->order_no }}</h1></div>
</header>

<div class="panel mt-4 wide-panel">
    <div class="track-box">
        <div>
            <div class="kicker">Tracking ID</div>
            <div class="track-id" id="trackId">{{ $order->tracking_id }}</div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="bdg {{ $order->status === 'paid' ? 'bdg-paid' : 'bdg-pending' }}">{{ $order->type === 'digital' && $order->status === 'pending' ? 'Pending payment' : ucfirst($order->status) }}</span>
            <button type="button" class="btn btn-line" id="copyTrack">Copy ID</button>
        </div>
    </div>
    <div class="receipt">
        <div class="r-row r-head"><span>E-BOOK — ORDER SUMMARY</span><span>{{ $order->created_at->format('j M Y') }}</span></div>
        <div class="r-rule"></div>
        @foreach ($order->items as $item)
            <div class="r-row">
                <span>{{ $item->title }} <span class="r-dim">({{ $item->format }})</span></span>
                <span>× {{ $item->qty }} · ${{ number_format($item->unit_price * $item->qty, 2) }}</span>
            </div>
        @endforeach
        <div class="r-row"><span>Shipping</span><span>{{ (float) $order->shipping_fee ? '$'.number_format($order->shipping_fee, 2) : 'FREE' }}</span></div>
        <div class="r-rule"></div>
        <div class="r-row r-total"><span>TOTAL</span><span>${{ $order->total }}</span></div>
        @if ($order->type === 'physical')
            <div class="r-addr r-head mt-2">SHIP TO</div>
            <div class="r-addr">
                {{ $order->recipient_name }}<br>{{ $order->address }}<br>{{ collect([$order->city, $order->zip])->filter()->implode(' ') }}{{ $order->country ? ($order->city || $order->zip ? ', ' : '').$order->country : '' }}
                @if ($order->phone)<br>{{ $order->phone }}@endif
            </div>
            <div class="r-eta r-dim">Estimated delivery {{ $order->created_at->copy()->addDays(6)->format('D j M') }}</div>
        @endif
    </div>

    @if ($order->payment)
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pay-summary">
            <div class="d-flex align-items-center gap-2">
                @include('partials.icon', ['name' => 'card'])
                <span class="mono small">
                    @if ($order->payment->status === 'paid')
                        CARD ···· {{ $order->payment->card_last4 }} · paid {{ $order->payment->paid_at?->format('j M Y') }}
                    @else
                        CARD · awaiting payment
                    @endif
                </span>
                <span class="bdg {{ $order->payment->status === 'paid' ? 'bdg-paid' : 'bdg-pending' }}">{{ ucfirst($order->payment->status) }}</span>
            </div>
            @if ($order->payment->status === 'pending')
                <a class="btn btn-brick" href="{{ route('payments.pay', $order->payment) }}">Complete payment · ${{ $order->payment->amount }}</a>
            @endif
        </div>
    @endif

    <div class="d-flex gap-2 mt-4 flex-wrap">
        <a class="btn btn-line" href="{{ route('orders.index') }}">All orders</a>
        @if ($order->type === 'digital' && $order->status === 'paid')
            <a class="btn btn-ink" href="{{ route('library') }}">@include('partials.icon', ['name' => 'book']) Open in My Library</a>
        @elseif ($order->type === 'physical' && $order->items->contains(fn ($i) => $i->book?->isCd() && $i->book->audio_path))
            <a class="btn btn-ink" href="{{ route('library') }}">@include('partials.icon', ['name' => 'book']) Listen in My Library</a>
        @endif
    </div>
</div>
@endsection