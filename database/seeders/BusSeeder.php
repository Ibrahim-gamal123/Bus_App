<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;

class BusSeeder extends Seeder
{
    public function run()
    {
        Bus::create([
            'bus_number' => 'BUS-101',
            'bus_seats' => 50,
            'bus_type' => 'AC',
            'driver_id' => 1,
            'route_id' => 1,
            'bus_stop_id' => 1,
            'status' => 'active'
        ]);

      
    }
}
