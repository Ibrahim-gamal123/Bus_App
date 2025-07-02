<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\GarageController;
use App\Http\Controllers\BusStopController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\TicketController;







// ✅ مجموعة خاصة بالمصادقة (JWT)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // ✅ حماية جميع العمليات باستخدام `auth:api`
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']); // ✅ استرجاع بيانات المستخدم
        Route::post('/refresh', [AuthController::class, 'refresh']); // ✅ تجديد التوكن

        // ✅ عمليات CRUD للمستخدمين والإداريين والمقاعد والجداول الزمنية والمسارات والحجوزات
        Route::apiResource('users', UserController::class);
        Route::apiResource('admins', AdminController::class);
        Route::apiResource('seats', SeatController::class);
        Route::apiResource('schedules', ScheduleController::class);
        Route::apiResource('routes', RouteController::class);
        Route::apiResource('reservations', ReservationController::class);
        Route::apiResource('garages', GarageController::class);
        Route::apiResource('bus_stops', BusStopController::class);
        Route::apiResource('drivers', DriverController::class);
        Route::apiResource('buses', BusController::class);
        Route::apiResource('tickets', TicketController::class);

        Route::post('/send-verification-code', [AuthController::class, 'sendVerificationCode']);
        Route::post('/verify-code', [AuthController::class, 'verifyCode']);
        Route::get('/verification-status', [AuthController::class, 'checkVerificationStatus']);
        Route::post('/forget-password', [AuthController::class, 'forgetPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);
        Route::post('/change-password', [UserController::class, 'changePassword']);
    });
    
});
