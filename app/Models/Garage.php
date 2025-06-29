<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garage extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
    'seats_id', 
    'section', 
    'bus_stop_id', 
    'schedule_id'
];

public function seat()
{
    return $this->belongsTo(Seat::class, 'id');
}

/**
 */
public function busStop()
{
    return $this->belongsTo(BusStop::class, 'id');
}

/**
 */
public function schedule()
{
    return $this->belongsTo(Schedule::class, 'id');
}

}
