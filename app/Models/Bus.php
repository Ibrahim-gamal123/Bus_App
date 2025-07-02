<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = ['bus_number', 
    'bus_image', 
    'bus_seats', 
    'bus_type', 
    'driver_id', 
    'route_id', 
    'bus_stop_id', 
    'status'
];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    /**
     */
    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    /**
     * علاقة الحافلة بموقف الحافلات (اختياري)
     */
    public function busStop()
    {
        return $this->belongsTo(BusStop::class, 'bus_stop_id');
    }

    /**
     * علاقة الحافلة بالمقاعد (كل حافلة تحتوي على عدة مقاعد)
     */
    public function seats()
    {
        return $this->hasMany(Seat::class, 'bus_id');
        return $this->hasMany(Seat::class , 'id');
    }

    /**
     * علاقة الحافلة بالجداول الزمنية (كل حافلة لديها جدول زمني)
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class , 'id');
    }

    /**
     * علاقة الحافلة بالحجوزات (يمكن أن يكون هناك العديد من الحجوزات على الحافلة)
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class , 'id');
    }
}
