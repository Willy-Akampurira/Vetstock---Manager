<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()?->tenant_id) {
            // ✅ Attach tenant_id to the request
            $request->attributes->set('tenant_id', Auth::user()->tenant_id);

            // ✅ Bind tenant globally for easy access
            app()->singleton('currentTenant', function () {
                return Auth::user()->tenant;
            });
        }

        return $next($request);
    }
}
