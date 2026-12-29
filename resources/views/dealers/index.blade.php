@extends('layouts.app')
@section('title', 'Find a Local Dealer')

@section('content')
<header class="masthead">
    <div><h1>Find a Local Dealer</h1></div>
</header>

<p class="lede">Every counter below can order any title from this catalogue and honour member pricing. Their shops — not our warehouse — remain the best place to argue about a book.</p>

<div class="dealer-grid">
    <aside>
        <div class="kicker mb-2">Region</div>
        <div class="region-list">
            <a class="region-btn {{ $current === 'All' ? 'active' : '' }}" href="{{ route('dealers.index', array_filter(['q' => request('q')])) }}">
                All regions <span class="r-count">{{ (int) $regions->sum('total') }}</span>
            </a>
            @foreach ($regions as $r)
                <a class="region-btn {{ $current === $r->region ? 'active' : '' }}" href="{{ route('dealers.index', array_filter(['q' => request('q')]) + ['region' => $r->region]) }}">
                    {{ $r->region }} <span class="r-count">{{ $r->total }}</span>
                </a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('dealers.index') }}" class="search-wrap mt-3">
            @if ($current !== 'All')<input type="hidden" name="region" value="{{ $current }}">@endif
            @include('partials.icon', ['name' => 'search'])
            <input name="q" class="form-control" placeholder="Search dealers" value="{{ request('q') }}">
        </form>
    </aside>
    <div>
        @forelse ($dealers as $dealer)
            <article class="dealer">
                <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap">
                    <h3 class="d-name">{{ $dealer->name }}</h3>
                    <span class="kicker">{{ $dealer->region }}</span>
                </div>
                <div class="d-addr">@include('partials.icon', ['name' => 'pin']) {{ $dealer->address }}</div>
                <div class="d-meta">
                    <a href="tel:+{{ $dealer->tel }}">@include('partials.icon', ['name' => 'phone']) {{ $dealer->phone }}</a>
                    <span>@include('partials.icon', ['name' => 'clock']) {{ $dealer->hours }}</span>
                </div>
                <p class="d-note">{{ $dealer->note }}</p>
            </article>
        @empty
            <div class="empty">
                @include('partials.icon', ['name' => 'pin'])
                <p>No counters match. Widen the region or clear the search.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection