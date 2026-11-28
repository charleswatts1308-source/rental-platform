<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 28 Nov 2026 — "The Long Game" members page renamed "Outcomes" (now at
 * /members/outcomes; the old address 301s). The followup_not_started
 * template's link text still names the old page.
 *
 * Swaps only the exact original link text, and only where it is still
 * present: if the wording was changed through the template editor and the
 * phrase is gone, the row is left alone. The {{long_game_url}} placeholder
 * name is unchanged (internal; it now resolves to members.outcomes).
 *
 * Data only, no schema change, so no #18 MariaDB check applies to this file.
 */
return new class extends Migration
{
    private const OLD = '<a href="{{long_game_url}}">The Long Game</a>';

    private const NEW = '<a href="{{long_game_url}}">Outcomes</a>';

    public function up(): void
    {
        $this->swap(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->swap(self::NEW, self::OLD);
    }

    private function swap(string $from, string $to): void
    {
        DB::table('letter_templates')
            ->where('code', 'followup_not_started')
            ->get(['id', 'body'])
            ->each(function ($row) use ($from, $to) {
                if (str_contains($row->body, $from)) {
                    DB::table('letter_templates')->where('id', $row->id)->update([
                        'body' => str_replace($from, $to, $row->body),
                        'updated_at' => now(),
                    ]);
                }
            });
    }
};
