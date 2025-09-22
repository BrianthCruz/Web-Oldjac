<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('sitio.includes.head')
    @yield('custom_css')
</head>
<body class="antialiased">
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow">
    @include('sitio.includes.menu')
</nav>
<header class="masthead wow animate__animated animate__fadeIn">
</header>

    @yield('contenido')
<footer>
    @include('sitio.includes.footer')
</footer>
    @include('sitio.includes.script')
</body>
</html>
