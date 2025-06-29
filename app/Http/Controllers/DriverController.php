<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class DriverController extends Controller
{
    /**
     * Display a listing of the drivers.
     */
    public function index()
    {
        $drivers = Driver::all();
        return response()->json(['drivers' => $drivers], 200);
    }

    /**
     * Store a newly created driver in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:70',
            'address' => 'required|string|max:255',
            'license' => 'required|string|unique:drivers,license',
            'email' => 'required|email|unique:drivers,email',
            'password' => 'required|string|min:6',
            'phone_number' => 'required|string|max:15|unique:drivers,phone_number',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $driver = Driver::create([
            'name' => $request->name,
            'age' => $request->age,
            'address' => $request->address,
            'license' => $request->license,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
        ]);

        return response()->json(['driver' => $driver, 'message' => 'Driver created successfully'], 201);
    }

    /**
     * Display the specified driver.
     */
    public function show($id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return response()->json(['error' => 'Driver not found'], 404);
        }

        return response()->json(['driver' => $driver], 200);
    }

    /**
     * Update the specified driver in storage.
     */
    public function update(Request $request, $id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return response()->json(['error' => 'Driver not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'age' => 'sometimes|integer|min:18|max:70',
            'address' => 'sometimes|string|max:255',
            'license' => 'sometimes|string|unique:drivers,license,' . $id,
            'email' => 'sometimes|email|unique:drivers,email,' . $id,
            'password' => 'sometimes|string|min:6',
            'phone_number' => 'sometimes|string|max:15|unique:drivers,phone_number,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $validatedData = $validator->validated();

        if (isset($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        }

        $driver->update($validatedData);

        return response()->json(['driver' => $driver, 'message' => 'Driver updated successfully'], 200);
    }

    /**
     * Remove the specified driver from storage.
     */
    public function destroy($id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return response()->json(['error' => 'Driver not found'], 404);
        }

        $driver->delete();

        return response()->json(['message' => 'Driver deleted successfully'], 200);
    }
}
