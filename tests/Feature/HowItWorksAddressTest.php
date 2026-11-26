<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/*
 * Snag #91 — How It Works is public, so it lives at /how-it-works, not
 * under /members/. The old address must keep working (sent emails,
 * bookmarks) as a permanent redirect.
 */

it('serves How It Works at /how-it-works to a signed-out visitor', function () {
    $this->get('/how-it-works')
        ->assertOk()
        ->assertSee('How It Works');
});

it('permanently redirects the old /members/how-it-works address', function () {
    $this->get('/members/how-it-works')
        ->assertStatus(301)
        ->assertRedirect('/how-it-works');
});

it('shows guests Sign Up, and signed-in users Start a Repair Case', function () {
    $this->get('/how-it-works')
        ->assertSee('href="' . route('register') . '" class="btn btn-primary btn-lg mb-4">Sign Up</a>', false)
        ->assertDontSee('Start a Repair Case');

    $this->actingAs(\App\Models\User::factory()->create())
        ->get('/how-it-works')
        ->assertSee('Start a Repair Case')
        ->assertDontSee('class="btn btn-primary btn-lg mb-4">Sign Up</a>', false);
});

it('links the header nav to the new address', function () {
    $this->get('/how-it-works')
        ->assertSee('href="' . url('/how-it-works') . '"', false)
        ->assertDontSee('/members/how-it-works', false);
});
