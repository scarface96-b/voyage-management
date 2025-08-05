<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class UpdateSubcontractorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $subcontractorId = $this->route('subcontractor')->id ?? $this->route('id');
        
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $subcontractorId],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'in:available,busy,on_leave,inactive'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'license_type' => ['nullable', 'string', 'max:50'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du sous-traitant est obligatoire.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'phone.regex' => 'Le format du numéro de téléphone n\'est pas valide.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
            'address.max' => 'L\'adresse ne peut pas dépasser 255 caractères.',
            'city.max' => 'La ville ne peut pas dépasser 100 caractères.',
            'postal_code.max' => 'Le code postal ne peut pas dépasser 10 caractères.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être : disponible, occupé, en congé ou inactif.',
            'license_number.max' => 'Le numéro de permis ne peut pas dépasser 50 caractères.',
            'license_type.max' => 'Le type de permis ne peut pas dépasser 50 caractères.',
            'experience_years.integer' => 'Les années d\'expérience doivent être un nombre entier.',
            'experience_years.min' => 'Les années d\'expérience ne peuvent pas être négatives.',
            'experience_years.max' => 'Les années d\'expérience ne peuvent pas dépasser 50.',
            'hourly_rate.numeric' => 'Le taux horaire doit être un nombre.',
            'hourly_rate.min' => 'Le taux horaire ne peut pas être négatif.',
            'hourly_rate.max' => 'Le taux horaire ne peut pas dépasser 999.99.',
            'notes.max' => 'Les notes ne peuvent pas dépasser 1000 caractères.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'email' => 'adresse email',
            'password' => 'mot de passe',
            'phone' => 'téléphone',
            'address' => 'adresse',
            'city' => 'ville',
            'postal_code' => 'code postal',
            'status' => 'statut',
            'license_number' => 'numéro de permis',
            'license_type' => 'type de permis',
            'experience_years' => 'années d\'expérience',
            'hourly_rate' => 'taux horaire',
            'notes' => 'notes',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean phone number
        if ($this->has('phone') && $this->input('phone')) {
            $this->merge([
                'phone' => preg_replace('/[^\+0-9]/', '', $this->input('phone'))
            ]);
        }
    }
}
