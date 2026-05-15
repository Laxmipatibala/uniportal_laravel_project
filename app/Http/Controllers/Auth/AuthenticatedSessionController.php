<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * Flow after credentials are verified:
     *  admin          → admin dashboard
     *  disapproved    → logout + rejected page
     *  pending        → pending holding page (stays logged in, blocked by middleware)
     *  approved       → normal user dashboard
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();
        $selectedRole = $request->input('login_role', 'user');

        // Validate selected role matches user's actual role
        if (!$this->validateSelectedRole($user, $selectedRole)) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'You are not authorized to access this account type.');
        }

        // --- Admin ---
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // --- Disapproved ---
        if ($user->isDisapproved()) {
            return redirect()->route('approval.rejected')
                ->with('error', 'Your account has been rejected.');
        }

        // --- Pending ---
        if ($user->isPending()) {
            return redirect()->route('approval.pending')
                ->with('warning', 'Your account is waiting for admin approval.');
        }

        // --- Approved ---
        return redirect()->route('dashboard');
    }

    /**
     * Validate that the selected login role matches the user's actual role.
     */
    private function validateSelectedRole($user, $selectedRole): bool
    {
        switch ($selectedRole) {
            case 'admin':
                return $user->isAdmin();
            case 'event_organizer':
                return $user->isEventOrganizer();
            case 'user':
                return !$user->isAdmin() && !$user->isEventOrganizer();
            default:
                return false;
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'logged-out');
    }
}