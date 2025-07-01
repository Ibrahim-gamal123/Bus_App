<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seat;

class SeatSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 11; $i++) {
            \App\Models\Seat::create([
                'status' => 'available',
                'bus_id' => 1
            ]);
        }
    }
}
