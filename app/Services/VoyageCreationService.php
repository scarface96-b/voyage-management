<?php

namespace App\Services;

use App\Models\Voyage;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Client;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class VoyageCreationService
{
    /**
     * Create a new voyage with enhanced features
     */
    public function createVoyage(array $data): Voyage
    {
        return DB::transaction(function () use ($data) {
            // Generate unique id_facture with retry mechanism
            $maxAttempts = 5;
            $attempt = 0;
            $idFacture = null;
            do {
                $idFacture = $this->generateUniqueIdFacture();
                $exists = Voyage::where('id_facture', $idFacture)->exists();
                $attempt++;
            } while ($exists && $attempt < $maxAttempts);

            if ($exists) {
                throw new \Exception("Unable to generate a unique invoice number. Please try again later or contact support.");
            }

            // Prepare voyage data
            $voyageData = $this->prepareVoyageData($data);

            // Override id_facture with generated unique value
            $voyageData['id_facture'] = $idFacture;

            // Auto-assign driver if requested and not set
            if (!empty($data['auto_assign_driver']) && empty($voyageData['driver_id'])) {
                $voyageData['driver_id'] = $this->findBestDriver($data);
            }

            // Auto-assign vehicle if requested and not set
            if (!empty($data['auto_assign_vehicle']) && empty($voyageData['vehicle_id'])) {
                $voyageData['vehicle_id'] = $this->findBestVehicle($data);
            }

            // Create the voyage
            $voyage = Voyage::create($voyageData);

            // Handle attachments
            if (!empty($data['attachments'])) {
                $this->handleAttachments($voyage, $data['attachments']);
            }

            // Send notifications
            $this->sendNotifications($voyage, $data);

            // Create tracking tasks if needed
            $this->createTrackingTasks($voyage, $data);

            return $voyage->load(['fournisseur', 'sousTraitant', 'driver', 'vehicle']);
        });
    }

    /**
     * Generate a unique id_facture in the format FAC-{YYYYMMDD}-{sequence}
     * Uses a dedicated counter table with row-level locking to ensure concurrency safety
     */
    private function generateUniqueIdFacture(): string
    {
        $date = date('Ymd');
        $prefix = "FAC-{$date}-";

        // Use a dedicated table 'invoice_counters' with columns: date (string), sequence (int)
        // This table must be created in the database with unique date column

        return DB::transaction(function () use ($prefix, $date) {
            // Lock the row for today's date or create it if not exists
            $counter = DB::table('invoice_counters')->where('date', $date)->lockForUpdate()->first();

            if ($counter) {
                $sequence = $counter->sequence + 1;
                DB::table('invoice_counters')->where('date', $date)->update(['sequence' => $sequence]);
            } else {
                $sequence = 1;
                DB::table('invoice_counters')->insert(['date' => $date, 'sequence' => $sequence]);
            }

            // Pad sequence to 4 digits
            $sequencePadded = str_pad($sequence, 4, '0', STR_PAD_LEFT);

            return $prefix . $sequencePadded;
        });
    }

    /**
     * Prepare voyage data from request
     */
    private function prepareVoyageData(array $data): array
    {
        $voyageData = [
            // Données de base - id_facture will be set later by auto-generation
            'id_facture' => $data['id_facture'] ?? null,
            'date_recu' => $data['date_recu'],
            'tracteur_matricule' => $data['tracteur_matricule'] ?? $data['matricule_tracteur'],
            'sr_matricule' => $data['sr_matricule'] ?? $data['matricule_sr'],
            'fournisseur_id' => $data['fournisseur_id'],
            'type_voyage' => $data['type_voyage'],
            'depart_place_type' => $data['depart_place_type'],
            'arrive_place_type' => $data['arrive_place_type'],
            
            // CMR
            'n_cmr' => $data['n_cmr'] ?? $this->generateCmrNumber(),
            
            // Montants
            'montant_achat' => $data['montant_achat'],
            'montant_vente' => $data['montant_vente'],
            'echeances' => $data['echeances'],
            'modalites_paiement' => $data['modalites_paiement'],
            
            // Dates et heures
            'date_depart' => $data['date_depart'] ?? null,
            'heure_depart' => $data['heure_depart'] ?? null,
            'date_retour' => $data['date_retour'] ?? null,
            'heure_retour' => $data['heure_retour'] ?? null,
            
            // Cargaison
            'cargo_description' => $data['cargo_description'] ?? null,
            'weight' => $data['weight'] ?? null,
            'volume_unit' => $data['volume_unit'] ?? null,
            'intermediate_stops' => $data['intermediate_stops'] ?? null,
            
            // Options spéciales
            'special_refrigerated' => $data['special_refrigerated'] ?? false,
            'special_dangerous' => $data['special_dangerous'] ?? false,
            'special_fragile' => $data['special_fragile'] ?? false,
            
            // Assignations
            'driver_id' => $data['driver_id'] ?? null,
            'sous_traitant_id' => $data['sous_traitant_id'] ?? $data['driver_id'] ?? null,
            'vehicle_id' => $data['vehicle_id'] ?? null,
            
            // Statuts par défaut
            'status' => Voyage::STATUS_INITIAL,
            'status_doc' => Voyage::DOC_PUBLISHED,
            'status_div' => Voyage::DIV_NOT_CONFIRMED,
            'status_voyage' => Voyage::VOYAGE_INITIAL,
            
            // Commentaires
            'commentaire' => $data['commentaire'] ?? null,
        ];

        // Ajouter les nouvelles données si présentes
        $enhancedFields = [
            'depart_latitude', 'depart_longitude', 'arrive_latitude', 'arrive_longitude',
            'volume', 'cargo_value', 'cargo_type', 'special_urgent', 'special_oversized',
            'temperature_min', 'temperature_max', 'internal_notes', 'client_instructions',
            'priority', 'estimated_duration', 'fuel_cost_estimate', 'toll_cost_estimate',
            'contact_pickup_name', 'contact_pickup_phone', 'contact_delivery_name', 'contact_delivery_phone'
        ];

        foreach ($enhancedFields as $field) {
            if (isset($data[$field])) {
                $voyageData[$field] = $data[$field];
            }
        }

        // Traiter les coûts additionnels
        if (!empty($data['additional_costs'])) {
            $voyageData['additional_costs'] = json_encode($data['additional_costs']);
        }

        return $voyageData;
    }

    /**
     * Find the best available driver based on criteria
     */
    private function findBestDriver(array $data): ?int
    {
        $query = User::whereHas('role', function ($q) {
            $q->where('name', 'driver');
        })->where('status', 'available');

        // Filtrer par disponibilité si dates spécifiées
        if (!empty($data['date_depart'])) {
            $query->whereDoesntHave('voyagesDriver', function ($q) use ($data) {
                $q->where('date_depart', '<=', $data['date_retour'] ?? $data['date_depart'])
                  ->where('date_retour', '>=', $data['date_depart'])
                  ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage']);
            });
        }

        // Appliquer les critères de préférence
        $criteria = $data['preferred_driver_criteria'] ?? ['rating', 'experience'];
        
        if (in_array('rating', $criteria)) {
            $query->orderBy('rating', 'desc');
        }
        
        if (in_array('experience', $criteria)) {
            $query->orderBy('experience_years', 'desc');
        }

        return $query->first()?->id;
    }

    /**
     * Find the best available vehicle based on criteria
     */
    private function findBestVehicle(array $data): ?int
    {
        $query = Vehicle::where('status', 'available');

        // Filtrer par type de propriétaire si spécifié
        if (!empty($data['vehicle_owner_type'])) {
            $query->where('owner_type', $data['vehicle_owner_type']);
            
            if ($data['vehicle_owner_type'] === 'client' && !empty($data['fournisseur_id'])) {
                $query->where('owner_id', $data['fournisseur_id']);
            }
        }

        // Filtrer par disponibilité si dates spécifiées
        if (!empty($data['date_depart'])) {
            $query->whereDoesntHave('voyages', function ($q) use ($data) {
                $q->where('date_depart', '<=', $data['date_retour'] ?? $data['date_depart'])
                  ->where('date_retour', '>=', $data['date_depart'])
                  ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage']);
            });
        }

        // Filtrer par capacité si spécifiée
        if (!empty($data['weight'])) {
            $query->where('max_weight', '>=', $data['weight']);
        }

        // Filtrer par options spéciales
        if (!empty($data['special_refrigerated'])) {
            $query->where('has_refrigeration', true);
        }

        return $query->first()?->id;
    }

    /**
     * Handle file attachments
     */
    private function handleAttachments(Voyage $voyage, array $attachments): void
    {
        foreach ($attachments as $file) {
            if ($file instanceof UploadedFile) {
                $path = $file->store('voyage_attachments', 'public');
                
                $voyage->attachments()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'uploaded_by' => optional(Auth::user())->id,
                    'uploaded_by' => optional(Auth::user())->id,
                    'uploaded_at' => now(),
                ]);
            }
        }
    }

    /**
     * Send notifications based on settings
     */
    private function sendNotifications(Voyage $voyage, array $data): void
    {
        // Notification au chauffeur/sous-traitant
        if ($voyage->driver_id && ($data['notify_driver'] ?? true)) {
            Notification::create([
                'user_id' => $voyage->driver_id,
                'voyage_id' => $voyage->id,
                'type' => 'voyage_assigned',
                'message' => "Nouveau voyage assigné: {$voyage->id_facture}",
                'data' => json_encode([
                    'voyage_id' => $voyage->id,
                    'departure' => $voyage->depart_place_type,
                    'arrival' => $voyage->arrive_place_type,
                    'date' => $voyage->date_depart ?? $voyage->date_recu,
                ])
            ]);
        }

        // Notification au sous-traitant (si différent du chauffeur)
        if ($voyage->sous_traitant_id && 
            $voyage->sous_traitant_id !== $voyage->driver_id && 
            ($data['notify_subcontractor'] ?? true)) {
            
            Notification::create([
                'user_id' => $voyage->sous_traitant_id,
                'voyage_id' => $voyage->id,
                'type' => 'voyage_assigned',
                'message' => "Nouveau voyage assigné à votre équipe: {$voyage->id_facture}",
                'data' => json_encode([
                    'voyage_id' => $voyage->id,
                    'driver_name' => $voyage->driver?->name,
                ])
            ]);
        }

        // Notification au client (si demandée)
        if ($data['notify_client'] ?? false) {
            // Ici vous pourriez envoyer un email au client
            // ou créer une notification dans un système client
        }
    }

    /**
     * Create tracking tasks for the voyage
     */
    private function createTrackingTasks(Voyage $voyage, array $data): void
    {
        // Si le voyage a des dates spécifiées, créer des tâches de rappel
        if ($voyage->date_depart) {
            // Tâche de rappel 24h avant le départ
            $reminderDate = \Carbon\Carbon::parse($voyage->date_depart)->subDay();
            
            if ($reminderDate->isFuture()) {
                // Ici vous pourriez utiliser un système de queue/jobs
                // pour programmer des rappels automatiques
            }
        }

        // Si le voyage est urgent, créer des alertes spéciales
        if (!empty($data['special_urgent']) || ($data['priority'] ?? null) === 'urgent') {
            // Créer des notifications d'urgence
            $adminUsers = User::whereHas('role', function ($q) {
                $q->where('name', 'admin');
            })->get();

            foreach ($adminUsers as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'voyage_id' => $voyage->id,
                    'type' => 'urgent_voyage',
                    'message' => "Voyage urgent créé: {$voyage->id_facture}",
                    'data' => json_encode(['voyage_id' => $voyage->id])
                ]);
            }
        }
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
        $lastCmr = Voyage::where('n_cmr', 'like', "{$prefix}-{$year}{$month}-%")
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

    /**
     * Get voyage creation statistics
     */
    public function getCreationStats(): array
    {
        $today = now()->startOfDay();
        $thisWeek = now()->startOfWeek();
        $thisMonth = now()->startOfMonth();

        return [
            'today' => Voyage::whereDate('created_at', $today)->count(),
            'this_week' => Voyage::where('created_at', '>=', $thisWeek)->count(),
            'this_month' => Voyage::where('created_at', '>=', $thisMonth)->count(),
            'total' => Voyage::count(),
            'by_status' => Voyage::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'by_priority' => Voyage::selectRaw('priority, COUNT(*) as count')
                ->whereNotNull('priority')
                ->groupBy('priority')
                ->pluck('count', 'priority')
                ->toArray(),
        ];
    }

    /**
     * Validate voyage creation data
     */
    public function validateCreationData(array $data): array
    {
        $errors = [];

        // Vérifier la disponibilité du chauffeur
        if (!empty($data['driver_id']) && !empty($data['date_depart'])) {
            $driver = User::find($data['driver_id']);
            if ($driver && !$this->isDriverAvailable($driver, $data)) {
                $errors['driver_id'] = 'Ce chauffeur n\'est pas disponible pour les dates sélectionnées.';
            }
        }

        // Vérifier la disponibilité du véhicule
        if (!empty($data['vehicle_id']) && !empty($data['date_depart'])) {
            $vehicle = Vehicle::find($data['vehicle_id']);
            if ($vehicle && !$this->isVehicleAvailable($vehicle, $data)) {
                $errors['vehicle_id'] = 'Ce véhicule n\'est pas disponible pour les dates sélectionnées.';
            }
        }

        // Vérifier la cohérence des montants
        if (!empty($data['montant_vente']) && !empty($data['montant_achat'])) {
            if ($data['montant_vente'] < $data['montant_achat']) {
                $errors['montant_vente'] = 'Le montant de vente ne peut pas être inférieur au montant d\'achat.';
            }
        }

        return $errors;
    }

    /**
     * Check if driver is available
     */
    private function isDriverAvailable(User $driver, array $data): bool
    {
        return !$driver->voyagesDriver()
            ->where('date_depart', '<=', $data['date_retour'] ?? $data['date_depart'])
            ->where('date_retour', '>=', $data['date_depart'])
            ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
            ->exists();
    }

    /**
     * Check if vehicle is available
     */
    private function isVehicleAvailable(Vehicle $vehicle, array $data): bool
    {
        return !$vehicle->voyages()
            ->where('date_depart', '<=', $data['date_retour'] ?? $data['date_depart'])
            ->where('date_retour', '>=', $data['date_depart'])
            ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
            ->exists();
    }

    /**
     * Get available drivers for voyage
     */
    public function getAvailableDrivers(array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        $query = User::whereHas('role', function ($q) {
            $q->where('name', 'driver');
        })->where('status', 'available');

        // Filtrer par disponibilité si dates spécifiées
        if (!empty($filters['date_depart'])) {
            $query->whereDoesntHave('voyagesDriver', function ($q) use ($filters) {
                $q->where('date_depart', '<=', $filters['date_retour'] ?? $filters['date_depart'])
                  ->where('date_retour', '>=', $filters['date_depart'])
                  ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage']);
            });
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Get available vehicles for voyage
     */
    public function getAvailableVehicles(array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        $query = Vehicle::where('status', 'available');

        // Filtrer par type de propriétaire
        if (!empty($filters['owner_type'])) {
            $query->where('owner_type', $filters['owner_type']);
            
            if ($filters['owner_type'] === 'client' && !empty($filters['client_id'])) {
                $query->where('owner_id', $filters['client_id']);
            }
        }

        // Filtrer par disponibilité si dates spécifiées
        if (!empty($filters['date_depart'])) {
            $query->whereDoesntHave('voyages', function ($q) use ($filters) {
                $q->where('date_depart', '<=', $filters['date_retour'] ?? $filters['date_depart'])
                  ->where('date_retour', '>=', $filters['date_depart'])
                  ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage']);
            });
        }

        return $query->orderBy('name')->get();
    }
}
