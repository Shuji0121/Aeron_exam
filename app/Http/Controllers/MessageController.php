<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display inbox with all conversations.
     */
    public function inbox()
    {
        $currentUser = auth()->user();

        // Get all unique conversations
        $conversations = Message::where('sender_id', $currentUser->id)
            ->orWhere('recipient_id', $currentUser->id)
            ->with('sender', 'recipient')
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique(function ($msg) {
                $other = $msg->sender_id === $currentUser->id ? $msg->recipient_id : $msg->sender_id;
                return $other;
            })
            ->values();

        return view('messages.inbox', compact('conversations'));
    }

    /**
     * Display conversation with a specific user.
     */
    public function show(User $user)
    {
        $currentUser = auth()->user();

        // Get all messages in conversation
        $messages = $currentUser->conversationWith($user)->get();

        // Mark all unread messages as read
        Message::where('sender_id', $user->id)
            ->where('recipient_id', $currentUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('messages.show', compact('user', 'messages'));
    }

    /**
     * Send a message to a user.
     */
    public function store(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Cannot message yourself
        if ($currentUser->id === $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot message yourself'
            ], 422);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000|min:1'
        ]);

        $message = Message::create([
            'sender_id' => $currentUser->id,
            'recipient_id' => $user->id,
            'content' => $validated['content']
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Message sent',
            'data' => [
                'id' => $message->id,
                'content' => $message->content,
                'created_at' => $message->created_at->diffForHumans(),
                'sender' => $message->sender->name
            ]
        ]);
    }

    /**
     * Get unread message count.
     */
    public function unreadCount()
    {
        $count = Message::where('recipient_id', auth()->user()->id)
            ->whereNull('read_at')
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    /**
     * Get conversation messages (for AJAX).
     */
    public function getMessages(User $user)
    {
        $currentUser = auth()->user();

        $messages = $currentUser->conversationWith($user)
            ->with('sender', 'recipient')
            ->get();

        return response()->json([
            'messages' => $messages,
            'user' => [
                'id' => $user->id,
                'name' => $user->name
            ]
        ]);
    }
}
