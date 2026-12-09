@extends('layouts.dashboard')

@section('title', 'Objetivos de lectura')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/goals.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>

        <span class="eyebrow">MIS DESAFÍOS PERSONALES</span>

        <h1>Objetivos de lectura</h1>

        <p>Superá tus metas y seguí tu progreso.</p>

    </div>

    <a href="{{ route('reading-goals.create') }}"
       class="btn-add-book">

        <i class="bi bi-plus-lg"></i>
        Nuevo objetivo

    </a>

</section>

{{-- ESTADÍSTICAS DE OBJETIVOS --}}

<section class="goals-stats">

    <article class="stat-card">

        <div class="stat-icon stat-total">
            <i class="bi bi-bullseye"></i>
        </div>

        <span class="stat-label">Objetivos activos</span>

        <strong class="stat-value">{{ $activeGoals }}</strong>

        <span class="stat-description">
            Metas en progreso
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-read">
            <i class="bi bi-trophy"></i>
        </div>

        <span class="stat-label">Objetivos cumplidos</span>

        <strong class="stat-value">{{ $completedGoals }}</strong>

        <span class="stat-description">
            Desafíos alcanzados
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-expired">
            <i class="bi bi-calendar-x"></i>
        </div>

        <span class="stat-label">Objetivos vencidos</span>

        <strong class="stat-value">{{ $expiredGoals }}</strong>

        <span class="stat-description">
            Períodos finalizados
        </span>

    </article>

</section>

{{-- LISTADO DE OBJETIVOS --}}

<div class="goals-list-heading">

    <div>
        <h2>Mis objetivos</h2>

        <p>
            {{ $totalGoals }}
            {{ $totalGoals === 1
                ? 'objetivo registrado'
                : 'objetivos registrados' }}
        </p>
    </div>

    <i class="bi bi-bullseye"></i>

</div>

@if ($goals->isEmpty())

    <section class="books-card">

        <div class="books-empty">

            <div class="empty-icon">
                <i class="bi bi-bullseye"></i>
            </div>

            <h2>Todavía no tenés objetivos</h2>

            <p>
                Creá tu primer desafío de lectura y comenzá
                a alcanzar tus metas personales.
            </p>

            <a href="{{ route('reading-goals.create') }}"
               class="btn-add-book">

                <i class="bi bi-plus-lg"></i>
                Crear mi primer objetivo

            </a>

        </div>

    </section>

@else

    <section class="goals-grid">

        @foreach ($goals as $goal)

            @include('goals.card', [
                'goal' => $goal,
                'progress' => $goal->progress,
                'showActions' => true
            ])

        @endforeach

    </section>

@endif

@endsection