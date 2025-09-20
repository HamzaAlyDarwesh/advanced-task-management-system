<?php

namespace App\Domains\TaskManagement\Requests;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Filtering parameters
            'status' => ['sometimes', 'string', Rule::enum(TaskStatus::class)],
            'priority' => ['sometimes', 'string', Rule::enum(TaskPriority::class)],
            'assigned_to' => ['sometimes', 'integer', 'exists:users,id'],
            'tags' => ['sometimes', 'string', 'regex:/^\d+(,\d+)*$/'], // Comma-separated tag IDs
            'due_date_range' => ['sometimes', 'string', 'regex:/^\d{4}-\d{2}-\d{2},\d{4}-\d{2}-\d{2}$/'],

            // Search parameter
            'keyword' => ['sometimes', 'string', 'max:255'],

            // Pagination parameters
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'offset' => ['sometimes', 'integer', 'min:0'],

            // Sorting parameters
            'sort' => ['sometimes', 'string', 'regex:/^[a-zA-Z_]+(,-?[a-zA-Z_]+)*$/'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'status.enum' => 'The status must be one of: pending, in_progress, completed.',
            'priority.enum' => 'The priority must be one of: low, medium, high.',
            'assigned_to.exists' => 'The selected user does not exist.',
            'tags.regex' => 'The tags must be comma-separated tag IDs (e.g., 1,2,3).',
            'due_date_range.regex' => 'The due date range must be in format: YYYY-MM-DD,YYYY-MM-DD.',
            'per_page.max' => 'The per page may not be greater than 100.',
            'limit.max' => 'The limit may not be greater than 100.',
            'sort.regex' => 'The sort must be field names separated by commas (e.g., due_date,-priority).',
        ];
    }

    /**
     * Get the parsed tag IDs from the tags parameter.
     */
    public function getTagIds(): array
    {
        if (! $this->has('tags')) {
            return [];
        }

        return array_map('intval', explode(',', $this->input('tags')));
    }

    /**
     * Get the parsed due date range.
     */
    public function getDueDateRange(): ?array
    {
        if (! $this->has('due_date_range')) {
            return null;
        }

        $dates = explode(',', $this->input('due_date_range'));

        return [
            'start' => $dates[0],
            'end' => $dates[1],
        ];
    }

    /**
     * Get the parsed sort fields.
     */
    public function getSortFields(): array
    {
        if (! $this->has('sort')) {
            return [];
        }

        $fields = explode(',', $this->input('sort'));
        $sortFields = [];

        foreach ($fields as $field) {
            $field = trim($field);
            if (str_starts_with($field, '-')) {
                $sortFields[substr($field, 1)] = 'desc';
            } else {
                $sortFields[$field] = 'asc';
            }
        }

        return $sortFields;
    }

    /**
     * Get pagination parameters.
     */
    public function getPaginationParams(): array
    {
        if ($this->has('limit') && $this->has('offset')) {
            return [
                'type' => 'offset',
                'limit' => $this->input('limit', 15),
                'offset' => $this->input('offset', 0),
            ];
        }

        return [
            'type' => 'page',
            'page' => $this->input('page', 1),
            'per_page' => $this->input('per_page', 15),
        ];
    }
}
