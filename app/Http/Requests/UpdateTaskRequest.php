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
            'phase_id' => 'nullable|exists:phases,id',
            'due_date' => 'nullable|date',
            'order' => 'integer',
            'item_no' => 'nullable|string|max:50',
            'qty' => 'nullable|numeric|min:0',
            'cumulative_accomplished_qty' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'amount' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $task = $this->route('task');
                    if ($task) {
                        $project = $task->project;
                        $currentTotalAmount = $project->tasks()->where('id', '!=', $task->id)->sum('amount');
                        if ($currentTotalAmount + $value > $project->budget) {
                            $fail('The activity amount (' . number_format($value, 2) . ') plus existing activities exceeds the project total budget.');
                        }
                    }
                },
            ],
            'weight' => 'nullable|numeric|min:0|max:100',
            'assigned_date' => 'nullable|date',
            'is_sticky_critical' => 'sometimes|boolean',
            'dependencies' => 'nullable|array',
            'dependencies.*' => 'exists:tasks,id',
            'is_spl' => 'nullable|boolean',
        ];
    }
}
