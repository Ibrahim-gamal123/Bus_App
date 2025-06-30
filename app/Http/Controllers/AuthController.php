<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use App\Http\Services\VerficationService;

class AuthController extends Controller
{
    // ✅ تسجيل مستخدم جديد
    public function register(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'college' => 'required|string|max:255',
            'gender' => 'required|string|in:male,female',
            'level' => 'required|string|max:255',
            'user_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validated->fails()) {
            return response()->json($validated->errors(), 422);
        }

        // ✅ رفع الصورة إذا تم تقديمها
        $imagePath = $request->hasFile('user_image') ? 
                     $request->file('user_image')->store('users', 'public') : null;

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'college' => $request->college,
                'gender' => $request->gender,
                'level' => $request->level,
                'user_image' => $imagePath,
            ]);

            // Send verification email after registration
            (new VerficationService())->sendEmailVerificationCode($user);

            return $this->respondWithToken(JWTAuth::fromUser($user), $user);

        } catch (\Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 500);
        }
    }

    // ✅ تسجيل الدخول
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token, auth()->user());
    }

    // ✅ استرجاع بيانات المستخدم الحالي
    public function me()
    {
        return response()->json(auth('api')->user());
    }

    // ✅ تسجيل الخروج
    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json(['message' => 'Successfully logged out']);
    }

    // ✅ تحديث التوكن
    public function refresh()
    {
        return $this->respondWithToken(JWTAuth::refresh(), auth()->user());
    }

    /**
     * ✅ إرجاع معلومات التوكن مع بيانات المستخدم
     */
    protected function respondWithToken($token, $user)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => $user
        ]);
    }

    // إرسال كود التحقق على البريد بعد التسجيل
    public function sendVerificationCode(Request $request)
    {
        $user = auth()->user();
        (new VerficationService())->sendEmailVerificationCode($user);
        return response()->json(['message' => 'Verification code sent to your email.']);
    }

    // التحقق من كود التفعيل
    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|numeric|min:6']);
        $user = auth()->user();
        $verification = $user->verifications()->where([
            ['type', '=', 'email'],
            ['code', '=', $request->code],
            ['uses', '=', 0],
            ['expired_at', '>', now()],
        ])->first();
        if (!$verification) {
            return response()->json(['error' => 'The code is not valid'], 422);
        }
        $user->update(['email_verified_at' => now()]);
        $verification->update(['uses' => 1]);
        return response()->json(['message' => 'Email verified successfully.']);
    }

    // إرسال كود إعادة تعيين كلمة المرور
    public function forgetPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        $user = User::where('email', $request->email)->first();
        (new VerficationService())->sendResetPasswordVerificationCode($user);
        return response()->json(['message' => 'Reset password code sent to your email.']);
    }

    // إعادة تعيين كلمة المرور
    public function resetPassword(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric|min:6',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = User::whereHas('verifications', function($query) use ($request) {
            $query->where([
                ['type', '=', 'password'],
                ['code', '=', $request->code],
                ['uses', '=', 0],
                ['expired_at', '>', now()],
            ]);
        })->first();
        if (!$user) {
            return response()->json(['error' => 'The code is not valid'], 422);
        }
        $user->update(['password' => Hash::make($request->password)]);
        $user->verifications()->where([
            ['type', '=', 'password'],
            ['code', '=', $request->code],
            ['uses', '=', 0],
        ])->update(['uses' => 1]);
        return response()->json(['message' => 'Password updated successfully.']);
    }
}
