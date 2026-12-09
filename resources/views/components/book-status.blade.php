@props(['status'])

@php
    $labels = [
        'pending' => 'Pendiente',
        'reading' => 'Leyendo',
        'read' => 'Leído',
        'abandoned' => 'Abandonado',
    ];
@endphp

<span class="book-status status-{{ $status }}">
    {{ $labels[$status] ?? 'Desconocido' }}
</span>
