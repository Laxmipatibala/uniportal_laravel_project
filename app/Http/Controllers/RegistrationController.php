<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $user = Auth::user();

        if ($event->status !== 'published') {
            return back()->with('error', 'This event is not open for registration.');
        }

        if ($event->event_date && $event->event_date->isPast()) {
            return back()->with('error', 'Registration has been closed because this event date has already passed.');
        }

        if ($event->event_organizer_id === $user->id) {
            return back()->with('error', 'Organizers cannot register for their own event.');
        }

        $alreadyRegistered = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('info', 'You have already registered for this event.');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'status' => $event->ticket_price > 0 ? 'pending' : 'confirmed',
            'notes' => $validated['notes'] ?? null,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'registration_id' => $registration->id,
            'amount' => $event->ticket_price,
            'method' => $event->ticket_price > 0 ? 'card' : 'free',
            'status' => $event->ticket_price > 0 ? 'pending' : 'completed',
            'type' => 'sale',
            'description' => 'Ticket — ' . $event->title,
            'meta' => $event->ticket_price > 0 ? null : ['free_ticket' => true],
        ]);

        if ($event->ticket_price > 0) {
            return redirect()->route('dashboard')->with('success', 'Registration submitted. Complete the payment in your dashboard to confirm your ticket.');
        }

        return back()->with('success', 'Registration submitted and confirmed. Your ticket is booked.');
    }

    public function show(Registration $registration)
    {
        $user = Auth::user();

        if ($registration->event->event_organizer_id !== $user->id) {
            abort(403);
        }

        return view('event-organizer.attendee', compact('registration'));
    }

    public function confirm(Registration $registration)
    {
        $user = Auth::user();

        if ($registration->event->event_organizer_id !== $user->id) {
            abort(403);
        }

        $registration->status = 'confirmed';
        $registration->save();

        return back()->with('success', 'Attendee confirmed successfully.');
    }

    public function approve(Registration $registration)
    {
        $user = Auth::user();

        if ($registration->event->event_organizer_id !== $user->id) {
            abort(403);
        }

        $registration->status = 'confirmed';
        $registration->disapproval_reason = null;
        $registration->save();

        return back()->with('success', 'Attendee approved successfully.');
    }

    public function disapprove(Request $request, Registration $registration)
    {
        $user = Auth::user();

        if ($registration->event->event_organizer_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'disapproval_reason' => 'required|string|max:1000',
        ]);

        $registration->status = 'cancelled';
        $registration->disapproval_reason = $validated['disapproval_reason'];
        $registration->save();

        return redirect()->route('dashboard')->with('success', 'Attendee disapproved successfully.');
    }

    public function destroy(Registration $registration)
    {
        $user = Auth::user();

        if ($registration->event->event_organizer_id !== $user->id) {
            abort(403);
        }

        $registration->delete();

        return back()->with('success', 'Attendee removed successfully.');
    }
}
