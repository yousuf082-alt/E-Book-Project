@extends('layouts.admin')
@section('title', 'Orders')

@section('content')
<header class="masthead">
  <h1>Orders</h1></div>
</header>

<form method="GET" action="{{ route('admin.orders.index') }}" class="filter-bar mt-3">
    <div class="search-wrap">
        @include('partials.icon', ['name' => 'search'])
        <input name="q" class="form-control" placeholder="Search order no, tracking ID, name, email, phone" value="{{ request('q') }}">
    </div>
    <select name="status" class="form-select w-auto" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach (['pending', 'paid', 'processing'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <select name="type" class="form-select w-auto" onchange="this.form.submit()">
        <option value="">All types</option>
        <option value="physical" @selected(request('type') === 'physical')>Physical</option>
        <option value="digital" @selected(request('type') === 'digital')>Digital</option>
    </select>
    <button class="btn btn-ink" type="submit">Filter</button>
    @if (request()->hasAny(['q', 'status', 'type']))<a class="btn btn-line" href="{{ route('admin.orders.index') }}">Clear</a>@endif
</form>

@include('admin.orders._table', ['orders' => $orders])
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
