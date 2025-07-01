<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $primaryKey = 'id'; // ✅ لا داعي لاستخدام user_id

    protected $fillable = [
        'name',
        'email',
        'password',
        'college',
        'gender',
        'level',
        'user_image',
        'email_verified_at',
        'status'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // ✅ العلاقة الصحيحة: المستخدم لديه العديد من الحجوزات
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }

    public function verifications()
    {
        return $this->morphMany(\App\Models\Verification::class, 'verifiable');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
