<footer class="site-footer">
    <div class="container-xxl">
        <div class="foot-grid">
            <div>
                <div class="foot-brand">E-BOOK</div>
                <div class="dim small">Printed books and digital PDF &amp; audio editions.</div>
            </div>
            <div>
                <div class="kicker mb-1">Shop</div>
                <a href="{{ route('catalogue') }}">Catalogue</a>
                <a href="{{ route('home') }}#membership">Membership</a>
            </div>
            <div>
                <div class="kicker mb-1">Help</div>
                <a href="{{ route('home') }}#returns">Return policy (1&ndash;2 days)</a>
                <a href="{{ route('contact.show') }}">Contact us</a>
                <a href="{{ route('password.request') }}">Forgot password</a>
            </div>
            <div>
                <div class="kicker mb-1">Account</div>
                @guest
                    <a href="{{ route('login') }}">Sign in</a>
                    <a href="{{ route('register') }}">Create account</a>
                @else
                    <a href="{{ route('orders.index') }}">My orders</a>
                @endguest
            </div>
        </div>
        <div class="foot-base kicker">&copy; {{ date('Y') }} E-BOOK. All rights reserved.</div>
    </div>
</footer>
