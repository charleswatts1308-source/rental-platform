@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<h1 class="mb-4">Contact Us</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('contact.store') }}">
    @csrf

    {{-- #101: visitors give a name and email; members' come from their account. --}}
    @guest
        <div class="mb-3">
            <label for="name" class="form-label">Your name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Your email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endguest

    <div class="mb-3">
        <label for="subject" class="form-label">Subject</label>
        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
        @error('subject')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
        @error('message')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @guest
        @include('partials.captcha')
    @endguest

    <button type="submit" class="btn btn-primary">Send Message</button>
</form>
@endsection

@section('scripts')
    @guest
        @include('partials.captcha-script')
    @endguest
@endsection
