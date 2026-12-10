<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcceptBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // le droit d'accepter est vérifié par BookingPolicy
    }

    public function rules(): array
    {
        $online = $this->route('booking')?->mode === 'online';

        return [
            // Lien Zoom obligatoire uniquement si l'apprenant a choisi "en ligne"
            'zoom_link' => [Rule::requiredIf($online), 'nullable', 'url', 'max:255'],
            // PDF de révision toujours envoyé, en ligne comme sur le campus
            'document' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'zoom_link.required' => 'Ajoutez le lien Zoom : la séance est en ligne.',
            'document.required' => 'Joignez le PDF de révision.',
            'document.mimes' => 'Le support doit être un fichier PDF.',
        ];
    }
}
