<?php

namespace App\Http\Controllers;

use App\Models\Event;

class PublicEventController extends Controller
{
    public function index()
    {
        $events = Event::with('organizer')
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('events.discover', compact('events'));
    }
}