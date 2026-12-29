<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin sign in · E-BOOK</title>
    @include('partials.favicon')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/bookstore.css') }}" rel="stylesheet">
    <style>body { padding-top: 0; }</style>
</head>
<body class="admin-login-body">
<div class="admin-login">
    <div class="admin-login-card">
        <div class="kicker mb-1">E-BOOK · Admin Portal</div>
        <h1 class="admin-login-title">Administrator sign in</h1>
        <p class="dim small mb-3">Administrators are taken to the admin panel; customers are taken to their account.</p>

        @if (session('status'))<div class="order-success mb-3">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="form-err">{{ $errors->first() }}</div>@endif

        <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label" for="remember">Keep me signed in</label>
            </div>
            <button class="btn btn-ink w-100" type="submit">Sign in to admin</button>
        </form>
        <div class="text-center mt-3"><a class="small" href="{{ route('home') }}">&larr; Back to website</a></div>
    </div>
</div>
</body>
</html>
