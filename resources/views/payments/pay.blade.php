@extends('layouts.app')
@section('title', 'Payment · '.($book?->title ?? 'Edition'))

@section('content')
<header class="masthead">
    <div><h1>Complete checkout</h1></div>
</header>

<div class="panel auth-panel mt-4">
    <div class="pay-item">
        @if ($book)
            @include('partials.cover', ['book' => $book, 'size' => 'cover-sm'])
        @endif
        <div>
            <div class="co-i-t">{{ $book?->title ?? 'Withdrawn edition' }}</div>
            <div class="dim small">{{ $book?->isCd() ? 'Audio edition · digital · instant unlock after payment' : 'PDF edition · instant unlock after payment' }}</div>
        </div>
        <div class="ms-auto price">${{ $payment->amount }}</div>
    </div>

    @if ($errors->any())
        <div class="form-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('payments.process', $payment) }}" id="payForm" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="card_name">Name on card</label>
            <input class="form-control {{ $errors->has('card_name') ? 'is-invalid' : '' }}" id="card_name" name="card_name" value="{{ old('card_name') }}" autocomplete="cc-name">
            @error('card_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="card_number">Card number</label>
            <input class="form-control mono {{ $errors->has('card_number') ? 'is-invalid' : '' }}" id="card_number" name="card_number" value="{{ old('card_number') }}" placeholder="0000 0000 0000 0000" inputmode="numeric" autocomplete="cc-number">
            @error('card_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label" for="card_expiry">Expiry</label>
                <input class="form-control mono {{ $errors->has('card_expiry') ? 'is-invalid' : '' }}" id="card_expiry" name="card_expiry" value="{{ old('card_expiry') }}" placeholder="MM/YY" inputmode="numeric" autocomplete="cc-exp">
                @error('card_expiry')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6">
                <label class="form-label" for="card_cvc">CVC</label>
                <input class="form-control mono {{ $errors->has('card_cvc') ? 'is-invalid' : '' }}" id="card_cvc" name="card_cvc" value="{{ old('card_cvc') }}" placeholder="123" inputmode="numeric" autocomplete="cc-csc">
                @error('card_cvc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <p class="hint mt-3 mb-0">Only the last four digits of your card are stored.</p>
        <button class="btn btn-brick w-100 mt-3" type="submit" id="payBtn">Pay ${{ $payment->amount }}</button>
    </form>
</div>
@endsection