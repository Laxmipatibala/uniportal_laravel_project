<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Feedback;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $users        = User::count();
        $events       = Event::count();
        $feedbacks    = Feedback::count();
        $pendingUsers = User::where('status', 'pending')->count();
        $pendingEvents= Event::where('status', 'pending')->count();

        // Paginated pending records for dashboard tables
        $pendingUsersData  = User::where('status', 'pending')->latest()->paginate(5, ['*'], 'users_page');
        $pendingEventsData = Event::where('status', 'pending')->latest()->paginate(5, ['*'], 'events_page');

        return view('admin.dashboard', compact(
            'users',
            'events',
            'feedbacks',
            'pendingUsers',
            'pendingEvents',
            'pendingUsersData',
            'pendingEventsData'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | MANAGE USERS
    |--------------------------------------------------------------------------
    */

    public function manageUsers()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE USER
    |--------------------------------------------------------------------------
    */

    public function approveUser(User $user)
    {
        $user->update(['status' => 'approved']);

        return back()->with('success', "User \"{$user->name}\" has been approved.");
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT USER
    |--------------------------------------------------------------------------
    */

    public function rejectUser(User $user)
    {
        $user->update(['status' => 'rejected']);

        return back()->with('success', "User \"{$user->name}\" has been rejected.");
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE USER
    |--------------------------------------------------------------------------
    */

    public function deleteUser(User $user)
    {
        $name = $user->name;

        $user->delete();

        return back()->with('success', "User \"{$name}\" has been deleted.");
    }

    /*
    |--------------------------------------------------------------------------
    | MANAGE EVENTS
    |--------------------------------------------------------------------------
    */

    public function manageEvents()
    {
        $events = Event::latest()->paginate(10);

        return view('admin.events', compact('events'));
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE EVENT
    |--------------------------------------------------------------------------
    */

    public function approveEvent(Event $event)
    {
        $event->update(['status' => 'approved']);

        return back()->with('success', 'Event has been approved.');
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT EVENT
    |--------------------------------------------------------------------------
    */

    public function rejectEvent(Event $event)
    {
        $event->update(['status' => 'rejected']);

        return back()->with('success', 'Event has been rejected.');
    }
}