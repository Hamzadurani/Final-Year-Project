<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vehicle;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'model',
        'capacity',
        'daily_rate',
        'image',
        'icon',
        'feature1',
        'feature2',
        'feature3',
        'feature4',
        'description',
        'status',
    ];
}
