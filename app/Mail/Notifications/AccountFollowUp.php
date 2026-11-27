<?php

namespace App\Mail\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Follow-up journey email (not started / progress / resolved).
 *
 * Account mail to the tenant only. It MUST NOT create a case_messages row —
 * the escalation counter predicate depends on tenant mail staying out of
 * that table. FollowUpSweep logs it in engagement_messages instead.
 *
 * Subject and body arrive pre-rendered from the template. The "stop these
 * emails" footer is appended HERE, in code, so editing a template can never
 * remove a member's way out.
 */
class AccountFollowUp extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $renderedSubject,
        public string $renderedBody,
        public string $stopUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->renderedSubject);
    }

    public function content(): Content
    {
        $url = e($this->stopUrl);
        $footer = <<<HTML
<p style="margin-top: 24px; font-size: 12px; color: #666;">You're receiving this because you have an account with renters.rent.
<a href="{$url}" style="color: #666;">Stop these follow-up emails</a>. Messages about your repair cases will still reach you.</p>
HTML;

        $body = str_contains($this->renderedBody, '</body>')
            ? str_replace('</body>', $footer."\n</body>", $this->renderedBody)
            : $this->renderedBody.$footer;

        return new Content(htmlString: $body);
    }
}
