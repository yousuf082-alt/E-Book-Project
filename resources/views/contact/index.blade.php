@extends('layouts.app')
@section('title', 'Contact · Write to the House')

@section('content')
<header class="masthead">
    <div>
        <h1>Contact</h1>
    </div>
</header>

<p class="lede">Questions about a book or an order? Send us a message and we will get back to you.</p>
<div class="contact-grid">
    <aside class="contact-aside">
        <div class="aside-block">
            <div class="kicker mb-1">Contact us</div>
            <div class="aside-body">
                E-BOOKs · Books &amp; Editions<br>
            </div>
        </div>
    </aside>

    <form class="panel" method="POST" action="{{ route('contact.store') }}">
        @csrf
        {{-- honeypot: real visitors never see this field --}}
        <input type="text" name="company_website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

        @if ($errors->any())
            <div class="form-err">{{ $errors->first() }}</div>
        @endif

        <div class="kicker mb-1">Send a note</div>
        <div class="panel-title">Send us a message</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Publisher / your name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       id="name" name="name" value="{{ old('name') }}"
                       required minlength="2" maxlength="120" autocomplete="organization">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email address</label>
                <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       id="email" name="email" value="{{ old('email') }}"
                       required maxlength="150" autocomplete="email">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="phone">Phone <span class="dim">(optional)</span></label>
                <input type="tel" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                       id="phone" name="phone" value="{{ old('phone') }}"
                       maxlength="30" autocomplete="tel" placeholder="+1 (555) 000-0000">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-baseline">
                    <label class="form-label mb-0" for="message">Message &amp; book details</label>
                    <span class="msg-count" id="msgCount">0 / 2000</span>
                </div>
                <textarea class="form-control mt-1 {{ $errors->has('message') ? 'is-invalid' : '' }}"
                          id="message" name="message" rows="7"
                          required minlength="10" maxlength="2000"
                          placeholder="Title, author, intended format (hard / PDF / CD), and a line or two about the book…">{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text small dim">Line breaks are kept · the desk replies within two working days.</div>
            </div>
        </div>

        <button class="btn btn-brick mt-3" type="submit">
            @include('partials.icon', ['name' => 'send'])
            Send to the desk
        </button>
    </form>
</div>
@endsection