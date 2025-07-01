<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;

class ReservationSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 11; $i++) {
            \App\Models\Reservation::create([
                'user_id' => 1,
                'bus_id' => 1,
                'seat_id' => $i,
                'ticket_number' => 'TICKET-100' . ($i-1),
                'date' => '2025-07-01',
                'departure_time' => '07:30:00',
                'arrival_time' => '09:00:00',
                'trip_id' => 'TRIP-1',
            ]);
        }
    }
}
