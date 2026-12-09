<div class="book-form-grid">

    <div class="form-group full-width">

        <label for="name">Nombre del objetivo *</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $goal->name ?? '') }}"
            placeholder="Ej. Mi desafío de lectura"
            maxlength="150"
            required
        >

        <x-input-error field="name" />

    </div>

    <div class="form-group">

        <label for="target_books">Cantidad de libros *</label>

        <input
            type="number"
            id="target_books"
            name="target_books"
            value="{{ old('target_books', $goal->target_books ?? '') }}"
            min="1"
            max="1000"
            placeholder="Ej. 10"
            required
        >

        <x-input-error field="target_books" />

    </div>

    <div class="form-group">

        <label for="type">Tipo de objetivo *</label>

        <select id="type" name="type" required>

            <option value="monthly"
                @selected(old('type', $goal->type ?? 'monthly') === 'monthly')>
                Mensual
            </option>

            <option value="yearly"
                @selected(old('type', $goal->type ?? 'monthly') === 'yearly')>
                Anual
            </option>

        </select>

        <x-input-error field="type" />

    </div>

    <div class="form-group">

        <label for="start_date">Fecha de inicio *</label>

        <input
            type="date"
            id="start_date"
            name="start_date"
            value="{{ old('start_date', isset($goal) ? $goal->start_date->format('Y-m-d') : '') }}"
            required
        >

        <x-input-error field="start_date" />

    </div>

    <div class="form-group">

        <label for="end_date">Fecha de finalización *</label>

        <input
            type="date"
            id="end_date"
            name="end_date"
            value="{{ old('end_date', isset($goal) ? $goal->end_date->format('Y-m-d') : '') }}"
            required
        >

        <x-input-error field="end_date" />

    </div>

</div>

<div class="goal-form-hint">

    <i class="bi bi-info-circle"></i>

    <p>
        El progreso se calculará automáticamente a partir
        de los libros que marques como leídos durante
        el período seleccionado.
    </p>

</div>

<div class="form-actions">

    <a href="{{ route('reading-goals.index') }}"
       class="btn-secondary">
        Cancelar
    </a>

    <button type="submit" class="btn-add-book">

        <i class="bi bi-check-lg"></i>

        {{ $submitLabel }}

    </button>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const type = document.getElementById('type');
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');

        function formatDate(date) {

            const year = date.getFullYear();

            const month = String(date.getMonth() + 1)
                .padStart(2, '0');

            const day = String(date.getDate())
                .padStart(2, '0');

            return `${year}-${month}-${day}`;
        }

        function updateDates() {

            const today = new Date();

            let start;
            let end;

            if (type.value === 'monthly') {

                start = new Date(
                    today.getFullYear(),
                    today.getMonth(),
                    1
                );

                end = new Date(
                    today.getFullYear(),
                    today.getMonth() + 1,
                    0
                );

            } else {

                start = new Date(today.getFullYear(), 0, 1);
                end = new Date(today.getFullYear(), 11, 31);

            }

            startDate.value = formatDate(start);
            endDate.value = formatDate(end);

            endDate.min = startDate.value;
        }

        type.addEventListener('change', updateDates);

        startDate.addEventListener('change', function () {

            endDate.min = startDate.value;

            if (endDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }

        });

        if (!startDate.value && !endDate.value) {

            updateDates();

        } else {

            endDate.min = startDate.value;

        }

    });
</script>
@endpush