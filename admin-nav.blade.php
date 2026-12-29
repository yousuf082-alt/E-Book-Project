<nav class="navbar navbar-expand-lg navbar-mg fixed-top py-2">
    <div class="container-xxl">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}?v=2" alt="E-BOOK logo" width="39" height="43">
            E-BOOK <span class="brand-sub">Admin Panel</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Orders</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}" href="{{ route('admin.books.index') }}">Books</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">Messages</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
                <a class="btn btn-line" href="{{ route('home') }}" target="_blank" rel="noopener">View website</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-line" type="submit">@include('partials.icon', ['name' => 'logout']) Sign out</button>
                </form>
            </div>
        </div>
    </div>
</nav>
