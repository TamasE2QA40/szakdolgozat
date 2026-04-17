<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


class ServiceRequest extends Model
{
    protected $fillable = [
        'vehicle_id', 'customer_id', 'issue_description', 'preferred_from',
        'preferred_to', 'status', 'converted_job_id', 'rejected_reason', 
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function job(): HasOne
    {
        return $this->hasOne(Job::class, 'service_request_id');
    }
}
