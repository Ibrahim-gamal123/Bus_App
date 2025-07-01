<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Bus;
use App\Models\Route;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        // ✅ التأكد من وجود بيانات في الجداول المرتبطة
        $bus = Bus::first(); // جلب أول Bus متاح
        $route = Route::first(); // جلب أول Route متاح

        if (!$bus || !$route) {
            // ✅ إذا لم يتم العثور على Bus أو Route، لا نقوم بإدخال بيانات
            return;
        }

        // ✅ إنشاء الجدول الزمني
        Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]);
         Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]); Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]); Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]); Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]); Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]); Schedule::create([
            'bus_id' => $bus->id, // ✅ استخدم ID حقيقي
            'route_id' => $route->id, // ✅ استخدم ID حقيقي
            'departure_time' => '09:00:00',
            'arrival_time' => '11:30:00',
        ]);
    }
}
