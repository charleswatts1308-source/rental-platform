<?php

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

it('links the header nav to the new address', function () {
    $this->get('/how-it-works')
        ->assertSee('href="' . url('/how-it-works') . '"', false)
        ->assertDontSee('/members/how-it-works', false);
});
