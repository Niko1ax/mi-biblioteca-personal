@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')

<section class="auth-container">

    <div class="auth-card">

        <div class="auth-heading">
            <h1>Bienvenido</h1>
            <p>Tu próxima lectura comienza acá.</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="email">Correo electrónico</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nombre@ejemplo.com"
                    autocomplete="email"
                    required
                >

                <x-input-error field="email" />

            </div>

            <div class="form-group">

                <label for="password">Contraseña</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingresá tu contraseña"
                    autocomplete="current-password"
                    required
                >

                <x-input-error field="password" />

            </div>

            <label class="remember-me">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                >
                Recordarme
            </label>

            <button type="submit" class="btn-primary">
                Iniciar sesión
            </button>

        </form>

        <p class="auth-footer">
            ¿No tenés cuenta?
            <a href="{{ route('register') }}">Registrate</a>
        </p>

    </div>

</section>

@endsection
