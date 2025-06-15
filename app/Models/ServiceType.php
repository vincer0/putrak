<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceType extends Model
{
    protected $casts = [
        'base_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    protected $fillable = [
        'name',
        'description',
        'base_rate',
        'rate_type',
        'is_active',
    ];

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }
}
