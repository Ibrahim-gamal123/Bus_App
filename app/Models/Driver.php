<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
    'name', 
    'age', 
    'address', 
    'license', 
    'email', 
    'password', 
    'phone_number'
];

    public function buses()
    {
        return $this->hasMany(Bus::class, 'id');
    }
}
