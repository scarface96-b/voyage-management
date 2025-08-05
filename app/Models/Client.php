<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'type',
        'company',
        'address',
        'city',
        'postal_code',
        'country',
        'tax_number',
        'status',
        'credit_limit',
        'payment_terms',
        'preferred_contact',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'payment_terms' => 'integer',
    ];

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_SUSPENDED = 'suspended';

    // Type constants
    const TYPE_INDIVIDUAL = 'individual';
    const TYPE_COMPANY = 'company';

    // Contact preference constants
    const CONTACT_EMAIL = 'email';
    const CONTACT_PHONE = 'phone';
    const CONTACT_SMS = 'sms';

    /**
     * Get the user associated with this client
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the interactions for this client
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    /**
     * Get the voyages for this client
     */
    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class, 'fournisseur_id');
    }

    /**
     * Get the vehicles owned by this client
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'owner_id')->where('owner_type', 'client');
    }

    /**
     * Check if client is active
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Get client's full address
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->postal_code,
            $this->country
        ]);
        
        return implode(', ', $parts);
    }

    /**
     * Get client's display name (company or individual name)
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->type === self::TYPE_COMPANY && $this->company 
            ? $this->company 
            : $this->name;
    }

    /**
     * Get client's initials for avatar
     */
    public function getInitialsAttribute(): string
    {
        $name = $this->display_name;
        $words = explode(' ', $name);
        
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        
        return strtoupper(substr($name, 0, 2));
    }

    /**
     * Scope for active clients
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope for company clients
     */
    public function scopeCompanies($query)
    {
        return $query->where('type', self::TYPE_COMPANY);
    }

    /**
     * Scope for individual clients
     */
    public function scopeIndividuals($query)
    {
        return $query->where('type', self::TYPE_INDIVIDUAL);
    }
}
