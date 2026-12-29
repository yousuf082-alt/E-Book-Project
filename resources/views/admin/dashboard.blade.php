@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<header class="masthead">
    <div><h1>Dashboard</h1></div>
</header>

<div class="stat-grid mt-4">
    <a class="stat" href="{{ route('admin.orders.index') }}"><div class="kicker">Total orders</div><div class="stat-n">{{ $stats['orders'] }}</div></a>
    <a class="stat" href="{{ route('admin.orders.index', ['status' => 'pending']) }}"><div class="kicker">Awaiting payment</div><div class="stat-n">{{ $stats['pending'] }}</div></a>
    <div class="stat"><div class="kicker">Revenue (excl. unpaid)</div><div class="stat-n">${{ number_format($stats['revenue'], 2) }}</div></div>
    <a class="stat" href="{{ route('admin.users.index') }}"><div class="kicker">Customers</div><div class="stat-n">{{ $stats['customers'] }}</div></a>
    <a class="stat" href="{{ route('admin.books.index') }}"><div class="kicker">Books</div><div class="stat-n">{{ $stats['books'] }}</div></a>
    <a class="stat" href="{{ route('admin.messages.index') }}"><div class="kicker">Unread messages</div><div class="stat-n">{{ $stats['messages'] }}</div></a>
</div>

<div class="d-flex justify-content-between align-items-center border-bottom border-2 pb-2 mt-5 flex-wrap gap-2" style="border-color: var(--ink) !important;">
    <h2 class="panel-title mb-0">Recent orders</h2>
    <a class="btn btn-line" href="{{ route('admin.orders.index') }}">All orders</a>
</div>
@include('admin.orders._table', ['orders' => $recent])
@endsection
