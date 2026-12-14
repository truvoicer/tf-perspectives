<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/FollowController.php

namespace Truvoicer\TfPerspectives\Http\Controllers;

use Illuminate\Http\Request;
use Truvoicer\TfPerspectives\Models\User;
use Truvoicer\TfPerspectives\Notifications\UserFollowed;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user)
    {
        $profile = $user;
        /** @var User|null $me */
        $me = $request->user();

        abort_if($profile->id === $me->id, 422, 'You cannot follow yourself.');

        $existing = $me->following()->where('followed_id', $profile->id)->first();

        if ($existing) {
            $me->following()->detach($profile->id);
        } else {
            $me->following()->attach($profile->id);
            $profile->notify(new UserFollowed($me));
        }

        return redirect()->back();
    }
}
