<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('serves The Long Game publicly at /members/the-long-game', function () {
    $this->get('/members/the-long-game')
        ->assertOk()
        ->assertSee('The Long Game')
        ->assertSee('Do not simply stop paying rent.');
});

it('shows the Members tab with The Long Game to guests and signed-in users', function () {
    $link = 'href="' . route('members.long-game') . '"';

    $this->get('/')->assertSee('Members')->assertSee($link, false);

    $this->actingAs(User::factory()->create())
        ->get('/how-it-works')
        ->assertSee($link, false);
});
