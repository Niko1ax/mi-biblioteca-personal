@extends('layouts.dashboard')

@section('title', 'Editar libro')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>
        <span class="eyebrow">MI BIBLIOTECA</span>

        <h1>Editar libro</h1>

        <p>Actualizá la información de {{ $book->title }}.</p>
    </div>

    <a href="{{ route('books.index') }}" class="btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Volver
    </a>

</section>

<section class="book-form-card">

    <div class="book-form-heading">
        <h2>Información del libro</h2>
        <p>Modificá los datos que necesites actualizar.</p>
    </div>

    <form action="{{ route('books.update', $book) }}" method="POST">

        @csrf
        @method('PUT')

        @include('books.form', [
            'submitLabel' => 'Guardar cambios'
        ])

    </form>

</section>

@endsection