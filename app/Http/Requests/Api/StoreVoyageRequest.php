<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreVoyageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only authenticated users can create voyages
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_facture' => 'nullable|string|max:255', // Nullable car auto-généré par VoyageCreationService
            'date_recu' => 'required|date',
            'tracteur_matricule' => 'nullable|string|max:255',
            'sr_matricule' => 'nullable|string|max:255',
            'fournisseur_id' => 'required|exists:clients,id', // Changed from users to clients
            'sous_traitant_id' => 'nullable|exists:users,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'driver_id' => 'nullable|exists:users,id',
            'type_voyage' => 'nullable|string|max:255',
            'depart_place' => 'nullable|string|max:255',
            'arrive_place' => 'nullable|string|max:255',
            'depart_place_type' => 'required|string|max:255',
            'arrive_place_type' => 'required|string|max:255',
            'n_cmr' => 'nullable|string|max:255',
            'montant_achat' => 'nullable|numeric|min:0',
            'montant_vente' => 'nullable|numeric|min:0',
            'echeances' => 'nullable|date',
            'modalites_paiement' => 'nullable|string|max:255',
            'n_transaction' => 'nullable|string|max:255',
            'date_paiement' => 'nullable|date',
            'intermediate_stops' => 'nullable|array',
            'cargo_description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'volume_unit' => 'nullable|string|max:255',
            'special_refrigerated' => 'nullable|boolean',
            'special_dangerous' => 'nullable|boolean',
            'special_fragile' => 'nullable|boolean',
            'date_depart' => 'nullable|date',
            'heure_depart' => 'nullable|string',
            'date_retour' => 'nullable|date',
            'heure_retour' => 'nullable|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_recu.required' => 'La date de réception est obligatoire.',
            'date_recu.date' => 'La date de réception doit être une date valide.',
            'fournisseur_id.required' => 'Le fournisseur est obligatoire.',
            'fournisseur_id.exists' => 'Le fournisseur sélectionné est invalide.',
            'sous_traitant_id.exists' => 'Le sous-traitant sélectionné est invalide.',
            'vehicle_id.exists' => 'Le véhicule sélectionné est invalide.',
            'driver_id.exists' => 'Le chauffeur sélectionné est invalide.',
            'montant_achat.numeric' => 'Le montant d\'achat doit être un nombre.',
            'montant_vente.numeric' => 'Le montant de vente doit être un nombre.',
            'weight.numeric' => 'Le poids doit être un nombre.',
            'depart_place_type.required' => 'Le type de lieu de départ est obligatoire.',
            'arrive_place_type.required' => 'Le type de lieu d\'arrivée est obligatoire.',
        ];
    }
}
