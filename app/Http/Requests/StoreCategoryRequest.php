<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès /admin est contrôlé par le middleware role:admin
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
