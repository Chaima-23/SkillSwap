<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Format "type:id", par exemple offer:5, review:2 ou user:7
            'target' => ['required', 'regex:/^(offer|review|user):\d+$/'],
            'reason' => ['required', Rule::in(['Contenu inapproprié', 'Information fausse', 'Comportement abusif', 'Spam'])],
            'description' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }
}
