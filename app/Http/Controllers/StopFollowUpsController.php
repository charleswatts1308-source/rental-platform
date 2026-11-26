<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The "Stop these follow-up emails" link in every follow-up email.
 *
 * Signed URL, no login needed. GET only SHOWS a confirm button; the POST
 * does the opt-out. Mail security scanners fetch every link in a message,
 * so a GET that unsubscribed would silently opt people out.
 *
 * Opting out stops follow-ups only. Case mail (letters, reminders that need
 * the tenant to act, delivery failures) is service mail and still sends.
 */
class StopFollowUpsController extends Controller
{
    public function show(Request $request, User $user): View
    {
        return view('followups.stop', [
            'user' => $user,
            'done' => $user->engagement_opt_out_at !== null,
            'action' => $request->fullUrl(),
        ]);
    }

    public function store(User $user): View
    {
        if ($user->engagement_opt_out_at === null) {
            $user->forceFill(['engagement_opt_out_at' => now()])->save();
        }

        return view('followups.stop', ['user' => $user, 'done' => true, 'action' => null]);
    }
}
