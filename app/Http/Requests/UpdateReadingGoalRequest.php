<?php

namespace App\Http\Requests;

class UpdateReadingGoalRequest extends StoreReadingGoalRequest
{
    public function authorize(): bool
    {
        return $this->user()->can(
            'update',
            $this->route('reading_goal')
        );
    }
}