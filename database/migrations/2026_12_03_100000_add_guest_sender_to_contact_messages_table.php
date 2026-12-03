<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * #101 — Contact Us open to visitors without an account.
 *
 * A message now comes EITHER from a member (user_id set, name/email read
 * live from the account, as before) OR from a visitor (user_id null,
 * guest_name + guest_email as typed). Existing rows are all members' and
 * are untouched. ContactMessage::senderName()/senderEmail() hide the split.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('guest_name')->nullable()->after('user_id');
            $table->string('guest_email')->nullable()->after('guest_name');
        });
    }

    public function down(): void
    {
        // Visitor messages have no account to hang off; they cannot survive
        // user_id going back to NOT NULL.
        DB::table('contact_messages')->whereNull('user_id')->delete();

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['guest_name', 'guest_email']);
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
