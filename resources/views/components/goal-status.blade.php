@props(['status'])

@php
    $labels = [
        'active' => 'Activo',
        'completed' => 'Cumplido',
        'expired' => 'Vencido',
        'scheduled' => 'Programado',
    ];
@endphp

<span class="goal-status goal-status-{{ $status }}">
    {{ $labels[$status] ?? 'Desconocido' }}
</span>