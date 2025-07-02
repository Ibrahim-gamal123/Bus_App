<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $primarykey = 'id';
    
    protected $fillable = [
        'bus_id',
        'status'
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class, 'bus_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'seat_id');
    }
}
