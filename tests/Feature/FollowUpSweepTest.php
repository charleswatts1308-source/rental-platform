<?php

use App\Enums\CaseStatus;
use App\Mail\Notifications\AccountFollowUp;
use App\Models\CaseMessage;
use App\Models\EngagementMessage;
use App\Models\LetterTemplate;
use App\Models\RepairCase;
use App\Models\Setting;
use App\Models\User;
use App\Services\Engagement\FollowUpSweep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

/*
 * Follow-up journey (26 Nov 2026). Time is injected: every run passes $now
 * explicitly, exactly as the command does with the real clock.
 */

function followupsOn(array $overrides = []): void
{
    foreach (['engagement.enabled' => '1'] + $overrides as $key => $value) {
        Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }
}

function runFollowUps(string $at): array
{
    return app(FollowUpSweep::class)->run(Carbon::parse($at));
}

function memberVerifiedAt(string $at, array $attrs = []): User
{
    return User::factory()->create(['email_verified_at' => Carbon::parse($at)] + $attrs);
}

beforeEach(fn () => Mail::fake());

// ---- master switch ---------------------------------------------------

it('sends nothing while switched off, which is the default', function () {
    memberVerifiedAt('2026-11-01');

    $result = runFollowUps('2026-11-20 09:00');

    expect($result['enabled'])->toBeFalse();
    Mail::assertNothingSent();
    expect(EngagementMessage::count())->toBe(0);
});

// ---- not started -------------------------------------------------------

it('sends the first "raise your first repair" reminder on day 3, not before', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-11-01 10:00');

    runFollowUps('2026-11-03 09:00');
    Mail::assertNothingSent();

    runFollowUps('2026-11-04 10:00');
    Mail::assertSent(AccountFollowUp::class, fn ($m) => $m->hasTo($user->email)
        && $m->renderedSubject === 'Ready to raise your first repair?');

    $row = EngagementMessage::sole();
    expect($row->code)->toBe('not_started')->and($row->case_id)->toBeNull();
});

it('sends the second reminder at day 10, never on consecutive days, and stops at the maximum', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-09-01'); // joined long before switch-on

    runFollowUps('2026-11-20 09:00');   // reminder 1
    runFollowUps('2026-11-21 09:00');   // too soon after reminder 1 (gap 7)
    expect(EngagementMessage::where('user_id', $user->id)->count())->toBe(1);

    runFollowUps('2026-11-27 09:00');   // reminder 2
    runFollowUps('2026-12-30 09:00');   // max 2 reached
    expect(EngagementMessage::where('user_id', $user->id)->count())->toBe(2);
});

it('sends no first-repair reminder to a member who already has a case, or when the maximum is 0', function () {
    followupsOn();
    $withCase = memberVerifiedAt('2026-11-01');
    RepairCase::factory()->create(['tenant_user_id' => $withCase->id, 'status' => CaseStatus::Open]);

    runFollowUps('2026-11-20 09:00');
    Mail::assertNothingSent();

    followupsOn(['engagement.not_started_max' => 0]);
    memberVerifiedAt('2026-11-01');
    runFollowUps('2026-11-21 09:00');
    Mail::assertNothingSent();
});

// ---- progress --------------------------------------------------------

it('sends a progress update every interval while the case waits on the landlord', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-10-01');
    $case = RepairCase::factory()->create([
        'tenant_user_id' => $user->id,
        'status' => CaseStatus::AwaitingLandlord,
        'ball_with' => 'landlord',
        'opened_at' => Carbon::parse('2026-11-01 08:00'),
        'silence_clock_started_at' => Carbon::parse('2026-11-01 08:00'),
        'silence_settings_snapshot' => ['escalation.interval_days' => 14],
    ]);
    CaseMessage::factory()->create(['case_id' => $case->id, 'sent_at' => Carbon::parse('2026-11-01 08:00')]);

    runFollowUps('2026-11-14 09:00');   // 13 days — not yet
    Mail::assertNothingSent();

    runFollowUps('2026-11-15 09:00');   // 14 days
    Mail::assertSent(AccountFollowUp::class, function ($m) use ($case) {
        return str_contains($m->renderedSubject, $case->url_slug)
            && str_contains($m->renderedBody, 'Letters sent to your landlord so far: 1')
            && str_contains($m->renderedBody, 'Days since the last letter: 14')
            && str_contains($m->renderedBody, 'the next letter goes on 15 November 2026')
            && str_contains($m->renderedBody, route('cases.show', $case->url_slug));
    });

    runFollowUps('2026-11-20 09:00');   // inside the next interval
    runFollowUps('2026-11-29 09:00');   // next one due
    expect(EngagementMessage::where('code', 'progress')->count())->toBe(2);
});

it('sends no progress updates when the interval is 0', function () {
    followupsOn(['engagement.progress_interval_days' => 0]);
    $user = memberVerifiedAt('2026-10-01');
    RepairCase::factory()->create([
        'tenant_user_id' => $user->id,
        'status' => CaseStatus::AwaitingLandlord,
        'opened_at' => Carbon::parse('2026-10-01'),
    ]);

    runFollowUps('2026-11-20 09:00');
    Mail::assertNothingSent();
});

// ---- resolved --------------------------------------------------------

it('sends one resolved email for a recently resolved case, and none for an old one', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-10-01');
    $recent = RepairCase::factory()->create([
        'tenant_user_id' => $user->id,
        'status' => CaseStatus::Resolved,
        'closed_at' => Carbon::parse('2026-11-18'),
    ]);
    RepairCase::factory()->create([
        'tenant_user_id' => $user->id,
        'status' => CaseStatus::Resolved,
        'closed_at' => Carbon::parse('2026-10-01'),
    ]);

    runFollowUps('2026-11-20 09:00');
    runFollowUps('2026-11-21 09:00');

    expect(EngagementMessage::where('code', 'resolved')->pluck('case_id')->all())->toBe([$recent->id]);
});

// ---- priority, cap, exclusions ---------------------------------------

it('sends one follow-up per member per day, resolved first', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-10-01');
    RepairCase::factory()->create(['tenant_user_id' => $user->id, 'status' => CaseStatus::Resolved, 'closed_at' => Carbon::parse('2026-11-19')]);
    RepairCase::factory()->create(['tenant_user_id' => $user->id, 'status' => CaseStatus::AwaitingLandlord, 'opened_at' => Carbon::parse('2026-10-01')]);

    runFollowUps('2026-11-20 09:00');
    expect(EngagementMessage::pluck('code')->all())->toBe(['resolved']);

    runFollowUps('2026-11-21 09:00');
    expect(EngagementMessage::pluck('code')->sort()->values()->all())->toBe(['progress', 'resolved']);
});

it('stops at the daily cap and picks the rest up another day', function () {
    followupsOn(['engagement.daily_cap' => 2]);
    foreach (range(1, 3) as $i) {
        memberVerifiedAt('2026-11-01');
    }

    $day1 = runFollowUps('2026-11-20 09:00');
    expect($day1['sent'])->toBe(2)->and($day1['capped'])->toBeTrue();

    runFollowUps('2026-11-21 09:00');
    expect(EngagementMessage::distinct('user_id')->count('user_id'))->toBe(3);
});

it('skips opted-out members, admins and unverified accounts', function () {
    followupsOn();
    memberVerifiedAt('2026-11-01', ['engagement_opt_out_at' => Carbon::parse('2026-11-02')]);
    $admin = memberVerifiedAt('2026-11-01');
    $admin->forceFill(['is_admin' => true])->save();
    User::factory()->unverified()->create();

    runFollowUps('2026-11-20 09:00');
    Mail::assertNothingSent();
});

it('sends nothing of a type whose template is switched off', function () {
    followupsOn();
    LetterTemplate::where('code', 'followup_not_started')->update(['active' => false]);
    memberVerifiedAt('2026-11-01');

    runFollowUps('2026-11-20 09:00');
    Mail::assertNothingSent();
});

it('never writes a case_messages row', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-10-01');
    RepairCase::factory()->create(['tenant_user_id' => $user->id, 'status' => CaseStatus::AwaitingLandlord, 'opened_at' => Carbon::parse('2026-10-01')]);
    $before = CaseMessage::count();

    runFollowUps('2026-11-20 09:00');

    expect(EngagementMessage::count())->toBe(1)->and(CaseMessage::count())->toBe($before);
});

// ---- the stop link ---------------------------------------------------

it('puts a working stop link in every follow-up, and only the POST opts out', function () {
    followupsOn();
    $user = memberVerifiedAt('2026-11-01');
    runFollowUps('2026-11-20 09:00');

    $mail = null;
    Mail::assertSent(AccountFollowUp::class, function ($m) use (&$mail) {
        $mail = $m;

        return true;
    });
    $html = $mail->render();
    expect($html)->toContain('Stop these follow-up emails')->toContain(e($mail->stopUrl));

    // A scanner fetching the link must not opt anyone out.
    $this->get($mail->stopUrl)->assertOk()->assertSee('Stop follow-up emails');
    expect($user->fresh()->engagement_opt_out_at)->toBeNull();

    $this->post($mail->stopUrl)->assertOk()->assertSee("We won't send you any more follow-up emails.", false);
    expect($user->fresh()->engagement_opt_out_at)->not->toBeNull();
});

it('refuses a stop link without a valid signature', function () {
    $user = User::factory()->create();

    $this->get("/followups/stop/{$user->id}")->assertForbidden();
    $this->post("/followups/stop/{$user->id}")->assertForbidden();
    expect($user->fresh()->engagement_opt_out_at)->toBeNull();
});

// ---- settings --------------------------------------------------------

it('shows the follow-up settings and accepts 0 for the progress interval', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $page = $this->actingAs($admin)->get('/admin/settings')->assertOk();
    $page->assertSee('Follow-up emails: switched on')->assertSee('days between progress updates');

    // Submit the form as rendered, changing two values.
    preg_match_all('/name="([a-z_]+)"[^>]*value="([^"]*)"/', $page->getContent(), $m, PREG_SET_ORDER);
    $form = [];
    foreach ($m as [, $name, $value]) {
        $form[$name] = $value;
    }
    // Yes/No settings are dropdowns, which the scrape above does not read.
    $form['escalation_apply_inflight'] = '0';
    $form['engagement_enabled'] = '1';
    $form['engagement_progress_interval_days'] = '0';

    $this->actingAs($admin)->post('/admin/settings', $form + ['_token' => csrf_token()])
        ->assertSessionHasNoErrors();

    expect(Setting::get('engagement.enabled'))->toBe('1')
        ->and(Setting::get('engagement.progress_interval_days'))->toBe('0');
});
