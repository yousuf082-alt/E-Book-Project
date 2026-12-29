@extends('layouts.app')
@section('title', 'My Library')

@section('content')
@php $pendingCount = $orders->where('status', 'pending')->count(); @endphp
<header class="masthead">
    <div><h1>My Library</h1></div>
</header>

@forelse ($orders as $order)
    @php
        $item = $order->items->first();
        $book = $item?->book;
        $isAudio = (bool) ($book?->isCd() && $book->audio_path);
        $unlocked = $order->type === 'physical' || $order->status === 'paid'; // older audio orders (type physical) stay unlocked
    @endphp
    <article class="book-row">
        @if ($book)
            @include('partials.cover', ['book' => $book])
        @endif
        <div class="flex-grow-1 minw-0">
            <div class="meta-line">
                <h3 class="bk-title">{{ $item?->title ?? 'Withdrawn edition' }}</h3>
                <div class="leader"></div>
                <div class="price">${{ $isAudio ? number_format($item->unit_price * $item->qty, 2) : $order->total }}</div>
            </div>
            <div class="bk-byline">by {{ $book?->author ?? '—' }} · {{ $isAudio ? 'narrated · ' : '' }}bought {{ $order->created_at->format('j M Y') }}</div>
            @if ($isAudio && $unlocked)
                {{-- full-story audio: playable here only, after purchase --}}
                <div class="kicker mt-2">Full-story audio · narrated</div>
                <audio class="w-100 my-2" controls controlsList="nodownload" preload="none" src="{{ route('books.audio', $book) }}">
                    Your browser does not support audio playback.
                </audio>
                <div class="bk-actions">
                    <span class="kicker">Unlocked · personal listening</span>
                    <span class="bdg bdg-paid">Purchased · unlocked</span>
                </div>
            @else
            <div class="bk-actions">
                <span class="kicker">{{ $order->status === 'pending' ? 'Access unlocks after payment' : 'Short summary PDF · unlocked · single-reader licence' }}</span>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    @if ($order->status === 'paid' && ! $isAudio)
                        <span class="bdg bdg-paid">Paid · unlocked</span>
                        <a class="btn btn-ink" href="{{ route('orders.read', $order) }}">@include('partials.icon', ['name' => 'eye']) Read</a>
                        <a class="btn btn-line" href="{{ route('orders.pdf', $order) }}">@include('partials.icon', ['name' => 'download']) Download PDF</a>
                    @else
                        <span class="bdg bdg-pending">Pending payment</span>
                        <a class="btn btn-brick" href="{{ route('payments.pay', $order->payment) }}">@include('partials.icon', ['name' => 'card']) Complete payment · ${{ $order->payment->amount }}</a>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </article>
@empty
    <div class="empty mt-4">
        @include('partials.icon', ['name' => 'book'])
        <p>Your library is empty. Short summary PDFs and full-story audio you buy will live here — buy one and it appears here.</p>
        <a class="btn btn-ink" href="{{ route('catalogue') }}">Browse the catalogue</a>
    </div>
@endforelse
@endsection