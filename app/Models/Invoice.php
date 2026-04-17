<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoices';

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    protected $fillable = [
        'job_id', 'invoice_number', 'issued_at', 'total_amount', 'currency', 'customer_name',
        'customer_email', 'customer_phone', 'vehicle_number_plate', 'work_description_snapshot', 'mileage_snapshot',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
