<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    public function run()
    {
        Ticket::create([
            'reservation_id' => 1,
            'ticket_number' => 'R-9087',
            'trip_id' => 'TRIP-15',
            'date' => '2025-05-08',
            'departure_time' => '07:30:00',
            'arrival_time' => '08:05:00',
        ]);
    }
}
