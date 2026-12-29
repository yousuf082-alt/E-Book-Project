@extends('layouts.app')
@section('title', 'Sign in')

@section('content')
<style>
/* "Why create a free account?" - description hidden until "Read More" is clicked (CSS only) */
.auth-benefits .ab-check { position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none; }
.auth-benefits { position: relative; }
.auth-benefits .ab-head { display: flex; align-items: baseline; justify-content: space-between; gap: .75rem; }
.auth-benefits .ab-head strong { margin-bottom: 0; }
.auth-benefits .ab-toggle { flex: 0 0 auto; color: var(--brick); font-weight: 700; font-size: .85rem; cursor: pointer; white-space: nowrap; }
.auth-benefits .ab-toggle:hover { text-decoration: underline; }
.auth-benefits .ab-less { display: none; }
.auth-benefits .ab-body { display: none; margin-top: .4rem; }
.auth-benefits .ab-check:checked ~ .ab-body { display: block; }
.auth-benefits .ab-check:checked ~ .ab-head .ab-more { display: none; }
.auth-benefits .ab-check:checked ~ .ab-head .ab-less { display: inline; }
.auth-benefits .ab-check:focus-visible ~ .ab-head .ab-toggle { outline: 2px solid var(--brick); outline-offset: 2px; border-radius: 4px; }
</style>

<div class="panel auth-panel">
    <div class="kicker mb-1">E-BOOK</div>
    <div class="panel-title">Sign in</div>

    <div class="auth-benefits">
        <input type="checkbox" id="benefitsMore" class="ab-check">
        <div class="ab-head">
            <strong>Why create a free account? &rarr;</strong>
            <label for="benefitsMore" class="ab-toggle"><span class="ab-more">Read More</span><span class="ab-less">Read Less</span></label>
        </div>
        <div class="ab-body">
            <p>Members get access to our growing library of e-books and editions. Sign in to browse the full catalogue, buy PDF editions and read them instantly online, order printed books, buy audio editions online, and keep everything in your own library.</p>
            <ul>
                <li>Access to a wide range of e-books</li>
                <li>Instant reading &amp; download after purchase</li>
                <li>Order tracking and a personal library</li>
            </ul>
        </div>
    </div>
    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-baseline">
                <label class="form-label" for="password">Password</label>
                <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <input type="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" id="password" name="password" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-brick w-100 mt-2" type="submit">Sign in</button>
        <p class="hint mt-3 mb-0">
            <a href="{{ route('register') }}">New here? Create an account.</a>
        </p>
    </form>
</div>
@endsection