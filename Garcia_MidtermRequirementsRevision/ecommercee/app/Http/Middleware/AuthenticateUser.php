<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticateUser
{
    public function handle(Request $request, Closure $next)
{
    if (!session()->has('user_id') || session('user_role') !== 'customer') {
        return redirect('/login'); 
    }

    return $next($request);
}

}
