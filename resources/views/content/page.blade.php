@extends('layouts.app')

@section('title', $title)

@section('content')
{{-- Wrapper for pages whose words live in content/*.md (App\Support\ContentPage).
     The CSS below reproduces the Bootstrap classes the hand-written pages
     used (h1 mb-4, h3 mb-3, hr my-4, h2 as h5 + mt-4), so the move to text
     files changes no layout. Per-page rules are keyed on content-<slug>. --}}
<style>
    .content-page h1 { margin-bottom: 1.5rem; }
    .content-page h2 { font-size: 1.25rem; margin-top: 1.5rem; }
    .content-page h3 { margin-bottom: 1rem; }
    .content-page hr { margin: 1.5rem 0; }

    .content-home { padding: 1.5rem 0; }
    .content-home p { margin-bottom: 1.5rem; }

    .content-members-the-long-game h2 { font-size: calc(1.275rem + .3vw); margin-top: 0; margin-bottom: 1rem; }
    @media (min-width: 1200px) { .content-members-the-long-game h2 { font-size: 1.5rem; } }
    .content-members-the-long-game hr:not(.plain) { border-top-width: 3px; opacity: 1; color: #047857; }
    .content-members-the-long-game li { margin-bottom: .5rem; }
</style>

<div class="content-page content-{{ $slug }}">
{!! $html !!}
</div>
@endsection
