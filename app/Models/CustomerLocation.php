<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerLocation extends Model
{
    use HasFactory;

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];
    protected $fillable = [
        'customer_id',
        'name',
        'location_type',
        'address',
        'city',
        'state',
        'zip_code',
        'latitude',
        'longitude',
        'notes',
        'is_active',
    ];

    /**
     * Get the customer that owns this location.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the full address as a single string.
     */
    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, {$this->city}, {$this->state} {$this->zip_code}";
    }

    /**
     * Scope to get only active locations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by location type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('location_type', $type);
    }

    /**
     * Get all service jobs for this location.
     */
    public function serviceJobs(): HasMany
    {
        return $this->hasMany(Job::class, 'customer_location_id');
    }
}
