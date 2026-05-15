<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => ['required', 'integer', 'exists:users,id'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $sender = Auth::user();
        $recipient = User::find($validated['recipient_id']);

        if ($sender->id === $validated['recipient_id']) {
            return back()->with('error', 'You cannot send a message to yourself.');
        }

        Message::create([
            'sender_id' => $sender->id,
            'sender_name' => $sender->name,
            'recipient_id' => $recipient->id,
            'recipient_name' => $recipient->name,
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Message sent successfully.');
    }

    public function conversation(User $user)
    {
        $current = Auth::user();

        if ($current->id === $user->id) {
            abort(404);
        }

        $messages = Message::where(function ($query) use ($current, $user) {
            $query->where('sender_id', $current->id)
                ->where('recipient_id', $user->id);
        })->orWhere(function ($query) use ($current, $user) {
            $query->where('sender_id', $user->id)
                ->where('recipient_id', $current->id);
        })->with('sender')->orderBy('created_at')->get();

        $payload = $messages->map(function ($message) {
            return [
                'id' => $message->id,
                'body' => $message->body,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender?->name ?? $message->sender_name,
                'created_at' => $message->created_at->format('M d, Y H:i'),
                'is_read' => $message->is_read,
            ];
        });

        return response()->json([
            'recipient' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
            ],
            'messages' => $payload,
            'unread' => $messages->where('recipient_id', $current->id)->where('is_read', false)->count(),
        ]);
    }

    public function update(Request $request, Message $message)
    {
        // Allow marking as read (by recipient/admin) or editing (by sender)
        $isReadingUpdate = $request->has('is_read') && !$request->has('body');
        
        if ($isReadingUpdate) {
            // Only recipient can mark as read
            if ($message->recipient_id !== Auth::id()) {
                abort(403);
            }
            $message->update(['is_read' => $request->boolean('is_read')]);
        } else {
            // Only sender can edit message body
            if ($message->sender_id !== Auth::id()) {
                abort(403);
            }
            $validated = $request->validate([
                'body' => ['required', 'string', 'max:2000'],
            ]);
            $message->update(['body' => $validated['body']]);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Message updated successfully.');
    }

    public function destroy(Message $message)
    {
        if ($message->sender_id !== Auth::id()) {
            abort(403);
        }

        $message->delete();

        return response()->json(['success' => true]);
    }
}
