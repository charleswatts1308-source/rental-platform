<?php

namespace App\Console\Commands;

use App\Services\Engagement\FollowUpSweep;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Daily follow-up journey run. All decisions live in FollowUpSweep, which
 * takes $now as a parameter; this command only supplies the real clock.
 * Off unless the engagement.enabled setting is Yes.
 */
class EngagementSweep extends Command
{
    protected $signature = 'engagement:sweep';

    protected $description = 'Send due follow-up emails to members (welcome journey, case progress, case resolved).';

    public function handle(FollowUpSweep $sweep): int
    {
        $result = $sweep->run(Carbon::now());

        if (! $result['enabled']) {
            $this->line('engagement:sweep — switched off (engagement.enabled = No). Nothing sent.');

            return self::SUCCESS;
        }

        $parts = [];
        foreach ($result['by_code'] as $code => $n) {
            $parts[] = "{$code}={$n}";
        }

        $this->line(sprintf(
            'engagement:sweep — sent %d%s%s',
            $result['sent'],
            $parts ? ' ('.implode(', ', $parts).')' : '',
            $result['capped'] ? '; daily cap reached' : '',
        ));

        return self::SUCCESS;
    }
}
