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

// Heading and tab title are read from each page's own file, not hard-coded:
// Charlie edits these words, and the test must follow his file, not pin it.
it('serves each content page from its text file', function (string $url, string $file) {
    $source = file_get_contents(base_path("content/{$file}.md"));
    preg_match('/\A\s*title:[ \t]*(.*?)[ \t]*\R/', $source, $t);
    preg_match('/^# (.+?)\s*$/m', $source, $h);

    expect($t[1] ?? null)->not->toBeNull();
    expect($h[1] ?? null)->not->toBeNull();

    $this->actingAs(User::factory()->create())->get($url)
        ->assertOk()
        ->assertSee('<h1>'.e($h[1]).'</h1>', false)
        ->assertSee('<title>'.e($t[1]).' - ', false);
})->with([
    ['/', 'home'],
    ['/repair-service', 'repair-service'],
    ['/about', 'about'],
    ['/privacy', 'privacy'],
    ['/cookies', 'cookies'],
    ['/landlords', 'landlords'],
    ['/members/the-long-game', 'members/the-long-game'],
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
