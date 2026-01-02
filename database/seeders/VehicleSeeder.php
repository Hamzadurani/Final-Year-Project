<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Vehicle::insert([
            [
                'type' => 'Bus',
                'model' => '34-seater Coach',
                'capacity' => '34 Passengers',
                'daily_rate' => 450,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Car',
                'model' => 'Toyota Camry',
                'capacity' => '5 Passengers',
                'daily_rate' => 180,
                'status' => 'booked',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
