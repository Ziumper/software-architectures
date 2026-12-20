<?php

namespace App\Features\Categories\RenameCategory;

use Illuminate\Foundation\Http\FormRequest;

final class RenameCategoryRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
        ];
    }
}
