<?php

namespace App\Domains\TagManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tagId = $this->route('tag');

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('tags', 'name')->ignore($tagId),
            ],
            'color' => 'sometimes|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'The tag name must be a string.',
            'name.max' => 'The tag name may not be greater than 255 characters.',
            'name.unique' => 'A tag with this name already exists.',
            'color.string' => 'The tag color must be a string.',
            'color.max' => 'The tag color may not be greater than 7 characters.',
            'color.regex' => 'The tag color must be a valid hex color code (e.g., #FF0000).',
        ];
    }
}
