@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- 26 Nov 2026 — Charlie's attention-grabbing rewrite, text exactly as he
     gave it. Deliberately unsourced on this page (his ruling: this is the
     hook; the sourced figures live on Background, which "See what we mean"
     links to). The 30 Sep version is archived at
     content-archive/home-26-november-2026.blade.php. --}}

<div class="py-4">

    <h1 class="mb-4">Welcome to Renters of England & Wales</h1>

    <p class="mb-4">You are one of 4 million renters</p>

    <p class="mb-4">Your combined rents are £4 billion per month</p>

    <p class="mb-4">Connected you’d be impressive</p>

    <p class="mb-4">The Renter’s Rights Act has set you free</p>

    <p class="mb-4">We’re here to help you make the most of it</p>

    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Sign up</a>
        <a href="{{ route('prs-scale') }}" class="ms-3">See what we mean</a>

        <p class="text-muted small mt-3 mb-0">
            Already with us? <a href="{{ route('login') }}">Log in</a>.
        </p>
    @else
        <a href="{{ route('cases.create') }}" class="btn btn-primary btn-lg">Raise a repair case</a>
    @endguest
</div>

@endsection
