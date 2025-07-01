<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        // لا تعيد التوجيه أبداً، فقط أرجع رسالة Unauthorized
        abort(401, 'Unauthorized');
    }
} 