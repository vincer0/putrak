<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job extends Model
{
    protected $casts = [
        'scheduled_date' => 'date',
        'scheduled_time' => 'datetime:H:i',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'hours_worked' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];
    protected $fillable = [
        'job_number',
        'customer_id',
        'customer_location_id',
        'truck_id',
        'driver_id',
        'service_type_id',
        'scheduled_date',
        'scheduled_time',
        'job_address',
        'job_city',
        'job_state',
        'job_zip',
        'job_description',
        'status',
        'started_at',
        'completed_at',
        'gallons_pumped',
        'hours_worked',
        'total_amount',
        'notes',
    ];
    protected $table = 'service_jobs';

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the customer location for this job.
     */
    public function customerLocation(): BelongsTo
    {
        return $this->belongsTo(CustomerLocation::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class);
    }
}
