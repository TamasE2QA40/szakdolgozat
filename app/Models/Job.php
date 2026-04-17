<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job extends Model
{
    protected $table = 'service_jobs';

    protected $casts = [
        'scheduled_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    protected $fillable = [
        'service_request_id', 'vehicle_id', 'customer_id', 'mechanic_id',
        'scheduled_at', 'status', 'estimated_time_bucket', 'work_description', 'mileage', 'total_amount', 'closed_at', 
    ];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'service_request_id');
    }

     public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
