<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    protected $casts = [
        'license_expiry' => 'date',
        'endorsements' => 'array',
        'hourly_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    protected $fillable = [
        'name',
        'email',
        'phone',
        'license_number',
        'license_expiry',
        'cdl_class',
        'endorsements',
        'hourly_rate',
        'is_active',
        'notes',
    ];

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }
}
