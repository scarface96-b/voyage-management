<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Voyage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id_facture',
        'date_recu',
        'tracteur_matricule',
        'sr_matricule',
        'fournisseur_id',
        'sous_traitant_id',
        'vehicle_id',
        'driver_id',
        'type_voyage',
        'depart_place_type',
        'arrive_place_type',
        'n_cmr',
        'montant_achat',
        'montant_vente',
        'echeances',
        'modalites_paiement',
        'n_transaction',
        'date_paiement',
        'status',
        'status_doc',
        'status_div',
        'status_voyage',
        'reception_cmr1_valide',
        'reception_cmr2_valide',
        'intermediate_stops',
        'cargo_description',
        'weight',
        'volume_unit',
        'special_refrigerated',
        'special_dangerous',
        'special_fragile',
        'date_depart',
        'heure_depart',
        'date_retour',
        'heure_retour',
    ];

    protected $casts = [
        'date_recu' => 'datetime',
        'echeances' => 'datetime',
        'date_paiement' => 'datetime',
        'montant_achat' => 'decimal:2',
        'montant_vente' => 'decimal:2',
        'reception_cmr1_valide' => 'boolean',
        'reception_cmr2_valide' => 'boolean',
        'status_div' => 'boolean',
        'special_refrigerated' => 'boolean',
        'special_dangerous' => 'boolean',
        'special_fragile' => 'boolean',
        'intermediate_stops' => 'array',
    ];

    // Relationships
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'fournisseur_id');
    }

    // Keep the old relationship for backward compatibility
    public function fournisseurUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fournisseur_id');
    }

    public function sousTraitant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sous_traitant_id');
    }

    // Alias for sous_traitant to fix relationship call error
    public function sous_traitant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sous_traitant_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    // Tracking relationships
    public function vehicleTracking(): HasMany
    {
        return $this->hasMany(VehicleTracking::class);
    }

    public function driverLocations(): HasMany
    {
        return $this->hasMany(DriverLocation::class);
    }

    // Get latest vehicle tracking for this voyage
    public function latestVehicleTracking()
    {
        return $this->hasOne(VehicleTracking::class)->latest('tracked_at');
    }

    // Get latest driver location for this voyage
    public function latestDriverLocation()
    {
        return $this->hasOne(DriverLocation::class)->latest('located_at');
    }

    // Status constants
    const DOC_DRAFT = 'draft';
    const DOC_PUBLISHED = 'published';
    const DOC_ARCHIVED = 'archived';

    const DIV_CONFIRMED = true;
    const DIV_NOT_CONFIRMED = false;

    const VOYAGE_PENDING = 'pending';
    const VOYAGE_INITIAL = 'initial';
    const VOYAGE_IN_PROGRESS = 'in_progress';
    const VOYAGE_COMPLETED = 'completed';
    const VOYAGE_CANCELLED = 'cancelled';
    const VOYAGE_ARCHIVED = 'archived';

    // Main status constants (current system)
    const STATUS_INITIAL = 'initial';
    const STATUS_ATTRIBUE = 'attribue';
    const STATUS_RECU_ATTRIBUTION = 'recu_attribution';
    const STATUS_DECROCHAGE = 'decrochage';
    const STATUS_RECEPTION_CMR = 'reception_cmr';
    const STATUS_COMPLET = 'complet';

    // Business logic methods
    public function canBeAssigned(): bool
    {
        return $this->status === self::STATUS_INITIAL;
    }

    public function canValidateAttribution(): bool
    {
        return $this->status === self::STATUS_ATTRIBUE;
    }

    public function canValidateDecrochage(): bool
    {
        return $this->status === self::STATUS_RECU_ATTRIBUTION;
    }

    public function canValidateCmr(): bool
    {
        return $this->status === self::STATUS_DECROCHAGE;
    }

    public function isComplete(): bool
    {
        return $this->status === self::STATUS_COMPLET;
    }

    // Assign voyage to sous-traitant
    public function assignToSousTraitant(int $sousTraitantId): bool
    {
        if (!$this->canBeAssigned()) {
            return false;
        }

        return DB::transaction(function () use ($sousTraitantId) {
            $this->update([
                'sous_traitant_id' => $sousTraitantId,
                'status' => self::STATUS_ATTRIBUE,
            ]);

            // Create notification for the subcontractor
            \App\Models\Notification::create([
                'user_id' => $sousTraitantId,
                'voyage_id' => $this->id,
                'type' => 'voyage_assigned',
                'message' => "Nouveau voyage assigné: {$this->id_facture}",
                'data' => json_encode(['voyage_id' => $this->id])
            ]);

            return true;
        });
    }

    // Validate attribution by sous-traitant
    public function validateAttribution(): bool
    {
        if (!$this->canValidateAttribution()) {
            return false;
        }

        return $this->update(['status' => self::STATUS_RECU_ATTRIBUTION]);
    }

    // Validate decrochage
    public function validateDecrochage(): bool
    {
        if (!$this->canValidateDecrochage()) {
            return false;
        }

        return $this->update(['status' => self::STATUS_DECROCHAGE]);
    }

    // Validate CMR reception (parallel validation)
    public function validateCmrReception(string $type): bool
    {
        if (!$this->canValidateCmr()) {
            return false;
        }

        return DB::transaction(function () use ($type) {
            if ($type === 'cmr1') {
                $this->reception_cmr1_valide = true;
            } elseif ($type === 'cmr2') {
                $this->reception_cmr2_valide = true;
            } else {
                return false;
            }

            $this->save();

            // Check if both CMR validations are complete
            if ($this->reception_cmr1_valide && $this->reception_cmr2_valide) {
                $this->status = self::STATUS_COMPLET;
                $this->save();
            }

            return true;
        });
    }

    // Scopes for filtering
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBySousTraitant($query, int $sousTraitantId)
    {
        return $query->where('sous_traitant_id', $sousTraitantId);
    }

    public function scopeByDriver($query, int $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    // Scope for voyages with tracking data
    public function scopeWithTracking($query)
    {
        return $query->whereHas('vehicleTracking')
                    ->orWhereHas('driverLocations');
    }

    // Scope for active voyages (in progress)
    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_ATTRIBUE,
            self::STATUS_RECU_ATTRIBUTION,
            self::STATUS_DECROCHAGE
        ]);
    }

    public function scopeByFournisseur($query, int $fournisseurId)
    {
        return $query->where('fournisseur_id', $fournisseurId);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('date_recu', 'desc');
    }

    // Calculated attributes
    public function getBeneficeAttribute(): float
    {
        return $this->montant_vente - $this->montant_achat;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->echeances < now() && !$this->isComplete();
    }

    // Check if voyage has real-time tracking
    public function hasActiveTracking(): bool
    {
        return $this->vehicleTracking()
                    ->where('tracked_at', '>=', now()->subMinutes(60))
                    ->exists() ||
               $this->driverLocations()
                    ->where('located_at', '>=', now()->subMinutes(60))
                    ->exists();
    }

    // Get current location (vehicle or driver)
    public function getCurrentLocation()
    {
        $vehicleLocation = $this->latestVehicleTracking;
        $driverLocation = $this->latestDriverLocation;

        if (!$vehicleLocation && !$driverLocation) {
            return null;
        }

        if (!$vehicleLocation) {
            return $driverLocation;
        }

        if (!$driverLocation) {
            return $vehicleLocation;
        }

        // Return the most recent location
        return $vehicleLocation->tracked_at > $driverLocation->located_at 
            ? $vehicleLocation 
            : $driverLocation;
    }

    // Calculate estimated arrival time based on current location and destination
    public function getEstimatedArrival($destinationLat = null, $destinationLng = null)
    {
        $currentLocation = $this->getCurrentLocation();
        
        if (!$currentLocation || !$destinationLat || !$destinationLng) {
            return null;
        }

        // Simple calculation - in real implementation, you'd use a routing service
        $distance = $this->calculateDistance(
            $currentLocation->latitude,
            $currentLocation->longitude,
            $destinationLat,
            $destinationLng
        );

        // Assume average speed of 60 km/h
        $averageSpeed = 60;
        $estimatedHours = $distance / $averageSpeed;
        
        return now()->addHours($estimatedHours);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
