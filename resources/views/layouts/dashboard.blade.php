<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inicio') | Mi Biblioteca Personal</title>

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')
</head>

<body class="private-layout">

    <div class="app-layout">

        @include('partials.sidebar')

        <div class="workspace">

            <header class="workspace-header">

                <div class="header-title">
                    <span>Mi Biblioteca</span>
                    <i class="bi bi-chevron-right"></i>
                    <strong>@yield('title', 'Inicio')</strong>
                </div>

                <div class="header-user">

                    <div class="header-avatar">
                        <i class="bi bi-person"></i>
                    </div>

                    <span>{{ auth()->user()->name }}</span>

                </div>

            </header>

            <main class="workspace-content">

                @include('partials.messages')

                @yield('content')

            </main>

            <footer class="workspace-footer">
                Mi Biblioteca Personal &copy; {{ date('Y') }}
            </footer>

        </div>

    </div>

    @stack('scripts')

</body>
</html>