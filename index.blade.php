@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<header class="masthead">
    <div><div class="kicker">Admin</div><h1>Users</h1></div>
</header>

<form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar mt-3">
    <div class="search-wrap">
        @include('partials.icon', ['name' => 'search'])
        <input name="q" class="form-control" placeholder="Search by name or email" value="{{ request('q') }}">
    </div>
    <select name="role" class="form-select w-auto" onchange="this.form.submit()">
        <option value="">All roles</option>
        <option value="customer" @selected(request('role') === 'customer')>Customers</option>
        <option value="admin" @selected(request('role') === 'admin')>Admins</option>
    </select>
    <button class="btn btn-ink" type="submit">Search</button>
    @if (request()->hasAny(['q', 'role']))<a class="btn btn-line" href="{{ route('admin.users.index') }}">Clear</a>@endif
</form>

<div class="table-responsive mt-3">
    <table class="table table-mg align-middle">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Orders</th><th>Total spent</th><th>Joined</th><th></th></tr></thead>
        <tbody>
        @forelse ($users as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong></td>
                <td class="small">@if ($u->role === 'admin')<span class="dim">Hidden</span>@else{{ $u->email }}@endif</td>
                <td><span class="bdg {{ $u->role === 'admin' ? 'bdg-cd' : 'bdg-hard' }}">{{ ucfirst($u->role) }}</span></td>
                <td>{{ $u->orders_count }}</td>
                <td class="mono">${{ number_format((float) $u->orders_sum_total, 2) }}</td>
                <td class="small dim">{{ $u->created_at->format('j M Y') }}</td>
                <td class="text-end">
                    <div class="d-inline-flex align-items-center gap-2">
                        <a class="btn btn-line" href="{{ route('admin.users.show', $u) }}">Details</a>
                        @if (! $u->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="m-0"
                                  onsubmit="return confirm('Delete this user? Their orders and payments will be deleted too. This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-brick" type="submit" aria-label="Delete {{ $u->name }}">Delete</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center dim py-4">No users found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
