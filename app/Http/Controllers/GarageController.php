<?php

namespace App\Http\Controllers;

use App\Models\Garage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GarageController extends Controller
{
    /**
     * Display a listing of the garages.
     */
    public function index()
    {
        $garages = Garage::all();
        return response()->json(['garages' => $garages], 200);
    }

    /**
     * Store a newly created garage in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'seats_id' => 'nullable|exists:seats,id',
            'section' => 'required|string|max:255',
            'bus_stop_id' => 'required|exists:bus_stops,id',
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $garage = Garage::create($request->all());

        return response()->json(['garage' => $garage, 'message' => 'Garage created successfully'], 201);
    }

    /**
     * Display the specified garage.
     */
    public function show($id)
    {
        $garage = Garage::find($id);

        if (!$garage) {
            return response()->json(['error' => 'Garage not found'], 404);
        }

        return response()->json(['garage' => $garage], 200);
    }

    /**
     * Update the specified garage in storage.
     */
    public function update(Request $request, $id)
    {
        $garage = Garage::find($id);

        if (!$garage) {
            return response()->json(['error' => 'Garage not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'seats_id' => 'nullable|exists:seats,id',
            'section' => 'required|string|max:255',
            'bus_stop_id' => 'required|exists:bus_stops,id',
            'schedule_id' => 'required|exists:schedules,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $garage->update($request->all());

        return response()->json(['garage' => $garage, 'message' => 'Garage updated successfully'], 200);
    }

    /**
     * Remove the specified garage from storage.
     */
    public function destroy($id)
    {
        $garage = Garage::find($id);

        if (!$garage) {
            return response()->json(['error' => 'Garage not found'], 404);
        }

        $garage->delete();

        return response()->json(['message' => 'Garage deleted successfully'], 200);
    }
}
