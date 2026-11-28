<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

// Members pages need login (Charlie, 26 Nov 2026) — auth, not verified.
// Outcomes was "The Long Game" at /members/the-long-game until 28 Nov 2026.

it('sends a guest to login from Outcomes', function () {
    $this->get('/members/outcomes')->assertRedirect('/login');
});

it('serves Outcomes to a signed-in user, verified or not', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members/outcomes')
        ->assertOk()
        ->assertSee('<title>Outcomes - ', false);
    // The "Do not simply stop paying rent." check was dropped 28 Nov 2026:
    // Charlie removed that section from the page deliberately. Page words
    // are his to edit (ContentPageTest follows them).

    $this->actingAs(User::factory()->unverified()->create())
        ->get('/members/outcomes')
        ->assertOk();
});

it('permanently redirects the old /members/the-long-game address', function () {
    $this->get('/members/the-long-game')
        ->assertStatus(301)
        ->assertRedirect('/members/outcomes');
});

it('names Outcomes, not The Long Game, in the not-started follow-up template', function () {
    // The migrated row (seed migration, then the 28 Nov rename migration)
    // and the source used for fresh builds must both say Outcomes.
    $row = DB::table('letter_templates')->where('code', 'followup_not_started')->value('body');

    foreach ([$row, \App\Support\FollowUpTemplates::notStarted()] as $body) {
        expect($body)
            ->toContain('<a href="{{long_game_url}}">Outcomes</a>')
            ->not->toContain('The Long Game');
    }
});

// 27 Nov 2026: the Members dropdown became one "Dashboard" nav link to
// /members; Outcomes is reached from the dashboard's Documents list
// (asserted in MemberDashboardTest). The guest/signed-in split is unchanged.
it('shows the Dashboard tab only to signed-in users', function () {
    $link = 'href="' . route('members.index') . '"';

    $this->get('/')->assertDontSee($link, false);

    $this->actingAs(User::factory()->create())
        ->get('/repair-service')
        ->assertSee($link, false)
        ->assertSee('>Dashboard</a>', false);
});
