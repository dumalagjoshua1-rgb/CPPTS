<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');
        return $this->user()->can('update', $task);
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status' => 'sometimes|required|in:todo,in_progress,review,complete',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'order' => 'integer',
            'item_no' => 'nullable|string|max:50',
            'qty' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'amount' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0|max:100',
            'assigned_date' => 'nullable|date',
            'is_sticky_critical' => 'sometimes|boolean',
            'dependencies' => 'nullable|array',
            'dependencies.*' => 'exists:tasks,id',
        ];
    }
}
