@extends('layouts.dashboard')

@section('title', 'Inicio')


@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/goals.css') }}">
@endpush

@section('content')

{{-- ENCABEZADO --}}

<section class="dashboard-welcome">

    <div>
        <span class="eyebrow">MI ESPACIO PERSONAL</span>

        <h1>¡Bienvenido, {{ auth()->user()->name }}!</h1>

        <p>
            Organizá tus lecturas, descubrí tus estadísticas
            y alcanzá tus objetivos.
        </p>
    </div>

    <a href="{{ route('books.create') }}" class="btn-add-book">
        <i class="bi bi-plus-lg"></i>
        Agregar libro
    </a>

</section>

{{-- TARJETAS DE ESTADÍSTICAS --}}

<section class="stats-grid">

    <article class="stat-card">

        <div class="stat-icon stat-total">
            <i class="bi bi-bookshelf"></i>
        </div>

        <span class="stat-label">Total de libros</span>

        <strong class="stat-value">{{ $totalBooks }}</strong>

        <span class="stat-description">
            Libros en tu biblioteca
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-read">
            <i class="bi bi-check-circle"></i>
        </div>

        <span class="stat-label">Libros leídos</span>

        <strong class="stat-value">{{ $readBooks }}</strong>

        <span class="stat-description">
            Lecturas completadas
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-reading">
            <i class="bi bi-book-half"></i>
        </div>

        <span class="stat-label">Leyendo</span>

        <strong class="stat-value">{{ $readingBooks }}</strong>

        <span class="stat-description">
            Lecturas en progreso
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-pending">
            <i class="bi bi-bookmark"></i>
        </div>

        <span class="stat-label">Pendientes</span>

        <strong class="stat-value">{{ $pendingBooks }}</strong>

        <span class="stat-description">
            Tus próximas lecturas
        </span>

    </article>

</section>

{{-- PANELES DEL DASHBOARD --}}

<section class="dashboard-grid">

    {{-- ÚLTIMOS LIBROS AGREGADOS --}}

    <article class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h2>Últimos libros agregados</h2>
                <p>Las incorporaciones a tu biblioteca.</p>
            </div>

            <i class="bi bi-clock-history panel-icon"></i>

        </div>

        @include('dashboard.recent-books', [
            'books' => $latestBooks,
            'showReadDate' => false,
            'emptyTitle' => 'Tu biblioteca comienza acá',
            'emptyMessage' => 'Agregá tu primer libro para comenzar.'
        ])

        <div class="panel-footer">

            <a href="{{ route('books.index') }}">
                Ver todos mis libros
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </article>
   
    {{-- OBJETIVOS DE LECTURA --}}

    <article class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h2>Objetivos de lectura</h2>
                <p>Superá tus propias metas.</p>
            </div>

            <i class="bi bi-bullseye panel-icon"></i>

        </div>

        @if ($activeGoals->isNotEmpty())

            <div class="dashboard-goals">

                @foreach ($activeGoals as $goal)

                    <div class="dashboard-goal-item">

                        <div class="dashboard-goal-header">

                            <div class="dashboard-goal-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>

                            <div class="dashboard-goal-info">

                                <a href="{{ route('reading-goals.show', $goal) }}">
                                    {{ $goal->name }}
                                </a>

                                <span>
                                    {{ $goal->type === 'monthly'
                                        ? 'Objetivo mensual'
                                        : 'Objetivo anual' }}
                                </span>

                            </div>

                            <x-goal-status :status="$goal->progress['status']" />

                        </div>

                        <div class="dashboard-goal-progress">

                            <strong>
                                {{ $goal->progress['percentage'] }}%
                            </strong>

                            <span>
                                {{ $goal->progress['readBooks'] }}
                                de
                                {{ $goal->progress['targetBooks'] }} libros
                            </span>

                        </div>

                        <div class="goal-progress-track">

                            <div
                                class="goal-progress-fill"
                                style="width: {{ $goal->progress['percentage'] }}%"
                            ></div>

                        </div>

                        <div class="dashboard-goal-footer">

                            <span>
                                <i class="bi bi-calendar3"></i>
                                Hasta el {{ $goal->end_date->format('d/m/Y') }}
                            </span>

                            <span>
                                {{ $goal->progress['remainingBooks'] }}
                                restantes
                            </span>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="panel-empty">

                <div class="empty-icon">
                    <i class="bi bi-bullseye"></i>
                </div>

                <h3>No tenés objetivos activos</h3>

                <p>
                    Creá un nuevo desafío y comenzá a
                    alcanzar tus metas de lectura.
                </p>

                <a href="{{ route('reading-goals.create') }}"
                class="btn-add-book dashboard-create-goal">

                    <i class="bi bi-plus-lg"></i>
                    Crear objetivo

                </a>

            </div>

        @endif

        <div class="panel-footer">

            <a href="{{ route('reading-goals.index') }}">

                Ver todos mis objetivos
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </article>


    {{-- GÉNEROS MÁS FRECUENTES --}}

    <article class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h2>Géneros más frecuentes</h2>
                <p>Descubrí tus preferencias literarias.</p>
            </div>

            <i class="bi bi-bar-chart panel-icon"></i>

        </div>

        <div class="genre-chart">

            @forelse ($topGenres as $genre)

                <div class="genre-chart-item">

                    <div class="genre-chart-header">

                        <strong>{{ $genre->name }}</strong>

                        <span>
                            {{ $genre->total_books }}
                            {{ $genre->total_books == 1 ? 'libro' : 'libros' }}
                        </span>

                    </div>

                    <div class="genre-progress">

                        <div
                            class="genre-progress-fill"
                            style="width: {{ $genre->percentage }}%"
                        ></div>

                    </div>

                    <span class="genre-percentage">
                        {{ $genre->percentage }}% de tu biblioteca
                    </span>

                </div>

            @empty

                <div class="panel-empty">

                    <div class="empty-icon">
                        <i class="bi bi-bar-chart"></i>
                    </div>

                    <h3>Sin estadísticas disponibles</h3>

                    <p>
                        Agregá libros para conocer tus
                        géneros más frecuentes.
                    </p>

                </div>

            @endforelse

        </div>

    </article>

    {{-- PUNTUACIÓN PROMEDIO --}}

    <article class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h2>Puntuación promedio</h2>
                <p>Tu valoración de las lecturas.</p>
            </div>

            <i class="bi bi-star panel-icon"></i>

        </div>

        @if ($averageRating !== null)

            <div class="rating-summary">

                <div class="average-rating">

                    {{ number_format($averageRating, 1, ',', '.') }}

                    <span>/ 5</span>

                </div>

                <div class="rating-stars">

                    @for ($i = 1; $i <= 5; $i++)

                        @if ($averageRating >= $i)

                            <i class="bi bi-star-fill"></i>

                        @elseif ($averageRating >= $i - 0.5)

                            <i class="bi bi-star-half"></i>

                        @else

                            <i class="bi bi-star"></i>

                        @endif

                    @endfor

                </div>

                <p>
                    Basado en {{ $ratedBooks }}
                    {{ $ratedBooks == 1
                        ? 'libro puntuado'
                        : 'libros puntuados' }}
                </p>

                <div class="average-progress">

                    <div
                        class="average-progress-fill"
                        style="width: {{ ($averageRating / 5) * 100 }}%"
                    ></div>

                </div>

            </div>

        @else

            <div class="panel-empty">

                <div class="rating-stars">

                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star"></i>
                    @endfor

                </div>

                <h3>Sin puntuaciones disponibles</h3>

                <p>
                    Puntuá tus libros leídos para
                    conocer tu promedio.
                </p>

            </div>

        @endif

    </article>

    {{-- ÚLTIMOS LIBROS LEÍDOS --}}

    <article class="dashboard-panel full-panel">

        <div class="panel-header">

            <div>
                <h2>Últimos libros leídos</h2>
                <p>Las lecturas que completaste recientemente.</p>
            </div>

            <i class="bi bi-book-half panel-icon"></i>

        </div>

        @include('dashboard.recent-books', [
            'books' => $latestReadBooks,
            'showReadDate' => true,
            'emptyTitle' => 'Todavía no finalizaste ninguna lectura',
            'emptyMessage' => 'Marcá tus libros como leídos para visualizarlos acá.'
        ])

        <div class="panel-footer">

            <a href="{{ route('books.index', ['status' => 'read']) }}">
                Ver todos los libros leídos
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </article>

</section>

@endsection