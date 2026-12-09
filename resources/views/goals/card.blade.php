<article class="goal-card">

    <div class="goal-card-header">

        <div class="goal-icon">
            <i class="bi bi-bullseye"></i>
        </div>

        <div class="goal-heading">

            <h2>{{ $goal->name }}</h2>

            <span>
                {{ $goal->type === 'monthly'
                    ? 'Objetivo mensual'
                    : 'Objetivo anual' }}
            </span>

        </div>

        <x-goal-status :status="$progress['status']" />

    </div>

    <div class="goal-period">

        <i class="bi bi-calendar3"></i>

        {{ $goal->start_date->format('d/m/Y') }}
        -
        {{ $goal->end_date->format('d/m/Y') }}

    </div>

    <div class="goal-progress">

        <div class="goal-progress-heading">

            <strong>
                {{ $progress['percentage'] }}%
            </strong>

            <span>
                {{ $progress['readBooks'] }}
                de
                {{ $progress['targetBooks'] }} libros
            </span>

        </div>

        <div class="goal-progress-track"
             role="progressbar"
             aria-label="Progreso del objetivo"
             aria-valuemin="0"
             aria-valuemax="100"
             aria-valuenow="{{ $progress['percentage'] }}">

            <div
                class="goal-progress-fill progress-{{ $progress['status'] }}"
                style="width: {{ $progress['percentage'] }}%"
            ></div>

        </div>

    </div>

    <div class="goal-numbers">

        <div class="goal-number">
            <span>Objetivo</span>
            <strong>{{ $progress['targetBooks'] }}</strong>
        </div>

        <div class="goal-number">
            <span>Leídos</span>
            <strong>{{ $progress['readBooks'] }}</strong>
        </div>

        <div class="goal-number">
            <span>Restantes</span>
            <strong>{{ $progress['remainingBooks'] }}</strong>
        </div>

    </div>

    @if ($progress['status'] === 'completed')

        <div class="goal-completed-message">
            <i class="bi bi-trophy"></i>
            ¡Felicitaciones! Alcanzaste tu objetivo.
        </div>

    @endif

    @if ($showActions ?? true)

        <div class="goal-actions">

            <a href="{{ route('reading-goals.show', $goal) }}"
               class="action-btn action-view"
               title="Ver objetivo"
               aria-label="Ver objetivo">

                <i class="bi bi-eye"></i>

            </a>

            <a href="{{ route('reading-goals.edit', $goal) }}"
               class="action-btn action-edit"
               title="Editar objetivo"
               aria-label="Editar objetivo">

                <i class="bi bi-pencil"></i>

            </a>

            <form
                action="{{ route('reading-goals.destroy', $goal) }}"
                method="POST"
                onsubmit="return confirm('¿Seguro que querés eliminar este objetivo?')"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="action-btn action-delete"
                    title="Eliminar objetivo"
                    aria-label="Eliminar objetivo"
                >
                    <i class="bi bi-trash"></i>
                </button>

            </form>

        </div>

    @endif

</article>