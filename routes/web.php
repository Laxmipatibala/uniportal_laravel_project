<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Models\User;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Message;

/*
|--------------------------------------------------------------------------
| HOME PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTH REQUIRED
|--------------------------------------------------------------------------
| Pending / Rejected users pages
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | APPROVAL STATUS PAGES
    |--------------------------------------------------------------------------
    */

    Route::view('/approval-pending', 'approval.pending')
        ->name('approval.pending');

    Route::view('/approval-rejected', 'approval.rejected')
        ->name('approval.rejected');

    /*
    |--------------------------------------------------------------------------
    | AJAX APPROVAL CHECK
    |--------------------------------------------------------------------------
    */

    Route::get('/approval-check', function () {

        return response()->json([
            'approval_status' => auth()->user()->fresh()->approval_status
        ]);

    })->name('approval.check');

});


/*
|--------------------------------------------------------------------------
| APPROVED USERS ONLY
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'approved', 'maintenance'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD REDIRECTION
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $user = auth()->user();

        // Check maintenance mode
        $maintenanceMode = \App\Models\Setting::where('id', 1)->first()?->maintenance_mode ?? false;

        if ($maintenanceMode && $user->role !== 'admin') {
            return view('maintenance');
        }

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {

            return redirect()->route('admin.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | EVENT ORGANIZER / PROPOSER
        |--------------------------------------------------------------------------
        */

        if ($user->isEventOrganizer()) {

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
                ->map(function ($group) use ($user) {
                    $latest = $group->first();
                    $other = $latest->sender_id === $user->id ? $latest->recipient : $latest->sender;

                    return (object) [
                        'user' => $other,
                        'lastMessage' => $latest,
                        'messages' => $group->sortBy('created_at'),
                    ];
                })
                ->values();

            $adminUsers = User::where('role', 'admin')->get();
            $adminUser = $adminUsers->first();
            if ($adminUser && ! $conversations->contains(fn($conv) => $conv->user->id === $adminUser->id)) {
                $conversations->prepend((object) [
                    'user' => $adminUser,
                    'lastMessage' => null,
                    'messages' => collect(),
                ]);
            }

            $payments = Payment::with(['user', 'event'])
                ->whereHas('event', fn($query) => $query->where('event_organizer_id', $user->id))
                ->latest()
                ->get();

            $totalRevenue = $payments->where('status', 'completed')->where('type', 'sale')->sum('amount');
            $pendingPayout = $payments->where('status', 'pending')->sum('amount');
            $totalRefunds = $payments->where('type', 'refund')->sum('amount');

            $maintenanceMode = \App\Models\Setting::where('id', 1)->first()?->maintenance_mode ?? false;

            return view('event-organizer.dashboard', compact('events', 'attendees', 'totalTickets', 'totalRevenue', 'pendingPayout', 'totalRefunds', 'payments', 'conversations', 'adminUsers', 'maintenanceMode'));
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL USER
        |--------------------------------------------------------------------------
        */

        // Get published events for the user to browse
        $publishedEvents = Event::where('status', 'published')->latest()->get();

        $registrations = Registration::with(['event.organizer'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $rawMessages = Message::where('sender_id', $user->id)
            ->orWhere('recipient_id', $user->id)
            ->with(['sender', 'recipient'])
            ->latest()
            ->get();

        $conversations = $rawMessages
            ->groupBy(fn($message) => $message->sender_id === $user->id ? $message->recipient_id : $message->sender_id)
            ->map(function ($group) use ($user) {
                $latest = $group->first();
                $other = $latest->sender_id === $user->id ? $latest->recipient : $latest->sender;

                return (object) [
                    'user' => $other,
                    'lastMessage' => (object) [
                        'body' => $latest->body,
                        'created_at' => $latest->created_at,
                    ],
                    'messages' => $group->sortBy('created_at')->map(function ($message) {
                        return (object) [
                            'id' => $message->id,
                            'body' => $message->body,
                            'sender_id' => $message->sender_id,
                            'sender_name' => $message->sender?->name ?? $message->sender_name,
                            'recipient_id' => $message->recipient_id,
                            'is_read' => $message->is_read,
                            'created_at' => $message->created_at,
                        ];
                    }),
                ];
            })
            ->values();

        $adminUser = User::where('role', 'admin')->first();
        if ($adminUser && ! $conversations->contains(fn($conv) => $conv->user->id === $adminUser->id)) {
            $conversations->prepend((object) [
                'user' => $adminUser,
                'lastMessage' => null,
                'messages' => collect(),
            ]);
        }

        foreach ($registrations as $registration) {
            $organizer = $registration->event?->organizer;
            if (! $organizer) {
                continue;
            }

            if ($conversations->contains(fn($conv) => $conv->user->id === $organizer->id)) {
                continue;
            }

            $preview = 'Chat about ' . ($registration->event?->title ?? 'your event');
            $conversations->push((object) [
                'user' => $organizer,
                'lastMessage' => (object) ['body' => $preview, 'created_at' => null],
                'messages' => collect(),
            ]);
        }

        $unreadNotifications = Message::where('recipient_id', $user->id)
            ->where('is_read', false)
            ->count();

        $payments = Payment::with(['event', 'registration'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $pendingPayments = $payments->where('status', 'pending');
        $maintenanceMode = \App\Models\Setting::where('id', 1)->first()?->maintenance_mode ?? false;

        return view('user.dashboard', compact('publishedEvents', 'registrations', 'conversations', 'unreadNotifications', 'adminUser', 'payments', 'pendingPayments', 'maintenanceMode'));

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | EVENTS CRUD
    |--------------------------------------------------------------------------
    */

    Route::resource('events', EventController::class);

    /*
    |--------------------------------------------------------------------------
    | EVENT PUBLISH / UNPUBLISH
    |--------------------------------------------------------------------------
    */

    Route::patch('/events/{event}/publish', [EventController::class, 'publish'])
        ->name('events.publish');

    Route::patch('/events/{event}/unpublish', [EventController::class, 'unpublish'])
        ->name('events.unpublish');


    /*
    |--------------------------------------------------------------------------
    | EVENT FEEDBACK
    |--------------------------------------------------------------------------
    */

    Route::get('/events/{event}/feedback', [EventController::class, 'feedback'])
        ->name('events.feedback');

    Route::post('/events/{event}/feedback', [EventController::class, 'submitFeedback'])
        ->name('events.feedback.submit');


    /*
    |--------------------------------------------------------------------------
    | PUBLIC EVENTS DISCOVERY
    |--------------------------------------------------------------------------
    */

    Route::get('/discover', [PublicEventController::class, 'index'])
        ->name('discover.events');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::patch('/organizer/events/{event}/submit', [EventController::class, 'publish'])
        ->name('organizer.events.submit');

    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])
        ->name('events.register');

    Route::post('/payments/{payment}/complete', [PaymentController::class, 'complete'])
        ->name('payments.complete');

    Route::get('/organizer/attendees/{registration}', [RegistrationController::class, 'show'])
        ->name('organizer.attendees.show');

    Route::patch('/organizer/attendees/{registration}/confirm', [RegistrationController::class, 'confirm'])
        ->name('organizer.attendees.confirm');

    Route::patch('/organizer/attendees/{registration}/approve', [RegistrationController::class, 'approve'])
        ->name('organizer.attendees.approve');

    Route::post('/organizer/attendees/{registration}/disapprove', [RegistrationController::class, 'disapprove'])
        ->name('organizer.attendees.disapprove');

    Route::get('/organizer/attendees/{registration}/disapprove', function () {
        return redirect()->route('dashboard');
    });

    Route::delete('/organizer/attendees/{registration}', [RegistrationController::class, 'destroy'])
        ->name('organizer.attendees.remove');

    Route::get('/messages/conversation/{user}', [MessageController::class, 'conversation'])
        ->name('messages.conversation');

    Route::post('/messages', [MessageController::class, 'store'])
        ->name('messages.send');

    Route::patch('/messages/{message}', [MessageController::class, 'update'])
        ->name('messages.update');

    Route::post('/messages/mark-read/{user}', [MessageController::class, 'markConversationRead'])
        ->name('messages.markConversationRead');

    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])
        ->name('messages.destroy');

    Route::post('/organizer/notifications/prefs', function () {
        return response()->json(['success' => true]);
    })->name('organizer.notifications.prefs');

    Route::post('/organizer/notifications/mark-all-read', function () {
        return response()->json(['success' => true]);
    })->name('organizer.notifications.markAllRead');

});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | USERS MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [AdminController::class, 'allUsers'])
            ->name('users.index');

        Route::get('/users/pending', [AdminController::class, 'pendingUsers'])
            ->name('users.pending');

        Route::patch('/users/{user}/approve', [AdminController::class, 'approveUser'])
            ->name('users.approve');

        Route::patch('/users/{user}/disapprove', [AdminController::class, 'disapproveUser'])
            ->name('users.disapprove');

        Route::patch('/users/{user}/reject', [AdminController::class, 'rejectUser'])
            ->name('users.reject');

        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])
            ->name('users.delete');


        /*
        |--------------------------------------------------------------------------
        | EVENTS MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/events', [AdminController::class, 'allEvents'])
            ->name('events.index');

        Route::patch('/events/{event}/approve', [AdminController::class, 'approveEvent'])
            ->name('events.approve');

        Route::patch('/events/{event}/reject', [AdminController::class, 'rejectEvent'])
            ->name('events.reject');

        Route::patch('/events/{event}/revision', [AdminController::class, 'revisionEvent'])
            ->name('events.revision');

        Route::delete('/events/{event}', [AdminController::class, 'deleteEvent'])
            ->name('events.destroy');


        /*
        |--------------------------------------------------------------------------
        | ORGANIZERS MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/organizers', [AdminController::class, 'organizers'])
            ->name('organizers.index');

        Route::patch('/organizers/{user}/approve', [AdminController::class, 'approveOrganizer'])
            ->name('organizers.approve');

        Route::patch('/organizers/{user}/disapprove', [AdminController::class, 'disapproveOrganizer'])
            ->name('organizers.disapprove');

        Route::delete('/organizers/{user}', [AdminController::class, 'deleteOrganizer'])
            ->name('organizers.delete');

        /*
        |--------------------------------------------------------------------------
        | SYSTEM SETTINGS
        |--------------------------------------------------------------------------
        */

        Route::post('/settings/maintenance', [AdminController::class, 'toggleMaintenanceMode'])
            ->name('settings.maintenance');

        Route::post('/settings/save', [AdminController::class, 'saveWebsiteSettings'])
            ->name('settings.save');

        Route::post('/settings/security', [AdminController::class, 'saveSecuritySettings'])
            ->name('settings.security');


        /*
        |--------------------------------------------------------------------------
        | REPORTS & ANALYTICS
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [AdminController::class, 'reports'])
            ->name('reports.index');


        /*
        |--------------------------------------------------------------------------
        | NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        Route::get('/notifications', [AdminController::class, 'notifications'])
            ->name('notifications.index');

        Route::post('/notifications', [AdminController::class, 'sendNotification'])
            ->name('notifications.send');

        /*
        |--------------------------------------------------------------------------
        | SETTINGS
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', [AdminController::class, 'settings'])
            ->name('settings.index');

        Route::get('/messages/unread-count', [AdminController::class, 'getUnreadMessageCount'])
            ->name('messages.unread-count');

        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOGS
        |--------------------------------------------------------------------------
        */

        Route::get('/logs', [AdminController::class, 'logs'])
            ->name('logs.index');

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';