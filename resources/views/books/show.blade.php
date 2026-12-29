@extends('layouts.app')
@section('title', $book->title)

@section('content')
@php $fmtLabel = \App\Models\Book::FORMATS; @endphp
<header class="masthead">
    <div><h1>{{ $book->title }}</h1></div>
</header>

<div class="d-flex gap-4 flex-wrap mt-4 book-detail">
    <div>@include('partials.cover', ['book' => $book, 'size' => 'cover-lg'])</div>
    <div class="flex-grow-1 minw-0" style="max-width: 46rem">
        <div class="meta-line">
            <span class="bdg bdg-{{ $book->format }}">{{ $fmtLabel[$book->format] }}</span>
            <div class="leader"></div>
            <div class="price">${{ $book->price }}</div>
        </div>
        <p class="lede mt-3">{{ $book->description }}</p>
        <dl class="row small mt-3">
            <dt class="col-sm-3 kicker">Author</dt><dd class="col-sm-9">{{ $book->author }}</dd>
            <dt class="col-sm-3 kicker">Year</dt><dd class="col-sm-9">{{ $book->year }}</dd>
            <dt class="col-sm-3 kicker">Shelf</dt><dd class="col-sm-9">{{ $book->category?->name ?? '—' }}</dd>
            <dt class="col-sm-3 kicker">Availability</dt>
            <dd class="col-sm-9">{{ $book->format === 'pdf' ? 'Short summary PDF · unlocks in My Library after purchase' : ($book->isCd() ? 'Digital audio · unlocks in My Library after payment' : (($book->stock ?? 0) > 0 ? $book->stock.' in stock' : 'Out of stock')) }}</dd>
        </dl>
        @if ($book->isCd())
            <p class="kicker mb-3">Full-story audio · paid online · listen in My Library</p>
        @endif
        <div class="d-flex gap-2 flex-wrap">
            @if ($book->isDigital())
                <form method="POST" action="{{ route('orders.purchase', $book) }}">@csrf
                    <button class="btn btn-brick" type="submit">@include('partials.icon', ['name' => 'card']) {{ $book->isCd() ? 'Buy audio online' : 'Buy PDF' }} · ${{ $book->price }}</button>
                </form>
            @elseif (($book->stock ?? 0) > 0)
                <a class="btn btn-ink" href="{{ route('orders.checkout', $book) }}">@include('partials.icon', ['name' => 'book']) Buy hard copy · ${{ $book->price }}</a>
            @else
                <button class="btn btn-line" disabled>Out of stock</button>
            @endif
            @can('admin')
                <a class="btn btn-line" href="{{ route('admin.books.edit', $book) }}">@include('partials.icon', ['name' => 'pencil']) Edit</a>
            @endcan
            <a class="btn btn-line" href="{{ route('catalogue') }}">Back to catalogue</a>
        </div>
    </div>
</div>
@endsection
