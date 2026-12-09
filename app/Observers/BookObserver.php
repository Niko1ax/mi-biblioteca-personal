<?php

namespace App\Observers;

use App\Models\Book;
use App\Models\ActivityLog;

class BookObserver
{
    public function created(Book $book): void
    {
        $this->registerActivity(
            $book,
            'book_created',
            "Agregaste el libro «{$book->title}» a tu biblioteca."
        );
    }

    public function updated(Book $book): void
    {
        if ($book->wasChanged([
            'title',
            'author',
            'genre_id',
            'publication_year',
            'publisher',
            'review'
        ])) {
            $this->registerActivity(
                $book,
                'book_updated',
                "Modificaste la información del libro «{$book->title}»."
            );
        }

        if ($book->wasChanged('status')) {

            $previousStatus = $this->translateStatus(
                $book->getOriginal('status')
            );

            $currentStatus = $this->translateStatus(
                $book->status
            );

            $this->registerActivity(
                $book,
                'status_changed',
                "Cambiaste el estado de «{$book->title}» de "
                . "{$previousStatus} a {$currentStatus}."
            );
        }

        if ($book->wasChanged('rating')) {

            $previousRating = $book->getOriginal('rating');
            $currentRating = $book->rating;

            $previousLabel = $previousRating !== null
                ? $previousRating . '/5'
                : 'Sin puntuación';

            $currentLabel = $currentRating !== null
                ? $currentRating . '/5'
                : 'Sin puntuación';

            $this->registerActivity(
                $book,
                'rating_changed',
                "Cambiaste la puntuación de «{$book->title}» de "
                . "{$previousLabel} a {$currentLabel}."
            );
        }
    }

    public function deleted(Book $book): void
    {
        $this->registerActivity(
            $book,
            'book_deleted',
            "Eliminaste el libro «{$book->title}» de tu biblioteca.",
            false
        );
    }

    private function registerActivity(
        Book $book,
        string $action,
        string $description,
        bool $keepBookReference = true
    ): void {

        $activity = new ActivityLog([
            'book_id' => $keepBookReference ? $book->id : null,
            'action' => $action,
            'description' => $description,
        ]);

        $activity->user_id = $book->user_id;

        $activity->save();
    }

    private function translateStatus(?string $status): string
    {
        return match ($status) {
            Book::STATUS_PENDING => 'Pendiente',
            Book::STATUS_READING => 'Leyendo',
            Book::STATUS_READ => 'Leído',
            Book::STATUS_ABANDONED => 'Abandonado',
            default => 'Desconocido',
        };
    }
}