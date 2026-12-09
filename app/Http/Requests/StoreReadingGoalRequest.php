<?php

namespace App\Http\Requests;

use App\Models\ReadingGoal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReadingGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can(
            'create',
            ReadingGoal::class
        );
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'target_books' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],

            'type' => [
                'required',
                Rule::in([
                    ReadingGoal::TYPE_MONTHLY,
                    ReadingGoal::TYPE_YEARLY,
                ]),
            ],

            'start_date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del objetivo es obligatorio.',
            'name.max' => 'El nombre no puede superar los 150 caracteres.',

            'target_books.required' => 'Ingresá la cantidad de libros que querés leer.',
            'target_books.integer' => 'La cantidad debe ser un número entero.',
            'target_books.min' => 'El objetivo debe ser de al menos un libro.',
            'target_books.max' => 'El objetivo no puede superar los 1000 libros.',

            'type.required' => 'Seleccioná el tipo de objetivo.',
            'type.in' => 'El tipo de objetivo no es válido.',

            'start_date.required' => 'La fecha de inicio es obligatoria.',
            'start_date.date_format' => 'La fecha de inicio no es válida.',

            'end_date.required' => 'La fecha de finalización es obligatoria.',
            'end_date.date_format' => 'La fecha de finalización no es válida.',
            'end_date.after_or_equal' => 'La fecha de finalización no puede ser anterior a la fecha de inicio.',
        ];
    }
}