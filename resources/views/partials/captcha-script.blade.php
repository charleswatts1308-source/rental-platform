{{-- Cloudflare Turnstile loader; see partials.captcha. Not loaded at all
     when the #102 off switch is set, so no call to Cloudflare is made. --}}
@if (config('services.turnstile.enabled', true))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
