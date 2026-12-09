<aside class="sidebar">

    <a href="{{ route('dashboard') }}" class="sidebar-brand">

        <div class="brand-icon">
            <i class="bi bi-book-half"></i>
        </div>

        <div class="brand-text">
            <strong>Mi Biblioteca</strong>
            <span>Personal</span>
        </div>

    </a>

    <div class="sidebar-divider"></div>

    <span class="sidebar-label">MENÚ PRINCIPAL</span>

    <nav class="sidebar-nav">

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-1x2"></i>
            <span>Inicio</span>

        </a>
    
        <a href="{{ route('books.index') }}"
        class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}">

            <i class="bi bi-book"></i>
            <span>Mis libros</span>

        </a>

        <a href="{{ route('reading-goals.index') }}"
        class="sidebar-link {{ request()->routeIs('reading-goals.*') ? 'active' : '' }}">

            <i class="bi bi-bullseye"></i>
            <span>Objetivos de lectura</span>

        </a>

        <a href="{{ route('activity.index') }}"
        class="sidebar-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">

            <i class="bi bi-clock-history"></i>
            <span>Historial</span>

        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-divider"></div>

        <div class="sidebar-profile">

            <div class="profile-avatar">
                <i class="bi bi-person"></i>
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Mi cuenta</span>
            </div>

        </div>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="sidebar-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Cerrar sesión</span>
            </button>

        </form>

    </div>

</aside>
