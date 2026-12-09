<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\BookExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BookExportController extends Controller
{
    public function download(
        Request $request,
        BookExportService $exportService
    ) {
        $user = $request->user();

        $export = null;

        try {

            $export = $exportService->export($user);

            // Preparar la respuesta de descarga.

            $response = Storage::disk('local')->download(
                $export['path'],
                $export['filename'],
                [
                    'Content-Type' => 'text/csv; charset=UTF-8',
                    'Cache-Control' => 'private, no-store',
                ]
            );

            // Registrar la actividad del usuario.

            $activity = new ActivityLog([
                'book_id' => null,
                'action' => 'library_exported',
                'description' =>
                    'Exportaste tu biblioteca personal con '
                    . $export['count'] . ' libros.',
            ]);

            $activity->user_id = $user->id;

            $activity->save();

            // Registrar el evento técnico.

            Log::info('Biblioteca exportada correctamente.', [
                'user_id' => $user->id,
                'book_count' => $export['count'],
                'filename' => $export['filename'],
            ]);

            return $response;

        } catch (Throwable $exception) {

            if ($export !== null) {
                Storage::disk('local')->delete(
                    $export['path']
                );
            }

            Log::error('Error al exportar la biblioteca.', [
                'user_id' => $user->id,
                'exception_type' => get_class($exception),
            ]);

            return redirect()
                ->route('books.index')
                ->with(
                    'error',
                    'No se pudo exportar la biblioteca. '
                    . 'Intentá nuevamente.'
                );

        }
    }
}