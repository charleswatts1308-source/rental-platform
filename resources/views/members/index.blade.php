@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Member dashboard (Charlie, 27 Nov 2026). Reached straight from the
     "Dashboard" nav item; replaces the Members dropdown. Address is
     /members, NOT /dashboard: /dashboard is a permanent (301) redirect to
     /cases since the old dashboard went on 4 Oct, and browsers cache 301s.

     Two sections:
       - Case types: one card per type. Only Repairs today; a new type is
         another .col card in the same row.
       - Documents: content we provide (guides), not member uploads. One
         entry per page: link + one-line explanation. escalation-routes is
         left out on purpose until its solicitor wording lands. --}}

<h1 class="mb-4">Dashboard</h1>

<p class="lead fw-normal mb-4">Your starting point: raise a case, or read up on how it all works.</p>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">Case types</h2>

<div class="row g-3 mb-5">
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <h3 class="h5 card-title">Repairs</h3>
                <p class="card-text">Put a repair request to your landlord in writing, with formal notices if they don't respond.</p>
                <div class="mt-auto">
                    <a href="{{ route('cases.create') }}" class="btn btn-primary">Raise a repair case</a>
                </div>
            </div>
        </div>
    </div>
</div>

<h2 class="h4 mb-3">Documents</h2>

<ul class="list-group mb-4">
    <li class="list-group-item">
        <a href="{{ route('members.long-game') }}">The Long Game</a>
        <span class="text-body-secondary"> — how members build a record, negotiate, and only deduct as a last resort.</span>
    </li>
    <li class="list-group-item">
        <a href="{{ route('repair-service') }}">Repair Service</a>
        <span class="text-body-secondary"> — the process from first notice to resolution.</span>
    </li>
</ul>

@endsection
