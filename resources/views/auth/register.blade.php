@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')

<section class="auth-container">

    <div class="auth-card">

        <div class="auth-heading">
            <h1>Crear una cuenta</h1>
            <p>Comenzá a organizar tu biblioteca personal.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="name">Nombre completo</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ingresá tu nombre"
                    autocomplete="name"
                    required
                >

                <x-input-error field="name" />

            </div>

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
                    placeholder="Mínimo 8 caracteres"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <x-input-error field="password" />

            </div>

            <div class="form-group">

                <label for="password_confirmation">
                    Confirmar contraseña
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Repetí tu contraseña"
                    autocomplete="new-password"
                    required
                >

                <x-input-error field="password_confirmation" />

            </div>

            <button type="submit" class="btn-primary">
                Crear cuenta
            </button>

        </form>

        <p class="auth-footer">
            ¿Ya tenés una cuenta?
            <a href="{{ route('login') }}">Iniciá sesión</a>
        </p>

    </div>

</section>

@endsection

