<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seat;

class SeatSeeder extends Seeder
{
    public function run()
    {
        Seat::create([
            'status' => 'available',
        ]);

        Seat::create([
            'status' => 'reserved',
        ]);

        Seat::create([
            'status' => 'available',
        ]);

        Seat::create([
            'status' => 'reserved',
        ]);

        Seat::create([
            'status' => 'available',
        ]);
    }
}
