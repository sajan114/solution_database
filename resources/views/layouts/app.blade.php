<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Solution database')</title>
    <link rel="stylesheet" href="/css/style.css">
    @vite(['resources/js/app.js'])
</head>
<body>
<nav>
    <a href="/">Problems</a>
    <a href="/solutions">Solutions</a>
    <a href="/products">Products</a>
    <a href="/tags">Tags</a>
</nav>

<main>
    @if (session('message'))
        <p class="message">{{ session('message') }}</p>
    @endif

    @yield('content')
</main>
</body>
</html>