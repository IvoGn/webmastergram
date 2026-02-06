<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PostController extends Controller
{
    /**
     * Show the form for creating a new post.
     *
     * @return View
     */
    public function create(): View
    {
        return view('posts.create');
    }

    /**
     * Store a newly created post.
     *
     * Validates the request data, stores the uploaded image
     * and creates a new post for the authenticated user.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:1000'],
        ]);

        $path = $request->file('image')->store('posts', 'public');

        Post::create([
            'user_id' => $request->user()->id,
            'image_path' => $path,
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()
            ->route('profile.show', $request->user()->username)
            ->with('status', 'post-created');
    }

    /**
     * Display a single post.
     *
     * @param  Post  $post
     * @return View
     */
    public function show(Post $post): View
    {
        $post->load('user');
        $post->loadCount('likedBy');

        $likedByMe = Auth::check()
            ? $post->likedBy()->whereKey(Auth::id())->exists()
            : false;

        return view('posts.show', [
            'post' => $post,
            'likedByMe' => $likedByMe,
        ]);
    }

    /**
     * Like a post.
     *
     * Attaches the authenticated user to the post's likes pivot table.
     *
     * @param  Post  $post
     * @return RedirectResponse
     */
    public function like(Request $request, Post $post): RedirectResponse
    {
        $post->likedBy()->syncWithoutDetaching([$request->user()->id]);

        return back();
    }
    /**
     * Unlike a post.
     *
     * Detaches the authenticated user from the post's likes pivot table.
     *
     * @param  Post  $post
     * @return RedirectResponse
     */
    public function unlike(Request $request, Post $post): RedirectResponse
    {
        $post->likedBy()->detach($request->user()->id);

        return back();
    }
}
