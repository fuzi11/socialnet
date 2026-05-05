<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    public function index(Request $request): Response
    {
        $query = $request->input('q', '');
        $users = collect();

        if (strlen($query) >= 1) {
            $users = User::where('id', '!=', $request->user()->id)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('username', 'like', "%{$query}%");
                })
                ->limit(20)
                ->get();
        }

        return Inertia::render('Search/Index', [
            'users' => $users,
            'query' => $query,
        ]);
    }
}
