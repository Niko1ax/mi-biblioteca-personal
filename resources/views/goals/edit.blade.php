@extends('layouts.dashboard')

@section('title', 'Editar objetivo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/goals.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>

        <span class="eyebrow">MIS DESAFÍOS PERSONALES</span>

        <h1>Editar objetivo</h1>

        <p>Actualizá los datos de {{ $goal->name }}.</p>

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

        <p>Modificá tu meta o el período de lectura.</p>

    </div>

    <form action="{{ route('reading-goals.update', $goal) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('goals.form', [
            'submitLabel' => 'Guardar cambios'
        ])

    </form>

</section>

@endsection