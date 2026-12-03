<?php

use App\Mail\ContactMessageReceived;
use App\Mail\ContactReply;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

/*
 * #101 — Contact Us open to visitors (2 Dec 2026), with the #100 bot checks
 * in front of it for visitors only. #102 — the TURNSTILE_ENABLED off switch.
 *
 * The cost being defended: every accepted message writes a row and emails
 * our own mailbox. Nothing is ever emailed to a visitor's typed address
 * unless an admin chooses to reply.
 */

beforeEach(function () {
    Config::set('services.mailgun.inbound_domain', 'mg.renters.rent');
    Config::set('enquiries.forward_to', 'private@example.com');
    Config::set('services.turnstile.enabled', true);
    Config::set('services.turnstile.site_key', 'site-key-xyz');
    Config::set('services.turnstile.secret_key', 'secret-xyz');
    Mail::fake();
});

function visitorMessage(array $overrides = []): array
{
    return array_merge([
        'name' => 'A Landlord',
        'email' => 'landlord@example.com',
        'subject' => 'About your letter',
        'message' => 'I received a repair notice and have a question.',
        'cf-turnstile-response' => 'token-from-widget',
    ], $overrides);
}

function assertNoMessageTaken(): void
{
    expect(ContactMessage::count())->toBe(0);
    Mail::assertNothingSent();
}

it('serves Contact Us to a visitor with name, email and the bot checks', function () {
    $this->get('/contact')
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="website"', false)
        ->assertSee('data-sitekey="site-key-xyz"', false)
        ->assertSee('challenges.cloudflare.com/turnstile/v0/api.js', false);
});

it('shows a member no name/email fields and no captcha', function () {
    $this->actingAs(User::factory()->create())
        ->get('/contact')
        ->assertOk()
        ->assertDontSee('name="email"', false)
        ->assertDontSee('cf-turnstile', false)
        ->assertDontSee('challenges.cloudflare.com', false);
});

it('takes a visitor message that passes the check, and alerts only our mailbox', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $this->post('/contact', visitorMessage())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('contact.create'));

    $message = ContactMessage::sole();
    expect($message->user_id)->toBeNull()
        ->and($message->isFromVisitor())->toBeTrue()
        ->and($message->senderName())->toBe('A Landlord')
        ->and($message->senderEmail())->toBe('landlord@example.com');

    Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('private@example.com'));
    Mail::assertNotSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('landlord@example.com'));
    Mail::assertNotSent(ContactReply::class);
});

it('refuses a visitor whose check fails', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

    $this->post('/contact', visitorMessage())->assertSessionHasErrors('captcha');

    assertNoMessageTaken();
});

it('refuses a visitor with no check token, without calling Cloudflare', function () {
    Http::fake();

    $this->post('/contact', visitorMessage(['cf-turnstile-response' => '']))
        ->assertSessionHasErrors('captcha');

    Http::assertNothingSent();
    assertNoMessageTaken();
});

it('refuses a visitor who fills the honeypot, without calling Cloudflare', function () {
    Http::fake();

    $this->post('/contact', visitorMessage(['website' => 'http://spam.example']))
        ->assertSessionHasErrors('captcha');

    Http::assertNothingSent();
    assertNoMessageTaken();
});

it('requires a visitor name and a valid email address', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $this->post('/contact', visitorMessage(['name' => '', 'email' => 'not-an-email']))
        ->assertSessionHasErrors(['name', 'email']);

    assertNoMessageTaken();
});

it('lets a member send with no captcha, from their account details', function () {
    Http::fake();
    $user = User::factory()->create(['name' => 'A Tenant', 'email' => 'tenant@example.com']);

    $this->actingAs($user)->post('/contact', [
        'subject' => 'Question',
        'message' => 'Hello',
        'name' => 'Someone Else',
        'email' => 'someone.else@example.com',
    ])->assertSessionHasNoErrors();

    Http::assertNothingSent();
    $message = ContactMessage::sole();
    expect($message->user_id)->toBe($user->id)
        ->and($message->guest_name)->toBeNull()
        ->and($message->guest_email)->toBeNull()
        ->and($message->senderEmail())->toBe('tenant@example.com');
});

it('throttles sends to five a minute', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    foreach (range(1, 5) as $i) {
        $this->post('/contact', visitorMessage())->assertRedirect();
    }

    $this->post('/contact', visitorMessage())->assertStatus(429);
    expect(ContactMessage::count())->toBe(5);
});

it('shows a visitor message on the admin pages, marked as a visitor', function () {
    $message = ContactMessage::create([
        'user_id' => null,
        'guest_name' => 'A Landlord',
        'guest_email' => 'landlord@example.com',
        'subject' => 'About your letter',
        'message' => 'Hello',
    ]);
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->get(route('admin.contact-messages'))
        ->assertOk()
        ->assertSee('A Landlord')
        ->assertSee('Visitor');

    $this->actingAs($admin)->get(route('admin.contact-messages.show', $message))
        ->assertOk()
        ->assertSee('landlord@example.com')
        ->assertSee('have not been confirmed');
});

it('sends an admin reply to the visitor only when the admin writes one', function () {
    $message = ContactMessage::create([
        'user_id' => null,
        'guest_name' => 'A Landlord',
        'guest_email' => 'landlord@example.com',
        'subject' => 'About your letter',
        'message' => 'Hello',
    ]);
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post(route('admin.contact-messages.reply', $message), ['admin_reply' => 'Thanks, we will look.'])
        ->assertRedirect();

    Mail::assertSent(ContactReply::class, fn ($mail) => $mail->hasTo('landlord@example.com'));
});

// #102 — the off switch.

it('with the switch off, hides the widget and takes a visitor message with no token and no Cloudflare call', function () {
    Config::set('services.turnstile.enabled', false);
    Http::fake();

    $this->get('/contact')
        ->assertOk()
        ->assertDontSee('cf-turnstile', false)
        ->assertDontSee('challenges.cloudflare.com', false)
        ->assertSee('name="website"', false);

    $this->post('/contact', visitorMessage(['cf-turnstile-response' => '']))
        ->assertSessionHasNoErrors();

    Http::assertNothingSent();
    expect(ContactMessage::count())->toBe(1);
});

it('with the switch off, still refuses a filled honeypot', function () {
    Config::set('services.turnstile.enabled', false);

    $this->post('/contact', visitorMessage(['website' => 'x']))->assertSessionHasErrors('captcha');

    assertNoMessageTaken();
});
