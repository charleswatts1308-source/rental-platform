<?php

namespace App\Services\Engagement;

use App\Enums\CaseStatus;
use App\Enums\MessageDirection;
use App\Enums\SenderRole;
use App\Mail\Notifications\AccountFollowUp;
use App\Models\CaseMessage;
use App\Models\EngagementMessage;
use App\Models\LetterTemplate;
use App\Models\RepairCase;
use App\Models\Setting;
use App\Models\User;
use App\Services\LetterTemplateRenderer;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

/**
 * Follow-up journey (26 Nov 2026). Once a day, decides for each member at
 * most ONE follow-up email and sends it:
 *
 *   1. resolved     — a case marked resolved in the last RESOLVED_WINDOW_DAYS
 *                     days that has not had one yet (once per case)
 *   2. progress     — a case waiting on the landlord, every
 *                     engagement.progress_interval_days (0 = off)
 *   3. not_started  — verified, no case at all: at first_days after
 *                     verification, then second_days, up to max (0–2)
 *
 * Highest priority wins; one email per member per run, so nobody gets two
 * in a day. engagement.daily_cap limits the whole run. engagement.enabled
 * is the master switch and DEFAULTS OFF — deploying sends nothing until an
 * admin turns it on.
 *
 * Time is injected ($now), never read from the clock here (CLAUDE.md Time).
 * Account mail only: logged in engagement_messages, never case_messages.
 * A failed send is reported and NOT logged, so it is retried next run.
 */
class FollowUpSweep
{
    /** A resolved case older than this gets no "resolved" email — stops a
     *  backlog of old resolved cases being thanked on switch-on day. */
    public const RESOLVED_WINDOW_DAYS = 7;

    public function __construct(private LetterTemplateRenderer $renderer) {}

    /**
     * @return array{enabled: bool, sent: int, by_code: array<string, int>, capped: bool}
     */
    public function run(CarbonInterface $now): array
    {
        $summary = ['enabled' => false, 'sent' => 0, 'by_code' => [], 'capped' => false];

        if (! (bool) (int) Setting::get('engagement.enabled', 0)) {
            return $summary;
        }
        $summary['enabled'] = true;

        $cfg = [
            'first' => max(1, (int) Setting::get('engagement.not_started_first_days', 3)),
            'second' => max(1, (int) Setting::get('engagement.not_started_second_days', 10)),
            'max' => max(0, min(2, (int) Setting::get('engagement.not_started_max', 2))),
            'interval' => max(0, (int) Setting::get('engagement.progress_interval_days', 14)),
            'cap' => max(0, (int) Setting::get('engagement.daily_cap', 50)),
        ];

        $templates = LetterTemplate::query()
            ->where('type', 'account')
            ->whereIn('code', ['followup_not_started', 'followup_progress', 'followup_resolved'])
            ->where('active', true)
            ->get()
            ->keyBy('code');

        $sentToday = EngagementMessage::where('sent_at', '>=', $now->copy()->startOfDay())->count();

        $users = User::query()
            ->whereNotNull('email_verified_at')
            ->whereNull('engagement_opt_out_at')
            ->where('is_admin', false)
            ->orderBy('id')
            ->get();

        foreach ($users as $user) {
            if ($sentToday >= $cfg['cap']) {
                $summary['capped'] = true;
                break;
            }

            $pick = $this->choose($user, $now, $cfg, $templates);
            if ($pick === null) {
                continue;
            }

            if ($this->send($user, $pick, $now)) {
                $sentToday++;
                $summary['sent']++;
                $summary['by_code'][$pick['code']] = ($summary['by_code'][$pick['code']] ?? 0) + 1;
            }
        }

        return $summary;
    }

    /**
     * @return array{code: string, case: ?RepairCase, template: LetterTemplate}|null
     */
    private function choose(User $user, CarbonInterface $now, array $cfg, $templates): ?array
    {
        $cases = RepairCase::query()
            ->with('property')
            ->where('tenant_user_id', $user->id)
            ->orderBy('opened_at')
            ->get();

        $log = EngagementMessage::where('user_id', $user->id)->get();

        // 1. resolved — once per case, recent closures only.
        if ($templates->has('followup_resolved')) {
            foreach ($cases as $case) {
                if ($case->status === CaseStatus::Resolved
                    && $case->closed_at !== null
                    && $case->closed_at->gte($now->copy()->subDays(self::RESOLVED_WINDOW_DAYS))
                    && ! $log->where('case_id', $case->id)->where('code', EngagementMessage::RESOLVED)->count()) {
                    return ['code' => EngagementMessage::RESOLVED, 'case' => $case, 'template' => $templates['followup_resolved']];
                }
            }
        }

        // 2. progress — every interval while the landlord holds the ball.
        if ($cfg['interval'] > 0 && $templates->has('followup_progress')) {
            foreach ($cases as $case) {
                if ($case->status !== CaseStatus::AwaitingLandlord) {
                    continue;
                }
                $last = $log->where('case_id', $case->id)->where('code', EngagementMessage::PROGRESS)
                    ->sortByDesc('sent_at')->first();
                $base = $last?->sent_at ?? $case->opened_at;
                if ($base !== null && $now->gte($base->copy()->addDays($cfg['interval']))) {
                    return ['code' => EngagementMessage::PROGRESS, 'case' => $case, 'template' => $templates['followup_progress']];
                }
            }
        }

        // 3. not started — no case at all.
        if ($cases->isEmpty() && $cfg['max'] > 0 && $templates->has('followup_not_started')) {
            $sent = $log->where('code', EngagementMessage::NOT_STARTED)->sortByDesc('sent_at');
            if ($sent->count() >= $cfg['max']) {
                return null;
            }

            $verified = $user->email_verified_at;
            if ($sent->isEmpty()) {
                $due = $verified->copy()->addDays($cfg['first']);
            } else {
                // Never two reminders on consecutive days, even for a member
                // who joined long before the switch was turned on.
                $gap = max(1, $cfg['second'] - $cfg['first']);
                $due = $verified->copy()->addDays($cfg['second'])
                    ->max($sent->first()->sent_at->copy()->addDays($gap));
            }

            if ($now->gte($due)) {
                return ['code' => EngagementMessage::NOT_STARTED, 'case' => null, 'template' => $templates['followup_not_started']];
            }
        }

        return null;
    }

    /**
     * @param  array{code: string, case: ?RepairCase, template: LetterTemplate}  $pick
     */
    private function send(User $user, array $pick, CarbonInterface $now): bool
    {
        $rendered = $this->renderer->render($pick['template'], $this->vars($user, $pick['case'], $now));

        try {
            Mail::to($user->email)->send(new AccountFollowUp(
                renderedSubject: $rendered['subject'],
                renderedBody: $rendered['body'],
                stopUrl: URL::signedRoute('followups.stop', ['user' => $user->id]),
            ));
        } catch (Throwable $e) {
            report($e);

            return false;
        }

        EngagementMessage::create([
            'user_id' => $user->id,
            'case_id' => $pick['case']?->id,
            'code' => $pick['code'],
            'sent_at' => $now,
        ]);

        return true;
    }

    /**
     * @return array<string, string|int|null>
     */
    private function vars(User $user, ?RepairCase $case, CarbonInterface $now): array
    {
        $vars = [
            'tenant_name' => $user->name,
            'start_case_url' => route('cases.create'),
            'long_game_url' => route('members.long-game'),
        ];

        if ($case === null) {
            return $vars;
        }

        $letters = CaseMessage::query()
            ->where('case_id', $case->id)
            ->where('direction', MessageDirection::Outbound)
            ->where('sender_role', SenderRole::System)
            ->whereNotNull('stage_at_send');

        $lastLetter = (clone $letters)->max('sent_at');
        $next = $case->nextEscalationDate();

        return $vars + [
            'case_reference' => $case->url_slug,
            'case_url' => route('cases.show', $case->url_slug),
            'property_address' => trim(($case->property?->address_line1 ?? '').', '.($case->property?->postcode ?? ''), ', '),
            'letters_sent' => (clone $letters)->count(),
            'days_waiting' => $lastLetter ? (int) floor(\Illuminate\Support\Carbon::parse($lastLetter)->diffInDays($now)) : 0,
            'next_step' => $next
                ? 'If there is still no reply, the next letter goes on '.$next->format('j F Y').'.'
                : '',
        ];
    }
}
