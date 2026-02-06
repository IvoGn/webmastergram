<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Events\UserFollowed;

class FollowController extends Controller
{       
    /**
    * Follow a user.
    *
    * Creates a follower relationship between the authenticated user
    * and the given user. Dispatches an event to notify the followed
    * user via email (queued).
    *
    * @param  User  $user
    * @return RedirectResponse
    */
    public function store(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back();
        }

        $result = $request->user()->following()->syncWithoutDetaching([$user->id]);

        if (!empty($result['attached'])) {
            event(new UserFollowed($request->user(), $user));
        }

        return back();
    }

    /**
     * Unfollow a user.
     *
     * Removes the follower relationship between the authenticated user
     * and the given user.
     *
     * @param  User  $user
     * @return RedirectResponse
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->user()->following()->detach($user->id);

        return back();
    }
}
