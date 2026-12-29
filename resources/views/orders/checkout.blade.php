@extends('layouts.app')
@section('title', 'Checkout · '.$book->title)

@section('content')
<header class="masthead">
    <div><h1>Place an order</h1></div>
</header>

<div class="panel mt-4 wide-panel">
    <form method="POST" action="{{ route('orders.store', $book) }}" id="checkoutForm" novalidate>
        @csrf
        <ol class="co-steps" id="coSteps"><li class="on">Shipping</li><li>Review</li></ol>

        <div id="coStep1">
            <div class="pay-item" id="coItem" data-unit="{{ $book->price }}" data-title="{{ $book->title }}" data-fmt="Hard Copy">
                @include('partials.cover', ['book' => $book, 'size' => 'cover-sm'])
                <div>
                    <div class="co-i-t">{{ $book->title }}</div>
                    <div class="dim small">Hard Copy · by {{ $book->author }}</div>
                    <div class="qty mt-2">
                        <button type="button" id="qtyMinus" aria-label="Decrease quantity">@include('partials.icon', ['name' => 'minus'])</button>
                        <input type="number" name="qty" id="qtyInput" value="{{ old('qty', 1) }}" min="1" max="{{ min(6, $book->stock) }}" class="q-input" required>
                        <button type="button" id="qtyPlus" aria-label="Increase quantity">@include('partials.icon', ['name' => 'plus'])</button>
                    </div>
                </div>
                <div class="ms-auto text-end">
                    <div class="kicker">Order total</div>
                    <div id="coLive" class="mono small"></div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="recipient_name">Full name <span class="req">*</span></label>
                    <input class="form-control {{ $errors->has('recipient_name') ? 'is-invalid' : '' }}" id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}" required minlength="2">
                    @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="address">Street address <span class="req">*</span></label>
                    <input class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" id="address" name="address" value="{{ old('address') }}" required minlength="4">
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-7">
                    <label class="form-label" for="city">City <span class="dim">(optional)</span></label>
                    <input class="form-control {{ $errors->has('city') ? 'is-invalid' : '' }}" id="city" name="city" value="{{ old('city') }}">
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="zip">Postal code <span class="dim">(optional)</span></label>
                    <input class="form-control {{ $errors->has('zip') ? 'is-invalid' : '' }}" id="zip" name="zip" value="{{ old('zip') }}">
                    @error('zip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-7">
                    <label class="form-label" for="country">Country <span class="dim">(optional)</span></label>
                    <select class="form-select" id="country" name="country">
                        @foreach (config('countries') as $country)
                            <option value="{{ $country }}" @selected(old('country', 'Pakistan') === $country)>{{ $country }}</option>
                        @endforeach
                    </select>
                    @error('country')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="phone">Phone number <span class="req">*</span></label>
                    <input type="tel" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" id="phone" name="phone" value="{{ old('phone') }}" required minlength="7">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div id="coStep2" class="d-none">
            <div id="coReceipt" class="receipt"></div>
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" id="coConfirm">
                <label class="form-check-label" for="coConfirm">I confirm the delivery details and totals above are correct.</label>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 flex-wrap">
            <a class="btn btn-line" href="{{ route('catalogue') }}">Keep browsing</a>
            <button type="button" class="btn btn-ink" id="coReviewBtn">Review order</button>
            <button type="button" class="btn btn-line d-none" id="coBackBtn">Back to shipping</button>
            <button type="submit" class="btn btn-brick d-none" id="coPlaceBtn" disabled>Confirm order</button>
        </div>
    </form>
</div>
@endsection