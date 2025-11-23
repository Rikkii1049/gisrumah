<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    public function handle($request, Closure $next){
        if (!session('logged_in')) {
            return redirect('/login');
        }
        return $next($request);
    }

}
