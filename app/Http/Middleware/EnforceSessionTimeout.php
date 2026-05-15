<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;

class EnforceSessionTimeout
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Update session lifetime from database setting
        try {
            $setting = Setting::where('id', 1)->first();
            $timeoutMinutes = $setting?->session_timeout_minutes ?? 30;
            
            // Update config so Laravel uses the dynamic timeout
            config(['session.lifetime' => $timeoutMinutes]);
            
            // If user is authenticated, check for session timeout
            if (auth()->check()) {
                $lastActivity = session('last_activity');
                $currentTime = now()->timestamp;
                $sessionTimeoutSeconds = $timeoutMinutes * 60;
                
                if ($lastActivity && ($currentTime - $lastActivity) > $sessionTimeoutSeconds) {
                    // Session has expired, log out the user
                    auth()->logout();
                    session()->flush();
                    return redirect('/login')->with('error', 'Your session has expired. Please log in again.');
                }
                
                // Update last activity timestamp
                session(['last_activity' => $currentTime]);
            }
        } catch (\Throwable $e) {
            // Ignore errors during setup
        }
        
        return $next($request);
    }
}
