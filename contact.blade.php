@extends('layouts.app')
@section('title', 'Membership enquiries · Publishers & Creators')

@section('content')
<header class="masthead">
    <div>
        <h1>Membership for Publishers &amp; Creators</h1>
    </div>
</header>

<p class="lede">Want to list your books, audio editions or catalogue with E-BOOK? Tell us about yourself and our membership team will get back to you.</p>

<div class="contact-grid">
    <aside class="contact-aside">
        <div class="aside-block">
            <div class="kicker mb-1">Creator membership</div>
            <div class="aside-body">For independent authors and creators. Up to 10 titles in PDF, hard copy and audio CD.</div>
        </div>
        <div class="aside-block">
            <div class="kicker mb-1">Publisher membership</div>
            <div class="aside-body">For publishing houses. Unlimited titles, featured placement and a dedicated contact.</div>
        </div>
        <div class="aside-block">
            <div class="kicker mb-1">What to include</div>
            <div class="aside-body">
                Your name or imprint, a website or portfolio link, what you publish, and how many titles you plan to list.
                We reply within two working days and explain the purchase requirements for your tier.
            </div>
        </div>
        <div class="aside-block">
            <a href="{{ route('home') }}#membership">&larr; Back to membership options</a>
        </div>
    </aside>

    <form class="panel" method="POST" action="{{ route('membership.contact.store') }}">
        @csrf
        {{-- honeypot: real visitors never see this field --}}
        <input type="text" name="company_website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

        @if ($errors->any())
            <div class="form-err">{{ $errors->first() }}</div>
        @endif

        <div class="kicker mb-1">Membership enquiry</div>
        <div class="panel-title">Tell us about you</div>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="account_type">I am a</label>
                <select class="form-select {{ $errors->has('account_type') ? 'is-invalid' : '' }}" id="account_type" name="account_type" required>
                    <option value="" disabled {{ $selectedType ? '' : 'selected' }}>Choose one…</option>
                    <option value="creator" {{ $selectedType === 'creator' ? 'selected' : '' }}>Creator / independent author</option>
                    <option value="publisher" {{ $selectedType === 'publisher' ? 'selected' : '' }}>Publisher / publishing house</option>
                </select>
                @error('account_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="name">Your name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="120" autocomplete="name">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="organisation">Publisher / imprint <span class="dim">(optional)</span></label>
                <input class="form-control" id="organisation" name="organisation" value="{{ old('organisation') }}" maxlength="150" autocomplete="organization">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email address</label>
                <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">Phone <span class="dim">(optional)</span></label>
                <input type="tel" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" placeholder="+1 (555) 000-0000">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="website">Website or portfolio <span class="dim">(optional)</span></label>
                <input class="form-control" id="website" name="website" value="{{ old('website') }}" maxlength="200" placeholder="https://">
            </div>
            <div class="col-12">
                <label class="form-label" for="message">About your work</label>
                <textarea class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}" id="message" name="message" rows="6" required minlength="10" maxlength="1500"
                          placeholder="What do you publish, how many titles, and which formats (hard / PDF / CD)?">{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <button class="btn btn-brick mt-3" type="submit">
            @include('partials.icon', ['name' => 'send'])
            Send enquiry
        </button>
    </form>
</div>
@endsection
