<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Make sure this file exists: app/Enums/VerificationTypeEnums.php
use App\Enums\VerificationTypeEnums;

class Verification extends Model
{
    protected $table = 'verifications';

    protected $fillable= [
        'code',
        'expired_at',
        'uses',
        "type",
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        "type"=>VerificationTypeEnums::class,
    ];

    public function verifiable()
    {
        return $this->morphTo();
    }

}