<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Follow-up journey (26 Nov 2026) — the log of follow-up emails sent to
 * members, and the per-user opt-out.
 *
 * DELIBERATELY NOT case_messages. These are account mail to the tenant
 * only. The escalation counter is derived from case_messages (outbound
 * system rows with a stage); a follow-up row there would corrupt it.
 *
 * sent_at is `dateTime`, not `timestamp`: a NOT NULL timestamp is exactly
 * the column MariaDB silently gives ON UPDATE CURRENT_TIMESTAMP (#18, and
 * #93 found it live on page_views). dateTime has no such behaviour.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engagement_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->nullable()->constrained('cases')->nullOnDelete();
            $table->string('code', 40);
            $table->dateTime('sent_at');

            $table->index(['user_id', 'code']);
            $table->index(['case_id', 'code']);
            $table->index('sent_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dateTime('engagement_opt_out_at')->nullable()->after('email_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('engagement_opt_out_at');
        });

        Schema::dropIfExists('engagement_messages');
    }
};
