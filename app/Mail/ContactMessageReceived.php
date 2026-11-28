<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * #30 — tells Charlie that a Contact Us message arrived.
 *
 * Before this, store() wrote a row and did nothing else: the only way to
 * learn a message existed was to log into admin and look, while the user
 * had been told on screen "we will get back to you soon". That promise was
 * kept only by memory.
 *
 * #87/#88 (28 Nov 2026) — THIS IS AN ALERT, NOT A REPLY CHANNEL.
 *
 * It used to set Reply-To to the user, so Charlie answered from his own
 * mail client. That put his personal address in front of customers,
 * quoted the internal staff box back at them, and left no record of the
 * reply on the platform. The reply now goes from the admin contact screen
 * (ContactReply, from info@, stored on the row).
 *
 * So there is deliberately NO Reply-To here. Hitting Reply out of habit
 * goes to From — the service address — and never to the customer. The
 * body links to the admin page instead. Nothing in it is written for a
 * customer's eyes, because a customer should now never see it.
 *
 * Still not the full inbox: a customer's follow-up arrives through the
 * enquiry forwarder, outside this screen. That is the later phase.
 */
class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactMessage $contactMessage,
        public string $fromAddress,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->fromAddress, 'renters.rent contact form'),
            subject: 'Contact Us: '.$this->contactMessage->subject,
            tags: [app()->environment()],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message-received');
    }
}
