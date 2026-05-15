<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     *
     * Flow:
     *  1. Validate input.
     *  2. Create user with approval_status = 'pending'.
     *  3. Fire Registered event (sends email verification if enabled).
     *  4. Log the user in.
     *  5. Redirect to the "pending approval" holding page —
     *     NOT to the dashboard, because the account is not yet approved.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'  => ['required', 'confirmed', Rules\Password::defaults()],
            'unique_id' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'role'      => ['required', 'string', 'in:event_organizer,end-user'],
        ]);

        $user = User::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'unique_id'       => $request->unique_id,
            'role'            => $request->role,
            'approval_status' => 'pending',   // always starts pending
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Send to pending-approval holding page, not dashboard
        return redirect()->route('approval.pending');
    }
}