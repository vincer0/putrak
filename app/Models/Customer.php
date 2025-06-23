<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'credit_limit',
        'payment_terms',
        'is_active',
        'notes',
    ];

    /**
     * Get only active locations for this customer.
     */
    public function activeLocations(): HasMany
    {
        return $this->hasMany(CustomerLocation::class)->where('is_active', true);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    /**
     * Get all locations for this customer.
     */
    public function locations(): HasMany
    {
        return $this->hasMany(CustomerLocation::class);
    }

    /**
     * Get locations by type.
     */
    public function locationsByType(string $type): HasMany
    {
        return $this->hasMany(CustomerLocation::class)->where('location_type', $type);
    }
}
