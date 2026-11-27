<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One follow-up email sent to a member (welcome journey / progress /
 * resolved). Account mail — never a case_messages row; see the migration.
 */
class EngagementMessage extends Model
{
    public const NOT_STARTED = 'not_started';
    public const PROGRESS = 'progress';
    public const RESOLVED = 'resolved';

    public $timestamps = false;

    protected $fillable = ['user_id', 'case_id', 'code', 'sent_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(RepairCase::class, 'case_id');
    }
}
