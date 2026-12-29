@extends('layouts.app')
@section('title', 'Forgot password')

@section('content')
<div class="panel auth-panel">
    <div class="kicker mb-1">E-BOOK</div>
    <div class="panel-title">Forgot your password?</div>
    <p class="dim small">Enter the email address you registered with and we will send you a link to choose a new password.</p>

    @if (session('status'))<div class="order-success mb-3">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="form-err">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>
        <button class="btn btn-brick w-100" type="submit">Email me a reset link</button>
        <p class="hint mt-3 mb-0"><a href="{{ route('login') }}">&larr; Back to sign in</a></p>
    </form>
</div>
@endsection
