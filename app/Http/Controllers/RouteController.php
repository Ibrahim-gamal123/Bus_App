<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;

class RouteController extends Controller
{
    // ✅ عرض جميع المسارات
    public function index()
    {
        return response()->json(Route::all(), 200);
    }

    // ✅ عرض مسار واحد بالتفصيل
    public function show($id)
    {
        $route = Route::find($id);

        if (!$route) {
            return response()->json(['message' => 'Route not found'], 404);
        }

        return response()->json($route, 200);
    }

    // ✅ إضافة مسار جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_destination' => 'required|string|max:255',
            'end_destination' => 'required|string|max:255',
            'total_distance' => 'required|numeric|min:1',
            'leaving_time' => 'required|date_format:H:i:s',
            'arrival_time' => 'required|date_format:H:i:s|after:leaving_time',
        ]);

        $route = Route::create($validated);

        return response()->json($route, 201);
    }

    // ✅ تحديث بيانات مسار موجود
    public function update(Request $request, $id)
    {
        $route = Route::find($id);

        if (!$route) {
            return response()->json(['message' => 'Route not found'], 404);
        }

        $validated = $request->validate([
            'start_destination' => 'sometimes|string|max:255',
            'end_destination' => 'sometimes|string|max:255',
            'total_distance' => 'sometimes|numeric|min:1',
            'leaving_time' => 'sometimes|date_format:H:i:s',
            'arrival_time' => 'sometimes|date_format:H:i:s|after:leaving_time',
        ]);

        $route->update($validated);

        return response()->json($route, 200);
    }

    // ✅ حذف مسار معين
    public function destroy($id)
    {
        $route = Route::find($id);

        if (!$route) {
            return response()->json(['message' => 'Route not found'], 404);
        }

        $route->delete();

        return response()->json(['message' => 'Route deleted successfully'], 200);
    }
}
