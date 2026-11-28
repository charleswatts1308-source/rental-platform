<?php

use App\Mail\ContactMessageReceived;
use App\Mail\ContactReply;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    Config::set('services.mailgun.inbound_domain', 'mg.renters.rent');
    Config::set('enquiries.forward_to', 'private@example.com');
    Mail::fake();
});

/*
 * #30 — Contact Us used to write a row and do nothing else. The only way to
 * learn a message existed was to log into admin and look, while the user had
 * been told "we will get back to you soon". These pin the notification.
 *
 * #87/#88 (28 Nov 2026): the notification is an ALERT, not a reply channel.
 * It used to carry Reply-To = the user, so replies went from Charlie's
 * personal mailbox. Now it must NOT reply to the user, and must link to the
 * admin page, where the reply is sent from info@ and recorded.
 */

it('alerts the configured mailbox when a contact message is submitted', function () {
    $user = User::factory()->create(['email' => 'tenant@example.com', 'name' => 'A Tenant']);

    $this->actingAs($user)->post('/contact', [
        'subject' => 'Is this service free?',
        'message' => 'I would like to know before I raise a case.',
    ])->assertRedirect(route('contact.create'));

    $message = ContactMessage::sole();

    Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) use ($message) {
        $envelope = $mail->envelope();

        return $mail->hasTo('private@example.com')
            && $envelope->from->address === 'info@mg.renters.rent'
            && str_contains($envelope->subject, 'Is this service free?')
            // Reply must never reach the customer — that was #87.
            && $envelope->replyTo === []
            && ! $mail->hasReplyTo('tenant@example.com');
    });

    $html = (new ContactMessageReceived($message->load('user'), 'info@mg.renters.rent'))->render();

    expect($html)
        ->toContain(route('admin.contact-messages.show', $message->id))
        ->toContain("Don't reply to this email")
        // #88: the old staff box must be gone.
        ->not->toContain('Replying to this email answers the sender directly');
});

it('shows when the message was received in the alert', function () {
    // #89: "Received:" rendered empty because created_at is a database
    // default and the alert was built from the in-memory model.
    $user = User::factory()->create();

    $this->actingAs($user)->post('/contact', [
        'subject' => 'Hello',
        'message' => 'Anyone there?',
    ]);

    Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
        $created = $mail->contactMessage->created_at;

        return $created !== null
            && str_contains($mail->render(), 'Received:</strong> '.$created->format('d M Y H:i'));
    });
});

it('still stores the message when no forward address is configured', function () {
    Config::set('enquiries.forward_to', null);

    $user = User::factory()->create();

    $this->actingAs($user)->post('/contact', [
        'subject' => 'Hello',
        'message' => 'Anyone there?',
    ])->assertRedirect(route('contact.create'));

    // The row is what makes the on-screen promise recoverable. A mail
    // failure must never cost us the message.
    expect(ContactMessage::count())->toBe(1);
    Mail::assertNothingSent();
});

it('sends the admin reply from an address that can actually receive', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $user = User::factory()->create(['email' => 'tenant@example.com']);

    $message = ContactMessage::create([
        'user_id' => $user->id,
        'subject' => 'A question',
        'message' => 'Some text',
    ]);

    $this->actingAs($admin)
        ->post('/admin/contact-messages/'.$message->id.'/reply', [
            'admin_reply' => 'Here is your answer.',
        ]);

    Mail::assertSent(ContactReply::class, function (ContactReply $mail) {
        // Was noreply@renters.rent — an apex address with no mailbox, so a
        // user hitting Reply wrote into nothing and nobody found out.
        return $mail->envelope()->from->address === 'info@mg.renters.rent';
    });
});
