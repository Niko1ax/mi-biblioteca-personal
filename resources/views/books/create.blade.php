@extends('layouts.dashboard')

@section('title', 'Agregar libro')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>
        <span class="eyebrow">MI BIBLIOTECA</span>

        <h1>Agregar libro</h1>

        <p>Incorporá una nueva lectura a tu colección personal.</p>
    </div>

    <a href="{{ route('books.index') }}" class="btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Volver
    </a>

</section>

<section class="book-form-card">

    <div class="book-form-heading">
        <h2>Información del libro</h2>
        <p>Completá los datos de tu nueva lectura.</p>
    </div>

    <form action="{{ route('books.store') }}" method="POST">

        @csrf

        @include('books.form', [
            'book' => null,
            'submitLabel' => 'Guardar libro'
        ])

    </form>

</section>

@endsection