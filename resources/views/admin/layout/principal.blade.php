<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('admin.includes.head')
    @yield('custom_css')
</head>
<body>
<div class="container-fluid">
    <div class="row">
    @include('admin.includes.menu')
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        @yield('contenido')
    </main>
    </div>
</div>
</body>
</html>
