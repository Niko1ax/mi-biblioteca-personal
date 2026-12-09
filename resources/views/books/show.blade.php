@extends('layouts.dashboard')

@section('title', 'Detalle del libro')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>
        <span class="eyebrow">MI BIBLIOTECA</span>
        <h1>Detalle del libro</h1>
        <p>Consultá toda la información de tu lectura.</p>
    </div>

    <a href="{{ route('books.index') }}" class="btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Volver
    </a>

</section>

<section class="book-detail-card">

    <div class="book-detail-header">

        <div class="book-cover-placeholder">
            <i class="bi bi-book-half"></i>
        </div>

        <div class="book-detail-title">

            <x-book-status :status="$book->status" />

            <h2>{{ $book->title }}</h2>

            <p>{{ $book->author }}</p>

            <div class="detail-rating">

                @for ($i = 1; $i <= 5; $i++)

                    <i class="bi {{ $i <= ($book->rating ?? 0)
                        ? 'bi-star-fill'
                        : 'bi-star' }}"></i>

                @endfor

                <span>
                    {{ $book->rating !== null
                        ? $book->rating . '/5'
                        : 'Sin puntuación' }}
                </span>

            </div>

        </div>

    </div>

    <div class="book-detail-grid">

        <div class="detail-item">
            <span>Género literario</span>
            <strong>{{ $book->genre->name }}</strong>
        </div>

        <div class="detail-item">
            <span>Año de publicación</span>
            <strong>{{ $book->publication_year ?? 'Sin especificar' }}</strong>
        </div>

        <div class="detail-item">
            <span>Editorial</span>
            <strong>{{ $book->publisher ?? 'Sin especificar' }}</strong>
        </div>

        <div class="detail-item">
            <span>Fecha de incorporación</span>
            <strong>{{ $book->created_at->format('d/m/Y') }}</strong>
        </div>

        <div class="detail-item">
            <span>Fecha de lectura</span>
            <strong>
                {{ $book->read_at?->format('d/m/Y') ?? 'Sin finalizar' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Última modificación</span>
            <strong>{{ $book->updated_at->format('d/m/Y') }}</strong>
        </div>

    </div>

    <div class="book-review">

        <h3>Mi reseña</h3>

        @if ($book->review)
            <p>{{ $book->review }}</p>
        @else
            <p class="muted">
                Todavía no escribiste una reseña para este libro.
            </p>
        @endif

    </div>

    <div class="form-actions">

        <form
            action="{{ route('books.destroy', $book) }}"
            method="POST"
            onsubmit="return confirm('¿Seguro que querés eliminar este libro?')"
        >

            @csrf
            @method('DELETE')

            <button type="submit" class="btn-danger">
                <i class="bi bi-trash"></i>
                Eliminar libro
            </button>

        </form>

        <a href="{{ route('books.edit', $book) }}" class="btn-add-book">
            <i class="bi bi-pencil"></i>
            Editar libro
        </a>

    </div>

</section>

@endsection