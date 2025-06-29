<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Garage;
use App\Models\Seat;
use App\Models\BusStop;
use App\Models\Schedule;

class GarageSeeder extends Seeder
{
    public function run()
    {
        // ✅ التأكد من وجود بيانات في الجداول المرتبطة
        $seat = Seat::first();
        $busStop = BusStop::first();
        $schedule = Schedule::first();

        if (!$seat || !$busStop || !$schedule) {
            // ✅ إذا لم يتم العثور على Seat أو BusStop أو Schedule، لا نقوم بإدخال بيانات
            return;
        }

        // ✅ إنشاء بيانات في جدول الجراج
        Garage::create([
            'seats_id' => $seat->id, // ✅ استخدام ID حقيقي
            'section' => 'B1',
            'bus_stop_id' => $busStop->id, // ✅ استخدام ID حقيقي
            'schedule_id' => $schedule->id, // ✅ استخدام ID حقيقي
        ]);
    }
}
