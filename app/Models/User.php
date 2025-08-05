<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'status',
        'license_number',
        'license_type',
        'license_issued',
        'license_expiry',
        'date_of_birth',
        'nationality',
        'address',
        'city',
        'postal_code',
        'hire_date',
        'employment_type',
        'experience_years',
        'hourly_rate',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'notes',
        'certifications',
        'rating',
        'email_verified_at',
        'subcontractor_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $with = ['role'];

    protected $appends = ['role_name'];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Voyages where user is fournisseur
    public function voyagesFournisseur(): HasMany
    {
        return $this->hasMany(Voyage::class, 'fournisseur_id');
    }

    // Voyages where user is sous-traitant
    public function voyagesSousTraitant(): HasMany
    {
        return $this->hasMany(Voyage::class, 'sous_traitant_id');
    }

    // Voyages where user is driver
    public function voyagesDriver(): HasMany
    {
        return $this->hasMany(Voyage::class, 'driver_id');
    }

    // Attachments uploaded by user
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    // Subcontractor relationships
    public function subcontractorDrivers(): HasMany
    {
        return $this->hasMany(SubcontractorDriver::class, 'subcontractor_id');
    }

    public function driverAssignments(): HasMany
    {
        return $this->hasMany(SubcontractorDriver::class, 'driver_id');
    }

    // Get active drivers for this subcontractor
    public function activeDrivers()
    {
        return $this->belongsToMany(User::class, 'subcontractor_drivers', 'subcontractor_id', 'driver_id')
                    ->wherePivot('status', SubcontractorDriver::STATUS_ACTIVE)
                    ->wherePivot('end_date', null)
                    ->orWherePivot('end_date', '>', now());
    }

    // Get current subcontractor for this driver
    public function currentSubcontractor()
    {
        return $this->belongsToMany(User::class, 'subcontractor_drivers', 'driver_id', 'subcontractor_id')
                    ->wherePivot('status', SubcontractorDriver::STATUS_ACTIVE)
                    ->wherePivot('end_date', null)
                    ->orWherePivot('end_date', '>', now())
                    ->first();
    }

    // Vehicles owned by this subcontractor (legacy relationship)
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'subcontractor_id');
    }

    // Vehicles owned by this subcontractor (new owner_type/owner_id relationship)
    public function ownedVehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'owner_id')
                    ->where('owner_type', Vehicle::OWNER_SUBCONTRACTOR);
    }

    // Drivers working for this subcontractor
    public function drivers(): HasMany
    {
        return $this->hasMany(User::class, 'subcontractor_id');
    }

    // All voyages assigned to this subcontractor
    public function assignedVoyages(): HasMany
    {
        return $this->voyagesSousTraitant();
    }

    // Driver location tracking
    public function driverLocations(): HasMany
    {
        return $this->hasMany(DriverLocation::class, 'driver_id');
    }

    // Get latest driver location
    public function latestLocation()
    {
        return $this->hasOne(DriverLocation::class, 'driver_id')->latest('located_at');
    }

    // Accessor for role_name attribute
    public function getRoleNameAttribute(): ?string
    {
        return $this->role ? $this->role->name : null;
    }

    // Helper methods for role checking
    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === 'admin';
    }

    public function isDriver(): bool
    {
        return $this->role && in_array($this->role->name, ['driver', 'sous_traitant']);
    }

    public function isSousTraitant(): bool
    {
        return $this->role && $this->role->name === 'sous_traitant';
    }

    public function isSubcontractor(): bool
    {
        return $this->isSousTraitant();
    }

    // Scope for filtering by role
    public function scopeByRole($query, string $roleName)
    {
        return $query->whereHas('role', function ($q) use ($roleName) {
            $q->where('name', $roleName);
        });
    }
}
