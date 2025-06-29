<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    public function run()
    {
        Route::create([
            'start_destination' => 'Cairo University',
            'end_destination' => '6th of October City',
            'total_distance' => 25,
            'leaving_time' => '07:30:00',
            'arrival_time' => '08:30:00'
        ]);

        Route::create([
            'start_destination' => 'Ain Shams University',
            'end_destination' => 'Nasr City',
            'total_distance' => 15,
            'leaving_time' => '08:00:00',
            'arrival_time' => '08:45:00'
        ]);

        Route::create([
            'start_destination' => 'Helwan University',
            'end_destination' => 'Maadi',
            'total_distance' => 10,
            'leaving_time' => '07:45:00',
            'arrival_time' => '08:20:00'
        ]);
    }
}
