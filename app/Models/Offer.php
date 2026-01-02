<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'discount_percentage',
        'price',
        'start_date',
        'end_date',
        'image',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'price' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
