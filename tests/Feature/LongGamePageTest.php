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
        ->assertSee('The Long Game')
        ->assertSee('Do not simply stop paying rent.');

    $this->actingAs(User::factory()->unverified()->create())
        ->get('/members/the-long-game')
        ->assertOk();
});

it('shows the Members tab only to signed-in users', function () {
    $link = 'href="' . route('members.long-game') . '"';

    $this->get('/')->assertDontSee($link, false)->assertDontSee('membersDropdown', false);

    $this->actingAs(User::factory()->create())
        ->get('/how-it-works')
        ->assertSee($link, false);
});
