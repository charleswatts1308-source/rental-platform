<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Member dashboard at /members (Charlie, 27 Nov 2026) — auth, not verified,
// same wall as the other members pages.

it('sends a guest to login from the dashboard', function () {
    $this->get('/members')->assertRedirect('/login');
});

it('serves the dashboard to a signed-in user, verified or not', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members')
        ->assertOk()
        ->assertSee('<h1 class="mb-4">Dashboard</h1>', false);

    $this->actingAs(User::factory()->unverified()->create())
        ->get('/members')
        ->assertOk();
});

it('lists Repairs as a case type with a link to raise one', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members')
        ->assertSeeInOrder(['Case types', 'Repairs', 'Raise a repair case'])
        ->assertSee('href="' . route('cases.create') . '"', false);
});

it('lists Outcomes and Repair Service under Documents, each with an explanation', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members')
        ->assertSeeInOrder([
            'Documents',
            'href="' . route('members.outcomes') . '"',
            'what to expect through stages of the process',
            'href="' . route('repair-service') . '"',
            'first notice to resolution',
        ], false);
});

it('does not list the escalation-routes stub', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members')
        ->assertDontSee(route('members.escalation-routes'), false);
});
