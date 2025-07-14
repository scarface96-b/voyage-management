<?php

namespace App\Http\Requests\Voyage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVoyageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only allow admin users to update voyages
        return $this->user() && method_exists($this->user(), 'isAdmin') && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $voyageId = $this->route('voyage') ? $this->route('voyage')->id : null;

        return [
            'id_facture' => 'required|string|max:255|unique:voyages,id_facture,' . $voyageId,
            'date_recu' => 'required|date',
            'tracteur_matricule' => 'required|string|max:255',
            'sr_matricule' => 'required|string|max:255',
            'fournisseur_id' => 'required|exists:users,id',
            'type_voyage' => 'required|in:aller,retour,aller-retour',
            'depart_place_type' => 'required|string|max:255',
            'arrive_place_type' => 'required|string|max:255',
            'n_cmr' => 'required|string|max:255|unique:voyages,n_cmr,' . $voyageId,
            'montant_achat' => 'required|numeric|min:0',
            'montant_vente' => 'required|numeric|min:0',
            'echeances' => 'required|date|after:today',
            'modalites_paiement' => 'required|in:cash,cheque,virement',
            'n_transaction' => 'nullable|string|max:255',
            'date_paiement' => 'nullable|date',
            // New fields validation
            'intermediate_stops' => 'nullable|array',
            'intermediate_stops.*' => 'string|max:255',
            'cargo_description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'volume_unit' => 'nullable|string|max:10',
            'special_refrigerated' => 'boolean',
            'special_dangerous' => 'boolean',
            'special_fragile' => 'boolean',
            'driver_id' => 'nullable|exists:users,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            // Status fields validation
            'status_doc' => 'required|in:draft,published,archived',
            'status_div' => 'required|boolean',
            'status_voyage' => 'required|in:pending,initial,in_progress,completed,cancelled,archived',
        ];
    }

    public function messages(): array
    {
        return [
            'id_facture.required' => 'Le numéro de facture est obligatoire.',
            'id_facture.unique' => 'Ce numéro de facture existe déjà.',
            'date_recu.required' => 'La date de réception est obligatoire.',
            'tracteur_matricule.required' => 'Le matricule du tracteur est obligatoire.',
            'sr_matricule.required' => 'Le matricule S/R est obligatoire.',
            'fournisseur_id.required' => 'Le fournisseur est obligatoire.',
            'fournisseur_id.exists' => 'Le fournisseur sélectionné n\'existe pas.',
            'type_voyage.required' => 'Le type de voyage est obligatoire.',
            'type_voyage.in' => 'Le type de voyage doit être: aller, retour ou aller-retour.',
            'depart_place_type.required' => 'Le lieu de départ est obligatoire.',
            'arrive_place_type.required' => 'Le lieu d\'arrivée est obligatoire.',
            'n_cmr.required' => 'Le numéro CMR est obligatoire.',
            'n_cmr.unique' => 'Ce numéro CMR existe déjà.',
            'montant_achat.required' => 'Le montant d\'achat est obligatoire.',
            'montant_achat.min' => 'Le montant d\'achat doit être positif.',
            'montant_vente.required' => 'Le montant de vente est obligatoire.',
            'montant_vente.min' => 'Le montant de vente doit être positif.',
            'echeances.required' => 'L\'échéance est obligatoire.',
            'echeances.after' => 'L\'échéance doit être dans le futur.',
            'modalites_paiement.required' => 'Les modalités de paiement sont obligatoires.',
            'modalites_paiement.in' => 'Les modalités de paiement doivent être: cash, chèque ou virement.',
            'status_doc.required' => 'Le statut du document est obligatoire.',
            'status_doc.in' => 'Le statut du document doit être: draft, published ou archived.',
            'status_div.required' => 'Le statut de confirmation est obligatoire.',
            'status_div.boolean' => 'Le statut de confirmation doit être un booléen.',
            'status_voyage.required' => 'Le statut du voyage est obligatoire.',
            'status_voyage.in' => 'Le statut du voyage doit être: pending, initial, in_progress, completed, cancelled ou archived.',
        ];
    }
}
