@extends('layouts.admin')
@section('title', $user->name)

@section('content')
<header class="masthead">
    <div><h1>{{ $user->name }}</h1></div>
</header>

<div class="detail-grid mt-4">
    <section class="panel">
        <div class="panel-title">Account</div>
        <dl class="kv">
            <dt>Name</dt><dd>{{ $user->name }}</dd>
            <dt>Email</dt><dd>@if ($user->role === 'admin')<span class="dim">Hidden</span>@else<a href="mailto:{{ $user->email }}">{{ $user->email }}</a>@endif</dd>
            <dt>Role</dt><dd>{{ ucfirst($user->role) }}</dd>
            <dt>Joined</dt><dd>{{ $user->created_at->format('j M Y, H:i') }}</dd>
        </dl>
    </section>
    <section class="panel">
        <div class="panel-title">Activity</div>
        <dl class="kv">
            <dt>Orders</dt><dd>{{ $orders->count() }}</dd>
            <dt>Total spent</dt><dd class="mono">${{ number_format((float) $orders->sum('total'), 2) }}</dd>
            <dt>Last order</dt><dd>{{ $orders->first()?->created_at->format('j M Y') ?? '—' }}</dd>
        </dl>
    </section>
</div>

<div class="d-flex justify-content-between align-items-center border-bottom border-2 pb-2 mt-5" style="border-color: var(--ink) !important;">
    <h2 class="panel-title mb-0">Orders by {{ $user->name }}</h2>
</div>
@php $orders->each->setRelation('user', $user); @endphp
@include('admin.orders._table', ['orders' => $orders])

<div class="mt-4"><a class="btn btn-line" href="{{ route('admin.users.index') }}">&larr; All users</a></div>
@endsection
