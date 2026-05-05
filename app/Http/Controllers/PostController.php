<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'body' => 'nullable|string|max:5000',
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $request->user()->posts()->create([
            'body' => $validated['body'] ?? null,
            'image' => $imagePath,
        ]);

        return back();
    }

    public function show(Request $request, Post $post): Response
    {
        $user = $request->user();

        $post->load(['user', 'comments.user']);
        $post->loadCount(['likes', 'comments']);
        $post->loadExists(['likes as is_liked' => function ($query) use ($user) {
            $query->where('user_id', $user->id);
        }]);

        $post->comments->each(function ($comment) use ($user) {
            $comment->loadCount('likes');
            $comment->loadExists(['likes as is_liked' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }]);
        });

        return Inertia::render('Posts/Show', [
            'post' => $post,
        ]);
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        if ($post->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back();
    }
}
