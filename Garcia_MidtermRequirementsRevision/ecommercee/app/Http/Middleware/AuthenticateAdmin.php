<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticateAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('admin_id') || session('user_role') !== 'admin') {
            return response()->json(['error' => 'Unauthorized Admin Access'], 403);
        }
        
        return $next($request);
    }
}
