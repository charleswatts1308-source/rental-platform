<div style="background: #fff4e5; color: #222; border-left: 4px solid #e08a00; padding: 12px 16px; margin-bottom: 20px; font-size: 14px;">
    <div><strong>Don't reply to this email — answer from the admin page.</strong></div>
    <div style="margin-top: 10px;">
        <a href="{{ route('admin.contact-messages.show', $contactMessage->id) }}"
           style="display: inline-block; background: #2d6a4f; color: #fff; padding: 8px 14px; text-decoration: none; border-radius: 4px;">Open this message in admin</a>
    </div>
</div>

<div style="font-size: 13px; color: #444; margin-bottom: 12px;">
    <div><strong>From:</strong> {{ $contactMessage->senderName() }} &lt;{{ $contactMessage->senderEmail() }}&gt;@if($contactMessage->isFromVisitor()) (visitor, no account — address not confirmed)@endif</div>
    <div><strong>Received:</strong> {{ $contactMessage->created_at?->format('d M Y H:i') }}</div>
</div>

<p><strong>{{ $contactMessage->subject }}</strong></p>

<div>{!! nl2br(e($contactMessage->message)) !!}</div>
