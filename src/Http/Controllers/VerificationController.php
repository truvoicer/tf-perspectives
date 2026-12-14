<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/VerificationController.php

namespace Truvoicer\TfPerspectives\Http\Controllers;

use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function verify(EmailVerificationRequest $request)
    {
        /** @var MustVerifyEmail $user */
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('perspectives.index');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route('perspectives.index')->with('success', 'Email verified!');
    }

    public function notice(Request $request)
    {
        return inertia('@tf-perspectives::auth/verify-email');
    }

    public function send(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('perspectives.index');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Verification link sent!');
    }
}
