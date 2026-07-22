<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $project = $this->route('project');
        return $this->user()->can('create', [\App\Models\Task::class, $project]);
    }

    public function rules(): array
    {
        return [
            'phase_id' => 'nullable|exists:phases,id',
            'description' => 'required|string',
            'status' => 'required|in:todo,in_progress,review,complete',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'item_no' => 'nullable|string|max:50',
            'qty' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'amount' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $project = $this->route('project');
                    if ($project) {
                        $currentTotalAmount = $project->tasks()->sum('amount');
                        if ($currentTotalAmount + $value > $project->budget) {
                            $fail('The activity amount (' . number_format($value, 2) . ') plus existing activities exceeds the project total budget.');
                        }
                    }
                },
            ],
            'weight' => 'nullable|numeric|min:0|max:100',
            'assigned_date' => 'nullable|date',
            'progress' => 'nullable|integer|min:0|max:100',
            'dependencies' => 'nullable|array',
            'dependencies.*' => 'exists:tasks,id',
            'is_spl' => 'nullable|boolean',
        ];
    }
}
