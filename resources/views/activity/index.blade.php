@extends('layouts.dashboard')

@section('title', 'Historial de actividad')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/activity.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>
        <span class="eyebrow">MI ACTIVIDAD</span>

        <h1>Historial de actividad</h1>

        <p>
            Consultá todos los movimientos de tu biblioteca personal.
        </p>
    </div>

</section>

{{-- ESTADÍSTICAS --}}

<section class="activity-stats">

    <article class="stat-card">

        <div class="stat-icon stat-total">
            <i class="bi bi-activity"></i>
        </div>

        <span class="stat-label">Total de acciones</span>

        <strong class="stat-value">
            {{ $totalActivities }}
        </strong>

        <span class="stat-description">
            Movimientos registrados
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-read">
            <i class="bi bi-journal-plus"></i>
        </div>

        <span class="stat-label">Libros agregados</span>

        <strong class="stat-value">
            {{ $createdBooks }}
        </strong>

        <span class="stat-description">
            Incorporaciones registradas
        </span>

    </article>

    <article class="stat-card">

        <div class="stat-icon stat-reading">
            <i class="bi bi-pencil-square"></i>
        </div>

        <span class="stat-label">Modificaciones</span>

        <strong class="stat-value">
            {{ $updatedBooks }}
        </strong>

        <span class="stat-description">
            Cambios registrados
        </span>

    </article>

</section>

{{-- HISTORIAL --}}

<section class="activity-card">

    <div class="panel-header">

        <div>
            <h2>Actividad reciente</h2>
            <p>Tus últimos movimientos en la biblioteca.</p>
        </div>

        <i class="bi bi-clock-history panel-icon"></i>

    </div>

    <div class="activity-timeline">

        @forelse ($activities as $activity)

            <article class="activity-item">

                <div class="activity-icon activity-{{ $activity->action }}">

                    @switch($activity->action)

                        @case('book_created')
                            <i class="bi bi-journal-plus"></i>
                            @break

                        @case('book_updated')
                            <i class="bi bi-pencil-square"></i>
                            @break

                        @case('book_deleted')
                            <i class="bi bi-trash"></i>
                            @break

                        @case('status_changed')
                            <i class="bi bi-arrow-repeat"></i>
                            @break

                        @case('rating_changed')
                            <i class="bi bi-star"></i>
                            @break

                        @case('library_exported')
                            <i class="bi bi-download"></i>
                            @break

                        @default
                            <i class="bi bi-activity"></i>

                    @endswitch

                </div>

                <div class="activity-content">

                    <h3>

                        @switch($activity->action)

                            @case('book_created')
                                Libro agregado
                                @break

                            @case('book_updated')
                                Libro modificado
                                @break

                            @case('book_deleted')
                                Libro eliminado
                                @break

                            @case('status_changed')
                                Estado modificado
                                @break

                            @case('rating_changed')
                                Puntuación modificada
                                @break

                            @case('library_exported')
                                Biblioteca exportada
                                @break

                            @default
                                Actividad registrada

                        @endswitch

                    </h3>

                    <p>{{ $activity->description }}</p>

                    <span class="activity-date">

                        <i class="bi bi-calendar3"></i>

                        {{ $activity->created_at
                            ->timezone('America/Argentina/Buenos_Aires')
                            ->format('d/m/Y H:i') }}

                    </span>

                </div>

                @if ($activity->book_id !== null)

                    <a href="{{ route('books.show', $activity->book_id) }}"
                       class="activity-book-link"
                       title="Consultar libro"
                       aria-label="Consultar libro">

                        <i class="bi bi-chevron-right"></i>

                    </a>

                @endif

            </article>

        @empty

            <div class="panel-empty">

                <div class="empty-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h3>Todavía no tenés actividad registrada</h3>

                <p>
                    Las acciones que realices en tu biblioteca
                    aparecerán automáticamente acá.
                </p>

            </div>

        @endforelse

    </div>

    @if ($activities->isNotEmpty())

        <div class="books-pagination">

            <span>
                Mostrando {{ $activities->firstItem() }}
                a {{ $activities->lastItem() }}
                de {{ $activities->total() }} actividades
            </span>

            <div class="pagination-buttons">

                @if ($activities->onFirstPage())

                    <span class="pagination-disabled">
                        Anterior
                    </span>

                @else

                    <a href="{{ $activities->previousPageUrl() }}">
                        Anterior
                    </a>

                @endif

                <span class="pagination-current">

                    {{ $activities->currentPage() }}
                    de {{ $activities->lastPage() }}

                </span>

                @if ($activities->hasMorePages())

                    <a href="{{ $activities->nextPageUrl() }}">
                        Siguiente
                    </a>

                @else

                    <span class="pagination-disabled">
                        Siguiente
                    </span>

                @endif

            </div>

        </div>

    @endif

</section>

@endsection