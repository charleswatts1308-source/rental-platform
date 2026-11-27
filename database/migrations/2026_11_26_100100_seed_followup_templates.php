<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Follow-up journey (26 Nov 2026) — seeds the three followup_* account
 * templates on environments that already exist. LetterTemplateSeeder
 * carries them for a fresh build (via App\Support\FollowUpTemplates).
 *
 * Same shape as 2026_10_18_120000_seed_welcome_registered_template: insert
 * only if absent (never overwrite wording edited through the template
 * editor), and the bodies are COPIED here deliberately so this historical
 * record never depends on what the support class says later.
 *
 * Data only, no schema change, so no #18 MariaDB check applies to this file.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->templates() as $t) {
            if (DB::table('letter_templates')->where('code', $t['code'])->exists()) {
                continue;
            }

            DB::table('letter_templates')->insert($t + [
                'type' => 'account',
                'stage' => null,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('letter_templates')
            ->whereIn('code', ['followup_not_started', 'followup_progress', 'followup_resolved'])
            ->delete();
    }

    private function templates(): array
    {
        return [
            [
                'code' => 'followup_not_started',
                'description' => 'Follow-up: verified member with no case yet. Sent up to engagement.not_started_max times. Account mail, never a case_messages row. Active-row idiom.',
                'subject' => 'Ready to raise your first repair?',
                'body' => <<<'HTML'
<p>Hello {{tenant_name}},</p>

<p>Thanks again for joining renters.rent.</p>

<p>Is there something in your home that needs fixing? A dripping tap, a boiler that keeps failing, damp in the bedroom — whatever it is, we put it in writing for you. We send your landlord a formal, dated repair notice and keep a record of everything that follows. If they don't reply, we write again.</p>

<p>It takes a few minutes to start.</p>

<p><a href="{{start_case_url}}" style="display: inline-block; padding: 10px 16px; background: #047857; color: #fff; text-decoration: none; border-radius: 4px;">Raise a repair case</a></p>

<p>Want to know where this can lead? Read <a href="{{long_game_url}}">The Long Game</a> in the Members pages.</p>

<p>renters.rent</p>
HTML,
            ],
            [
                'code' => 'followup_progress',
                'description' => 'Follow-up: periodic progress update on a case waiting for the landlord, every engagement.progress_interval_days. Account mail, never a case_messages row. Active-row idiom.',
                'subject' => 'Your repair case {{case_reference}}: where things stand',
                'body' => <<<'HTML'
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
HTML,
            ],
            [
                'code' => 'followup_resolved',
                'description' => 'Follow-up: once, shortly after a case is marked resolved. Account mail, never a case_messages row. Active-row idiom.',
                'subject' => 'Your repair case {{case_reference}} is resolved',
                'body' => <<<'HTML'
<p>Hello {{tenant_name}},</p>

<p>Your repair case {{case_reference}} at {{property_address}} has been marked as resolved. We're glad it's sorted.</p>

<p>The full record stays in your account, so if the problem comes back you have the history to show for it.</p>

<p>If something else needs fixing, you can raise a new case at any time.</p>

<p><a href="{{start_case_url}}" style="display: inline-block; padding: 10px 16px; background: #047857; color: #fff; text-decoration: none; border-radius: 4px;">Raise another repair case</a></p>

<p>renters.rent</p>
HTML,
            ],
        ];
    }
};
