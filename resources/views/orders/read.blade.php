@extends('layouts.app')
@section('title', 'Reading · '.$book->title)

@section('content')
<header class="masthead">
    <div><h1>{{ $book->title }}</h1></div>

</header>

<div id="readerStage" class="reader-stage mt-4">
    <div class="reader-page">
        <div class="tp">
            <span class="cv-mark"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1"><rect x="3.4" y="3.4" width="5.2" height="5.2" transform="rotate(45 6 6)"/></svg></span>
            <div class="kicker">E-BOOK · Digital Edition</div>
            <div class="tp-title">{{ $book->title }}</div>
            <div class="tp-rule"></div>
            <div class="tp-author">by {{ $book->author }}</div>
            <div class="kicker">{{ $book->year }}</div>
        </div>
    </div>
    <div class="reader-page d-none">
        <div class="pg-head">About this edition</div>
        <div class="prose">
            <p class="first">Thank you for purchasing <em>{{ $book->title }}</em> by {{ $book->author }}.</p>
            <p>This is your personal digital copy, available any time from My Library.</p>
        </div>
    </div>
    <div class="reader-page d-none">
        <div class="pg-head">Edition details</div>
        <div class="prose">
            <p class="first"><em>{{ $book->title }}</em> · {{ $book->author }} · {{ $book->year }}</p>
        </div>
    </div>
    <div class="reader-page d-none">
        <div class="pg-head">Licence</div>
        <div class="prose">
            <p class="first">Purchased by {{ auth()->user()->name }} on {{ $payment?->paid_at?->format('j M Y') }}. Licence {{ $payment?->id ?? '--' }}, single reader.</p>
            <p>This file is for your personal use only and may not be resold or redistributed.</p>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <button class="btn btn-line" id="rdPrev" type="button">Previous</button>
    <span class="kicker" id="rdPageNo"></span>
    <button class="btn btn-ink" id="rdNext" type="button">Next page</button>
</div>
@endsection