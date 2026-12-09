<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class BookExportService
{
    public function export(User $user): array
    {
        $disk = Storage::disk('local');

        $directory = 'exports/' . $user->id;

        if (!$disk->makeDirectory($directory)) {
            throw new RuntimeException(
                'No se pudo crear el directorio de exportación.'
            );
        }

        $filename = 'biblioteca-' .
            now()->format('Ymd-His') .
            '-' . Str::random(8) . '.csv';

        $path = $directory . '/' . $filename;

        $file = fopen($disk->path($path), 'wb');

        if ($file === false) {
            throw new RuntimeException(
                'No se pudo generar el archivo CSV.'
            );
        }

        $count = 0;

        try {

            // BOM UTF-8 para compatibilidad con Excel.

            if (fwrite($file, "\xEF\xBB\xBF") === false) {
                throw new RuntimeException(
                    'No se pudo escribir el archivo.'
                );
            }

            $this->writeRow($file, [
                'Título',
                'Autor',
                'Género',
                'Año de publicación',
                'Editorial',
                'Estado',
                'Puntuación',
                'Reseña',
                'Fecha de incorporación',
                'Fecha de lectura',
            ]);

            $books = $user->books()
                ->with('genre')
                ->lazyById(200);

            foreach ($books as $book) {

                $this->writeRow($file, [
                    $book->title,
                    $book->author,
                    $book->genre->name,
                    $book->publication_year,
                    $book->publisher,
                    $this->translateStatus($book->status),
                    $book->rating,
                    $book->review,
                    $book->created_at
                        ->format('d/m/Y'),
                    $book->read_at?->format('d/m/Y'),
                ]);

                $count++;
            }

        } catch (Throwable $exception) {

            fclose($file);

            $disk->delete($path);

            throw $exception;

        }

        fclose($file);

        return [
            'path' => $path,
            'filename' => $filename,
            'count' => $count,
        ];
    }

    private function writeRow($file, array $row): void
    {
        $row = array_map(
            fn ($value) => $this->sanitizeCell($value),
            $row
        );

        if (fputcsv($file, $row, ';', '"', '') === false) {

            throw new RuntimeException(
                'No se pudo escribir una fila del CSV.'
            );

        }
    }

    private function sanitizeCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        if (preg_match(
            '/^[\s\x00-\x1F]*[=+\-@]|^[\t\r\n]/u',
            $value
        )) {
            return "'" . $value;
        }

        return $value;
    }

    private function translateStatus(string $status): string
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