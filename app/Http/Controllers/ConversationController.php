<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConversationController extends Controller
{
    public function index(Request $request): Response
    {
        $conversations = $request->user()
            ->conversations()
            ->with(['users' => function ($query) use ($request) {
                $query->where('users.id', '!=', $request->user()->id);
            }, 'latestMessage.user'])
            ->latest('conversations.updated_at')
            ->get();

        return Inertia::render('Messages/Index', [
            'conversations' => $conversations,
        ]);
    }

    public function show(Request $request, Conversation $conversation): Response
    {
        if (!$conversation->users()->where('users.id', $request->user()->id)->exists()) {
            abort(403);
        }

        $conversation->load(['users' => function ($query) use ($request) {
            $query->where('users.id', '!=', $request->user()->id);
        }]);

        $messages = $conversation->messages()
            ->with('user')
            ->oldest()
            ->paginate(50);

        // Mark conversation as read
        $conversation->users()->updateExistingPivot($request->user()->id, [
            'last_read_at' => now(),
        ]);

        return Inertia::render('Messages/Show', [
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $otherUserId = $validated['user_id'];
        $authUserId = $request->user()->id;

        if ($otherUserId == $authUserId) {
            abort(403);
        }

        // Check if conversation already exists between these two users
        $existing = Conversation::whereHas('users', function ($query) use ($authUserId) {
            $query->where('users.id', $authUserId);
        })->whereHas('users', function ($query) use ($otherUserId) {
            $query->where('users.id', $otherUserId);
        })->first();

        if ($existing) {
            return redirect()->route('messages.show', $existing);
        }

        $conversation = Conversation::create();
        $conversation->users()->attach([$authUserId, $otherUserId]);

        return redirect()->route('messages.show', $conversation);
    }
}
