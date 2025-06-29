<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BusStop;

class BusStopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BusStop::create([
            'stop_point' => 'Main Gate',
            'location' => 'Downtown',
            'route_id' => 1
        ]);    }
}
