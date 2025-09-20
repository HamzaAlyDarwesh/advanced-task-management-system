<?php

namespace App\Domains\TaskManagement\Requests;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'min:5', 'max:255'],
            'description' => ['sometimes', 'string', 'max:1000'],
            'status' => ['sometimes', 'string', Rule::enum(TaskStatus::class)],
            'priority' => ['sometimes', 'string', Rule::enum(TaskPriority::class)],
            'due_date' => ['sometimes', 'nullable', 'date', 'after_or_equal:today'],
            'assigned_to' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
            'version' => ['sometimes', 'integer', 'min:1'],
            'metadata' => ['sometimes', 'nullable', 'array'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'The title must be at least 5 characters.',
            'title.max' => 'The title may not be greater than 255 characters.',
            'description.max' => 'The description may not be greater than 1000 characters.',
            'status.enum' => 'The status must be one of: pending, in_progress, completed.',
            'priority.enum' => 'The priority must be one of: low, medium, high.',
            'due_date.after_or_equal' => 'The due date cannot be in the past.',
            'assigned_to.exists' => 'The selected user does not exist.',
            'metadata.array' => 'The metadata must be an array.',
            'tag_ids.array' => 'The tag IDs must be an array.',
            'tag_ids.*.integer' => 'Each tag ID must be an integer.',
            'tag_ids.*.exists' => 'One or more selected tags do not exist.',
        ];
    }

    public function getValidatedData(): array
    {
        return $this->validated();
    }

    public function getTagIds(): array
    {
        return $this->input('tag_ids', []);
    }
}
