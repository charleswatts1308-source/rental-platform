<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_email',
        'subject',
        'message',
        'admin_reply',
        'replied_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'replied_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * #101 — a message is from a member (read live from the account) or
     * from a visitor (as typed on the form). Views and mail use these, not
     * ->user, so a visitor's message never hits a null user.
     */
    public function isFromVisitor(): bool
    {
        return $this->user_id === null;
    }

    public function senderName(): string
    {
        return $this->isFromVisitor()
            ? (string) $this->guest_name
            : (string) $this->user?->name;
    }

    public function senderEmail(): string
    {
        return $this->isFromVisitor()
            ? (string) $this->guest_email
            : (string) $this->user?->email;
    }
}
