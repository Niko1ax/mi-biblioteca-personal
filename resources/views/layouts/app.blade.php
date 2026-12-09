<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inicio') | Mi Biblioteca Personal</title>

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    @stack('styles')
</head>
<body>

    @include('partials.navbar')

    <main class="main-container">

        @include('partials.messages')

        @yield('content')

    </main>

    <footer class="footer">
        <p>Mi Biblioteca Personal &copy; {{ date('Y') }}</p>
    </footer>

    @stack('scripts')

</body>
</html>
