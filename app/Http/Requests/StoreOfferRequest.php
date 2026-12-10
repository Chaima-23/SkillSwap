<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est contrôlé par les middlewares de route
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'skill' => ['required', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'level' => ['required', Rule::in(['Débutant', 'Intermédiaire', 'Avancé', 'Tous niveaux'])],
            'duration' => ['required', 'integer', 'between:1,4'],
            'description' => ['required', 'string', 'max:1000'],
        ];
    }
}
