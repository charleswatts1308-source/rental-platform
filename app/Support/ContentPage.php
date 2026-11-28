<?php

namespace App\Support;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use League\CommonMark\Extension\Attributes\AttributesExtension;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;
use RuntimeException;

/**
 * Content pages from text files (28 Nov 2026).
 *
 * The words of the pure-content pages live in `content/<path>.md`, laid
 * out like the site, so Charlie can edit them in VS Code: save, refresh,
 * done. Read on every request — no cache — so an edit shows immediately.
 * The files are in git and deploy like code; dev and prod never drift.
 *
 * File format:
 *  - optional first line `title: …` → the browser-tab title
 *  - Markdown body (GitHub flavour; raw HTML allowed — sole author)
 *  - `{.lead}` style attribute lines for the odd Bootstrap class
 *  - `<!-- … -->` notes are stripped and never reach the page
 *  - `[[name]]` alone on a line → resources/views/content/blocks/name,
 *    for anything that is code not words (e.g. the guest/member button).
 *    An unknown name throws: a typo should be loud on dev, not silent.
 */
final class ContentPage
{
    public static function view(string $path): View
    {
        $file = base_path("content/{$path}.md");

        if (! is_file($file)) {
            throw new RuntimeException("Content file missing: content/{$path}.md");
        }

        $raw = (string) file_get_contents($file);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw); // BOM

        $title = '';
        if (preg_match('/\A\s*title:[ \t]*(.*?)[ \t]*\R/', $raw, $m)) {
            $title = $m[1];
            $raw = substr($raw, strlen($m[0]));
        }

        $raw = preg_replace('/<!--.*?-->/s', '', $raw);

        $html = Str::markdown($raw, [
            'html_input' => 'allow',
            'allow_unsafe_links' => false,
            'external_link' => [
                'internal_hosts' => array_filter([parse_url((string) config('app.url'), PHP_URL_HOST)]),
                'open_in_new_window' => true,
                'noopener' => 'external',
                'noreferrer' => '',
            ],
        ], [new AttributesExtension, new ExternalLinkExtension]);

        $html = preg_replace_callback('#<p>\[\[([a-z0-9-]+)\]\]</p>#', function (array $m) use ($path) {
            $block = "content.blocks.{$m[1]}";

            if (! view()->exists($block)) {
                throw new RuntimeException("Unknown block [[{$m[1]}]] in content/{$path}.md");
            }

            return view($block)->render();
        }, $html);

        return view('content.page', [
            'title' => $title,
            'html' => $html,
            'slug' => str_replace('/', '-', $path),
        ]);
    }
}
