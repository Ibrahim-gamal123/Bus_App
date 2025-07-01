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
            'ticket_number' => 'TICKET-1000',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);
        Ticket::create([
            'reservation_id' => 2,
            'ticket_number' => 'TICKET-1001',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 3,
            'ticket_number' => 'TICKET-1002',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 4,
            'ticket_number' => 'TICKET-1003',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 5,
            'ticket_number' => 'TICKET-1004',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 6,
            'ticket_number' => 'TICKET-1005',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 7,
            'ticket_number' => 'TICKET-1006',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 8,
            'ticket_number' => 'TICKET-1007',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 9,
            'ticket_number' => 'TICKET-1008',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 10,
            'ticket_number' => 'TICKET-1009',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);Ticket::create([
            'reservation_id' => 11,
            'ticket_number' => 'TICKET-1010',
            'trip_id' => 'TRIP-1',
            'date' => '2025-07-01',
            'departure_time' => '07:30:00',
            'arrival_time' => '09:00:00',
        ]);
    }
}
