<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Services\Turnstile;
use App\Support\ServiceAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ContactMessageController extends Controller
{
    private const CAPTCHA_FAILED = 'Please complete the check and try again.';

    public function create()
    {
        return view('contact');
    }

    /**
     * #101 — open to visitors. A member's name and email come from their
     * account, as before. A visitor types them, and must get past the
     * honeypot and Turnstile (members already passed Turnstile at sign-up).
     *
     * Nothing is ever emailed to a visitor's typed address automatically —
     * only the alert to our own mailbox. A reply goes out only when an admin
     * writes one (admin contact-messages page).
     */
    public function store(Request $request, Turnstile $turnstile)
    {
        $isVisitor = ! Auth::check();

        // Honeypot first: same generic message as a failed captcha, so
        // nothing tells a bot which trap fired.
        if ($isVisitor && filled($request->input('website'))) {
            throw ValidationException::withMessages(['captcha' => self::CAPTCHA_FAILED]);
        }

        $rules = [
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ];
        if ($isVisitor) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|string|email|max:255';
        }
        $request->validate($rules);

        // Turnstile last, after validation, so a person fixing a typo sees
        // the field error rather than a captcha error (as on sign-up).
        if ($isVisitor && ! $turnstile->passes($request->input('cf-turnstile-response'), $request->ip())) {
            throw ValidationException::withMessages(['captcha' => self::CAPTCHA_FAILED]);
        }

        $contactMessage = ContactMessage::create([
            'user_id' => Auth::id(),
            'guest_name' => $isVisitor ? $request->input('name') : null,
            'guest_email' => $isVisitor ? $request->input('email') : null,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        $this->notify($contactMessage);

        return redirect()->route('contact.create')
            ->with('success', 'Your message has been sent. We will get back to you soon.');
    }

    /**
     * #30 — tell someone a message arrived.
     *
     * The row is written FIRST and the notification is best-effort after it.
     * Order matters: a mail failure must never cost us the message. The user
     * has been told we will get back to them, and the row is what makes that
     * recoverable even if this send fails.
     */
    private function notify(ContactMessage $contactMessage): void
    {
        $forwardTo = trim((string) config('enquiries.forward_to', ''));

        if ($forwardTo === '') {
            Log::warning('[LLCS] Contact Us message stored but not notified: '
                .'MAIL_ENQUIRY_FORWARD_TO is not set.', [
                    'contact_message_id' => $contactMessage->id,
                    'environment' => app()->environment(),
                ]);

            return;
        }

        // refresh(): created_at is a database default (the model has no
        // timestamps), so the in-memory copy from create() has none and
        // the alert's "Received:" line rendered empty (#89).
        Mail::to($forwardTo)->send(new ContactMessageReceived(
            $contactMessage->refresh()->load('user'),
            ServiceAddress::contact(),
        ));
    }
}
