<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Helper methods for role checking
    public static function admin(): self
    {
        return cache()->remember('role.admin', 3600, function () {
            return self::where('name', 'admin')->first();
        });
    }

    public static function driver(): self
    {
        return cache()->remember('role.driver', 3600, function () {
            return self::where('name', 'driver')->first();
        });
    }
}
