@extends('layouts.app')
@section('title', 'Sign in')

@section('content')
<style>
/* ---- Sign-in page: "Why create a free account?" accordion ---- */
.auth-benefits {
    background: #fff; border: 1px solid var(--line);
    padding: .35rem 1.15rem; margin-bottom: 1.25rem; border-radius: var(--radius, 8px);
    font-size: .92rem; line-height: 1.55;
}
.auth-benefits-toggle {
    display: flex; align-items: center; gap: .5rem; width: 100%;
    padding: .65rem 0; background: none; border: 0; cursor: pointer;
    font: inherit; text-align: left; color: inherit;
}
.auth-benefits-title {
    font-size: 1rem; font-weight: 700;
    text-decoration: underline; text-underline-offset: 3px;
}
.auth-benefits-arrow { flex: 0 0 auto; color: var(--brick); transition: transform .3s ease; }
.auth-benefits.is-open .auth-benefits-arrow { transform: rotate(180deg); }
.auth-benefits-toggle:focus-visible { outline: 2px solid var(--brick); outline-offset: 2px; border-radius: 4px; }
.auth-benefits-collapse {
    display: grid; grid-template-rows: 0fr; visibility: hidden;
    transition: grid-template-rows .35s ease, visibility 0s linear .35s;
}
.auth-benefits.is-open .auth-benefits-collapse {
    grid-template-rows: 1fr; visibility: visible;
    transition: grid-template-rows .35s ease, visibility 0s;
}
.auth-benefits-inner { overflow: hidden; min-height: 0; }
.auth-benefits-inner > :first-child { margin-top: .1rem; }
.auth-benefits p { margin: 0 0 .5rem; color: var(--ink-2); }
.auth-benefits ul { margin: 0 0 .6rem; padding-left: 1.1rem; }
.auth-benefits a { font-weight: 700; text-decoration: none; display: inline-block; margin-bottom: .6rem; }
.auth-benefits a:hover { text-decoration: underline; }
@media (prefers-reduced-motion: reduce) {
    .auth-benefits-collapse, .auth-benefits-arrow { transition: none; }
}
</style>

<div class="panel auth-panel">
    <div class="kicker mb-1">E-BOOK</div>
    <div class="panel-title">Sign in</div>

    <div class="auth-benefits" id="authBenefits">
        <button type="button" class="auth-benefits-toggle" id="authBenefitsToggle" aria-expanded="false" aria-controls="authBenefitsBody">
            <span class="auth-benefits-title">Why create a free account?</span>
            <svg class="auth-benefits-arrow" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M3 6l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="auth-benefits-collapse" id="authBenefitsBody" role="region" aria-labelledby="authBenefitsToggle">
            <div class="auth-benefits-inner">
                <p>Members get access to our growing library of e-books and editions. Sign in to browse the full catalogue, buy PDF editions and read them instantly online, order printed books and audio CDs, and keep everything in your own library.</p>
                <ul>
                    <li>Access to a wide range of e-books</li>
                    <li>Instant reading &amp; download after purchase</li>
                    <li>Order tracking and a personal library</li>
                </ul>
                <a href="{{ route('register') }}">Create your free account &rarr;</a>
            </div>
        </div>
    </div>

    @if (session('status'))<div class="order-success mb-3">{{ session('status') }}</div>@endif
    @if ($errors->any())
        <div class="form-err">{{ $errors->first() }}</div>
    @endif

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

<script>
(function () {
    var btn = document.getElementById('authBenefitsToggle');
    var box = document.getElementById('authBenefits');
    if (!btn || !box) return;
    btn.addEventListener('click', function () {
        var open = box.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
})();
</script>
@endsection
