@extends('layouts.app')
@section('title', 'Catalogue · E-BOOK')

@section('content')
@php
    $units = (int) $books->sum(fn ($b) => $b->stock ?? 0);
    $base = array_filter(request()->only(['q', 'category']));
    $fmtLabel = \App\Models\Book::FORMATS;
    // keep search + format when a shelf is picked
    $filterBase = array_filter(request()->only(['q', 'format']));
    $activeCat = $categories->firstWhere('slug', request('category'));
@endphp

<header class="masthead">
    <div>
       <center> <h1>Catalogue</h1></center>
    </div>
</header>

@auth
    <form method="GET" action="{{ route('catalogue') }}" class="filter-bar" id="catalogFilters">
        <div class="search-wrap">
            @include('partials.icon', ['name' => 'search'])
            <input name="q" class="form-control" placeholder="Search titles and authors" value="{{ request('q') }}">
        </div>
        @if (request('format'))<input type="hidden" name="format" value="{{ request('format') }}">@endif
        <div class="chipset">
            <a class="chip {{ ! request('format') ? 'active' : '' }}" href="{{ route('catalogue', $base) }}">All formats <span class="count">{{ $formatCounts->sum() }}</span></a>
            @foreach (['hard' => 'Hard copy', 'pdf' => 'PDF books', 'cd' => 'Audio editions'] as $value => $label)
                <a class="chip {{ request('format') === $value ? 'active' : '' }}" href="{{ route('catalogue', $base + ['format' => $value]) }}">{{ $label }} <span class="count">{{ $formatCounts[$value] ?? 0 }}</span></a>
            @endforeach
        </div>
        @if (request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif

        {{-- "All shelves" drop-down: native <details>, so it also works without JavaScript --}}
        <details class="shelf-dd" id="shelfDropdown">
            <summary class="shelf-dd-btn" aria-label="Filter by shelf">
                <span class="shelf-dd-label">{{ $activeCat?->name ?? 'All shelves' }}</span>
                <span class="shelf-dd-arrow">@include('partials.icon', ['name' => 'chevron-down'])</span>
            </summary>
            <ul class="shelf-dd-menu">
                <li>
                    <a class="shelf-dd-item {{ $activeCat ? '' : 'active' }}" href="{{ route('catalogue', $filterBase) }}">All shelves</a>
                </li>
                @foreach ($categories as $cat)
                    <li>
                        <a class="shelf-dd-item {{ $activeCat?->id === $cat->id ? 'active' : '' }}" href="{{ route('catalogue', $filterBase + ['category' => $cat->slug]) }}">
                            <span>{{ $cat->name }}</span>
                            <span class="count">{{ $cat->books_count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </details>
    </form>

    @if ($books->isEmpty())
        <div class="shelf">
            <div class="empty">
                @include('partials.icon', ['name' => 'search'])
                <p>No titles match your filters. Try a different spelling or clear the filters.</p>
                <a class="btn btn-ink" href="{{ route('catalogue') }}">Clear the filters</a>
            </div>
        </div>
    @elseif (request('format'))
        {{-- a single format is selected: one list --}}
        <div class="shelf">
            @foreach ($books as $book)
                @include('catalogue.partials.book-row', ['book' => $book])
            @endforeach
        </div>
    @else
        {{-- all formats: hard copies, PDF books and audio editions each get their own section --}}
        @foreach (\App\Models\Book::FORMAT_SECTIONS as $fmt => $heading)
            @php $group = $books->where('format', $fmt); @endphp
            @continue($group->isEmpty())
            <section class="format-section" id="section-{{ $fmt }}">
                <div class="d-flex justify-content-between align-items-baseline border-bottom pb-1 mt-4" style="border-color: var(--ink) !important;">
                    <h2 class="panel-title mb-0">{{ $heading }} <span class="bdg bdg-{{ $fmt }}">{{ $group->count() }}</span></h2>
                    <a class="kicker" href="{{ route('catalogue', $base + ['format' => $fmt]) }}">view only {{ strtolower($heading) }}</a>
                </div>
                <div class="shelf">
                    @foreach ($group as $book)
                        @include('catalogue.partials.book-row', ['book' => $book])
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif
@else
    <section class="lock-panel">
        <div class="lock-ic">@include('partials.icon', ['name' => 'lock'])</div>
        <h2>Sign in to browse and buy</h2>
        <p>Create a free account or sign in to browse our books, place orders and track them.</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a class="btn btn-brick" href="{{ route('login') }}">Sign in</a>
            <a class="btn btn-line" href="{{ route('register') }}">Create account</a>
        </div>
    </section>
    <div class="shelf shelf-locked" aria-hidden="true">
        @foreach ($books->take(3) as $book)
            <article class="book-row">
                @include('partials.cover', ['book' => $book])
                <div class="flex-grow-1 minw-0">
                    <div class="meta-line"><h3 class="bk-title">{{ $book->title }}</h3><div class="leader"></div><div class="price">${{ $book->price }}</div></div>
                    <div class="bk-byline">by {{ $book->author }} · {{ $book->year }} <span class="bdg bdg-{{ $book->format }}">{{ $fmtLabel[$book->format] }}</span></div>
                    <p class="bk-desc">{{ $book->description }}</p>
                </div>
            </article>
        @endforeach
    </div>
@endauth
@endsection