<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-BOOK — Books & Editions')</title>
    @include('partials.favicon')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/bookstore.css') }}" rel="stylesheet">
</head>
<body>

@include('partials.navbar')
<div class="rule-double"></div>

<main class="container-xxl py-4" id="page">
    @yield('content')
</main>

@include('partials.footer')
@include('partials.toasts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/bookstore.js') }}" defer></script>
</body>
</html>
