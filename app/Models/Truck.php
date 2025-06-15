<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Truck extends Model
{
    use HasFactory;

    // ...existing code...
    protected $fillable = [
        'truck_number',
        'license_plate',
        'make',
        'model',
        'year',
        'tank_capacity',
        'hourly_rate',
        'status',
        'notes',
    ];

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }
}
