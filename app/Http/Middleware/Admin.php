<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // ref: https://laracasts.com/discuss/channels/general-discussion/restricting-access-for-registered-users?reply=66454

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isAdmin())
            return $next($request);
        
        return redirect('home');
    }
}
