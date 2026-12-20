<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateCategoryRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:100'],
            'slug' => [
                'sometimes', 'string', 'max:100', 'alpha_dash',
                Rule::unique('categories', 'slug')->ignore($this->route('category')),
            ],
        ];
    }
}
