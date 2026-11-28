<?php

use App\Models\User;
use App\Support\ContentPage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/*
 * Content pages from text files (28 Nov 2026). The words of seven pages
 * live in content/*.md so Charlie can edit them in VS Code; these pin the
 * mechanism and that every page still serves its own words.
 */

$scratch = 'content/__test__.md';

afterEach(function () use ($scratch) {
    @unlink(base_path($scratch));
});

function writeContent(string $body): void
{
    file_put_contents(base_path('content/__test__.md'), $body);
}

function renderContent(): string
{
    return ContentPage::view('__test__')->render();
}

it('serves each content page from its text file', function (string $url, string $heading, string $title) {
    $user = User::factory()->create();

    $this->actingAs($user)->get($url)
        ->assertOk()
        ->assertSee("<h1>{$heading}</h1>", false)
        ->assertSee("<title>{$title} - ", false);
})->with([
    ['/', 'Welcome to Renters of England &amp; Wales', 'Home'],
    ['/how-it-works', 'How It Works', 'How It Works'],
    ['/about', 'About Us', 'About Us'],
    ['/privacy', 'Privacy Policy', 'Privacy Policy'],
    ['/cookies', 'Cookie Policy', 'Cookie Policy'],
    ['/landlords', 'Information for landlords', 'For Landlords'],
    ['/members/the-long-game', 'The Long Game', 'The Long Game'],
]);

it('uses the title line for the browser tab and keeps it off the page', function () {
    writeContent("title: My Tab\n\n# Heading\n\nBody text.\n");

    $html = renderContent();

    expect($html)
        ->toContain('<title>My Tab - ')
        ->toContain('<h1>Heading</h1>')
        ->not->toContain('title: My Tab');
});

it('strips notes so they never reach the page', function () {
    writeContent("# H\n\n<!-- private note -->\n\nVisible.\n");

    expect(renderContent())
        ->not->toContain('private note')
        ->toContain('Visible.');
});

it('shows a save immediately, with no caching', function () {
    writeContent("# H\n\nFirst version.\n");
    expect(renderContent())->toContain('First version.');

    writeContent("# H\n\nSecond version.\n");
    expect(renderContent())->toContain('Second version.')->not->toContain('First version.');
});

it('swaps a block placeholder for the right button for visitor and member', function () {
    writeContent("# H\n\n[[about-button]]\n");

    expect(renderContent())
        ->toContain('href="'.route('register').'"')
        ->not->toContain('[[about-button]]');

    $this->actingAs(User::factory()->create());

    expect(renderContent())->toContain('href="'.route('cases.create').'"');
});

it('fails loudly on an unknown block name', function () {
    writeContent("# H\n\n[[no-such-block]]\n");

    renderContent();
})->throws(RuntimeException::class, 'Unknown block [[no-such-block]]');

it('fails loudly when the file is missing', function () {
    ContentPage::view('does/not/exist');
})->throws(RuntimeException::class, 'Content file missing');

it('opens outside links in a new tab but not links within the site', function () {
    writeContent("# H\n\n[Out](https://www.gov.uk/) and [In](/privacy)\n");

    $html = renderContent();

    expect($html)
        ->toContain('<a rel="noopener" target="_blank" href="https://www.gov.uk/">Out</a>')
        ->toContain('<a href="/privacy">In</a>');
});

it('applies a class line to the next paragraph', function () {
    writeContent("# H\n\n{.lead}\nIntro.\n");

    expect(renderContent())->toContain('<p class="lead">Intro.</p>');
});
