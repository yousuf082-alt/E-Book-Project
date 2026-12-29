@extends('layouts.app')
@section('title', 'Reset password')

@section('content')
<div class="panel auth-panel">
    <div class="kicker mb-1">E-BOOK</div>
    <div class="panel-title">Choose a new password</div>

    @if ($errors->any())<div class="form-err">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="username">
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">New password</label>
            <input type="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" id="password" name="password" required minlength="8" autocomplete="new-password">
            <div class="hint mt-1">At least 8 characters.</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">Confirm new password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn btn-brick w-100" type="submit">Reset password</button>
    </form>
</div>
@endsection
