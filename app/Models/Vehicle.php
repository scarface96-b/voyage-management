<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'registration_number',
        'license_plate',
        'type',
        'brand',
        'model',
        'year',
        'capacity',
        'status',
        'subcontractor_id',
        'owner_type',
        'owner_id',
        'gps_enabled',
        'gps_device_id',
        'last_location_update',
        'fuel_type',
        'mileage',
        'last_maintenance',
        'next_maintenance',
        'insurance_expiry',
        'notes',
    ];

    protected $casts = [
        'year' => 'integer',
        'capacity' => 'decimal:2',
        'mileage' => 'integer',
        'gps_enabled' => 'boolean',
        'last_location_update' => 'datetime',
        'last_maintenance' => 'date',
        'next_maintenance' => 'date',
        'insurance_expiry' => 'date',
    ];

    // Status constants
    const STATUS_AVAILABLE = 'available';
    const STATUS_IN_USE = 'in_use';
    const STATUS_MAINTENANCE = 'maintenance';
    const STATUS_OUT_OF_SERVICE = 'out_of_service';

    // Type constants
    const TYPE_TRUCK = 'truck';
    const TYPE_VAN = 'van';
    const TYPE_TRAILER = 'trailer';
    const TYPE_SEMI_TRAILER = 'semi_trailer';

    // Fuel type constants
    const FUEL_DIESEL = 'diesel';
    const FUEL_GASOLINE = 'gasoline';
    const FUEL_ELECTRIC = 'electric';
    const FUEL_HYBRID = 'hybrid';

    // Owner type constants
    const OWNER_COMPANY = 'company';
    const OWNER_CLIENT = 'client';
    const OWNER_SUBCONTRACTOR = 'subcontractor';

    /**
     * Get the voyages for this vehicle
     */
    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class);
    }

    /**
     * Get the subcontractor that owns this vehicle
     */
    public function subcontractor()
    {
        return $this->belongsTo(User::class, 'subcontractor_id');
    }

    /**
     * Get the owner of this vehicle (polymorphic relationship)
     */
    public function owner()
    {
        switch ($this->owner_type) {
            case self::OWNER_CLIENT:
                return $this->belongsTo(Client::class, 'owner_id');
            case self::OWNER_SUBCONTRACTOR:
                return $this->belongsTo(User::class, 'owner_id');
            case self::OWNER_COMPANY:
            default:
                return null; // Company vehicles don't have a specific owner record
        }
    }

    /**
     * Get the client owner (if vehicle belongs to a client)
     */
    public function clientOwner()
    {
        return $this->belongsTo(Client::class, 'owner_id');
    }

    /**
     * Get the user owner (if vehicle belongs to a subcontractor)
     */
    public function userOwner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the tracking records for this vehicle
     */
    public function trackingRecords(): HasMany
    {
        return $this->hasMany(VehicleTracking::class);
    }

    /**
     * Get the latest tracking record
     */
    public function latestTracking()
    {
        return $this->hasOne(VehicleTracking::class)->latest('tracked_at');
    }

    /**
     * Get recent tracking records
     */
    public function recentTracking($minutes = 60)
    {
        return $this->hasMany(VehicleTracking::class)
                    ->where('tracked_at', '>=', now()->subMinutes($minutes))
                    ->orderBy('tracked_at', 'desc');
    }

    /**
     * Check if vehicle is available for assignment
     */
    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    /**
     * Check if GPS tracking is enabled
     */
    public function hasGpsEnabled(): bool
    {
        return $this->gps_enabled;
    }

    /**
     * Check if vehicle has recent location data
     */
    public function hasRecentLocation($minutes = 60): bool
    {
        return $this->last_location_update && 
               $this->last_location_update >= now()->subMinutes($minutes);
    }

    /**
     * Get current location from latest tracking record
     */
    public function getCurrentLocation()
    {
        return $this->latestTracking;
    }

    /**
     * Check if maintenance is due soon
     */
    public function isMaintenanceDue(): bool
    {
        return $this->next_maintenance && $this->next_maintenance <= now()->addDays(30);
    }

    /**
     * Check if insurance is expiring soon
     */
    public function isInsuranceExpiring(): bool
    {
        return $this->insurance_expiry && $this->insurance_expiry <= now()->addDays(30);
    }

    /**
     * Get vehicle age in years
     */
    public function getAgeAttribute(): int
    {
        return $this->year ? now()->year - $this->year : 0;
    }

    /**
     * Scope for available vehicles
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    /**
     * Scope for vehicles needing maintenance
     */
    public function scopeMaintenanceDue($query)
    {
        return $query->where('next_maintenance', '<=', now()->addDays(30))
                    ->where('status', '!=', self::STATUS_OUT_OF_SERVICE);
    }

    /**
     * Scope for vehicles with GPS enabled
     */
    public function scopeWithGps($query)
    {
        return $query->where('gps_enabled', true);
    }

    /**
     * Scope for vehicles belonging to a subcontractor
     */
    public function scopeForSubcontractor($query, $subcontractorId)
    {
        return $query->where('subcontractor_id', $subcontractorId);
    }

    /**
     * Scope for vehicles with recent location updates
     */
    public function scopeWithRecentLocation($query, $minutes = 60)
    {
        return $query->where('last_location_update', '>=', now()->subMinutes($minutes));
    }

    /**
     * Scope for company vehicles
     */
    public function scopeCompanyVehicles($query)
    {
        return $query->where('owner_type', self::OWNER_COMPANY);
    }

    /**
     * Scope for client vehicles
     */
    public function scopeClientVehicles($query)
    {
        return $query->where('owner_type', self::OWNER_CLIENT);
    }

    /**
     * Scope for subcontractor vehicles
     */
    public function scopeSubcontractorVehicles($query)
    {
        return $query->where('owner_type', self::OWNER_SUBCONTRACTOR);
    }

    /**
     * Scope for vehicles owned by a specific client
     */
    public function scopeOwnedByClient($query, $clientId)
    {
        return $query->where('owner_type', self::OWNER_CLIENT)
                    ->where('owner_id', $clientId);
    }

    /**
     * Scope for vehicles owned by a specific subcontractor
     */
    public function scopeOwnedBySubcontractor($query, $subcontractorId)
    {
        return $query->where('owner_type', self::OWNER_SUBCONTRACTOR)
                    ->where('owner_id', $subcontractorId);
    }

    /**
     * Get display name with owner information
     */
    public function getDisplayNameAttribute(): string
    {
        $ownerInfo = '';
        switch ($this->owner_type) {
            case self::OWNER_CLIENT:
                $client = $this->clientOwner;
                $ownerInfo = $client ? " (Client: {$client->name})" : ' (Client)';
                break;
            case self::OWNER_SUBCONTRACTOR:
                $user = $this->userOwner;
                $ownerInfo = $user ? " (Sous-traitant: {$user->name})" : ' (Sous-traitant)';
                break;
            case self::OWNER_COMPANY:
                $ownerInfo = ' (Entreprise)';
                break;
        }
        
        return $this->name . $ownerInfo;
    }
}
