<?php

namespace App\Http\Requests\Voyage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Vehicle;
use App\Models\User;

class CreateVoyageEnhancedRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Informations de base
            'id_facture' => ['nullable', 'string', 'max:255'], // Nullable car auto-généré par VoyageCreationService
            'date_recu' => ['required', 'date'],
            'tracteur_matricule' => ['required', 'string', 'max:255'],
            'sr_matricule' => ['required', 'string', 'max:255'],
            'fournisseur_id' => ['required', 'exists:clients,id'],
            
            // Type et lieux
            'type_voyage' => ['required', Rule::in(['aller', 'retour', 'aller-retour'])],
            'depart_place_type' => ['required', 'string', 'max:255'],
            'arrive_place_type' => ['required', 'string', 'max:255'],
            
            // Coordonnées GPS optionnelles pour le suivi
            'depart_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'depart_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'arrive_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'arrive_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            
            // CMR et documents
            'n_cmr' => ['nullable', 'string', 'max:255', 'unique:voyages,n_cmr'],
            'generate_cmr' => ['boolean'], // Auto-générer le CMR si non fourni
            
            // Montants et paiement
            'montant_achat' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'montant_vente' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'echeances' => ['required', 'date', 'after:today'],
            'modalites_paiement' => ['required', Rule::in(['cash', 'cheque', 'virement', 'carte', 'especes'])],
            'n_transaction' => ['nullable', 'string', 'max:255'],
            'date_paiement' => ['nullable', 'date'],
            
            // Dates et heures de voyage
            'date_depart' => ['nullable', 'date', 'after_or_equal:today'],
            'heure_depart' => ['nullable', 'date_format:H:i'],
            'date_retour' => ['nullable', 'date', 'after_or_equal:date_depart'],
            'heure_retour' => ['nullable', 'date_format:H:i'],
            
            // Arrêts intermédiaires
            'intermediate_stops' => ['nullable', 'array', 'max:10'],
            'intermediate_stops.*.location' => ['required_with:intermediate_stops', 'string', 'max:255'],
            'intermediate_stops.*.duration' => ['nullable', 'integer', 'min:1', 'max:1440'], // minutes
            'intermediate_stops.*.notes' => ['nullable', 'string', 'max:500'],
            
            // Description de la cargaison
            'cargo_description' => ['nullable', 'string', 'max:1000'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100000'], // kg
            'volume' => ['nullable', 'numeric', 'min:0', 'max:1000'], // m³
            'volume_unit' => ['nullable', 'string', Rule::in(['m3', 'l', 'palettes'])],
            'cargo_value' => ['nullable', 'numeric', 'min:0'], // Valeur de la marchandise
            'cargo_type' => ['nullable', 'string', Rule::in(['general', 'food', 'chemicals', 'electronics', 'textiles', 'automotive', 'construction'])],
            
            // Options spéciales
            'special_refrigerated' => ['boolean'],
            'special_dangerous' => ['boolean'],
            'special_fragile' => ['boolean'],
            'special_urgent' => ['boolean'],
            'special_oversized' => ['boolean'],
            'temperature_min' => ['nullable', 'numeric', 'min:-50', 'max:50', 'required_if:special_refrigerated,true'],
            'temperature_max' => ['nullable', 'numeric', 'min:-50', 'max:50', 'required_if:special_refrigerated,true', 'gte:temperature_min'],
            
            // Assignations
            'driver_id' => ['nullable', 'exists:users,id'],
            'sous_traitant_id' => ['nullable', 'exists:users,id'],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'vehicle_owner_type' => ['nullable', Rule::in(['company', 'client', 'subcontractor'])],
            
            // Auto-assignation
            'auto_assign_driver' => ['boolean'],
            'auto_assign_vehicle' => ['boolean'],
            'preferred_driver_criteria' => ['nullable', 'array'],
            'preferred_driver_criteria.*' => [Rule::in(['experience', 'rating', 'availability', 'location'])],
            
            // Commentaires et notes
            'commentaire' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:1000'], // Notes internes non visibles par le client
            'client_instructions' => ['nullable', 'string', 'max:1000'], // Instructions spéciales du client
            
            // Priorité et urgence
            'priority' => ['nullable', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'estimated_duration' => ['nullable', 'integer', 'min:1'], // Durée estimée en heures
            
            // Facturation et coûts
            'fuel_cost_estimate' => ['nullable', 'numeric', 'min:0'],
            'toll_cost_estimate' => ['nullable', 'numeric', 'min:0'],
            'additional_costs' => ['nullable', 'array'],
            'additional_costs.*.description' => ['required_with:additional_costs', 'string', 'max:255'],
            'additional_costs.*.amount' => ['required_with:additional_costs', 'numeric', 'min:0'],
            
            // Contacts
            'contact_pickup_name' => ['nullable', 'string', 'max:255'],
            'contact_pickup_phone' => ['nullable', 'string', 'max:20'],
            'contact_delivery_name' => ['nullable', 'string', 'max:255'],
            'contact_delivery_phone' => ['nullable', 'string', 'max:20'],
            
            // Documents et pièces jointes
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'], // 5MB max
            
            // Notifications
            'notify_client' => ['boolean'],
            'notify_driver' => ['boolean'],
            'notify_subcontractor' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Messages de base
            'date_recu.required' => 'La date de réception est obligatoire.',
            'tracteur_matricule.required' => 'Le matricule du tracteur est obligatoire.',
            'sr_matricule.required' => 'Le matricule S/R est obligatoire.',
            'fournisseur_id.required' => 'Le client est obligatoire.',
            'fournisseur_id.exists' => 'Le client sélectionné n\'existe pas.',
            
            // Type et lieux
            'type_voyage.required' => 'Le type de voyage est obligatoire.',
            'type_voyage.in' => 'Le type de voyage doit être: aller, retour ou aller-retour.',
            'depart_place_type.required' => 'Le lieu de départ est obligatoire.',
            'arrive_place_type.required' => 'Le lieu d\'arrivée est obligatoire.',
            
            // Coordonnées GPS
            'depart_latitude.between' => 'La latitude de départ doit être entre -90 et 90.',
            'depart_longitude.between' => 'La longitude de départ doit être entre -180 et 180.',
            'arrive_latitude.between' => 'La latitude d\'arrivée doit être entre -90 et 90.',
            'arrive_longitude.between' => 'La longitude d\'arrivée doit être entre -180 et 180.',
            
            // CMR
            'n_cmr.unique' => 'Ce numéro CMR existe déjà.',
            
            // Montants
            'montant_achat.required' => 'Le montant d\'achat est obligatoire.',
            'montant_achat.min' => 'Le montant d\'achat doit être positif.',
            'montant_achat.max' => 'Le montant d\'achat ne peut pas dépasser 999 999,99 €.',
            'montant_vente.required' => 'Le montant de vente est obligatoire.',
            'montant_vente.min' => 'Le montant de vente doit être positif.',
            'montant_vente.max' => 'Le montant de vente ne peut pas dépasser 999 999,99 €.',
            'echeances.required' => 'L\'échéance est obligatoire.',
            'echeances.after' => 'L\'échéance doit être dans le futur.',
            'modalites_paiement.required' => 'Les modalités de paiement sont obligatoires.',
            
            // Dates et heures
            'date_depart.after_or_equal' => 'La date de départ ne peut pas être dans le passé.',
            'date_retour.after_or_equal' => 'La date de retour doit être après la date de départ.',
            'heure_depart.date_format' => 'L\'heure de départ doit être au format HH:MM.',
            'heure_retour.date_format' => 'L\'heure de retour doit être au format HH:MM.',
            
            // Arrêts intermédiaires
            'intermediate_stops.max' => 'Maximum 10 arrêts intermédiaires autorisés.',
            'intermediate_stops.*.location.required_with' => 'Le lieu de l\'arrêt est obligatoire.',
            'intermediate_stops.*.duration.max' => 'La durée d\'arrêt ne peut pas dépasser 24 heures.',
            
            // Cargaison
            'cargo_description.max' => 'La description de la cargaison ne peut pas dépasser 1000 caractères.',
            'weight.max' => 'Le poids ne peut pas dépasser 100 000 kg.',
            'volume.max' => 'Le volume ne peut pas dépasser 1000 m³.',
            
            // Température
            'temperature_min.required_if' => 'La température minimale est obligatoire pour un transport réfrigéré.',
            'temperature_max.required_if' => 'La température maximale est obligatoire pour un transport réfrigéré.',
            'temperature_max.gte' => 'La température maximale doit être supérieure ou égale à la température minimale.',
            
            // Assignations
            'driver_id.exists' => 'Le chauffeur sélectionné n\'existe pas.',
            'sous_traitant_id.exists' => 'Le sous-traitant sélectionné n\'existe pas.',
            'vehicle_id.exists' => 'Le véhicule sélectionné n\'existe pas.',
            
            // Commentaires
            'commentaire.max' => 'Les commentaires ne peuvent pas dépasser 2000 caractères.',
            'internal_notes.max' => 'Les notes internes ne peuvent pas dépasser 1000 caractères.',
            'client_instructions.max' => 'Les instructions client ne peuvent pas dépasser 1000 caractères.',
            
            // Contacts
            'contact_pickup_phone.max' => 'Le numéro de téléphone de collecte ne peut pas dépasser 20 caractères.',
            'contact_delivery_phone.max' => 'Le numéro de téléphone de livraison ne peut pas dépasser 20 caractères.',
            
            // Pièces jointes
            'attachments.max' => 'Maximum 10 pièces jointes autorisées.',
            'attachments.*.mimes' => 'Les pièces jointes doivent être des fichiers PDF, images ou documents Word.',
            'attachments.*.max' => 'Chaque pièce jointe ne peut pas dépasser 5 MB.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validation personnalisée pour la cohérence des montants
            if ($this->montant_vente && $this->montant_achat && $this->montant_vente < $this->montant_achat) {
                $validator->errors()->add('montant_vente', 'Le montant de vente ne peut pas être inférieur au montant d\'achat.');
            }
            
            // Validation de la disponibilité du chauffeur
            if ($this->driver_id) {
                $driver = User::find($this->driver_id);
                if ($driver && !$this->isDriverAvailable($driver)) {
                    $validator->errors()->add('driver_id', 'Ce chauffeur n\'est pas disponible pour les dates sélectionnées.');
                }
            }
            
            // Validation de la disponibilité du véhicule
            if ($this->vehicle_id) {
                $vehicle = Vehicle::find($this->vehicle_id);
                if ($vehicle && !$this->isVehicleAvailable($vehicle)) {
                    $validator->errors()->add('vehicle_id', 'Ce véhicule n\'est pas disponible pour les dates sélectionnées.');
                }
            }
            
            // Validation de la cohérence des températures
            if ($this->special_refrigerated && $this->temperature_min && $this->temperature_max) {
                if ($this->temperature_min > $this->temperature_max) {
                    $validator->errors()->add('temperature_max', 'La température maximale doit être supérieure à la température minimale.');
                }
            }
            
            // Validation des coordonnées GPS
            if ($this->depart_latitude && !$this->depart_longitude) {
                $validator->errors()->add('depart_longitude', 'La longitude de départ est requise si la latitude est fournie.');
            }
            if ($this->depart_longitude && !$this->depart_latitude) {
                $validator->errors()->add('depart_latitude', 'La latitude de départ est requise si la longitude est fournie.');
            }
        });
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Auto-générer le numéro CMR si demandé
        if ($this->generate_cmr && !$this->n_cmr) {
            $this->merge([
                'n_cmr' => $this->generateCmrNumber()
            ]);
        }
        
        // Définir la priorité par défaut
        if (!$this->priority) {
            $this->merge(['priority' => 'normal']);
        }
        
        // Convertir les booléens
        $this->merge([
            'special_refrigerated' => $this->boolean('special_refrigerated'),
            'special_dangerous' => $this->boolean('special_dangerous'),
            'special_fragile' => $this->boolean('special_fragile'),
            'special_urgent' => $this->boolean('special_urgent'),
            'special_oversized' => $this->boolean('special_oversized'),
            'auto_assign_driver' => $this->boolean('auto_assign_driver'),
            'auto_assign_vehicle' => $this->boolean('auto_assign_vehicle'),
            'notify_client' => $this->boolean('notify_client'),
            'notify_driver' => $this->boolean('notify_driver'),
            'notify_subcontractor' => $this->boolean('notify_subcontractor'),
        ]);
    }

    /**
     * Check if driver is available for the voyage dates
     */
    private function isDriverAvailable(User $driver): bool
    {
        if (!$this->date_depart) {
            return true; // Pas de date spécifiée, considéré comme disponible
        }
        
        // Vérifier les conflits avec d'autres voyages
        $conflictingVoyages = $driver->voyagesDriver()
            ->where('date_depart', '<=', $this->date_retour ?? $this->date_depart)
            ->where('date_retour', '>=', $this->date_depart)
            ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
            ->count();
            
        return $conflictingVoyages === 0;
    }

    /**
     * Check if vehicle is available for the voyage dates
     */
    private function isVehicleAvailable(Vehicle $vehicle): bool
    {
        if (!$this->date_depart) {
            return true; // Pas de date spécifiée, considéré comme disponible
        }
        
        // Vérifier les conflits avec d'autres voyages
        $conflictingVoyages = $vehicle->voyages()
            ->where('date_depart', '<=', $this->date_retour ?? $this->date_depart)
            ->where('date_retour', '>=', $this->date_depart)
            ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
            ->count();
            
        return $conflictingVoyages === 0;
    }

    /**
     * Generate a unique CMR number
     */
    private function generateCmrNumber(): string
    {
        $prefix = 'CMR';
        $year = date('Y');
        $month = date('m');
        
        // Trouver le prochain numéro séquentiel
        $lastCmr = \App\Models\Voyage::where('n_cmr', 'like', "{$prefix}-{$year}{$month}-%")
            ->orderBy('n_cmr', 'desc')
            ->first();
            
        if ($lastCmr) {
            $lastNumber = (int) substr($lastCmr->n_cmr, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return sprintf('%s-%s%s-%04d', $prefix, $year, $month, $nextNumber);
    }
}
