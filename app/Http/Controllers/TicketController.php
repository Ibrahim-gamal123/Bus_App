<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // ✅ عرض كل التذاكر
    public function index()
    {
        return response()->json(Ticket::with('reservation')->get());
    }

    // ✅ إنشاء تذكرة جديدة
   

    // ✅ عرض تذكرة محددة بتفاصيلها
    public function show($id)
    {
        $ticket = Ticket::with([
            'reservation.user',
            'reservation.bus.route',
            'reservation.seat'
        ])->find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        return response()->json([
            'name' => $ticket->reservation->user->name,
            'ticket_number' => $ticket->ticket_number,
            'trip_id' => $ticket->trip_id,
            'booking_date' => $ticket->date,
            'bus_number' => $ticket->reservation->bus->bus_number,
            'bus_type' => $ticket->reservation->bus->bus_type,
            'seat_number' => optional($ticket->reservation->seat)->id,
            'from' => $ticket->reservation->bus->route->start_destination,
            'to' => $ticket->reservation->bus->route->end_destination,
            'total_distance' => $ticket->reservation->bus->route->total_distance . ' km',
            'departure_time' => $ticket->departure_time,
            'arrival_time' => $ticket->arrival_time,
        ]);
    }


    // ✅ حذف التذكرة
    public function destroy($id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        $ticket->delete();

        return response()->json(['message' => 'Ticket deleted successfully!']);
    }
}
