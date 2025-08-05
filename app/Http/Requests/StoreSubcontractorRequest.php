<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class StoreSubcontractorRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'in:available,busy,on_leave,inactive'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'license_type' => ['nullable', 'string', 'max:50'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'driver_ids' => ['nullable', 'array'],
            'driver_ids.*' => ['exists:users,id'],
            'vehicle_ids' => ['nullable', 'array'],
            'vehicle_ids.*' => ['exists:vehicles,id'],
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
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'phone.regex' => 'Le format du numéro de téléphone n\'est pas valide.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
            'address.max' => 'L\'adresse ne peut pas dépasser 255 caractères.',
            'city.max' => 'La ville ne peut pas dépasser 100 caractères.',
            'postal_code.max' => 'Le code postal ne peut pas dépasser 10 caractères.',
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
            'driver_ids.array' => 'Les IDs des chauffeurs doivent être un tableau.',
            'driver_ids.*.exists' => 'Un ou plusieurs chauffeurs sélectionnés n\'existent pas.',
            'vehicle_ids.array' => 'Les IDs des véhicules doivent être un tableau.',
            'vehicle_ids.*.exists' => 'Un ou plusieurs véhicules sélectionnés n\'existent pas.',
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
            'driver_ids' => 'chauffeurs',
            'vehicle_ids' => 'véhicules',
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

        // Set default status if not provided
        if (!$this->has('status') || empty($this->input('status'))) {
            $this->merge(['status' => 'available']);
        }

        // Convert empty arrays to null
        if ($this->has('driver_ids') && empty($this->input('driver_ids'))) {
            $this->merge(['driver_ids' => null]);
        }

        if ($this->has('vehicle_ids') && empty($this->input('vehicle_ids'))) {
            $this->merge(['vehicle_ids' => null]);
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Additional validation for driver assignments
            if ($this->has('driver_ids') && is_array($this->input('driver_ids'))) {
                foreach ($this->input('driver_ids') as $driverId) {
                    $existingAssignment = \App\Models\SubcontractorDriver::where('driver_id', $driverId)
                        ->where('status', 'active')
                        ->exists();
                    
                    if ($existingAssignment) {
                        $validator->errors()->add('driver_ids', "Le chauffeur avec l'ID {$driverId} est déjà assigné à un autre sous-traitant.");
                    }
                }
            }

            // Additional validation for vehicle assignments
            if ($this->has('vehicle_ids') && is_array($this->input('vehicle_ids'))) {
                foreach ($this->input('vehicle_ids') as $vehicleId) {
                    $vehicle = \App\Models\Vehicle::find($vehicleId);
                    if ($vehicle && $vehicle->subcontractor_id) {
                        $validator->errors()->add('vehicle_ids', "Le véhicule avec l'ID {$vehicleId} est déjà assigné à un autre sous-traitant.");
                    }
                }
            }
        });
    }
}
