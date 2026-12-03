<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Cloudflare Turnstile server-side check (#100).
 *
 * Fails CLOSED on every doubt: no token, no secret configured, Cloudflare
 * unreachable, a non-200, or a body without success=true all return false.
 * Letting sign-ups through when the check cannot run is exactly the gap a
 * bot would use, and each bot sign-up costs a verification email from
 * mg.renters.rent.
 */
class Turnstile
{
    /** #102 — the off switch (services.turnstile.enabled, default on). */
    public function enabled(): bool
    {
        return (bool) config('services.turnstile.enabled', true);
    }

    public function passes(?string $token, ?string $ip = null): bool
    {
        // Switched off deliberately in .env: no Cloudflare call at all. This
        // is the ONLY way through without a token — fail-closed still holds
        // for every accident (missing key, outage, bad response).
        if (! $this->enabled()) {
            return true;
        }

        if ($token === null || trim($token) === '') {
            return false;
        }

        $secret = (string) config('services.turnstile.secret_key');
        if ($secret === '') {
            Log::warning('Turnstile: TURNSTILE_SECRET_KEY is not set; refusing sign-up.');

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout((int) config('services.turnstile.timeout', 5))
                ->post(config('services.turnstile.verify_url'), array_filter([
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]));
        } catch (Throwable $e) {
            Log::warning('Turnstile: verify call failed; refusing sign-up.', ['error' => $e->getMessage()]);

            return false;
        }

        if (! $response->successful()) {
            Log::warning('Turnstile: verify returned HTTP '.$response->status().'; refusing sign-up.');

            return false;
        }

        return $response->json('success') === true;
    }
}
