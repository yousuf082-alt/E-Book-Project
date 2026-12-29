{{-- One catalogue row. Expects $book, $owned, $pending. --}}
<article class="book-row">
    <a href="{{ route('books.show', $book) }}" class="cover-link" aria-label="Details for {{ $book->title }}">@include('partials.cover', ['book' => $book])</a>
    <div class="flex-grow-1 minw-0">
        <div class="meta-line">
            <h3 class="bk-title"><a href="{{ route('books.show', $book) }}" class="text-reset text-decoration-none">{{ $book->title }}</a></h3>
            <div class="leader"></div>
            <div class="price">${{ $book->price }}</div>
        </div>
        <div class="bk-byline">
            by {{ $book->author }} · {{ $book->year }}@if ($book->category) · {{ $book->category->name }}@endif
            <span class="bdg bdg-{{ $book->format }}">{{ $book->format_label }}</span>
        </div>
        <p class="bk-desc">{{ $book->description }}</p>

        <div class="bk-actions">
            <span class="kicker">
                @if ($book->format === 'pdf')
                    Short summary PDF · unlocks in My Library after purchase
                @elseif ($book->isCd())
                    Full-story audio · digital · unlocks in My Library after payment
                @elseif (($book->stock ?? 0) > 0)
                    {{ $book->stock }} in stock · ships to your door
                @else
                    Currently out of stock
                @endif
            </span>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                @if ($book->isDigital())
                    @if ($ownedOrder = $owned[$book->id] ?? null)
                        <span class="bdg bdg-paid">Purchased</span>
                        <a class="btn btn-ink" href="{{ route('library') }}">@include('partials.icon', ['name' => 'book']) {{ $book->isCd() ? 'Listen in My Library' : 'Open in My Library' }}</a>
                    @elseif ($pendingOrder = $pending[$book->id] ?? null)
                        <span class="bdg bdg-pending">Pending payment</span>
                        <a class="btn btn-brick" href="{{ route('payments.pay', $pendingOrder->payment) }}">@include('partials.icon', ['name' => 'card']) Complete payment · ${{ $book->price }}</a>
                    @else
                        <form method="POST" action="{{ route('orders.purchase', $book) }}">
                            @csrf
                            <button class="btn btn-brick" type="submit">@include('partials.icon', ['name' => 'card']) {{ $book->isCd() ? 'Buy audio online' : 'Buy PDF' }} · ${{ $book->price }}</button>
                        </form>
                    @endif
                @elseif (($book->stock ?? 0) > 0)
                    <a class="btn btn-ink" href="{{ route('orders.checkout', $book) }}">@include('partials.icon', ['name' => 'book']) Buy hard copy · ${{ $book->price }}</a>
                @else
                    <button class="btn btn-line" disabled>Out of stock</button>
                @endif
            </div>
        </div>
    </div>
</article>
