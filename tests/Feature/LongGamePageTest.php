<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Members pages need login (Charlie, 26 Nov 2026) — auth, not verified.

it('sends a guest to login from The Long Game', function () {
    $this->get('/members/the-long-game')->assertRedirect('/login');
});

it('serves The Long Game to a signed-in user, verified or not', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members/the-long-game')
        ->assertOk()
        ->assertSee('The Long Game');
    // The "Do not simply stop paying rent." check was dropped 28 Nov 2026:
    // Charlie removed that section from content/members/the-long-game.md
    // deliberately. Page words are his to edit (ContentPageTest follows them).

    $this->actingAs(User::factory()->unverified()->create())
        ->get('/members/the-long-game')
        ->assertOk();
});

// 27 Nov 2026: the Members dropdown became one "Dashboard" nav link to
// /members; The Long Game is now reached from the dashboard's Documents list
// (asserted in MemberDashboardTest). The guest/signed-in split is unchanged.
it('shows the Dashboard tab only to signed-in users', function () {
    $link = 'href="' . route('members.index') . '"';

    $this->get('/')->assertDontSee($link, false);

    $this->actingAs(User::factory()->create())
        ->get('/repair-service')
        ->assertSee($link, false)
        ->assertSee('>Dashboard</a>', false);
});
