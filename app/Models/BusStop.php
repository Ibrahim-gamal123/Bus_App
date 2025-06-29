<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusStop extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'id';

    protected $fillable = [
        'stop_point',
        'location',
        'route_id',
    ];

    /**
     */
    public function route()
    {
        return $this->belongsTo(Route::class , 'id');
    }

    /**
     */
    public function buses()
    {
        return $this->hasMany(Bus::class , 'id');
    }
}
