@extends('layouts.app')

@section('title', 'The Long Game')

@section('content')

{{-- DRAFT 26 Nov 2026 — written by Claude at Charlie's request, for his edit.
     The order is deliberate and was agreed with him: the record first, then
     the landlord's real position, then a negotiated deal, and deducting from
     rent ONLY as the last ditch where the landlord is clearly in breach.

     Legal limits stated on purpose, not softened: core repair and
     fitness-for-habitation duties cannot be passed to the tenant; arrears
     put the tenant's home at risk. No arrears threshold is quoted because
     the exact figure under the new Act was not verified — say "a set level"
     until a housing solicitor or Shelter has checked it. Get that review
     before treating the "last resort" section as final.

     Jurisdiction deliberately not stated: whether the Act reaches Wales is
     still Charlie's open question (see the Background page comment). --}}

<h1 class="mb-4">The Long Game</h1>

<p class="lead fw-normal mb-4">The Renters’ Rights Act changes the balance between you and your landlord.
This page is about what that can lead to, one step at a time.</p>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">1. It starts with a letter</h2>

<p>Every repair you ask for through us goes in writing, is dated, and is kept. If your landlord
replies, that is recorded. If they don’t, that is recorded too, and we write again.</p>

<p>Over months, that becomes a record: what you asked for, when, how often, and what happened.
A record is hard to argue with. It is the foundation of everything below.</p>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">2. What your landlord must provide</h2>

<p>There is a legal minimum, and it is not up for negotiation. Your landlord must keep in repair
the structure and outside of your home, and the installations for water, gas, electricity,
heating, hot water and sanitation — drains, toilets, baths and basins. Your home must also be
fit to live in.</p>

<p>Improvements are different. A new bathroom or a new kitchen is something you can ask for, but
not something your landlord is obliged to give you. Knowing which is which is half the battle.</p>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">3. Your landlord’s position</h2>

<p>Many landlords own just one property. They may have little spare money, and they did not take
it on to spend their evenings arguing about a boiler.</p>

<p>For a landlord like that, a tenant with a long written record of reasonable requests is a
problem they would rather solve than fight. Ending a tenancy is slow, costly and stressful:
months of lost rent, court fees, perhaps a solicitor, and an empty property at the end of it.</p>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">4. A better deal</h2>

<p>That is where a conversation can start. With your record behind you and your rent fully paid,
you are in a strong position to propose a different arrangement — for example, a lower rent in
return for you looking after small jobs yourself.</p>

<p>Two things to know before you agree anything:</p>

<ul>
    <li class="mb-2"><strong>Put it in writing.</strong> A deal nobody wrote down is a deal nobody can
        prove.</li>
    <li class="mb-2"><strong>Your landlord’s main repair duties stay with your landlord.</strong> The law does
        not let them be passed to you, whatever you sign. If the boiler fails or the roof leaks, it is
        still theirs to fix. That protects you.</li>
</ul>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">5. The last resort</h2>

<p>If your landlord is clearly in breach — a repair they are legally obliged to make, asked for
in writing, again and again, and still ignored — the law allows you to have the work done
yourself and take a reasonable cost from your rent.</p>

<p>This is the very last step, and it has to be done properly: only for repairs your landlord
must make, only after repeated written warnings, at a reasonable price, with quotes and receipts
kept. Your record of letters is exactly the evidence it needs.</p>

<p><strong>Do not simply stop paying rent.</strong> Anything you hold back outside that narrow route
counts as arrears, and once arrears pass a set level a court must give your landlord their home
back. A clean rent record is your strongest position — protect it.</p>

<hr class="my-4 border-3 opacity-100" style="color: #047857;">

<h2 class="h4 mb-3">6. Stronger together</h2>

<p>One tenant with a record is a problem for one landlord. Many tenants with records change what
landlords expect: that repairs will be asked for, properly and in writing, and that the minimum is
the minimum.</p>

<p>How many is enough? Nobody knows. But every case adds to it, and it starts with yours.</p>

@guest
    <p class="mt-4">
        <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
    </p>
@endguest

<hr class="my-4">

<p class="text-muted small mb-0">This page is general information, not legal advice. Before
holding back any money from your rent, get advice — for example from
<a href="https://england.shelter.org.uk/" target="_blank" rel="noopener">Shelter</a> or
<a href="https://www.citizensadvice.org.uk/" target="_blank" rel="noopener">Citizens Advice</a>.</p>

@endsection
