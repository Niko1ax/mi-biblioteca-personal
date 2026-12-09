@extends('layouts.dashboard')

@section('title', 'Mis libros')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>
        <span class="eyebrow">MI COLECCIÓN PERSONAL</span>

        <h1>Mis libros</h1>

        <p>Organizá y administrá todas tus lecturas.</p>
    </div>

 
    <div class="page-heading-actions">

        <form action="{{ route('books.export') }}" method="POST">

            @csrf

            <button type="submit" class="btn-export">

                <i class="bi bi-download"></i>

                Exportar CSV

            </button>

        </form>

        <a href="{{ route('books.create') }}" class="btn-add-book">

            <i class="bi bi-plus-lg"></i>

            Agregar libro

        </a>

    </div>

</section>
@include('books.filters')
<section class="books-card">

    <div class="books-card-header">

        <div>
            <h2>Mi colección</h2>
            <p>{{ $books->total() }} libros encontrados</p>
        </div>

        <i class="bi bi-bookshelf"></i>

    </div>


@if ($books->isEmpty())

    <div class="books-empty">

        @if (collect($filters)->filter()->isNotEmpty())

            <div class="empty-icon">
                <i class="bi bi-search"></i>
            </div>

            <h2>No encontramos resultados</h2>

            <p>
                No hay libros que coincidan con los filtros
                seleccionados. Probá con otra búsqueda.
            </p>

            <a href="{{ route('books.index') }}"
               class="btn-secondary">

                <i class="bi bi-arrow-counterclockwise"></i>
                Limpiar filtros

            </a>

            @else

                <div class="empty-icon">
                    <i class="bi bi-book"></i>
                </div>

                <h2>Tu biblioteca está vacía</h2>

                <p>
                    Agregá tu primer libro y comenzá a organizar
                    tus lecturas.
                </p>

                <a href="{{ route('books.create') }}"
                class="btn-add-book">

                    <i class="bi bi-plus-lg"></i>
                    Agregar mi primer libro

                </a>

            @endif

        </div>

    @else

        <div class="table-responsive">

            <table class="books-table">

                <thead>
                    <tr>
                        <th>Libro</th>
                        <th>Género</th>
                        <th>Año</th>
                        <th>Estado</th>
                        <th>Puntuación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($books as $book)

                        <tr>

                            <td>
                                <div class="book-cell">

                                    <div class="book-icon">
                                        <i class="bi bi-book"></i>
                                    </div>

                                    <div class="book-info">
                                        <strong>{{ $book->title }}</strong>
                                        <span>{{ $book->author }}</span>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $book->genre->name }}</td>

                            <td>{{ $book->publication_year ?? '—' }}</td>

                            <td>
                                <x-book-status :status="$book->status" />
                            </td>

                            <td>
                                @if ($book->rating !== null)

                                    <span class="book-rating">
                                        <i class="bi bi-star-fill"></i>
                                        {{ $book->rating }}/5
                                    </span>

                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>

                            <td>
                                <div class="book-actions">

                                    <a href="{{ route('books.show', $book) }}"
                                       class="action-btn action-view"
                                       title="Ver libro"
                                       aria-label="Ver libro">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <a href="{{ route('books.edit', $book) }}"
                                       class="action-btn action-edit"
                                       title="Editar libro"
                                       aria-label="Editar libro">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <form
                                        action="{{ route('books.destroy', $book) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Seguro que querés eliminar este libro?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn action-delete"
                                            title="Eliminar libro"
                                            aria-label="Eliminar libro"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="books-pagination">

            <span>
                Mostrando {{ $books->firstItem() }}
                a {{ $books->lastItem() }}
                de {{ $books->total() }} libros
            </span>

            <div class="pagination-buttons">

                @if ($books->onFirstPage())
                    <span class="pagination-disabled">
                        Anterior
                    </span>
                @else
                    <a href="{{ $books->previousPageUrl() }}">
                        Anterior
                    </a>
                @endif

                <span class="pagination-current">
                    {{ $books->currentPage() }}
                    de {{ $books->lastPage() }}
                </span>

                @if ($books->hasMorePages())
                    <a href="{{ $books->nextPageUrl() }}">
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