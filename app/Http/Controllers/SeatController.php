<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seat;

class SeatController extends Controller
{
    // ✅ جلب جميع المقاعد
    public function index()
    {
        return response()->json(Seat::all(), 200);
    }

    // ✅ إنشاء مقعد جديد
    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required|string|in:available,reserved',
        ]);

        $seat = Seat::create([
            'status' => $request->status,
        ]);

        return response()->json($seat, 201);
    }

    // ✅ عرض مقعد معين
    public function show($id)
    {
        $seat = Seat::find($id);

        if (!$seat) {
            return response()->json(['message' => 'Seat not found'], 404);
        }

        return response()->json($seat, 200);
    }

    // ✅ تحديث مقعد معين
    public function update(Request $request, $id)
    {
        $seat = Seat::find($id);

        if (!$seat) {
            return response()->json(['message' => 'Seat not found'], 404);
        }

        $request->validate([
            'status' => 'required|string|in:available,reserved',
        ]);

        $seat->update([
            'status' => $request->status,
        ]);

        return response()->json($seat, 200);
    }

    // ✅ حذف مقعد معين
    public function destroy($id)
    {
        $seat = Seat::find($id);

        if (!$seat) {
            return response()->json(['message' => 'Seat not found'], 404);
        }

        $seat->delete();

        return response()->json(['message' => 'Seat deleted successfully'], 200);
    }
}
