<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $maintenanceMode = \App\Models\Setting::where('id', 1)->first()?->maintenance_mode ?? false;
        if (auth()->check() && auth()->user()->role !== 'admin' && $maintenanceMode) {
            return response()->view('maintenance');
        }

        return $next($request);
    }
}
