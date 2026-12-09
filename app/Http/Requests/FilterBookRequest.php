<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Book::class);
    }

    public function rules(): array
    {
        return [
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'genre_id' => [
                'nullable',
                'integer',
                'exists:genres,id',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    Book::STATUS_PENDING,
                    Book::STATUS_READING,
                    Book::STATUS_READ,
                    Book::STATUS_ABANDONED,
                ]),
            ],

            'rating' => [
                'nullable',
                'integer',
                'between:1,5',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'search.max' => 'La búsqueda no puede superar los 255 caracteres.',
            'genre_id.exists' => 'El género seleccionado no es válido.',
            'status.in' => 'El estado seleccionado no es válido.',
            'rating.integer' => 'La puntuación debe ser un número entero.',
            'rating.between' => 'La puntuación debe estar entre 1 y 5.',
        ];
    }
}
