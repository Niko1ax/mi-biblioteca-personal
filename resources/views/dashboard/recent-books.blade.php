<div class="recent-books">

    @forelse ($books as $book)

        <a href="{{ route('books.show', $book) }}"
           class="recent-book">

            <div class="recent-book-icon">
                <i class="bi bi-book"></i>
            </div>

            <div class="recent-book-info">

                <strong>{{ $book->title }}</strong>

                <span>{{ $book->author }}</span>

                <small>{{ $book->genre->name }}</small>

            </div>

            <div class="recent-book-meta">

                <x-book-status :status="$book->status" />

                <small>
                    {{ $showReadDate
                        ? $book->read_at?->format('d/m/Y')
                        : $book->created_at->format('d/m/Y') }}
                </small>

            </div>

            <i class="bi bi-chevron-right recent-arrow"></i>

        </a>

    @empty

        <div class="panel-empty">

            <div class="empty-icon">
                <i class="bi bi-book"></i>
            </div>

            <h3>{{ $emptyTitle }}</h3>

            <p>{{ $emptyMessage }}</p>

        </div>

    @endforelse

</div>