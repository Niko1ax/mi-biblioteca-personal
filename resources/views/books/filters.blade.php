<section class="filters-card">

    <div class="filters-heading">

        <i class="bi bi-sliders"></i>

        <div>
            <h2>Búsqueda y filtros</h2>
            <p>Encontrá fácilmente tus próximas lecturas.</p>
        </div>

    </div>

    <form action="{{ route('books.index') }}" method="GET">

        <div class="filter-grid">

            <div class="form-group filter-search">

                <label for="search">Buscar libro</label>

                <div class="search-input">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        maxlength="255"
                        placeholder="Buscar por título o autor..."
                    >

                </div>

                <x-input-error field="search" />

            </div>

            <div class="form-group">

                <label for="genre_id">Género literario</label>

                <select id="genre_id" name="genre_id">

                    <option value="">Todos los géneros</option>

                    @foreach ($genres as $genre)

                        <option
                            value="{{ $genre->id }}"
                            @selected(($filters['genre_id'] ?? '') == $genre->id)
                        >
                            {{ $genre->name }}
                        </option>

                    @endforeach

                </select>

                <x-input-error field="genre_id" />

            </div>

            <div class="form-group">

                <label for="status">Estado de lectura</label>

                <select id="status" name="status">

                    <option value="">Todos los estados</option>

                    @foreach ([
                        'pending' => 'Pendiente',
                        'reading' => 'Leyendo',
                        'read' => 'Leído',
                        'abandoned' => 'Abandonado'
                    ] as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['status'] ?? '') === $value)
                        >
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

                <x-input-error field="status" />

            </div>

            <div class="form-group">

                <label for="rating">Puntuación</label>

                <select id="rating" name="rating">

                    <option value="">Todas las puntuaciones</option>

                    @for ($i = 5; $i >= 1; $i--)

                        <option
                            value="{{ $i }}"
                            @selected(($filters['rating'] ?? '') == $i)
                        >
                            {{ $i }} / 5
                        </option>

                    @endfor

                </select>

                <x-input-error field="rating" />

            </div>

        </div>

        <div class="filter-actions">

            <a href="{{ route('books.index') }}"
               class="btn-secondary">

                <i class="bi bi-arrow-counterclockwise"></i>
                Limpiar filtros

            </a>

            <button type="submit" class="btn-add-book">

                <i class="bi bi-search"></i>
                Buscar

            </button>

        </div>

    </form>

</section>