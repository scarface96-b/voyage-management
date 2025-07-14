<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateCmrRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Both admin and driver can validate CMR
        return $this->user()->isAdmin() || $this->user()->isDriver();
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:cmr1,cmr2',
            'attachments.*' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240', // 10MB max
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type de validation CMR est obligatoire.',
            'type.in' => 'Le type de validation CMR doit être cmr1 ou cmr2.',
            'attachments.*.file' => 'Les pièces jointes doivent être des fichiers.',
            'attachments.*.mimes' => 'Les pièces jointes doivent être au format PDF, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Les pièces jointes ne doivent pas dépasser 10MB.',
        ];
    }
}
