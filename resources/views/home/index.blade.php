@extends('layouts.app')
@section('title', 'E-BOOK — Online Book Store')

@section('content')
{{-- ================= HERO ================= --}}
<section class="lp-hero">
    <div class="lp-hero-copy">
        <div class="kicker">A collection worth reading</div>
        <h1>RARE TITLES. EXCELLENT BOOKS.</h1>
        <p class="lp-lead">Discover a rare, carefully chosen collection of outstanding books &mdash; in print, audio and digital editions.</p>
        <div class="d-flex gap-2 flex-wrap mt-4">
            <a class="btn btn-brick btn-lg-mg" href="{{ route('catalogue') }}">Explore the collection</a>
            @guest
                <a class="btn btn-line btn-lg-mg" href="{{ route('register') }}">Create free account</a>
            @else
                <a class="btn btn-line btn-lg-mg" href="{{ route('orders.index') }}">My orders</a>
            @endguest
        </div>
    </div>
    {{-- Hero photo: save a real photograph as public/images/hero.jpg (landscape, about 1600x1200) --}}
    <div class="lp-hero-img">@include('partials.photo', ['name' => 'hero', 'ratio' => '4 / 3', 'alt' => 'A child reading a book'])</div>
</section>

{{-- ================= TRUST STRIP ================= --}}
<section class="lp-strip">
    <div><strong>Worldwide delivery</strong><span>Printed books shipped to any country</span></div>
    <div><strong>Tracked orders</strong><span>A unique tracking ID with every order</span></div>
    <div><strong>Instant digital access</strong><span>PDF and audio editions unlock as soon as you pay</span></div>
    <div><strong>1&ndash;2 day returns</strong><span><a href="#returns">Read our return policy</a></span></div>
</section>

{{-- ================= SERVICES ================= --}}
<section class="lp-section" id="services">
    <div class="lp-head">
        <div class="kicker">What we offer</div>
        <h2>Our services</h2>
        <p>Everything you need to find, buy and enjoy your next book &mdash; from checkout to delivery and beyond.</p>
    </div>
    <div class="lp-grid-3">
        <article class="lp-card">
            <div class="lp-card-ic">@include('partials.icon', ['name' => 'book'])</div>
            <h3>Printed books</h3>
            <p>Hard copies packed carefully and sent to your address. Choose your quantity at checkout and see your full total before you confirm.</p>
            <ul><li>Shipping to countries worldwide</li><li>Free shipping on orders of $60 or more</li><li>Flat $4.50 shipping on smaller orders</li></ul>
        </article>
        <article class="lp-card">
            <div class="lp-card-ic">@include('partials.icon', ['name' => 'package'])</div>
            <h3>Digital audio</h3>
            <p>Full-story audio editions you pay for online and listen to in My Library, at home or on the road. Nothing is shipped.</p>
            <ul><li>Unlocks immediately after online payment</li><li>Stream anywhere from My Library</li><li>Personal listening licence</li></ul>
        </article>
        <article class="lp-card">
            <div class="lp-card-ic">@include('partials.icon', ['name' => 'file'])</div>
            <h3>Digital PDF editions</h3>
            <p>Buy once and read online or download the PDF. Your purchases are kept in My Library so you can return to them at any time.</p>
            <ul><li>Unlocks immediately after payment</li><li>Read in the browser or download</li><li>Single-reader licence</li></ul>
        </article>
        <article class="lp-card">
            <div class="lp-card-ic">@include('partials.icon', ['name' => 'pin'])</div>
            <h3>Order tracking</h3>
            <p>Every order receives a unique tracking ID. Open <em>View Order</em> at any time to see your items, total and delivery details.</p>
            <ul><li>Tracking ID shown right after you order</li><li>Full order history in your account</li></ul>
        </article>
        <article class="lp-card">
            <div class="lp-card-ic">@include('partials.icon', ['name' => 'lock'])</div>
            <h3>Simple, secure checkout</h3>
            <p>Checkout asks only for what we need: your name, street address and phone number. Everything else is optional.</p>
            <ul><li>Only the last four card digits are stored</li><li>Review your order before confirming</li></ul>
        </article>
        <article class="lp-card">
            <div class="lp-card-ic">@include('partials.icon', ['name' => 'mail'])</div>
            <h3>Customer support</h3>
            <p>Questions about a title, an order or a return? Send us a message with your tracking ID and we will help you out.</p>
            <ul><li>Contact form available to everyone</li><li>Password reset by email</li></ul>
        </article>
    </div>
</section>

{{-- ================= HOW IT WORKS ================= --}}
<section class="lp-section lp-alt" id="how-it-works">
    <div class="lp-head">
        <div class="kicker">Getting started</div>
        <h2>How it works</h2>
    </div>
    <ol class="lp-steps">
        <li><span class="lp-step-n">1</span><h3>Create your account</h3><p>Register for free with your name, email and a password. It takes less than a minute.</p></li>
        <li><span class="lp-step-n">2</span><h3>Choose your books</h3><p>Browse the catalogue, filter by format or category and pick a printed, audio or digital edition.</p></li>
        <li><span class="lp-step-n">3</span><h3>Order and track</h3><p>Check out, receive your tracking ID and follow your order &mdash; or start reading digital editions right away.</p></li>
    </ol>
</section>

{{-- ================= MEMBERSHIP ================= --}}
<section class="lp-section" id="membership">
    <div class="lp-head">
        <div class="kicker">Membership</div>
        <h2>Membership options</h2>
        <p>Readers join for free. Authors, creators and publishers can apply for a membership to list their work in our catalogue.</p>
    </div>
    <div class="lp-grid-3 lp-plans">
        {{-- FREE (unchanged) --}}
        <article class="lp-plan lp-plan-main">
            <span class="lp-tag">Start here</span>
            <h3>Free member account</h3>
            <div class="lp-price">Free</div>
            <ul>
                <li>Browse the full catalogue</li>
                <li>Order printed books, CDs and digital editions</li>
                <li>Tracking ID and history for every order</li>
                <li>Your own digital library</li>
                <li>Reset your password by email</li>
            </ul>
            @guest
                <a class="btn btn-brick w-100" href="{{ route('register') }}">Create free account</a>
                <div class="hint text-center mt-2">Already a member? <a href="{{ route('login') }}">Sign in</a></div>
            @else
                <a class="btn btn-brick w-100" href="{{ route('catalogue') }}">Go to the catalogue</a>
            @endguest
        </article>

        {{-- CREATOR --}}
        <article class="lp-plan">
            <span class="lp-tag lp-tag-alt">For authors &amp; creators</span>
            <h3>Creator membership</h3>
            <div class="lp-price">$12 <small>/ month</small></div>
            <div class="lp-sub">Publish your own books and audio editions.</div>
            <div class="lp-block-title">Benefits</div>
            <ul>
                <li>List up to 10 titles in the catalogue</li>
                <li>Sell PDF, hard copy and audio editions</li>
                <li>Your own author page and cover artwork</li>
                <li>Order and sales summaries for your titles</li>
            </ul>
            <div class="lp-block-title">To purchase you need</div>
            <ul class="lp-reqs">
                <li>A free E-BOOK member account</li>
                <li>A valid ID and a contact email</li>
                <li>A sample chapter or portfolio link</li>
                <li>Confirmation that you own the rights to your work</li>
            </ul>
            <a class="btn btn-line w-100 mt-auto" href="{{ route('membership.contact', ['type' => 'creator']) }}">Apply as a creator</a>
        </article>

        {{-- PUBLISHER --}}
        <article class="lp-plan">
            <span class="lp-tag lp-tag-alt">For publishing houses</span>
            <h3>Publisher membership</h3>
            <div class="lp-price">$49 <small>/ month</small></div>
            <div class="lp-sub">A full imprint presence with priority support.</div>
            <div class="lp-block-title">Benefits</div>
            <ul>
                <li>Unlimited titles across all formats</li>
                <li>Featured placement in the catalogue</li>
                <li>Publisher profile with your logo and imprint</li>
                <li>Dedicated account contact and bulk upload help</li>
            </ul>
            <div class="lp-block-title">To purchase you need</div>
            <ul class="lp-reqs">
                <li>A free E-BOOK member account</li>
                <li>Registered company name and address</li>
                <li>Publisher / ISBN prefix or proof of rights</li>
                <li>A signed distribution agreement (we send it)</li>
            </ul>
            <a class="btn btn-line w-100 mt-auto" href="{{ route('membership.contact', ['type' => 'publisher']) }}">Contact us as a publisher</a>
        </article>
    </div>
    <p class="text-center hint mt-3">Not sure which fits? <a href="{{ route('membership.contact') }}">Contact our membership team</a>.</p>
</section>

{{-- ================= IMAGE BAND ================= --}}
<section class="lp-band">
    @include('partials.photo', [
        'name' => 'band-1',
        'src' => 'https://images.unsplash.com/photo-1660749488506-44816a509e86?auto=format&fit=crop&fm=jpg&q=90&w=2000',
        'ratio' => '4 / 3',
        'href' => route('catalogue'),
        'red' => true,
        'alt' => 'Real bookstore bookshelves'
    ])

    @include('partials.photo', [
        'name' => 'band-2',
        'src' => 'https://images.unsplash.com/photo-1600431972041-fb45a99be8e6?auto=format&fit=crop&fm=jpg&q=90&w=2000',
        'ratio' => '4 / 3',
        'href' => route('catalogue'),
        'red' => true,
        'alt' => 'Real wooden bookshelves filled with books'
    ])

    @include('partials.photo', [
        'name' => 'band-3',
        'src' => 'https://images.unsplash.com/photo-1667146123010-661f61bd9663?auto=format&fit=crop&fm=jpg&q=90&w=2000',
        'ratio' => '4 / 3',
        'href' => route('catalogue'),
        'red' => true,
        'alt' => 'Real library bookshelf'
    ])
</section>

{{-- ================= RETURN POLICY ================= --}}
<section class="lp-section" id="returns">
    <div class="lp-head">
        <div class="kicker">Return policy</div>
        <h2>Returns within 1&ndash;2 days</h2>
        <p>If something is not right with your printed book or CD, let us know within <strong>1&ndash;2 days of receiving your order</strong>.</p>
    </div>
    <div class="lp-returns">
        <div class="lp-return-box lp-return-key">
            <div class="lp-return-days">1&ndash;2</div>
            <div>days after delivery to request a return</div>
        </div>
        <div class="lp-return-box">
            <h3>What can be returned</h3>
            <ul>
                <li>Printed books that arrive damaged, defective or different from what you ordered</li>
                <li>Items that are unused and in their original condition and packaging</li>
            </ul>
        </div>
        <div class="lp-return-box">
            <h3>How to return an item</h3>
            <ol>
                <li>Contact us within 1&ndash;2 days of delivery and quote your <strong>tracking ID</strong>.</li>
                <li>We confirm your request and explain how to send the item back.</li>
                <li>Once the item is received and checked, we confirm your refund.</li>
            </ol>
        </div>
        <div class="lp-return-box">
            <h3>Digital editions</h3>
            <p>PDF editions cannot be returned once opened or downloaded. If you were charged but cannot access your edition, contact us and we will fix it.</p>
        </div>
    </div>
    <div class="text-center mt-4"><a class="btn btn-ink" href="{{ route('contact.show') }}">Contact us about a return</a></div>
</section>

{{-- ================= FINAL CTA ================= --}}
<section class="lp-cta">
    <h2>Ready to find your next book?</h2>
    <p>Browse the catalogue and place your first order today.</p>
    <a class="btn btn-brick btn-lg-mg" href="{{ route('catalogue') }}">Browse the catalogue</a>
</section>
@endsection
