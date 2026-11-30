<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Turnstile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    private const CAPTCHA_FAILED = 'Please complete the check and try again.';

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request, Turnstile $turnstile): RedirectResponse
    {
        // #100 honeypot. The `website` field is hidden from people (off-screen,
        // no tab stop, no autofill); a form-filling bot fills it. Same generic
        // message as a failed captcha — nothing to tell a bot which trap fired.
        if (filled($request->input('website'))) {
            throw ValidationException::withMessages([
                'captcha' => self::CAPTCHA_FAILED,
            ]);
        }

        // Normalise rather than reject. Breeze ships a `lowercase` rule here,
        // which VALIDATES for lowercase instead of applying it — so a user
        // typing Charlie@Example.com is bounced with "must be lowercase",
        // which reads as nonsense about their own address. Every other email
        // path in the app (allowlist gate below, landlord contacts, inbound
        // reply matching) already lowercases on the way in; this was the
        // holdout. Merging BEFORE validate() matters: `unique` then checks
        // the same value that gets stored.
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // The real gate. Open-to-all → anyone; otherwise (beta) → only
        // allowlisted emails. A crafted POST hits exactly this check.
        if (! $this->registrationAllowed($request->email)) {
            throw ValidationException::withMessages([
                'email' => 'renters.rent is in a private beta — registration is invite-only for now. If you think your email should have access, please get in touch.',
            ]);
        }

        // #100 Cloudflare Turnstile. Last gate before anything is created or
        // emailed; fails closed (see Turnstile). Placed after validation so a
        // person fixing a typo sees the field error, not a captcha error.
        if (! $turnstile->passes($request->input('cf-turnstile-response'), $request->ip())) {
            throw ValidationException::withMessages([
                'captcha' => self::CAPTCHA_FAILED,
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('cases.index', absolute: false));
    }

    /**
     * Decide whether the submitted email may register.
     *
     * Two independent controls:
     *   - registration_open_to_all (bool) — the beta on/off switch. True →
     *     anyone may register; the allowlist is ignored entirely.
     *   - registration_allowlist (csv) — who may register DURING beta only.
     *
     * Editing the allowlist NEVER changes the open/closed state. In beta an
     * empty allowlist simply admits nobody — the site stays in beta. Only
     * the boolean flips beta off.
     */
    private function registrationAllowed(string $email): bool
    {
        if (config('app.registration_open_to_all')) {
            return true;
        }

        $submitted = strtolower(trim($email));

        $allowlist = collect(explode(',', (string) config('app.registration_allowlist')))
            ->map(fn ($entry) => strtolower(trim($entry)))
            ->filter()
            ->all();

        return in_array($submitted, $allowlist, true);
    }
}
