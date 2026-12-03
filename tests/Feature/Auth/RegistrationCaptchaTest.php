<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

/*
 * #100 — sign-up captcha (Cloudflare Turnstile) + honeypot + throttle.
 *
 * The cost being defended: every bot sign-up makes us send a verification
 * email from mg.renters.rent. So each refusal path asserts BOTH no user row
 * AND no verification email. Turnstile fails closed on every doubt.
 */

beforeEach(function () {
    config(['app.registration_open_to_all' => true]);
    Notification::fake();
});

function captchaSignup(array $overrides = []): array
{
    return array_merge([
        'name' => 'Real Person',
        'email' => 'real.person@example.com',
        'password' => 'password-123456',
        'password_confirmation' => 'password-123456',
        'cf-turnstile-response' => 'token-from-widget',
    ], $overrides);
}

function assertNobodyRegistered(): void
{
    expect(User::where('email', 'real.person@example.com')->exists())->toBeFalse();
    Notification::assertNothingSent();
    test()->assertGuest();
}

test('the form shows the Turnstile widget with the configured site key', function () {
    config(['services.turnstile.site_key' => 'site-key-xyz']);

    $this->get('/register')
        ->assertOk()
        ->assertSee('class="cf-turnstile"', false)
        ->assertSee('data-sitekey="site-key-xyz"', false)
        ->assertSee('challenges.cloudflare.com/turnstile/v0/api.js', false)
        ->assertSee('name="website"', false);
});

test('a passed check registers and sends the verification email', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $this->post('/register', captchaSignup())->assertSessionHasNoErrors();

    $user = User::where('email', 'real.person@example.com')->first();
    expect($user)->not->toBeNull();
    Notification::assertSentTo($user, VerifyEmail::class);

    // The secret, the widget token and the visitor IP all go to Cloudflare.
    Http::assertSent(fn (Request $r) => str_contains($r->url(), 'turnstile/v0/siteverify')
        && $r['secret'] === config('services.turnstile.secret_key')
        && $r['response'] === 'token-from-widget'
        && $r['remoteip'] === '127.0.0.1');
});

test('a failed check is refused: no user, no email', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response([
        'success' => false, 'error-codes' => ['invalid-input-response'],
    ])]);

    $this->post('/register', captchaSignup())
        ->assertSessionHasErrors(['captcha' => 'Please complete the check and try again.']);

    assertNobodyRegistered();
});

test('a missing token is refused without calling Cloudflare', function () {
    Http::fake();

    $this->post('/register', captchaSignup(['cf-turnstile-response' => '']))
        ->assertSessionHasErrors('captcha');

    assertNobodyRegistered();
    Http::assertNothingSent();
});

test('Cloudflare unreachable fails closed', function () {
    Http::fake(fn () => throw new ConnectionException('timed out'));

    $this->post('/register', captchaSignup())->assertSessionHasErrors('captcha');

    assertNobodyRegistered();
});

test('a Cloudflare server error fails closed', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response('oops', 500)]);

    $this->post('/register', captchaSignup())->assertSessionHasErrors('captcha');

    assertNobodyRegistered();
});

test('a missing secret key fails closed', function () {
    config(['services.turnstile.secret_key' => null]);
    Http::fake();

    $this->post('/register', captchaSignup())->assertSessionHasErrors('captcha');

    assertNobodyRegistered();
    Http::assertNothingSent();
});

test('a filled honeypot is refused, even with a passing captcha', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $this->post('/register', captchaSignup(['website' => 'http://spam.example']))
        ->assertSessionHasErrors(['captcha' => 'Please complete the check and try again.']);

    assertNobodyRegistered();
    Http::assertNothingSent();
});

test('a field error shows as a field error, not a captcha error', function () {
    Http::fake();

    $this->post('/register', captchaSignup(['email' => 'not-an-email']))
        ->assertSessionHasErrors('email')
        ->assertSessionDoesntHaveErrors('captcha');

    Http::assertNothingSent();
});

test('the sixth sign-up attempt in a minute is throttled', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

    foreach (range(1, 5) as $i) {
        $this->post('/register', captchaSignup())->assertStatus(302);
    }

    $this->post('/register', captchaSignup())->assertStatus(429);
    assertNobodyRegistered();
});

// #102 — TURNSTILE_ENABLED off switch (2 Dec 2026). Default on; off hides
// the widget and skips Cloudflare entirely; honeypot and throttle stay.

test('the switch defaults to on when the setting is absent', function () {
    config(['services.turnstile' => array_diff_key(config('services.turnstile'), ['enabled' => true])]);

    expect(app(\App\Services\Turnstile::class)->enabled())->toBeTrue();
});

test('with the switch off, the form has no widget and no Cloudflare script', function () {
    config(['services.turnstile.enabled' => false]);

    $this->get('/register')
        ->assertOk()
        ->assertDontSee('cf-turnstile', false)
        ->assertDontSee('challenges.cloudflare.com', false)
        ->assertSee('name="website"', false);
});

test('with the switch off, sign-up needs no token and makes no Cloudflare call', function () {
    config(['services.turnstile.enabled' => false]);
    Http::fake();

    $this->post('/register', captchaSignup(['cf-turnstile-response' => '']))
        ->assertSessionHasNoErrors();

    Http::assertNothingSent();
    expect(User::where('email', 'real.person@example.com')->exists())->toBeTrue();
});

test('with the switch off, a filled honeypot is still refused', function () {
    config(['services.turnstile.enabled' => false]);
    Http::fake();

    $this->post('/register', captchaSignup(['website' => 'x']))
        ->assertSessionHasErrors('captcha');

    assertNobodyRegistered();
});
