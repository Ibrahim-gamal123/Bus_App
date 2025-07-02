<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;

class BusSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Bus::create([
                'bus_number' => 'BUS-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'bus_seats' => 50,
                'bus_type' => 'AC',
                'driver_id' => 1,
                'route_id' => 1,
                'bus_stop_id' => 1,
                'status' => 'active'
            ]);
        }
    }
}
