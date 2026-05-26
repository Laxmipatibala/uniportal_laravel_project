<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Message;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $adminId = auth()->id();

        // Fetch all messages involving the admin
        $rawMessages = Message::where(function($query) use ($adminId) {
            $query->where('sender_id', $adminId)
                  ->orWhere('recipient_id', $adminId);
        })->with(['sender', 'recipient'])->get();

        // Group messages by the other user (not admin)
        $conversations = $rawMessages->groupBy(function($message) use ($adminId) {
            return $message->sender_id === $adminId ? $message->recipient_id : $message->sender_id;
        })->map(function($group) use ($adminId) {
            $otherUserId = $group->first()->sender_id === $adminId ? $group->first()->recipient_id : $group->first()->sender_id;
            $otherUser = User::find($otherUserId);
            $sorted = $group->sortBy('created_at');
            $latest = $sorted->last();
            return (object)[
                'user' => $otherUser,
                'lastMessage' => $latest,
                'messages' => $sorted,
            ];
        });

        $totalUnreadMessages = $rawMessages->where('recipient_id', $adminId)->where('is_read', false)->count();

        // Other dashboard data
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $approvedUsers = User::where('role', '!=', 'admin')->where('approval_status', 'approved')->count();
        $pendingUsers = User::where('role', '!=', 'admin')->where('approval_status', 'pending')->count();
        $totalEvents = Event::where('status', 'published')->count();
        $pendingEventsCount = Event::where('status', 'pending')->count();
        $pendingEvents = Event::where('status', 'pending')->latest()->take(10)->get();
        $allEvents = Event::with('organizer')->latest()->get();
        $messageRecipients = User::where('role', '!=', 'admin')->get();
        $recentUsers = User::where('role', '!=', 'admin')->latest()->take(10)->get();
        $dashboardUsers = User::where('role', '!=', 'admin')->latest()->get();
        $organizers = User::whereIn('role', ['proposer', 'event_organizer'])->get();
        $dashboardOrganizers = User::whereIn('role', ['proposer', 'event_organizer'])->latest()->get();
        $registrations = Registration::with(['user', 'event.organizer'])->latest()->take(10)->get();
        $ticketedEvents = Event::latest()->take(10)->get();
        $upcomingEvents = Event::whereDate('event_date', '>=', now())->count();
        $payments = Payment::with(['user', 'event'])->latest()->take(10)->get();
        $totalRevenue = Payment::where('status', 'completed')->where('type', 'sale')->sum('amount');
        $totalTickets = Payment::where('type', 'sale')->count();
        $pendingPayout = Payment::where('status', 'pending')->sum('amount');
        $totalRefunds = Payment::where('type', 'refund')->sum('amount');
        $maintenanceMode = Setting::where('id', 1)->first()?->maintenance_mode ?? false;

        $stats = [
            'total_users' => $totalUsers,
            'approved_users' => $approvedUsers,
            'pending_users' => $pendingUsers,
            'total_events' => $totalEvents,
        ];

        return view('admin.dashboard', compact('conversations', 'totalUnreadMessages', 'totalUsers', 'pendingUsers', 'totalEvents', 'pendingEvents', 'allEvents', 'messageRecipients', 'stats', 'recentUsers', 'dashboardUsers', 'dashboardOrganizers', 'organizers', 'registrations', 'ticketedEvents', 'upcomingEvents', 'payments', 'totalRevenue', 'pendingPayout', 'totalRefunds', 'totalTickets', 'maintenanceMode'));
    }

    public function getUnreadMessageCount()
    {
        $adminId = auth()->id();
        $count = Message::where('recipient_id', $adminId)->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }

    public function sendNotification(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ]);

        $sender = auth()->user();
        $recipient = User::find($request->recipient_id);

        Message::create([
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'body' => $request->body,
            'sender_name' => $sender->name,
            'recipient_name' => $recipient->name,
            'is_read' => false,
        ]);

        return back()->with('success', 'Message sent successfully.');
    }

    public function allUsers()
    {
        $users = User::where('role', '!=', 'admin')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function pendingUsers()
    {
        $users = User::where('role', '!=', 'admin')->where('approval_status', 'pending')->paginate(10);
        return view('admin.users.pending', compact('users'));
    }

    public function approveUser(User $user)
    {
        $user->update([
            'approval_status' => 'approved',
            'disapproval_reason' => null,
        ]);
        return back()->with('success', 'User approved successfully.');
    }

    public function disapproveUser(Request $request, User $user)
    {
        $request->validate([
            'disapproval_reason' => 'required|string',
        ]);
        $user->update([
            'approval_status' => 'disapproved',
            'disapproval_reason' => $request->disapproval_reason,
        ]);
        return back()->with('success', 'User disapproved successfully.');
    }

    public function rejectUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User rejected and deleted.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function allEvents()
    {
        $events = Event::with('organizer')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function approveEvent(Event $event)
    {
        $event->update(['status' => 'published']);
        return back()->with('success', 'Event published successfully.');
    }

    public function rejectEvent(Request $request, Event $event)
    {
        $request->validate([
            'disapproval_reason' => 'required|string|max:1000',
        ]);
        $event->update([
            'status' => 'cancelled',
            'disapproval_reason' => $request->disapproval_reason,
        ]);
        return back()->with('success', 'Event disapproved successfully.');
    }

    public function revisionEvent(Request $request, Event $event)
    {
        $request->validate([
            'revision_reason' => 'required|string',
        ]);
        $event->update([
            'status' => 'revision',
            'revision_reason' => $request->revision_reason,
        ]);
        return back()->with('success', 'Event sent for revision.');
    }

    public function deleteEvent(Event $event)
    {
        $event->delete();
        return back()->with('success', 'Event deleted successfully.');
    }

    public function organizers()
    {
        $organizers = User::whereIn('role', ['proposer', 'event_organizer'])->paginate(10);
        return view('admin.organizers.index', compact('organizers'));
    }

    public function approveOrganizer(User $user)
    {
        $user->update([
            'approval_status' => 'approved',
            'disapproval_reason' => null,
        ]);
        return back()->with('success', 'Organizer approved successfully.');
    }

    public function disapproveOrganizer(Request $request, User $user)
    {
        $request->validate([
            'disapproval_reason' => 'required|string',
        ]);
        $user->update([
            'approval_status' => 'disapproved',
            'disapproval_reason' => $request->disapproval_reason,
        ]);
        return back()->with('success', 'Organizer disapproved successfully.');
    }

    public function deleteOrganizer(User $user)
    {
        $user->delete();
        return back()->with('success', 'Organizer deleted successfully.');
    }

    public function reports()
    {
        // Basic stats
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $approvedUsers = User::where('role', '!=', 'admin')->where('approval_status', 'approved')->count();
        $pendingUsers = User::where('role', '!=', 'admin')->where('approval_status', 'pending')->count();
        $totalEvents = Event::count();
        $approvedEvents = Event::where('status', 'published')->count();
        $pendingEvents = Event::where('status', 'pending')->count();

        return view('admin.reports', compact('totalUsers', 'approvedUsers', 'pendingUsers', 'totalEvents', 'approvedEvents', 'pendingEvents'));
    }

    public function notifications()
    {
        $messages = Message::where('recipient_id', auth()->id())->orWhere('sender_id', auth()->id())->with(['sender', 'recipient'])->latest()->paginate(20);
        return view('admin.notifications', compact('messages'));
    }

    public function settings()
    {
        return redirect()->route('admin.dashboard')->with('activePage', 'website');
    }

    public function saveWebsiteSettings(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'university_name' => 'nullable|string|max:255',
            'time_zone' => 'nullable|string|max:100',
            'site_description' => 'nullable|string|max:2000',
        ]);

        $setting = Setting::where('id', 1)->first() ?? Setting::create(['id' => 1]);
        $setting->site_name = $data['site_name'] ?? $setting->site_name;
        $setting->contact_email = $data['contact_email'] ?? $setting->contact_email;
        $setting->university_name = $data['university_name'] ?? $setting->university_name;
        $setting->time_zone = $data['time_zone'] ?? $setting->time_zone;
        $setting->site_description = $data['site_description'] ?? $setting->site_description;
        $setting->save();

        return back()->with('success', 'Website settings saved successfully.');
    }

    public function saveSecuritySettings(Request $request)
    {
        $data = $request->validate([
            'session_timeout_minutes' => 'required|integer|min:1|max:480',
        ]);

        $setting = Setting::where('id', 1)->first() ?? Setting::create(['id' => 1]);
        $setting->session_timeout_minutes = $data['session_timeout_minutes'];
        $setting->save();

        return back()->with('success', 'Security settings saved successfully. Session timeout is now ' . $data['session_timeout_minutes'] . ' minutes.');
    }

    public function toggleMaintenanceMode(Request $request)
    {
        $setting = Setting::where('id', 1)->first() ?? Setting::create(['id' => 1]);
        $setting->maintenance_mode = $request->enabled == '1';
        $setting->save();

        return back()->with('success', 'Maintenance mode ' . ($setting->maintenance_mode ? 'enabled' : 'disabled') . ' successfully.');
    }
}