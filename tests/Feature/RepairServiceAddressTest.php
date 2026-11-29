<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/*
 * Repair Service (was "How It Works", renamed 28 Nov 2026) is public, so it
 * lives at the top level. Both earlier addresses — /members/how-it-works
 * (#91) and /how-it-works (the rename) — may be in sent emails and
 * bookmarks, so each must keep working as a permanent redirect.
 */

it('serves Repair Service at /repair-service to a signed-out visitor', function () {
    $this->get('/repair-service')
        ->assertOk()
        ->assertSee('<title>Repair Service - ', false);
});

it('permanently redirects the old /how-it-works address', function () {
    $this->get('/how-it-works')
        ->assertStatus(301)
        ->assertRedirect('/repair-service');
});

it('permanently redirects the old /members/how-it-works address', function () {
    $this->get('/members/how-it-works')
        ->assertStatus(301)
        ->assertRedirect('/repair-service');
});

it('shows guests Sign Up, and signed-in users Start a Repair Case', function () {
    $this->get('/repair-service')
        ->assertSee('href="' . route('register') . '" class="btn btn-primary btn-lg mb-4">Sign Up</a>', false)
        ->assertDontSee('Start a Repair Case');

    $this->actingAs(\App\Models\User::factory()->create())
        ->get('/repair-service')
        ->assertSee('Start a Repair Case')
        ->assertDontSee('class="btn btn-primary btn-lg mb-4">Sign Up</a>', false);
});

it('shows the flow diagram, both branches and the record line', function () {
    $this->get('/repair-service')
        ->assertOk()
        ->assertDontSee('[[repair-service-flow]]')
        ->assertSee('aria-label="How a repair case runs"', false)
        ->assertSeeInOrder([
            'You tell us', 'We draft the notice', 'We email your landlord',
            'What does your landlord do?',
            'Replies and fixes', 'Repair fixed',
            'Replies, but no fix', 'go quiet after the first reply', 'the next notice is ready',
            "Doesn't reply", 'No reply in 14 days', 'We lay out next steps',
            'Whatever happens, you keep a dated record of everything.',
        ], false);
});

it('links the header nav to the new address', function () {
    $this->get('/repair-service')
        ->assertSee('href="' . url('/repair-service') . '">Repair Service</a>', false)
        ->assertDontSee('/how-it-works', false);
});
