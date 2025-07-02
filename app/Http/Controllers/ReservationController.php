<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    /**
     * ✅ عرض جميع الحجوزات
     */
    
    public function index()
    {
        return response()->json(Reservation::with(['user', 'bus'])->get(), 200);
    }

    /**
     * ✅ إنشاء حجز جديد 
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bus_id' => 'required|exists:buses,id',
            'user_id' => 'required|exists:users,id',
            'seat_id' => 'required|exists:seats,id',
            'date' => 'required|date',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'trip_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // تحقق من أن المقعد غير محجوز لنفس الرحلة والتاريخ
        $seatTaken = Reservation::where('seat_id', $request->seat_id)
            ->where('bus_id', $request->bus_id)
            ->where('date', $request->date)
            ->where('departure_time', $request->departure_time)
            ->where('arrival_time', $request->arrival_time)
            ->where('trip_id', $request->trip_id)
            ->exists();
        if ($seatTaken) {
            return response()->json(['message' => 'This seat is already booked for this trip!'], 409);
        }

        // تحديث حالة المقعد إلى reserved
        $seat = \App\Models\Seat::find($request->seat_id);
        $seat->status = 'reserved';
        $seat->save();

        $reservation = Reservation::create([
            'bus_id' => $request->bus_id,
            'user_id' => $request->user_id,
            'seat_id' => $request->seat_id,
            'ticket_number' => 'TICKET-' . strtoupper(uniqid()),
            'date' => $request->date,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'trip_id' => $request->trip_id,
        ]);

        // إنشاء التذكرة وربطها بالحجز
        \App\Models\Ticket::create([
            'reservation_id' => $reservation->id,
            'ticket_number' => $reservation->ticket_number,
            'trip_id' => $reservation->trip_id,
            'date' => $reservation->date,
            'departure_time' => $reservation->departure_time,
            'arrival_time' => $reservation->arrival_time,
        ]);

        // تجهيز بيانات التذكرة كما في التصميم
        $reservation = Reservation::with(['user', 'bus.route', 'seat'])->find($reservation->id);
        $ticket = [
            'name' => $reservation->user->name ?? '',
            'ticket_number' => $reservation->ticket_number,
            'trip_id' => $reservation->trip_id,
            'booking_date' => $reservation->date,
            'bus_number' => $reservation->bus->bus_number ?? '',
            'bus_type' => $reservation->bus->bus_type ?? '',
            'seat_number' => $reservation->seat->id ?? '',
            'from' => $reservation->bus->route->start_destination ?? '',
            'to' => $reservation->bus->route->end_destination ?? '',
            'total_distance' => ($reservation->bus->route->total_distance ?? '') . ' km',
            'departure_time' => $reservation->departure_time,
            'arrival_time' => $reservation->arrival_time,
        ];

        return response()->json([
            'message' => 'Reservation created successfully!',
            'ticket' => $ticket
        ], 201);
    }

    /**
     * ✅ عرض تفاصيل حجز معين
     */
    public function show($id)
    {
        $reservation = Reservation::with(['user', 'bus'])->find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        $ticket = [
            'passenger_name' => $reservation->user->name ?? '',
            'ticket_number' => $reservation->ticket_number,
            'trip_id' => $reservation->trip_id,
            'booking_date' => $reservation->created_at->format('Y-m-d'),
            'bus_type' => $reservation->bus->type ?? '',
            'seat_number' => $reservation->seat->id ?? '',
            'from' => $reservation->bus->start_point ?? '',
            'to' => $reservation->bus->end_point ?? '',
            'departure_time' => $reservation->departure_time,
            'arrival_time' => $reservation->arrival_time,
            'total_distance' => $reservation->bus->distance ?? '',
        ];

        return response()->json(['ticket' => $ticket], 200);
    }

    /**
     * ✅ تحديث بيانات الحجز
     */
    public function update(Request $request, $id)
    {
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'bus_id' => 'sometimes|exists:buses,id',
            'user_id' => 'sometimes|exists:users,id',
            'date' => 'sometimes|date',
            'departure_time' => 'sometimes|date_format:H:i',
            'arrival_time' => 'sometimes|date_format:H:i|after:departure_time',
            'trip_id' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reservation->update($request->all());

        return response()->json([
            'message' => 'Reservation updated successfully!',
            'reservation' => $reservation->load(['user', 'bus'])
        ], 200);
    }

    /**
     * ✅ حذف الحجز
     */
    public function destroy($id)
    {
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        $reservation->delete();

        return response()->json(['message' => 'Reservation deleted successfully!'], 200);
    }
}
