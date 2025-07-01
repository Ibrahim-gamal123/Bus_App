<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    // ✅ جلب جميع الجداول الزمنية
    public function index()
    {
        $schedules = \App\Models\Schedule::with(['bus', 'route'])->get();
        $result = [];
        foreach ($schedules as $schedule) {
            $bus = $schedule->bus;
            $route = $schedule->route;
            $availableSeats = $bus->seats()->where('status', 'available')->count();
            $result[] = [
                'bus_type' => $bus->bus_type == 'AC' ? 'Student Bus' : 'Doctor Bus',
                'garage' => 'Garage Num. ' . $bus->id . ' ➔' . ($route->end_destination ?? ''),
                'departure_time' => date('g:i A', strtotime($schedule->departure_time)),
                'available_seats' => $availableSeats . ' Seat available',
            ];
        }
        return response()->json($result, 200);
    }

    // ✅ إنشاء جدول زمني جديد
    public function store(Request $request)
    {
        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:routes,id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
        ]);

        $schedule = Schedule::create($request->all());

        return response()->json($schedule, 201);
    }

    // ✅ عرض جدول زمني معين
    public function show($id)
    {
        $schedule = Schedule::find($id);

        if (!$schedule) {
            return response()->json(['message' => 'Schedule not found'], 404);
        }

        return response()->json($schedule, 200);
    }

    // ✅ تحديث جدول زمني معين
    public function update(Request $request, $id)
    {
        $schedule = Schedule::find($id);

        if (!$schedule) {
            return response()->json(['message' => 'Schedule not found'], 404);
        }

        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:routes,id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
        ]);

        $schedule->update($request->all());

        return response()->json($schedule, 200);
    }

    // ✅ حذف جدول زمني معين
    public function destroy($id)
    {
        $schedule = Schedule::find($id);

        if (!$schedule) {
            return response()->json(['message' => 'Schedule not found'], 404);
        }

        $schedule->delete();

        return response()->json(['message' => 'Schedule deleted successfully'], 200);
    }
}
