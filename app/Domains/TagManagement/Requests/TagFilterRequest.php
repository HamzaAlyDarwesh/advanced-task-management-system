<?php

namespace App\Domains\TagManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TagFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Pagination
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',

            // Sorting
            'sort_by' => 'sometimes|string|in:name,color,created_at,updated_at',
            'sort_direction' => 'sometimes|string|in:asc,desc',

            // Filtering
            'name' => 'sometimes|string|max:255',
            'color' => 'sometimes|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'keyword' => 'sometimes|string|max:255',

            // Date range
            'created_from' => 'sometimes|date',
            'created_to' => 'sometimes|date|after_or_equal:created_from',
        ];
    }

    public function messages(): array
    {
        return [
            'per_page.max' => 'The per page field may not be greater than 100.',
            'sort_by.in' => 'The sort by field must be one of: name, color, created_at, updated_at.',
            'sort_direction.in' => 'The sort direction field must be one of: asc, desc.',
            'color.regex' => 'The color field must be a valid hex color code (e.g., #FF0000).',
            'created_to.after_or_equal' => 'The created to field must be a date after or equal to created from.',
        ];
    }

    public function getPaginationParams(): array
    {
        return [
            'page' => $this->input('page', 1),
            'per_page' => $this->input('per_page', 15),
        ];
    }

    public function getSortFields(): array
    {
        return [
            'sort_by' => $this->input('sort_by', 'created_at'),
            'sort_direction' => $this->input('sort_direction', 'desc'),
        ];
    }

    public function getFilters(): array
    {
        return [
            'name' => $this->input('name'),
            'color' => $this->input('color'),
            'keyword' => $this->input('keyword'),
            'created_from' => $this->input('created_from'),
            'created_to' => $this->input('created_to'),
        ];
    }
}
