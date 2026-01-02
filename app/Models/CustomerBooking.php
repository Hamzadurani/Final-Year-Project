<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'phone_number',
        'email',
        'vehicle_type',
        'distance',
        'capacity',
        'frequency',
        'air_conditioned',
        'driver_option',
        'pickup_location',
        'dropoff_location',
        'pickup_date',
        'return_date',
        'special_requirements',
        'status',
        'total_price',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'return_date' => 'date',
        'total_price' => 'decimal:2',
        'distance' => 'integer',
    ];
}