<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\User;

class TimelineController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the user's timeline.
     *
     * Shows posts created by the authenticated user and users
     * they are following. Uses eager loading and count queries
     * to avoid N+1 problems.
     *
     * @return View
     */
    public function index(Request $request): View
    {
        /** @var \App\Models\User $me */
        $me = Auth::user();

        $authorIds = $me->following()->pluck('users.id')->push($me->id);

        $posts = Post::query()
            ->whereIn('user_id', $authorIds)
            ->with('user')
            ->withCount('likedBy')
            ->withExists([
                'likedBy as liked_by_me' => fn ($q) => $q->where('users.id', $me->id),
            ])
            ->latest()
            ->paginate(12);

        $following = $me->following()
            ->orderBy('username')
            ->get();

        $q = trim((string) $request->query('q', ''));

        $searchResults = collect();
        if ($q !== '') {
            $searchResults = User::query()
                ->where('username', 'like', "%{$q}%")
                ->whereKeyNot($me->id)
                ->orderBy('username')
                ->limit(10)
                ->get();
        }

        return view('timeline.index', [
            'posts' => $posts,
            'following' => $following,
            'q' => $q,
            'searchResults' => $searchResults,
        ]);
    }
}
