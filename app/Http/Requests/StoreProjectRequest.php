<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Any authenticated user can create a project
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,on_hold,archived',
            'progress' => 'integer|min:0|max:100',
            'update_frequency' => 'required|in:daily,weekly,biweekly,monthly',
            'number_of_phases' => 'required|integer|min:1',
            'is_historical' => 'boolean',
        ];
    }
}
