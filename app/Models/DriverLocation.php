<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'vehicle_id',
        'voyage_id',
        'latitude',
        'longitude',
        'accuracy',
        'status',
        'duty_status',
        'located_at',
        'status_changed_at',
        'location_source',
        'metadata',
        'notes',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'accuracy' => 'decimal:2',
        'located_at' => 'datetime',
        'status_changed_at' => 'datetime',
        'metadata' => 'array',
    ];

    // Driver status constants
    const STATUS_AVAILABLE = 'available';
    const STATUS_DRIVING = 'driving';
    const STATUS_LOADING = 'loading';
    const STATUS_UNLOADING = 'unloading';
    const STATUS_BREAK = 'break';
    const STATUS_OFFLINE = 'offline';

    // Duty status constants (for compliance with driving regulations)
    const DUTY_ON_DUTY = 'on_duty';
    const DUTY_OFF_DUTY = 'off_duty';
    const DUTY_DRIVING = 'driving';
    const DUTY_SLEEPER_BERTH = 'sleeper_berth';

    // Location source constants
    const SOURCE_MOBILE = 'mobile';
    const SOURCE_GPS_DEVICE = 'gps_device';
    const SOURCE_MANUAL = 'manual';

    /**
     * Get the driver for this location
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Get the vehicle associated with this location
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the voyage associated with this location
     */
    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    /**
     * Check if the driver is currently available
     */
    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    /**
     * Check if the driver is currently driving
     */
    public function isDriving(): bool
    {
        return $this->status === self::STATUS_DRIVING;
    }

    /**
     * Check if the driver is on duty
     */
    public function isOnDuty(): bool
    {
        return in_array($this->duty_status, [
            self::DUTY_ON_DUTY,
            self::DUTY_DRIVING
        ]);
    }

    /**
     * Get the distance from another point
     */
    public function distanceFrom($latitude, $longitude): float
    {
        return $this->calculateDistance(
            $this->latitude,
            $this->longitude,
            $latitude,
            $longitude
        );
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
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

    /**
     * Scope for recent locations
     */
    public function scopeRecent($query, $minutes = 60)
    {
        return $query->where('located_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * Scope for available drivers
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    /**
     * Scope for driving drivers
     */
    public function scopeDriving($query)
    {
        return $query->where('status', self::STATUS_DRIVING);
    }

    /**
     * Scope for on-duty drivers
     */
    public function scopeOnDuty($query)
    {
        return $query->whereIn('duty_status', [
            self::DUTY_ON_DUTY,
            self::DUTY_DRIVING
        ]);
    }

    /**
     * Scope for a specific driver
     */
    public function scopeForDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    /**
     * Scope for a specific vehicle
     */
    public function scopeForVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * Scope for a specific voyage
     */
    public function scopeForVoyage($query, $voyageId)
    {
        return $query->where('voyage_id', $voyageId);
    }

    /**
     * Get the latest location for each driver
     */
    public function scopeLatestForEachDriver($query)
    {
        return $query->whereIn('id', function ($subQuery) {
            $subQuery->selectRaw('MAX(id)')
                    ->from('driver_locations')
                    ->groupBy('driver_id');
        });
    }
}
