<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// The member dashboard at /members (27 Nov 2026) was dropped on 2 Dec (#97).
// The address may be bookmarked, so it now sends members to Cases with a
// temporary redirect; guests still meet the login wall first.

it('sends a guest to login from /members', function () {
    $this->get('/members')->assertRedirect('/login');
});

it('sends a signed-in member from /members to Cases, temporarily', function () {
    $this->actingAs(User::factory()->create())
        ->get('/members')
        ->assertStatus(302)
        ->assertRedirect('/cases');
});
