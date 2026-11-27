<?php

namespace App\Support;

/**
 * Follow-up journey (26 Nov 2026) — the three account templates, as the
 * seeder installs them on a fresh build. Existing boxes get them from the
 * 2026_11_26_100100 data migration, which carries its own copy on purpose
 * (a migration is a historical record and must not change if this file
 * does). After install, the wording lives in the database and is edited
 * through Admin > Letter Templates; switching a row off stops that email.
 *
 * Drafted by Claude for Charlie's edit. The "stop these emails" footer is
 * NOT here — FollowUpSweep appends it in code so it cannot be edited out.
 */
class FollowUpTemplates
{
    /**
     * @return list<array{code: string, description: string, subject: string, body: string}>
     */
    public static function definitions(): array
    {
        return [
            [
                'code' => 'followup_not_started',
                'description' => 'Follow-up: verified member with no case yet. Sent up to engagement.not_started_max times. Account mail, never a case_messages row. Active-row idiom.',
                'subject' => 'Ready to raise your first repair?',
                'body' => self::notStarted(),
            ],
            [
                'code' => 'followup_progress',
                'description' => 'Follow-up: periodic progress update on a case waiting for the landlord, every engagement.progress_interval_days. Account mail, never a case_messages row. Active-row idiom.',
                'subject' => 'Your repair case {{case_reference}}: where things stand',
                'body' => self::progress(),
            ],
            [
                'code' => 'followup_resolved',
                'description' => 'Follow-up: once, shortly after a case is marked resolved. Account mail, never a case_messages row. Active-row idiom.',
                'subject' => 'Your repair case {{case_reference}} is resolved',
                'body' => self::resolved(),
            ],
        ];
    }

    public static function notStarted(): string
    {
        return <<<'HTML'
<p>Hello {{tenant_name}},</p>

<p>Thanks again for joining renters.rent.</p>

<p>Is there something in your home that needs fixing? A dripping tap, a boiler that keeps failing, damp in the bedroom — whatever it is, we put it in writing for you. We send your landlord a formal, dated repair notice and keep a record of everything that follows. If they don't reply, we write again.</p>

<p>It takes a few minutes to start.</p>

<p><a href="{{start_case_url}}" style="display: inline-block; padding: 10px 16px; background: #047857; color: #fff; text-decoration: none; border-radius: 4px;">Raise a repair case</a></p>

<p>Want to know where this can lead? Read <a href="{{long_game_url}}">The Long Game</a> in the Members pages.</p>

<p>renters.rent</p>
HTML;
    }

    public static function progress(): string
    {
        return <<<'HTML'
<p>Hello {{tenant_name}},</p>

<p>Here is where your repair case {{case_reference}} at {{property_address}} stands.</p>

<ul>
  <li>Letters sent to your landlord so far: {{letters_sent}}</li>
  <li>Days since the last letter: {{days_waiting}}</li>
</ul>

<p>{{next_step}}</p>

<p>Every letter and every day of silence is on the record. You don't need to do anything right now — we'll keep going.</p>

<p><a href="{{case_url}}" style="display: inline-block; padding: 10px 16px; background: #047857; color: #fff; text-decoration: none; border-radius: 4px;">View your case</a></p>

<p>renters.rent</p>
HTML;
    }

    public static function resolved(): string
    {
        return <<<'HTML'
<p>Hello {{tenant_name}},</p>

<p>Your repair case {{case_reference}} at {{property_address}} has been marked as resolved. We're glad it's sorted.</p>

<p>The full record stays in your account, so if the problem comes back you have the history to show for it.</p>

<p>If something else needs fixing, you can raise a new case at any time.</p>

<p><a href="{{start_case_url}}" style="display: inline-block; padding: 10px 16px; background: #047857; color: #fff; text-decoration: none; border-radius: 4px;">Raise another repair case</a></p>

<p>renters.rent</p>
HTML;
    }
}
