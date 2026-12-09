@extends('layouts.dashboard')

@section('title', 'Detalle del objetivo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/goals.css') }}">
@endpush

@section('content')

<section class="page-heading">

    <div>

        <span class="eyebrow">MIS DESAFÍOS PERSONALES</span>

        <h1>Detalle del objetivo</h1>

        <p>Consultá el progreso de tu meta de lectura.</p>

    </div>

    <a href="{{ route('reading-goals.index') }}"
       class="btn-secondary">

        <i class="bi bi-arrow-left"></i>
        Volver

    </a>

</section>

<section class="goal-detail">

    @include('goals.card', [
        'goal' => $goal,
        'progress' => $progress,
        'showActions' => false
    ])

    <div class="goal-form-hint">

        <i class="bi bi-info-circle"></i>

        <p>
            Este objetivo se actualiza automáticamente
            cuando modificás el estado de tus libros.
            Solo se contabilizan las lecturas finalizadas
            dentro del período establecido.
        </p>

    </div>

    <div class="form-actions">

        <form
            action="{{ route('reading-goals.destroy', $goal) }}"
            method="POST"
            onsubmit="return confirm('¿Seguro que querés eliminar este objetivo?')"
        >

            @csrf
            @method('DELETE')

            <button type="submit" class="btn-danger">

                <i class="bi bi-trash"></i>
                Eliminar objetivo

            </button>

        </form>

        <a href="{{ route('reading-goals.edit', $goal) }}"
           class="btn-add-book">

            <i class="bi bi-pencil"></i>
            Editar objetivo

        </a>

    </div>

</section>

@endsection