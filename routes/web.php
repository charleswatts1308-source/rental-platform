<?php

use App\Http\Controllers\Admin\CaseOversightController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\MagicLinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyDocumentController;
use App\Http\Controllers\PropertyLandlordContactController;
use App\Http\Controllers\Webhooks\MailgunDeliveryEventController;
use App\Http\Controllers\Webhooks\MailgunInboundController;
use App\Support\ContentPage;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

// Content pages: words in content/*.md, rendered by App\Support\ContentPage
// (28 Nov 2026) so Charlie can edit them in VS Code.
Route::get('/about', fn () => ContentPage::view('about'));

// Landing page for a landlord who has just received a repair notice and is
// asking "who are these people?". Reached from the email footer, but named
// and linked in the nav so it can be typed directly — a suspicious reader
// should not have to click a link in the message they are suspicious of.
Route::get('/landlords', fn () => ContentPage::view('landlords'))->name('landlords');

// Scope and size of the PRS — tables, sources, no argument. In the nav as
// "Background" since 4 Oct 2026; the page heading leads with the same word so
// the click and the arrival agree.
Route::get('/prs', fn () => view('prs-scale'))->name('prs-scale');

// PWA offline fallback — served by the service worker when a navigation fails.
Route::get('/offline', fn () => view('offline'))->name('offline');

Route::get('/privacy', fn () => ContentPage::view('privacy'));

Route::get('/cookies', fn () => ContentPage::view('cookies'));

// welcome-3 (the "Erin" homepage) retired 18 Jul 2026 — archived at
// /content-archive/homepage-erin-18-july-2026.
Route::get('/', fn () => ContentPage::view('home'));

// The dashboard was removed on 4 Oct 2026 and /cases took over its duties:
// it is now the post-verification landing page and the site's only signed-in
// hub, carrying the "what do I do next" signposting a new tenant needs.
// Two pages showing the same cases with different framing was the whole of
// the problem. /dashboard redirects so any bookmark still lands somewhere.
Route::permanentRedirect('/dashboard', '/cases');

Route::middleware(['auth', 'verified'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Properties (tenant-side registry)
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::patch('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');

    // #51: the create/edit forms ask us, not postcodes.io directly — the
    // cache and the privacy boundary both live server-side. Throttled
    // because it is a proxy to a free third-party service.
    Route::get('/postcode-lookup', [PropertyController::class, 'lookupPostcode'])
        ->middleware('throttle:30,1')
        ->name('postcode.lookup');

    // The landlord contact is a property of the PROPERTY, versioned.
    // Correcting it here is the whole of snag #24 — separate from the
    // address edit above because a correction inserts a new version and
    // writes a case event, rather than overwriting a row.
    Route::get('/properties/{property}/landlord', [PropertyLandlordContactController::class, 'edit'])->name('properties.contact.edit');
    Route::patch('/properties/{property}/landlord', [PropertyLandlordContactController::class, 'update'])->name('properties.contact.update');

    // Lease pages belonging to a property. Shown and removed here;
    // UPLOADED through the property create and edit forms as well, which
    // is why the storing lives in an Action both can call.
    //
    // `show` streams the file through PHP. There is no public URL and no
    // signed URL, deliberately: a lease carries the tenant's name, the
    // rent and often third parties. See PropertyDocument's docblock for
    // the invariant - a document here never leaves the platform.
    Route::post('/properties/{property}/documents', [PropertyDocumentController::class, 'store'])
        ->name('properties.documents.store');
    Route::get('/properties/{property}/documents/{document}', [PropertyDocumentController::class, 'show'])
        ->name('properties.documents.show');
    Route::delete('/properties/{property}/documents/{document}', [PropertyDocumentController::class, 'destroy'])
        ->name('properties.documents.destroy');

    // Repair cases (Landlord Contact Service)
    Route::get('/cases', [CaseController::class, 'index'])->name('cases.index');
    Route::get('/cases/create', [CaseController::class, 'create'])->name('cases.create');
    Route::post('/cases', [CaseController::class, 'store'])->name('cases.store');
    Route::get('/cases/preview', [CaseController::class, 'preview'])->name('cases.preview');
    Route::post('/cases/preview/confirm', [CaseController::class, 'confirm'])->name('cases.confirm');
    Route::get('/cases/{slug}', [CaseController::class, 'show'])->name('cases.show');
    // #69 — a reply is previewed before it is sent, the same as letter 1.
    // The reply is frozen on case_messages and served on the landlord
    // exactly like a notice; it is evidence, not chat, and since #19 it can
    // carry photographs. D13 previews letter 1 because "the tenant is
    // present and acting", which is equally true here. D13's rejection of
    // per-letter approval is about SWEEP-SENT escalation, not about a
    // letter the tenant has just written.
    Route::post('/cases/{slug}/reply/preview', [CaseController::class, 'replyPreview'])->name('cases.reply.preview');
    Route::post('/cases/{slug}/reply', [CaseController::class, 'reply'])->name('cases.reply');
    // D15 — engagement-gated escalation: tenant authorises a withheld notice.
    Route::get('/cases/{slug}/authorise', [CaseController::class, 'escalationPreview'])->name('cases.escalate.preview');
    Route::post('/cases/{slug}/authorise', [CaseController::class, 'escalationAuthorise'])->name('cases.escalate.authorise');
    Route::post('/cases/{slug}/hold', [CaseController::class, 'hold'])->name('cases.hold');
    Route::post('/cases/{slug}/resolve', [CaseController::class, 'resolve'])->name('cases.resolve');
    Route::post('/cases/{slug}/abandon', [CaseController::class, 'abandon'])->name('cases.abandon');
    // D14 — set the cosmetic exhausted_stance label (escalation_exhausted only).
    Route::post('/cases/{slug}/stance', [CaseController::class, 'setStance'])->name('cases.stance');

    // Auth-only member pages
    Route::prefix('members')->name('members.')->group(function () {
        // D14 — signposting page reached from the exhausted case + notice.
        // Members-wall (auth+verified), deliberately NOT in public nav.
        // Content is a solicitor-deferred stub.
        Route::get('/escalation-routes', fn () => view('members.escalation-routes'))->name('escalation-routes');
    });
});

// Repair Service (was "How It Works" until 28 Nov 2026) — single public
// page, words in content/repair-service.md. Public, so it lives at the top
// level (#91).
Route::get('/repair-service', fn () => ContentPage::view('repair-service'))->name('repair-service');

// Contact Us — PUBLIC since 2 Dec 2026 (#101): a landlord holding one of our
// letters, or a would-be member, must reach us without an account. Visitors
// get the honeypot + Turnstile (controller); members skip the captcha (they
// passed it at sign-up). Throttle covers everyone: 5 sends a minute.
Route::get('/contact', [ContactMessageController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Both earlier addresses may be in sent emails and bookmarks; keep them
// working with permanent redirects (#91, and the 28 Nov 2026 rename).
Route::permanentRedirect('/how-it-works', '/repair-service');
Route::permanentRedirect('/members/how-it-works', '/repair-service');

// Follow-up emails: "Stop these follow-up emails" link (signed, no login).
// GET shows a confirm button; POST opts out — scanners fetch GET links.
Route::middleware('signed')->group(function () {
    Route::get('/followups/stop/{user}', [\App\Http\Controllers\StopFollowUpsController::class, 'show'])->name('followups.stop');
    Route::post('/followups/stop/{user}', [\App\Http\Controllers\StopFollowUpsController::class, 'store'])->name('followups.stop.store');
});

// Members pages — LOGIN REQUIRED (Charlie, 26 Nov 2026). auth only, not
// verified: a just-registered user who has not clicked the verify link can
// still read them, so the nav tab (shown @auth) never leads to a bounce.
Route::middleware('auth')->prefix('members')->name('members.')->group(function () {
    // Member dashboard (27 Nov 2026) dropped 2 Dec (#97). /members may be
    // bookmarked, so it goes to Cases — a 302, NOT a 301, so browsers don't
    // cache it and the address stays free to reuse.
    Route::redirect('/', '/cases')->name('index');
    // Outcomes (was "The Long Game" at /members/the-long-game until 28 Nov 2026).
    Route::get('/outcomes', fn () => ContentPage::view('members/outcomes'))->name('outcomes');
});

// The old address is in follow-up emails already rendered and in bookmarks;
// keep it working. Redirects to a login-required page, so guests still end
// up at login.
Route::permanentRedirect('/members/the-long-game', '/members/outcomes');

// Error pages, on demand — #57. Three of the four could not be walked:
// 419 needs an expired session, 413 needs JavaScript disabled now that the
// create form refuses an over-budget selection before it submits, and 500
// has no natural trigger at all. So they shipped unseen, which is how a
// page that is meant to reassure ends up being the one nobody has read.
//
// Gated to local/staging/preprod, the same allow-list the dev:* artisan
// commands use. Production refuses it. The pages carry no data — they are
// static reassurance — so the gate is about not offering a route that
// exists for our convenience, not about protecting anything on them.
Route::get('/dev/errors/{code}', function (string $code) {
    // Gated at RUNTIME, not at registration, for the same reason the dev:*
    // commands are: a route that does not exist under `testing` cannot be
    // tested, and an env gate nobody has exercised is a claim rather than
    // a control.
    abort_unless(app()->environment(['local', 'staging', 'preprod']), 404);

    // Whitelisted, not free-form: `view("errors.$code")` on unchecked
    // input renders whatever a caller names.
    abort_unless(in_array($code, ['404', '413', '419', '500'], true), 404);

    // Rendered with the REAL status code, so what you see is what a
    // browser gets — including the status line, which is half the
    // behaviour being checked.
    return response()->view("errors.{$code}", [], (int) $code);
})->name('dev.errors');

Route::get('/dev/errors', function () {
    abort_unless(app()->environment(['local', 'staging', 'preprod']), 404);

    return response()->view('dev-errors-index');
})->name('dev.errors.index');
// Content archive — dev box only. Retired pages live under
// resources/views/content-archive/. This single catch-all makes any Blade
// view dropped into that folder instantly runnable at
// /content-archive/<filename>, with an index listing all of them. Gated to
// `local`, so production never exposes these pages.
if (app()->environment('local')) {
    Route::get('/content-archive', function () {
        // Newest first — the archive is a reference shelf and the page you
        // just retired belongs at the top.
        //
        // Date preference: the trailing date in the filename (the naming
        // convention, e.g. about-us-11-july-2026) BEATS file mtime, because
        // mtime records when the content was last EDITED, not when it was
        // retired. Archiving copies preserve the original timestamp, so
        // pages written in April and archived in July were sorting as April.
        // Filename dates also survive a fresh git clone, which rewrites every
        // mtime. Undated legacy pages fall back to mtime and settle wherever
        // they land — fine for a reference shelf.
        $pages = collect(File::files(resource_path('views/content-archive')))
            ->map(function ($f) {
                $name = str_replace('.blade.php', '', $f->getFilename());

                $dated = null;
                if (preg_match('/-(\d{1,2}-[a-z]+-\d{4})$/i', $name, $m)) {
                    // strtotime handles "11-july-2026" once the hyphens go.
                    $parsed = strtotime(str_replace('-', ' ', $m[1]));
                    $dated = $parsed ? Carbon::createFromTimestamp($parsed) : null;
                }

                return [
                    'name' => $name,
                    'date' => $dated ?? Carbon::createFromTimestamp($f->getMTime()),
                    // Distinguishes "retired on this date" from "last edited
                    // on this date" in the listing — an mtime row is a guess.
                    'dated' => $dated !== null,
                ];
            })
            ->sortByDesc('date')
            ->values();

        return view('content-archive-index', ['pages' => $pages]);
    })->name('content-archive.index');

    Route::get('/content-archive/{page}', function (string $page) {
        abort_unless(view()->exists("content-archive.$page"), 404);

        return view("content-archive.$page");
    })->where('page', '[A-Za-z0-9\-_]+')->name('content-archive.show');
}

// Admin routes — gated by the `admin` middleware (User::is_admin boolean).
// No id or environment check; access is purely the is_admin column.
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/page-views', [AdminController::class, 'pageViews'])->name('page-views');
    Route::get('/contact-messages', [AdminController::class, 'contactMessages'])->name('contact-messages');
    Route::get('/contact-messages/{contactMessage}', [AdminController::class, 'contactMessageShow'])->name('contact-messages.show');
    Route::post('/contact-messages/{contactMessage}/reply', [AdminController::class, 'contactMessageReply'])->name('contact-messages.reply');

    // D16 / Surface A — letter template editor (edit -> preview -> confirm).
    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::get('/templates/{letterTemplate}/edit', [TemplateController::class, 'edit'])->name('templates.edit');
    Route::post('/templates/{letterTemplate}/preview', [TemplateController::class, 'preview'])->name('templates.preview');
    Route::put('/templates/{letterTemplate}', [TemplateController::class, 'update'])->name('templates.update');

    // D16 / Surface B — settings editor (values only; no create/delete).
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // D16 / Surface C — read-only case oversight (no actions; view only).
    Route::get('/cases', [CaseOversightController::class, 'index'])->name('cases.index');
    Route::get('/cases/{case}', [CaseOversightController::class, 'show'])->name('cases.show');
});

Route::post('/webhooks/mailgun/inbound', MailgunInboundController::class)
    ->middleware('verify.mailgun.signature')
    ->name('webhooks.mailgun.inbound');

// #25 — delivery events. A SECOND route, not a widening of the one above:
// events nest the signature fields and arrive as JSON, where inbound
// routing carries them flat and form-encoded.
Route::post('/webhooks/mailgun/events', MailgunDeliveryEventController::class)
    ->middleware('verify.mailgun.event.signature')
    ->name('webhooks.mailgun.events');

// D12 — magic-link sign-in for tenant inbox arrivals. Public route
// (no auth middleware); the signed-URL signature and the single-use
// + expiry checks inside the controller are the auth boundary.
Route::get('/magic-link/{token}', [MagicLinkController::class, 'consume'])
    ->middleware('signed')
    ->name('magic-link.consume');

require __DIR__.'/auth.php';
