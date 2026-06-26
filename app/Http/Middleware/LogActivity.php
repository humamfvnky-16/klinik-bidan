<?php
// app/Http/Middleware/LogActivity.php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    public function handle(Request $request, Closure $next): mixed
    {
        $response = $next($request);

        if (Auth::check() && $request->isMethod('post', 'put', 'patch', 'delete')) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $request->method(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return $response;
    }
}