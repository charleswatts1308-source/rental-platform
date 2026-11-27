<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SettingChangeHist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * D16 / Surface B — admin editor for the `settings` rows (intervals, caps,
 * ladder lengths, and the B2 in-flight flag). Edits values only — no
 * create/delete: the keys are machinery vocabulary, not user data.
 *
 * B1: out-of-range values that would stall the sweep are hard-rejected on
 * save. B3: every changed value appends a settings_change_hist row.
 */
class SettingController extends Controller
{
    /**
     * The editable settings. `int` keys require a whole number >= 1 (a
     * smaller value would stall the sweep — B1). `flag` keys are 0/1.
     * `range` keys carry their own min/max and MAY be zero — the sweep
     * does not read them, so B1's floor does not apply.
     * Form field names can't contain dots (PHP mangles them), so each maps
     * to an underscore-safe field via fieldName().
     *
     * @return list<array{key: string, label: string, type: 'int'|'flag'|'range', min?: int, max?: int, help?: string, default?: string}>
     */
    private function editableSettings(): array
    {
        return [
            ['key' => 'escalation.interval_days', 'section' => 'Landlord silence', 'label' => 'Days of landlord silence before each escalation', 'type' => 'int'],
            ['key' => 'escalation.max_notices', 'label' => 'Maximum number of escalation notices', 'type' => 'int'],
            ['key' => 'nudge.first_days', 'label' => 'Days before the first tenant nudge', 'type' => 'int'],
            ['key' => 'nudge.second_days', 'label' => 'Days before the second tenant nudge', 'type' => 'int'],
            ['key' => 'nudge.dormancy_days', 'label' => 'Days before a case goes dormant', 'type' => 'int'],
            ['key' => 'dormancy.revival_days', 'label' => 'Days a dormant case can still be revived', 'type' => 'int'],
            ['key' => 'hold.max_days', 'label' => 'Maximum hold duration (days)', 'type' => 'int'],
            [
                'key' => 'escalation.apply_inflight',
                'label' => 'Applies to In-flight cases',
                'type' => 'flag',
                'help' => 'When No (default), an interval change affects new cases only; cases already running keep the intervals they started under. When Yes, changes also reach in-flight cases at the next sweep.',
            ],
            [
                'key' => 'attachments.first_notice_max',
                'label' => 'Photos a tenant may attach to letter 1',
                'type' => 'range',
                'min' => 0,
                'max' => 3,
                'help' => 'A CEILING on what the tenant may choose — never an instruction to attach. '
                    .'Set to 0 to switch photo uploads off entirely; the form then explains why rather than '
                    .'silently losing the input. Chasing letters (stages 2-4) never carry attachments at any '
                    .'setting, because no one is present to choose them. A change here applies to cases '
                    .'started afterwards; photos already staged by a tenant mid-flight are always honoured.',
            ],
            [
                'key' => 'attachments.reply_max',
                'label' => 'Photos a tenant may attach to a reply',
                'type' => 'range',
                'min' => 0,
                'max' => 3,
                // Matches PhotoLimits::replyCeiling()'s own fallback, so the
                // form shows what the app is actually doing on a box where
                // the key has not been stored yet.
                'default' => (string) \App\Support\PhotoLimits::ceiling(),
                'help' => 'Separate from letter 1 on purpose. A ceiling of 0 exists on deliverability '
                    .'grounds, and the risk is a cold letter to a stranger carrying an attachment — once '
                    .'the landlord has written back, that risk has largely gone. So letter 1 can refuse '
                    .'photos while replies allow them. Left unset, this follows the letter-1 ceiling.',
            ],

            // ---- Follow-up emails to members (26 Nov 2026) ----------------
            // Read by FollowUpSweep, not the silence sweep, so zero is a
            // legitimate value where it means "off" — hence `range`.
            [
                'key' => 'engagement.enabled',
                // Starts a new group on the page: green divider + heading.
                'section' => 'Follow-up emails to members',
                'label' => 'Follow-up emails: switched on',
                'type' => 'flag',
                'default' => '0',
                'help' => 'Master switch for the follow-up emails (first-case reminders, progress updates, '
                    .'case-resolved). Off by default, so nothing is sent until you turn it on. Runs daily at 09:00. '
                    .'The welcome email and the case reminders are not affected by this switch.',
            ],
            [
                'key' => 'engagement.not_started_first_days',
                'label' => 'Follow-ups: days after joining for the first "raise your first repair" reminder',
                'type' => 'range', 'min' => 1, 'max' => 60, 'default' => '3',
            ],
            [
                'key' => 'engagement.not_started_second_days',
                'label' => 'Follow-ups: days after joining for the second reminder',
                'type' => 'range', 'min' => 1, 'max' => 90, 'default' => '10',
                'help' => 'Never sent on the day after the first reminder, even for someone who joined long ago.',
            ],
            [
                'key' => 'engagement.not_started_max',
                'label' => 'Follow-ups: how many "raise your first repair" reminders (0 = none)',
                'type' => 'range', 'min' => 0, 'max' => 2, 'default' => '2',
            ],
            [
                'key' => 'engagement.progress_interval_days',
                'label' => 'Follow-ups: days between progress updates on a case waiting for the landlord (0 = off)',
                'type' => 'range', 'min' => 0, 'max' => 90, 'default' => '14',
            ],
            [
                'key' => 'engagement.daily_cap',
                'label' => 'Follow-ups: most emails sent in one day, across all members',
                'type' => 'range', 'min' => 0, 'max' => 1000, 'default' => '50',
                'help' => 'Stops a backlog flooding out on the day the switch is turned on. Anyone not reached '
                    .'today is picked up on a later day. Each member gets at most one follow-up a day regardless.',
            ],
        ];
    }

    private function fieldName(string $key): string
    {
        return str_replace('.', '_', $key);
    }

    public function index(): View
    {
        $settings = array_map(function (array $spec): array {
            $spec['field'] = $this->fieldName($spec['key']);
            // A key that has never been stored renders with its DEFAULT,
            // not blank. Every field on this form is required, so a blank
            // one would refuse the whole save — meaning a newly deployed
            // setting could lock an admin out of editing any of the
            // others until somebody seeded a row by hand. Found before
            // deploying #73 rather than after.
            $spec['value'] = (string) (Setting::get($spec['key']) ?? ($spec['default'] ?? ''));

            return $spec;
        }, $this->editableSettings());

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $specs = $this->editableSettings();

        $rules = [];
        $messages = [
            'integer' => 'This value must be a whole number.',
            'min' => 'This value must be at least 1 — a smaller value would stall the sweep.',
            'in' => 'This value must be Yes or No.',
        ];

        foreach ($specs as $spec) {
            $field = $this->fieldName($spec['key']);

            $rules[$field] = match ($spec['type']) {
                'flag' => ['required', 'in:0,1'],
                'range' => ['required', 'integer', 'min:'.$spec['min'], 'max:'.$spec['max']],
                default => ['required', 'integer', 'min:1'],
            };

            // The generic `min` message above is about stalling the sweep,
            // which is true of the interval keys and meaningless for a
            // range key (whose floor is legitimately 0). Override both
            // bounds per-field so the message states the actual range.
            if ($spec['type'] === 'range') {
                $bounds = "This value must be between {$spec['min']} and {$spec['max']}.";
                $messages["{$field}.min"] = $bounds;
                $messages["{$field}.max"] = $bounds;
            }
        }

        $data = $request->validate($rules, $messages);

        foreach ($specs as $spec) {
            $field = $this->fieldName($spec['key']);
            $new = (string) $data[$field];
            // An unstored key is AT its default (index() shows the default),
            // so saving the form unchanged is not a change — no audit row,
            // no row written. Otherwise every newly deployed setting would
            // log a spurious "'' -> default" the first time anyone saves.
            $old = (string) (Setting::get($spec['key']) ?? ($spec['default'] ?? ''));

            if ($new === $old) {
                continue;
            }

            SettingChangeHist::create([
                'setting_key' => $spec['key'],
                'edited_by_user_id' => $request->user()->id,
                'old_value' => $old,
                'new_value' => $new,
            ]);

            Setting::updateOrCreate(['key' => $spec['key']], ['value' => $new]);
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Settings saved.');
    }
}
