<?php

namespace App\Domains\TagManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:tags,name',
            'color' => 'required|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The tag name is required.',
            'name.string' => 'The tag name must be a string.',
            'name.max' => 'The tag name may not be greater than 255 characters.',
            'name.unique' => 'A tag with this name already exists.',
            'color.required' => 'The tag color is required.',
            'color.string' => 'The tag color must be a string.',
            'color.max' => 'The tag color may not be greater than 7 characters.',
            'color.regex' => 'The tag color must be a valid hex color code (e.g., #FF0000).',
        ];
    }
}
