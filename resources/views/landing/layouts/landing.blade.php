<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    <header>
        @yield('header')
        @include('landing._partials.nav')
    </header>

    <main>
        @yield('content')
        
</header>
    </main>

    <footer>
        <p>Pie de página &copy; 2025</p>
    </footer>
</body>

</html>