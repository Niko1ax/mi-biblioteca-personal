<header class="navbar">

    <div class="navbar-container">

        <a class="brand" href="{{ route('dashboard') }}">
            Mi Biblioteca Personal
        </a>

        <nav class="nav-links">

            @auth

                <a href="{{ route('dashboard') }}">
                    Inicio
                </a>

                <span class="user-name">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn-logout">
                        Cerrar sesión
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}">
                    Iniciar sesión
                </a>

                <a href="{{ route('register') }}">
                    Registrarse
                </a>

            @endauth

        </nav>

    </div>

</header>
