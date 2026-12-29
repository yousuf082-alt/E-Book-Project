@extends('layouts.app')
@section('title', 'Sign in')

@section('content')
<style>
/* =====================  Sign-in page (scoped to .signin)  ===================== */
.signin {
    max-width: 440px;
    margin: .75rem auto 2rem;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
.signin-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: 0 12px 32px -14px rgba(23, 20, 15, .22);
    padding: 1.6rem 1.75rem 1.4rem;
}
@media (max-width: 480px) {
    .signin-card { padding: 1.3rem 1.1rem 1.2rem; border-radius: 14px; }
}

/* Header */
.signin-head { text-align: center; margin-bottom: 1rem; }
.signin-title {
    font-family: var(--serif);
    font-size: 1.65rem; font-weight: 700; line-height: 1.2;
    margin: .2rem 0 .25rem; color: var(--ink);
}
.signin-sub { margin: 0; font-size: .92rem; color: var(--ink-2); }

/* Short intro + "Read more" (pure CSS, no JavaScript) */
.signin-intro {
    position: relative;
    background: #faf8f1;
    border: 1px solid var(--line-soft);
    border-radius: 12px;
    padding: .75rem .95rem;
    margin-bottom: 1.15rem;
    font-size: .87rem; line-height: 1.5; color: var(--ink-2);
}
.intro-check {
    position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none;
}
.intro-q { display: block; font-weight: 700; font-size: .92rem; color: var(--ink); margin-bottom: .1rem; }
.intro-lead { margin: 0; }
.intro-toggle {
    color: var(--brick); font-weight: 600; cursor: pointer; white-space: nowrap;
    border-radius: 4px; transition: color .2s var(--ease);
}
.intro-toggle:hover { color: var(--brick-deep); text-decoration: underline; text-underline-offset: 2px; }
.intro-check:focus-visible ~ .intro-body .intro-toggle { outline: 2px solid var(--brick); outline-offset: 2px; }
.intro-toggle .t-less { display: none; }
.intro-rest { display: none; margin-top: .55rem; }
.intro-rest p { margin: 0 0 .35rem; }
.intro-rest ul { margin: 0 0 .5rem; padding-left: 1.1rem; }
.intro-rest a { font-weight: 600; text-decoration: none; }
.intro-rest a:hover { text-decoration: underline; }
.intro-check:checked ~ .intro-body .intro-rest { display: block; animation: introFade .25s ease; }
.intro-check:checked ~ .intro-body .intro-toggle .t-more { display: none; }
.intro-check:checked ~ .intro-body .intro-toggle .t-less { display: inline; }
@keyframes introFade { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }

/* Messages */
.signin .form-err {
    border: 1px solid #efc4bc; background: #fdf2f0; color: var(--brick);
    border-radius: 10px; font-style: normal; font-size: .86rem; padding: .6rem .85rem; margin-bottom: 1rem;
}
.signin .order-success { border-radius: 10px; font-size: .86rem; }

/* Form */
.signin .form-label {
    font-size: .82rem; font-weight: 600; letter-spacing: 0; text-transform: none;
    color: var(--ink); margin-bottom: .3rem;
}
.signin .form-control {
    background: #fff; border: 1px solid #d9d4c6; border-radius: 10px;
    padding: .68rem .85rem; font-size: .95rem;
}
.signin .form-control:hover { border-color: #bdb6a3; }
.signin .form-control:focus {
    border-color: var(--brick); box-shadow: 0 0 0 .2rem rgba(176, 58, 38, .12);
}
.signin .form-control.is-invalid { border-color: var(--brick); background-image: none; }
.signin .invalid-feedback { font-size: .8rem; color: var(--brick); }
.signin .forgot { font-size: .8rem; text-decoration: none; font-weight: 500; }
.signin .forgot:hover { text-decoration: underline; }

.signin .btn-signin {
    display: block; width: 100%; margin-top: 1.1rem;
    background: var(--brick); border: 1px solid var(--brick); color: #fff;
    border-radius: 10px; padding: .75rem 1rem;
    font-size: .95rem; font-weight: 600; letter-spacing: .02em; text-transform: none;
    transition: background-color .25s var(--ease), transform .2s var(--ease), box-shadow .25s var(--ease);
}
.signin .btn-signin:hover {
    background: var(--brick-deep); border-color: var(--brick-deep); color: #fff;
    transform: translateY(-1px); box-shadow: 0 8px 18px -6px rgba(176, 58, 38, .45);
}
.signin .btn-signin:active { transform: translateY(0); box-shadow: none; }
.signin .btn-signin:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }

.signin-foot {
    margin: 1.1rem 0 0; padding-top: 1rem; border-top: 1px solid var(--line-soft);
    text-align: center; font-size: .88rem; color: var(--ink-2);
}
.signin-foot a { font-weight: 600; text-decoration: none; }
.signin-foot a:hover { text-decoration: underline; }

@media (prefers-reduced-motion: reduce) {
    .signin * { transition: none !important; animation: none !important; }
}
</style>

<div class="signin">
    <div class="signin-card">

        <div class="signin-head">
            <div class="kicker">E-BOOK</div>
            <h1 class="signin-title">Welcome back</h1>
            <p class="signin-sub">Sign in to your account</p>
        </div>

        <div class="signin-intro">
            <input type="checkbox" id="introToggle" class="intro-check">
            <div class="intro-body">
                <strong class="intro-q">Why create a free account?</strong>
                <p class="intro-lead">Read e-books instantly and keep them in your own library.
                    <label for="introToggle" class="intro-toggle"><span class="t-more">Read more</span><span class="t-less">Read less</span></label>
                </p>
                <div class="intro-rest">
                    <p>Browse the full catalogue, buy PDF editions, and order printed books and audio CDs.</p>
                    <ul>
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
                <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-baseline">
                    <label class="form-label" for="password">Password</label>
                    <a class="forgot" href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <input type="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn-signin" type="submit">Sign in</button>
        </form>

        <p class="signin-foot">New here? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
</div>
@endsection
