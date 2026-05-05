<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FeedController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $followingIds = $user->following()->pluck('users.id');

        $posts = Post::whereIn('user_id', $followingIds->push($user->id))
            ->with(['user', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->withExists(['likes as is_liked' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }])
            ->latest()
            ->paginate(15);

        return Inertia::render('Feed/Index', [
            'posts' => $posts,
        ]);
    }
}
