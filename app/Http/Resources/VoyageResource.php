<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VoyageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_facture' => $this->id_facture,
            'date_recu' => $this->date_recu->format('Y-m-d H:i:s'),
            'tracteur_matricule' => $this->tracteur_matricule,
            'sr_matricule' => $this->sr_matricule,
            
            'fournisseur' => $this->whenLoaded('fournisseur', function () {
                return [
                    'id' => $this->fournisseur->id,
                    'name' => $this->fournisseur->name,
                    'email' => $this->fournisseur->email,
                ];
            }),
            
            'sous_traitant' => $this->whenLoaded('sousTraitant', function () {
                return [
                    'id' => $this->sousTraitant->id,
                    'name' => $this->sousTraitant->name,
                    'email' => $this->sousTraitant->email,
                ];
            }),
            
            'type_voyage' => $this->type_voyage,
            'depart_place_type' => $this->depart_place_type,
            'arrive_place_type' => $this->arrive_place_type,
            'n_cmr' => $this->n_cmr,
            'montant_achat' => (float) $this->montant_achat,
            'montant_vente' => (float) $this->montant_vente,
            'benefice' => $this->benefice,
            'echeances' => $this->echeances->format('Y-m-d'),
            'modalites_paiement' => $this->modalites_paiement,
            'n_transaction' => $this->n_transaction,
            'date_paiement' => $this->date_paiement?->format('Y-m-d'),
            'status' => $this->status,
            
            'attachments' => $this->whenLoaded('attachments', function () {
                return $this->attachments->map(function ($attachment) {
                    return [
                        'id' => $attachment->id,
                        'type' => $attachment->type,
                        'original_name' => $attachment->original_name,
                        'file_type' => $attachment->file_type,
                        'file_size' => $attachment->human_file_size,
                        'download_url' => $attachment->getDownloadUrl(),
                        'created_at' => $attachment->created_at->format('Y-m-d H:i:s'),
                    ];
                });
            }),
            
            'reception_cmr1_valide' => $this->reception_cmr1_valide,
            'reception_cmr2_valide' => $this->reception_cmr2_valide,
            'is_overdue' => $this->is_overdue,
            
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            
            // Add metadata for UI state management
            'can_be_assigned' => $this->canBeAssigned(),
            'can_validate_attribution' => $this->canValidateAttribution(),
            'can_validate_decrochage' => $this->canValidateDecrochage(),
            'can_validate_cmr' => $this->canValidateCmr(),
            'is_complete' => $this->isComplete(),
        ];
    }
}
