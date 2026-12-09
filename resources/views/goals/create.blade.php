@extends('layouts.dashboard')

@section('title', 'Nuevo objetivo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/goals.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>

        <span class="eyebrow">MIS DESAFÍOS PERSONALES</span>

        <h1>Nuevo objetivo</h1>

        <p>Establecé una nueva meta para tus lecturas.</p>

    </div>

    <a href="{{ route('reading-goals.index') }}"
       class="btn-secondary">

        <i class="bi bi-arrow-left"></i>
        Volver

    </a>

</section>

<section class="book-form-card">

    <div class="book-form-heading">

        <h2>Información del objetivo</h2>

        <p>Definí cuántos libros querés leer y en qué período.</p>

    </div>

    <form action="{{ route('reading-goals.store') }}"
          method="POST">

        @csrf

        @include('goals.form', [
            'goal' => null,
            'submitLabel' => 'Crear objetivo'
        ])

    </form>

</section>

@endsection