<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignVoyageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'sous_traitant_id' => 'required|exists:users,id',
            'attachments.*' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240', // 10MB max
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'sous_traitant_id.required' => 'Le sous-traitant est obligatoire.',
            'sous_traitant_id.exists' => 'Le sous-traitant sélectionné n\'existe pas.',
            'attachments.*.required' => 'Les pièces jointes sont obligatoires.',
            'attachments.*.file' => 'Les pièces jointes doivent être des fichiers.',
            'attachments.*.mimes' => 'Les pièces jointes doivent être au format PDF, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Les pièces jointes ne doivent pas dépasser 10MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Ensure the sous_traitant exists and is a driver
        if ($this->has('sous_traitant_id')) {
            $this->merge([
                'sous_traitant_exists' => \App\Models\User::where('id', $this->sous_traitant_id)
                    ->whereHas('role', fn($q) => $q->where('name', 'driver'))
                    ->exists()
            ]);

            $this->merge([
                'sous_traitant_id' => (int) $this->sous_traitant_id
            ]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('sous_traitant_exists') && !$this->sous_traitant_exists) {
                $validator->errors()->add(
                    'sous_traitant_id',
                    'Le sous-traitant sélectionné doit être un chauffeur.'
                );
            }
        });
    }
}
