@extends('layouts.app')
@section('title', 'Create account')

@section('content')
<div class="panel auth-panel">
    <div class="kicker mb-1">E-BOOK</div>
    <div class="panel-title">Create your account</div>
    <p class="dim small">Create a free account to browse books, place orders and track them.</p>

    @if ($errors->any())
        <div class="form-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Full name</label>
            <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-2">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" id="password" name="password" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-brick w-100 mt-2" type="submit">Create account</button>
        <p class="hint mt-3 mb-0"><a href="{{ route('login') }}">Already a member? Sign in.</a></p>
    </form>
</div>
@endsection