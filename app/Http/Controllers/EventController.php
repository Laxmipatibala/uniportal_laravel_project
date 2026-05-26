<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $events = $user->events()->latest()->get();

        $attendees = Registration::with(['user', 'event'])
            ->whereHas('event', fn($query) => $query->where('event_organizer_id', $user->id))
            ->latest()
            ->get();

        $totalTickets = $attendees->where('status', 'confirmed')->count();
        $totalRevenue = 0;

        $rawMessages = Message::where('sender_id', $user->id)
            ->orWhere('recipient_id', $user->id)
            ->with(['sender', 'recipient'])
            ->latest()
            ->get();

        $conversations = $rawMessages
            ->groupBy(fn($message) => $message->sender_id === $user->id ? $message->recipient_id : $message->sender_id)
            ->map(function ($group) use ($user, $attendees) {
                $latest = $group->first();
                $other = $latest->sender_id === $user->id ? $latest->recipient : $latest->sender;
                
                // Check if this conversation is with an approved attendee
                $isAttendee = $attendees->where('user_id', $other->id)->where('status', 'confirmed')->exists();

                return (object) [
                    'user' => $other,
                    'lastMessage' => $latest,
                    'messages' => $group->sortBy('created_at'),
                    'is_attendee' => $isAttendee,
                ];
            })
            ->values();

        $adminUsers = User::where('role', 'admin')->get();

        return view('event-organizer.dashboard', compact('events', 'attendees', 'totalTickets', 'totalRevenue', 'conversations', 'adminUsers'));
    }

    public function create()
    {
        if (! Auth::user()->isEventOrganizer()) {
            abort(403, 'Only event organizers can create events.');
        }
        return view('event-organizer.create');
    }

    public function store(Request $request)
    {
        \Log::info('Event store called by user ' . (Auth::id() ?? 'null'));

        if (! Auth::user()->isEventOrganizer()) {
            abort(403, 'Only event organizers can create events.');
        }

        $action = $request->input('action', 'draft');
        $status = $action === 'submit' ? 'pending' : 'draft';

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'category'       => 'required|in:Academic,Cultural,Sports,Technical,Social,Business,Workshop,Seminar,Other',
            'venue'          => 'required|string|max:255',
            'location'       => 'nullable|string|max:255',
            'event_date'     => 'required|date|after_or_equal:today',
            'event_time'     => 'required',
            'ticket_price'   => 'required|numeric|min:0',
            'banner_image'   => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')->store('event-banners', 'public');
        }

        $validated['event_organizer_id'] = Auth::id();
        $validated['status'] = $status;
        $validated['organizer_name'] = Auth::user()->name;
        $validated['contact_email'] = Auth::user()->email;
        $validated['contact_phone'] = Auth::user()->phone ?? null;
        $validated['contact_website'] = null;
        $validated['contact_social'] = null;

        $event = Event::create($validated);

        \Log::info('Event created by user ' . Auth::id() . ': ' . $event->title . ' status: ' . $status);

        return redirect()->route('dashboard')->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        $user = Auth::user();
        $registered = false;

        if ($user) {
            $registered = Registration::where('user_id', $user->id)
                ->where('event_id', $event->id)
                ->exists();
        }

        $adminUser = User::where('role', 'admin')->first();
        $registrationClosed = $event->registration_closed;

        return view('events.show', compact('event', 'registered', 'adminUser', 'registrationClosed'));
    }

    public function edit(Event $event)
    {
        if ($event->event_organizer_id !== Auth::id()) abort(403);
        return view('event-organizer.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->event_organizer_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'category'       => 'required|in:Academic,Cultural,Sports,Technical,Workshop,Seminar,Other',
            'venue'          => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'event_date'     => 'required|date',
            'event_time'     => 'required',
            'ticket_price'   => 'required|numeric|min:0',
            'organizer_name' => 'required|string|max:255',
            'contact_email'  => 'nullable|email|max:255',
            'contact_phone'  => 'nullable|string|max:25',
            'contact_website'=> 'nullable|url|max:255',
            'contact_social' => 'nullable|string|max:255',
            'status'         => 'required|in:draft,pending,published,cancelled',
            'banner_image'   => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')->store('event-banners', 'public');
        }

        $event->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Event updated successfully.',
                'event' => $event->fresh(),
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        if ($event->event_organizer_id !== Auth::id()) abort(403);
        $event->delete();
        return redirect()->route('dashboard')->with('success', 'Event deleted.');
    }

    public function publish(Event $event)
    {
        if ($event->event_organizer_id !== Auth::id()) abort(403);
        $event->update(['status' => 'published']);
        return back()->with('success', 'Event published!');
    }

    public function unpublish(Event $event)
    {
        if ($event->event_organizer_id !== Auth::id()) abort(403);
        $event->update(['status' => 'draft']);
        return back()->with('success', 'Event unpublished.');
    }

    public function feedback(Event $event)
    {
        return view('events.feedback', compact('event'));
    }

    public function submitFeedback(Request $request, Event $event)
    {
        return back()->with('success', 'Feedback submitted!');
    }
}