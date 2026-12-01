<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    <header>
        @include('landing._partials.nav')
    </header>

    <main>
        @yield('content')
    </main>

    @include('landing._partials.footer')
</body>

</html>