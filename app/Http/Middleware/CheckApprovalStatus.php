<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckApprovalStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            // Always fresh from DB — never trust session-cached user
            $user = Auth::user()->fresh();

            /*
            |--------------------------------------------------------------
            | DISAPPROVED / REJECTED
            |--------------------------------------------------------------
            */
            if ($user->isDisapproved()) {

                if (
                    !$request->routeIs('approval.rejected') &&
                    !$request->routeIs('logout')
                ) {
                    return redirect()->route('approval.rejected');
                }
            }

            /*
            |--------------------------------------------------------------
            | PENDING
            |--------------------------------------------------------------
            */
            elseif ($user->approval_status === 'pending') {

                if (
                    !$request->routeIs('approval.pending') &&
                    !$request->routeIs('approval.check') &&
                    !$request->routeIs('logout')
                ) {
                    return redirect()->route('approval.pending');
                }
            }

            /*
            |--------------------------------------------------------------
            | APPROVED — block from pending/rejected pages
            |--------------------------------------------------------------
            */
            elseif ($user->approval_status === 'approved') {

                if (
                    $request->routeIs('approval.pending') ||
                    $request->routeIs('approval.rejected')
                ) {
                    return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}