<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // $this->call([    

        $this->call([
            UserSeeder::class,
            DriverSeeder::class,
            RouteSeeder::class,
            BusStopSeeder::class,
            BusSeeder::class,
            ScheduleSeeder::class,
            SeatSeeder::class,
            GarageSeeder::class,
            ReservationSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
