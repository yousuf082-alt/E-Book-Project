@php $initials = strtoupper(implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice(explode(' ', auth()->user()->name ?? 'M'), 0, 2)))); @endphp
<nav class="navbar navbar-expand-lg navbar-mg fixed-top py-2">
    <div class="container-xxl">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}?v=2" alt="E-BOOK logo" width="39" height="43">
            E-BOOK <span class="brand-sub">Books &amp; Editions</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navCollapse">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('catalogue') ? 'active' : '' }}" href="{{ route('catalogue') }}">Catalogue</a></li>
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#membership">Membership</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#returns">Returns</a></li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dealers.*') ? 'active' : '' }}" href="{{ route('dealers.index') }}">Dealers</a></li>
                @endguest
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact.show') ? 'active' : '' }}" href="{{ route('contact.show') }}">Contact</a></li>
                @auth
                    @cannot('admin')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Orders</a></li>
                    @endcannot
                    @cannot('admin')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('library') ? 'active' : '' }}" href="{{ route('library') }}">My Library</a></li>
                    @endcannot
                    @can('admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                    @endcan
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
                @guest
                    <!-- <a class="btn btn-line" href="{{ route('admin.login') }}">
                        @include('partials.icon', ['name' => 'lock'])
                        Admin Login
                    </a> -->
                    <a class="btn btn-line" href="{{ route('login') }}">
                        @include('partials.icon', ['name' => 'lock'])
                        Sign in
                    </a>
                @else
                    <div class="user-chip">
                        <span class="avatar">{{ $initials }}</span>
                        <span>
                            <span class="u-name">{{ auth()->user()->name }}</span>
                            <span class="u-role">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Customer' }}</span>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-line" type="submit" title="Sign out" aria-label="Sign out">
                            @include('partials.icon', ['name' => 'logout'])
                            Sign out
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>