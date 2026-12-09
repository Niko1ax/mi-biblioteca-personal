<div class="book-form-grid">

    <div class="form-group">
        <label for="title">Título *</label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $book->title ?? '') }}"
            placeholder="Ej. El Principito"
            maxlength="255"
            required
        >

        <x-input-error field="title" />
    </div>

    <div class="form-group">
        <label for="author">Autor *</label>

        <input
            type="text"
            id="author"
            name="author"
            value="{{ old('author', $book->author ?? '') }}"
            placeholder="Nombre del autor"
            maxlength="150"
            required
        >

        <x-input-error field="author" />
    </div>

    <div class="form-group">
        <label for="genre_id">Género literario *</label>

        <select id="genre_id" name="genre_id" required>

            <option value="">Seleccionar género</option>

            @foreach ($genres as $genre)
                <option
                    value="{{ $genre->id }}"
                    @selected(old('genre_id', $book->genre_id ?? '') == $genre->id)
                >
                    {{ $genre->name }}
                </option>
            @endforeach

        </select>

        <x-input-error field="genre_id" />
    </div>

    <div class="form-group">
        <label for="publication_year">Año de publicación</label>

        <input
            type="number"
            id="publication_year"
            name="publication_year"
            value="{{ old('publication_year', $book->publication_year ?? '') }}"
            min="1"
            max="{{ date('Y') }}"
            placeholder="Ej. 1943"
        >

        <x-input-error field="publication_year" />
    </div>

    <div class="form-group">
        <label for="publisher">Editorial</label>

        <input
            type="text"
            id="publisher"
            name="publisher"
            value="{{ old('publisher', $book->publisher ?? '') }}"
            maxlength="150"
            placeholder="Nombre de la editorial"
        >

        <x-input-error field="publisher" />
    </div>

    <div class="form-group">
        <label for="status">Estado de lectura *</label>

        <select id="status" name="status" required>

            @foreach ([
                'pending' => 'Pendiente',
                'reading' => 'Leyendo',
                'read' => 'Leído',
                'abandoned' => 'Abandonado'
            ] as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(old('status', $book->status ?? 'pending') === $value)
                >
                    {{ $label }}
                </option>

            @endforeach

        </select>

        <x-input-error field="status" />
    </div>

    <div class="form-group full-width" id="rating-group">

        <label for="rating">Puntuación</label>

        <select id="rating" name="rating">

            <option value="">Sin puntuación</option>

            @for ($i = 1; $i <= 5; $i++)
                <option
                    value="{{ $i }}"
                    @selected(old('rating', $book->rating ?? '') == $i)
                >
                    {{ $i }} / 5
                </option>
            @endfor

        </select>

        <small class="field-hint">
            Solo disponible para libros marcados como leídos.
        </small>

        <x-input-error field="rating" />

    </div>

    <div class="form-group full-width">

        <label for="review">Reseña personal</label>

        <textarea
            id="review"
            name="review"
            rows="6"
            maxlength="5000"
            placeholder="Escribí tu opinión sobre el libro..."
        >{{ old('review', $book->review ?? '') }}</textarea>

        <x-input-error field="review" />

    </div>

</div>

<div class="form-actions">

    <a href="{{ route('books.index') }}" class="btn-secondary">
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

        const status = document.getElementById('status');
        const rating = document.getElementById('rating');

        function updateRating() {

            const isRead = status.value === 'read';

            rating.disabled = !isRead;

            if (!isRead) {
                rating.value = '';
            }
        }

        status.addEventListener('change', updateRating);

        updateRating();

    });
</script>
@endpush