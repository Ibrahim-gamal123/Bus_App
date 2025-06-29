<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
    'start_destination', 
    'end_destination', 
    'total_distance', 
    'leaving_time', 
    'arrival_time'
];
    public function buses()
    {
        return $this->hasMany(Bus::class, 'id');
    }

    public function busStops()
    {
        return $this->hasMany(BusStop::class, 'id');
    }
}
