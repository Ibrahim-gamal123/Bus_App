<?php

namespace App\Http\Services;

use App\Models\Verification;
use App\Mail\SendEmailVerificationCode;
use App\Mail\PasswordResetVerification;
use Illuminate\Support\Facades\Mail;
use App\Enums\VerificationTypeEnums; // Add this import, adjust the namespace if needed

class VerficationService
{
    public function generateCode()
    {
        return rand(1111, 9999);
    }

    public function sendEmailVerificationCode($user)
    {
        $code = $this->generateCode();

        if ($user->verifications()->where('uses', 0)->count() > 0) {
            $user->verifications()->where('uses', 0)->update(['uses' => 1]);
        }

        $user->verifications()->create([
            'code' => $code,
            'expired_at' => now()->addHour(),
            'type'=>VerificationTypeEnums::Email,
        ]);

        Mail::to($user)->send(new SendEmailVerificationCode($code));
    }

    public function sendResetPasswordVerificationCode($user)
    {
        $code = $this->generateCode();

        if ($user->verifications()->where('uses', 0)->count() > 0) {
            $user->verifications()->where('uses', 0)->update(['uses' => 1]);
        }

        $user->verifications()->create([
            'code' => $code,
            'expired_at' => now()->addHour(),
            'type' => 'password',
        ]);

        Mail::to($user)->send(new PasswordResetVerification($code));
    }
} 