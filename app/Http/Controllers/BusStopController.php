<?php

namespace App\Http\Controllers;

use App\Models\BusStop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BusStopController extends Controller
{
    /**
     * Display a listing of the bus stops.
     */
    public function index()
    {
        $busStops = BusStop::all();
        return response()->json(['bus_stops' => $busStops], 200);
    }

    /**
     * Store a newly created bus stop in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'stop_point' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'route_id' => 'required|exists:routes,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $busStop = BusStop::create($request->all());

        return response()->json(['bus_stop' => $busStop, 'message' => 'Bus stop created successfully'], 201);
    }

    /**
     * Display the specified bus stop.
     */
    public function show($id)
    {
        $busStop = BusStop::find($id);

        if (!$busStop) {
            return response()->json(['error' => 'Bus stop not found'], 404);
        }

        return response()->json(['bus_stop' => $busStop], 200);
    }

    /**
     * Update the specified bus stop in storage.
     */
    public function update(Request $request, $id)
    {
        $busStop = BusStop::find($id);

        if (!$busStop) {
            return response()->json(['error' => 'Bus stop not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'stop_point' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'route_id' => 'sometimes|exists:routes,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $busStop->update($validator->validated());

        return response()->json(['bus_stop' => $busStop, 'message' => 'Bus stop updated successfully'], 200);
    }

    /**
     * Remove the specified bus stop from storage.
     */
    public function destroy($id)
    {
        $busStop = BusStop::find($id);

        if (!$busStop) {
            return response()->json(['error' => 'Bus stop not found'], 404);
        }

        $busStop->delete();

        return response()->json(['message' => 'Bus stop deleted successfully'], 200);
    }
}
