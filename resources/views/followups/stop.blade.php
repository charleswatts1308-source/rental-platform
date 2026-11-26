@extends('layouts.app')

@section('title', 'Follow-up emails')

@section('content')
<div class="py-4" style="max-width: 640px;">
    <h1 class="h3 mb-4">Follow-up emails</h1>

    @if($done)
        <p>Done. We won't send you any more follow-up emails.</p>
        <p class="mb-0">Messages about your repair cases — letters, replies, and anything you need to act
            on — will still reach you.</p>
    @else
        <p>Stop the follow-up emails we send to {{ $user->email }}? These are the reminders to raise a
            repair, progress updates and case-resolved messages.</p>
        <p>Messages about your repair cases — letters, replies, and anything you need to act on — will still
            reach you.</p>

        <form method="POST" action="{{ $action }}">
            @csrf
            <button type="submit" class="btn btn-primary">Stop follow-up emails</button>
        </form>
    @endif
</div>
@endsection
