<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-4Q66f2aSPaE0XBMipthr37CMZZQSoXLhZyaXMJZw8e2ZtHTI7gPtT4jmdRuhDT"
          crossorigin="anonymous">

    @yield('css')

    <title>@yield('title')</title>
</head>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<body>
    <div class="container">
        <a href="{{ url('/') }}">Inicio</a>
        <a href="{{ url('categorias') }}">Categorias</a>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-j1CDI7MgGQl2Z7Qbaeq0JWO/Qz246CGBMuthEMVjHnfYGF0rmFC0zFSXQ8xWhKO"
            crossorigin="anonymous"></script>

    @yield('js')
</body>
</html>