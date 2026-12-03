{{-- Bot checks for public forms: sign-up (#100) and Contact Us for visitors
     (#101). Include inside the <form>; pair with partials.captcha-script in
     the page's 'scripts' section.

     - Honeypot `website`: hidden from people (off-screen, no tab stop, no
       autofill); a form-filling bot fills it. Always on.
     - Cloudflare Turnstile widget: only while services.turnstile.enabled
       (#102 off switch). The 'captcha' error shows either way — the
       honeypot reports through it too. --}}
<div style="position:absolute; left:-10000px; top:auto; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
    <label for="website">Leave this empty</label>
    <input id="website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
</div>

<div class="mb-3">
    @if (config('services.turnstile.enabled', true))
        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
    @endif
    @error('captcha')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>
