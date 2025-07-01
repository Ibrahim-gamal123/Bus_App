<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BusController extends Controller
{
    /**
     * Display a listing of the buses.
     */
    public function index()
    {
        $buses = Bus::all();
        return response()->json(['buses' => $buses], 200);
    }

    /**
     * Store a newly created bus in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bus_number' => 'required|string|max:255|unique:buses',
            'bus_image' => 'required|image|mimes:jpg,jpeg,png',
            'bus_seats' => 'required|integer|min:1',
            'bus_type' => 'required|string',
            'driver_id' => 'required|exists:drivers,id',
            'route_id' => 'required|exists:routes,id',
            'bus_stop_id' => 'nullable|exists:bus_stops,id',
            'status' => 'required|string|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $bus = Bus::create($validator->validated());

        return response()->json(['bus' => $bus, 'message' => 'Bus created successfully'], 201);
    }

    /**
     * Display the specified bus.
     */
    public function show($id)
    {
        $bus = Bus::with('route')->find($id);

        if (!$bus) {
            return response()->json(['error' => 'Bus not found'], 404);
        }

        $busData = $bus->toArray();
        $busData['leaving_time'] = $bus->route->leaving_time ?? null;
        $busData['arrival_time'] = $bus->route->arrival_time ?? null;

        return response()->json(['bus' => $busData], 200);
    }

    /**
     * Update the specified bus in storage.
     */
    public function update(Request $request, $id)
    {
        $bus = Bus::find($id);

        if (!$bus) {
            return response()->json(['error' => 'Bus not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'bus_number' => 'sometimes|string|max:255|unique:buses,bus_number,' . $id,
            'bus_image' => 'nullable|string',
            'bus_seats' => 'sometimes|integer|min:1',
            'bus_type' => 'sometimes|string',
            'driver_id' => 'sometimes|exists:drivers,id',
            'route_id' => 'sometimes|exists:routes,id',
            'bus_stop_id' => 'nullable|exists:bus_stops,id',
            'status' => 'sometimes|string|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $bus->update($validator->validated());

        return response()->json(['bus' => $bus, 'message' => 'Bus updated successfully'], 200);
    }

    /**
     * Remove the specified bus from storage.
     */
    public function destroy($id)
    {
        $bus = Bus::find($id);

        if (!$bus) {
            return response()->json(['error' => 'Bus not found'], 404);
        }

        $bus->delete();

        return response()->json(['message' => 'Bus deleted successfully'], 200);
    }
}
