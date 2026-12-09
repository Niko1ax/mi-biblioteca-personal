<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Book::class);
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'author' => [
                'required',
                'string',
                'max:150'
            ],

            'genre_id' => [
                'required',
                'integer',
                'exists:genres,id'
            ],

            'publication_year' => [
                'nullable',
                'integer',
                'min:1',
                'max:' . date('Y')
            ],

            'publisher' => [
                'nullable',
                'string',
                'max:150'
            ],

            'status' => [
                'required',
                Rule::in([
                    Book::STATUS_PENDING,
                    Book::STATUS_READING,
                    Book::STATUS_READ,
                    Book::STATUS_ABANDONED
                ])
            ],

            'rating' => [
                'nullable',
                'prohibited_unless:status,read',
                'integer',
                'between:1,5'
            ],

            'review' => [
                'nullable',
                'string',
                'max:5000'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede superar los 255 caracteres.',

            'author.required' => 'El autor es obligatorio.',
            'author.max' => 'El autor no puede superar los 150 caracteres.',

            'genre_id.required' => 'Seleccioná un género literario.',
            'genre_id.exists' => 'El género seleccionado no es válido.',

            'publication_year.integer' => 'El año debe ser un número entero.',
            'publication_year.min' => 'Ingresá un año de publicación válido.',
            'publication_year.max' => 'El año no puede ser posterior al actual.',

            'publisher.max' => 'La editorial no puede superar los 150 caracteres.',

            'status.required' => 'Seleccioná un estado de lectura.',
            'status.in' => 'El estado seleccionado no es válido.',

            'rating.integer' => 'La puntuación debe ser un número entero.',
            'rating.between' => 'La puntuación debe estar entre 1 y 5.',
            'rating.prohibited_unless' => 'Solo podés puntuar libros leídos.',

            'review.max' => 'La reseña no puede superar los 5000 caracteres.',
        ];
    }
}