<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleTracking extends Model
{
    use HasFactory;

    protected $table = 'vehicle_tracking';

    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'voyage_id',
        'latitude',
        'longitude',
        'altitude',
        'speed',
        'heading',
        'accuracy',
        'engine_status',
        'fuel_level',
        'odometer',
        'sensor_data',
        'tracked_at',
        'tracking_source',
        'is_valid',
        'notes',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'altitude' => 'decimal:2',
        'speed' => 'decimal:2',
        'heading' => 'decimal:2',
        'accuracy' => 'decimal:2',
        'fuel_level' => 'decimal:2',
        'odometer' => 'decimal:2',
        'sensor_data' => 'array',
        'tracked_at' => 'datetime',
        'is_valid' => 'boolean',
    ];

    // Engine status constants
    const ENGINE_ON = 'on';
    const ENGINE_OFF = 'off';
    const ENGINE_IDLE = 'idle';

    // Tracking source constants
    const SOURCE_GPS = 'gps';
    const SOURCE_MANUAL = 'manual';
    const SOURCE_ESTIMATED = 'estimated';

    /**
     * Get the vehicle being tracked
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the driver associated with this tracking record
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Get the voyage associated with this tracking record
     */
    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    /**
     * Check if the vehicle is currently moving
     */
    public function isMoving(): bool
    {
        return $this->speed > 0;
    }

    /**
     * Check if the engine is running
     */
    public function isEngineRunning(): bool
    {
        return in_array($this->engine_status, [self::ENGINE_ON, self::ENGINE_IDLE]);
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
     * Scope for recent tracking data
     */
    public function scopeRecent($query, $minutes = 60)
    {
        return $query->where('tracked_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * Scope for valid tracking data
     */
    public function scopeValid($query)
    {
        return $query->where('is_valid', true);
    }

    /**
     * Scope for a specific vehicle
     */
    public function scopeForVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * Scope for a specific driver
     */
    public function scopeForDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    /**
     * Scope for a specific voyage
     */
    public function scopeForVoyage($query, $voyageId)
    {
        return $query->where('voyage_id', $voyageId);
    }

    /**
     * Scope for moving vehicles
     */
    public function scopeMoving($query)
    {
        return $query->where('speed', '>', 0);
    }

    /**
     * Scope for stationary vehicles
     */
    public function scopeStationary($query)
    {
        return $query->where('speed', '<=', 0);
    }
}
