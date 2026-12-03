# Environment state — deployment ledger

Human-readable mirror of what is deployed where. The DB `migrations`
table is the source of truth; this file is reconciled against
`php artisan migrate:status` at each deploy (CLAUDE.md "Deployment ledger").

**Reconcile status (3 Dec 2026):** **BOTH BOXES AT `9ddde55`** (merge of
feature/contact-open-captcha-switch: #101 Contact Us public, visitors get
name/email + honeypot + Turnstile, throttle 5/min; #102 TURNSTILE_ENABLED
off switch, default on, NOT set in either .env). **ONE MIGRATION:**
`2026_12_03_100000_add_guest_sender_to_contact_messages_table` ran on
both (gafol 25.70ms DONE, output pasted; prod reported done by Charlie).
Charlie: Toolkit Deploy, then `migrate --force`, `config:cache`,
`route:clear`, `view:clear` on each, gafol first. Verified by Claude: /contact
on both serves the visitor fields + widget to a logged-out visitor (curl).
Charlie sent a logged-out test message; it showed as Visitor in admin,
and the alert arrived in the private mailbox (Charlie confirmed).
Earlier the same week, superseded:
**Reconcile status (2 Dec 2026, later):** **BOTH BOXES AT `ef773c4`**
(Charlie's Home and About rewrites; text only, no migrations). Charlie
deployed both via Toolkit + the three Artisan commands and checked Home;
Claude verified About on both (curl, new closing line present).
Earlier the same day, superseded:
**Reconcile status (2 Dec 2026):** **BOTH BOXES AT `1b6da52`.** `1b6da52` = merge of feature/repair-service-flow:
Repair Service flow diagram (+2 Dec wording, Service Process heading),
#97 member Dashboard dropped (nav Repair Service | Outcomes | Cases,
/members -> /cases 302), Outcomes section 5 removed + short footnote, #98
repair type in letters, #99 admin view-as-tenant. **No migrations in the
release** (no database/ changes) — gafol migration count unchanged.
- gafol: Charlie via Toolkit Deploy, then Artisan `config:cache`,
  `route:clear`, `view:clear`, all clean. Verified by Claude: public
  /repair-service on gafol serves the new wording (curl, 3 of 3 phrases).
  Signed-in walk (nav, /members redirect, Outcomes): Charlie "looked fine".
- prod: Charlie via Toolkit Deploy, then the same three Artisan commands,
  all run (Charlie). Verified by Claude: public /repair-service on prod
  serves the new wording (curl, 3 of 3 phrases).

**PROD REGISTRATION OPEN — TEMPORARY (28 Nov 2026, evening):** Charlie set
`REGISTRATION_OPEN_TO_ALL=true` in prod `.env` + `config:cache`;
`config:show app.registration_open_to_all` = true. For a few hours only (a
demo); #42 registered address still outstanding, so this is NOT go-live.
**29 Nov: Charlie is LEAVING IT OPEN for a few days on purpose** to see what
bots do. Do not close it unprompted; ask before reverting.
**29 Nov, later: Charlie CLOSED it** (`REGISTRATION_OPEN_TO_ALL=false`) over
the Mailgun-reputation risk until #100 captcha lands. `config:cache` run;
`config:show app.registration_open_to_all` = **false** (verified, pasted).
To revert: set it to `false`, `config:cache`, confirm `config:show` = false,
then record the revert here. Allowlist line left in place.

**Reconcile status (30 Nov 2026):** **BOTH BOXES AT `184e25b`** (merge of
feature/turnstile-captcha, #100: Cloudflare Turnstile on /register +
honeypot + throttle:5,1, fails closed; privacy line). No migrations.
Charlie added `TURNSTILE_SITE_KEY` + `TURNSTILE_SECRET_KEY` to BOTH `.env`
files via Plesk File Manager BEFORE deploy (one Cloudflare widget, Managed,
hostnames renters.rent + gafol.rent, pre-clearance No). Deployed via
Toolkit, `config:cache`; `config:show services.turnstile.site_key` =
`0x4AAAAAAGaOYLzAPxCTxE3t` on BOTH (pasted). gafol: widget shows "Success!"
tick on /register (screenshot). Prod registration still CLOSED.
**30 Nov, later: PROD REGISTRATION REOPENED** by Charlie
(`REGISTRATION_OPEN_TO_ALL=true` + `config:cache`), then a full
register + email verification on prod: "all good" — Turnstile proven
end to end with the real secret key. Still NOT formal go-live: #42
registered address outstanding. Allowlist line left in place.

**Reconcile status (28 Nov 2026):** **BOTH BOXES AT `46d41a3`** (merge
of feature/content-files: seven content pages served from `content/*.md`;
How It Works -> Repair Service at /repair-service, 301 from /how-it-works
and /members/how-it-works; The Long Game -> Outcomes at /members/outcomes,
301 from /members/the-long-game; plus `709b541` #87 Contact Us alert /
admin reply, #89). Deployed by Charlie via Toolkit Deploy, gafol then
prod (SSH still timing out, checked 28 Nov). Artisan on each:
`migrate --force` ran exactly one migration,
`2026_11_28_120000_rename_long_game_link_in_followup_template` (data only,
DONE); then `config:cache`, `route:clear`, `view:clear`, all clean.
**53 migrations on each box by count (52 + 1)** — `migrate:status` NOT
re-run; the migrate output showing only the one expected file is the
evidence. Page walk-through not reported back. Previous header,
superseded, left as written:
**Reconcile status (27 Nov 2026, late):** **BOTH BOXES AT `04d6204`**
(follow-up emails to members, switch OFF; member Dashboard at /members;
readable outline buttons). **52 migrations Ran on each, none pending**,
reconciled against `migrate:status` on both. Deployed by Charlie via
Toolkit, gafol first, then prod; Charlie walked both: "all good" (Dashboard
nav, dark outline buttons, follow-up switch No). SSH still down. Previous header,
superseded, left as written:
**Reconcile status (26 Nov 2026):** **BOTH BOXES AT `3e8bbd3`** (merge of
go-live-prep: new homepage, The Long Game + login-only Members tab, #91
How It Works at /how-it-works with 301 from the old address, Background
per-figure sources, green auth headers, How It Works Sign Up for guests).
**No migrations in the release** — still 50 on each; `migrate:status` NOT
re-run this time (nothing to apply). Charlie deployed both via Toolkit
Deploy and checked both: "all good". gafol first, then prod. SSH still
down (HUK say nothing blocked; GitHub port 22 reachable from here, so the
block is specific to their server — our IP 86.20.255.169 sent to them).
Previous header, superseded, left as written:
**Reconcile status (13 Nov 2026, evening):** **BOTH BOXES AT `ccaca88`,
50 migrations Ran on each, none pending** (admin dashboard + #92;
reconciled against `migrate:status` on both). Previous header,
superseded, left as written:
**Reconcile status (13 Nov 2026):** **gafol at `ccaca88`, 50 migrations
Ran** (admin dashboard + #92; reconciled against `migrate:status`).
**Prod still at `641d80f`, 49 Ran** — the two boxes are NOT level until
prod is deployed. Previous header, superseded, left as written:
**Reconcile status (6 Nov 2026):** **prod REBUILT through Laravel
Toolkit** and now deploys exactly like gafol (Deployment tab, composer on
deploy). Prod at `641d80f`, gafol code at `31eccf7`: the difference is
docs only, so **both boxes are still code-identical.** 49 migrations Ran
on prod, none pending; the database was not touched. Details in the prod
entry for 6 Nov. Previous header, superseded, left as written:
**Reconcile status (30 Oct 2026, read off the boxes over SSH):**
**BOTH BOXES CODE-IDENTICAL AT `31eccf7`.** Prod pulled ~24 Oct
(Charlie); gafol brought up from `193495d` by Claude over SSH, 30 Oct. **49 migrations
Ran on each, none pending, against 49 files in the repo.** The "50" and
"48" figures below were miscounts (see the 30 Oct entries). Previous
header, superseded, left as written:
**BOTH BOXES AT `c5da36c`** (18 Oct 2026 — welcome
email #81, button policy / logo green, dark-mode contrast, page copy; 50
migrations each, reconciled against `migrate:status` on both). Previous
header, superseded, left as written: **BOTH BOXES AT `337edf0`** (5 Oct 2026 — nav
restructure + property details; gafol in two lots, prod in one, both
verified, 48 migrations each). The whole letter cycle was walked on
production through live Mailgun after the migrations. **dotrent retired 1 Aug 2026** (see its entry — the record is
kept, the box is gone). Superseded figures below are left as written:
**gafol at `12646e7`** (15 Sep — the
September fix cycle; read off the Plesk Git panel and confirmed).
**renters.rent at `12646e7`** (15 Sep — the September fix cycle, read off
the Plesk Git panel and confirmed). The `02f1505` history below is kept
as the record of how the header came to be wrong twice in August. This is the commit the capture-run teardown left prod
on when it redeployed `main`; the teardown never recorded it, and the
header carried release 1's `65540e1` for a day instead. `02f1505` is
itself a docs commit, so prod's **code** content is exactly `a70065b`.
Verified 24 Aug: `02f1505` contains `a70065b` and **`7bcab73` (#47)**, and
`02f1505..bd80e12` has **no code delta at all** — so **prod and gafol are
code-identical**, prod trailing main by documentation only.
**Staging-at-or-ahead HOLDS.** Live entries are **gafol, renters.rent,
main** — remaining housekeeping is recording the old Windows prod box's
retirement.

**⚠ Correction, 24 Aug — the gafol figure was wrong twice.** This header
said `b92b907`, was "corrected" on 23 Aug to `7507a72`, and both were
wrong: gafol carried **release 1** on 23 Aug and was tested on it. The
23 Aug correction reconciled the header against a **stale section of this
same file** rather than against the box — the exact inversion the
CLAUDE.md rule forbids, which says the DB and the box are the source of
truth and this file is their mirror. Proven on 24 Aug when
`migrate --force` on gafol returned **`Nothing to migrate`** for a 9 Aug
migration that a box sitting at 1 Aug code could not have run.

**✅ BOTH BOXES RECONCILED 15 Sep 2026 — the item open since 27 Jun is
CLEARED.** prod and gafol each report **43 migrations Ran, none
pending**, against **43 files in the repo**. Identical sets. Batch
numbers differ (prod 4, gafol 7) because gafol was deployed more
incrementally — a batch records when a migration ran on that box, not
what ran, so that is not drift and should not be "fixed".

---

## main (working line)
- **`origin/main`: `bd80e12` (24 Aug 2026).** Local and origin are LEVEL;
  main is always pushed. (`7507a72` was the 1 Aug tip, recorded below.)
  The push moved origin on by 17 commits (`8955def..7507a72`), which had
  accumulated since the last push on 11 Jul.
- Tip is the `--no-ff` merge of `feature/admin-unverified-users`
  (`7507a72`): the 27 Jul UI usability pass (admin unverified-users list,
  nav split into Properties/Cases, post-verification welcome banner), the
  1 Aug mail identity audit docs, and **one code change** — email case
  normalisation on both auth paths (registration + profile update).
  Suite green pre- and post-merge: **550 passed, 2279 assertions.**
  **No migrations in the merge.**
- Also now on origin, having been local since 11 Jul: the 3 PWA app icons
  (`a6517a6`) and the PWA wiring merge (`cd29c0d`).
- Earlier history for reference: `0e0a4e0` (11 Jul) was code tip `b165114`
  + the merged registration gate (`15ec602`) + the 11 Jul content rework
  (About Us / How It Works collapsed to single pages; The Law, The PRS,
  The Longer Term, Landlord Contact Service, Know Your Landlord archived
  to the dev-only content-archive). `b92b907` (24 Jul) was the
  onboarding-nav merge.
- Tags on origin: `pre-registration-lock` = `a63ac4a`, `post-d16-phase5`
  = `cf2f5c9`.
- Deployment of this line: **gafol at `bd80e12`** (24 Aug);
  **renters.rent at `02f1505`** (23 Aug teardown redeploy, confirmed off
  Plesk 24 Aug). The two boxes are code-identical: `02f1505..bd80e12` is
  documentation only. The "not yet deployed
  anywhere" note that sat here was three deploys out of date; removed
  24 Aug.

## gafol — permanent staging (gafol.rent) — ✅ BACK ON MAIN (4 Sep 2026)
### Deploy 27 Nov 2026 — gafol to `04d6204` — follow-up emails + member Dashboard
- **Route:** Charlie via Plesk (SSH still blocked HUK-side). Toolkit
  Deployment tab → Deploy (pull + composer), then Toolkit Artisan:
  `migrate --force`, `migrate:status`, `db:table engagement_messages`,
  `config:show app.url`, `config:cache`.
- **Migrations:** 2 applied, batch [11]:
  `2026_11_26_100000_create_engagement_messages_table`,
  `2026_11_26_100100_seed_followup_templates`. **52 Ran, none pending**
  (reconciled against `migrate:status`).
- **Verified:** `engagement_messages` built as intended (5 cols, plain
  `datetime` sent_at, 3 indexes + PK, FKs user cascade / case set null).
  `app.url` = `https://gafol.rent`.
- **Switch:** `engagement.enabled` left OFF (default).
- **Site check:** Charlie, 27 Nov: "all good" (Dashboard nav, dark outline
  buttons, follow-up switch No).

### Deploy 13 Nov 2026 — gafol to `ccaca88` — admin dashboard + snag #92

- **What:** `--no-ff` merge of `feature/admin-dashboard`: new read-only
  admin dashboard at `/admin` (first Admin menu item); page tracking no
  longer stores cookies or query strings (#92). Suite 942 green.
- **Method (Charlie, Plesk — SSH timing out from this PC since 13 Nov):**
  Toolkit Deployment tab → Deploy; then Toolkit Artisan tab
  `migrate --force`.
- **Migration:** `2026_11_13_120000_remove_cookies_from_page_views_table`
  DONE (batch 10). **`migrate:status`: 50 Ran, none pending**, against 50
  files in the repo.
- **Column check (information_schema, gafol DB):** page_views has exactly
  page_view_id, view_date_time, page_name, ip_address, user_agent —
  cookies GONE. **BUT `view_date_time` carries `on update
  current_timestamp()`** (pre-existing since 2025; dev's table lacks it).
  The migration's page_name UPDATE therefore reset view_date_time to the
  migration moment on any gafol row that had a query string. Staging data
  only. **Snag #93** (fix the column; check prod's).
- **Verified:** Charlie saw the new dashboard on gafol.rent.
- **Prod NOT deployed** — still at `641d80f`. gafol is now ahead of prod
  by one migration and the dashboard/#92 code.
### Deploy 30 Oct 2026 — gafol to `966649f` (code = `31eccf7`) — FIRST DEPLOY BY CLAUDE OVER SSH

- **Method:** `git fetch origin` in `~/git/laravel_093fde` (the Plesk
  repo; mirror refspec), then `git archive main <changed files> | tar -x`
  into `~/gafol.rent`. Only the three files changed since `193495d` were
  written: `resources/views/welcome-4.blade.php`, `docs/NEXT-SESSION.md`,
  `docs/domain-change-plan.md`. Then `artisan view:clear`.
- **Plesk's own "deployed revision" record was not updated.** The panel
  may still show the previous deploy as current, even though the files
  are newer. A later Plesk Deploy of the same tip is harmless.
- **No migrations, no composer, no config change.** Still 49 Ran.
- **Verified:** the deployed `welcome-4.blade.php` hash-matches the
  `31eccf7` blob (`1b3e129`); `https://gafol.rent/` returns 200.
- **Both boxes now code-identical at `31eccf7`.**
- Permission: SSH commands to this host are allow-listed in
  `.claude/settings.local.json` (Charlie, 30 Oct).

### Reconciled 30 Oct 2026 — gafol at `193495d` (pulled by Charlie ~24 Oct, unrecorded until now)

- **How read:** first SSH session as system user `ukrenter` on
  `plesk91.hostinguk.net` (key added 30 Oct; chrooted bash, PHP 8.4 CLI,
  no composer on PATH). One subscription holds dotrent.net, gafol.rent,
  renters.rent and ukrenters.rent under `/var/www/vhosts/ukrenters.rent/`.
  Docroots are deploy copies (no `.git`); Plesk's repos live in `~/git/`.
- **gafol's repo is `~/git/laravel_093fde`** — tip `193495d`. Confirmed
  against the deployed files, not just the repo: `git hash-object` of
  `resources/views/welcome-4.blade.php` and `privacy.blade.php` match the
  `193495d` blobs, and the homepage does NOT match `31eccf7`.
- **Shipped since `c5da36c`:** `fde663c` (#83 hover fix) and the 24 Oct
  content batch `f229e0b`..`193495d`. Views only, no migrations, no
  composer change.
- **`migrate:status`: 49 Ran, none pending; 49 files in the repo.**
  The 18 Oct entry's "50" (and 5 Oct's "48") were off by one — a counting
  error in those entries, not drift. `about`: environment staging, debug
  ON, URL gafol.rent, Laravel 12.58.0.
- **Not checked:** whether `view:clear` was run (Blade recompiles on
  changed mtimes, and the homepage serves the new copy).

### Deploy 5 Oct 2026 — renters.rent (PROD) to `337edf0` — BOTH BOXES NOW LEVEL

**PROD took BOTH LOTS IN ONE PULL.** It could not do otherwise: `main`
no longer has an intermediate commit to stop at. The mitigation is that
gafol had already walked exactly `337edf0` earlier the same day.

- **Rollback point taken before anything ran:** Plesk Databases → Export
  Dump, downloaded locally as
  **`ukrenter_renters_db_2026-10-05_01-03-26.sql.zip`**. Recorded because
  this is the first release in months whose migrations WRITE DATA rather
  than only add structure.
- **Route:** Plesk Git pull, then — all manual, because prod copies files
  and runs nothing else — `migrate --force`, `route:clear`, `view:clear`,
  `config:clear`, then **`config:cache`** to restore the compiled config.
- **`migrate:status` BEFORE: 44 Ran, 4 Pending.** Reconciled against this
  ledger per the CLAUDE.md rule. **AFTER: 48 Ran, none pending.** All four
  reported DONE:
  - `2026_10_04_100000_add_property_details_to_properties_table`
  - `2026_10_04_100100_backfill_property_details`
  - `2026_10_04_100200_make_property_details_required`
  - `2026_10_04_100300_create_property_documents_table`
- **No composer step.** The release changes neither `composer.json` nor
  `composer.lock`, so the prod composer trap
  (`deploy-pipeline-divergence.md`, open action 1a) did not apply. That
  trap is UNCHANGED and still waiting for the next release that adds a
  dependency.
- **`REGISTRATION_ALLOWLIST` gained an address** in prod's `.env` during
  this deploy, which is why `config:cache` was run after the clears
  rather than left out. Unrelated to the release.

**VERIFIED ON PRODUCTION BY CHARLIE, 5 Oct 2026:**

- **THE WHOLE LETTER CYCLE, END TO END, THROUGH LIVE MAILGUN:** letter 1
  → landlord reply → tenant reply → landlord → tenant. All good. This is
  the important one: it exercises `case_messages`, reply tokens and the
  escalation counter, which is the part a schema change could plausibly
  have disturbed, and it is the only box where that path can be walked
  at all (staging is the Mailgun sandbox, outbound only).
- **The lease upload worked on prod** — a page uploaded, viewed and
  removed. First ever write to `storage/app/` on that box; no permissions
  intervention was needed.
- **An existing property showed "— please choose —"** on both new fields,
  and saved once real values were picked. That is the backfill behaving
  as designed: `not_specified` is stored but never offered, so the owner
  must choose on next edit.
- The two-row header and the 2026 footer year, both correct.

**STATE AFTER THIS DEPLOY: gafol and renters.rent are BOTH at `337edf0`,
code-identical, 48 migrations each.** The staging-at-or-ahead invariant
holds with the two level.

### Deploy 5 Oct 2026 — gafol only, in TWO LOTS

**renters.rent was NOT touched. It remains at `29450ed`.**

Deployed to **gafol (STAGE)** deliberately in two separate pulls, so that
a problem would say which half caused it.

**LOT 1 — `06a17b1`** (nav restructure + the 30 Sep content).

- **Route:** Plesk Git pull, then `route:clear`, `view:clear`,
  `config:clear` through Laravel Toolkit. The clears were not optional:
  the release REMOVES a route (`/dashboard`) and replaces it with a
  redirect, and rewrites most views.
- **MIGRATIONS: NONE.** Nothing created or altered, so the CLAUDE.md
  MariaDB check is not triggered. Stated rather than inferred.
- **Verified by Charlie on gafol:** homepage, `/dashboard` landing on
  `/cases`, the grouped cases page, Cancel from Landlord returning to
  Cases, footer wrapping, and the contact-bounce wording signed out.
- **Not tested: registration.** gafol sends through the Mailgun SANDBOX,
  which delivers only to authorised recipients, so the verification mail
  was refused with a 403. Expected, documented, and nothing to do with
  this release — see the Mail rules in CLAUDE.md. Charlie had no spare
  authorised address and skipped it.

**LOT 2 — `337edf0`** (`--no-ff` merge of `feature/property-details`;
tag `pre-property-details` marks the commit before the branch).

- Carries property type, the lease-agreement flag, the lease upload, and
  three view-only fixes found while deploying lot 1: the footer
  copyright year (#78), the account-email truncation and the permanent
  two-row header (#79).
- **Route:** Plesk Git pull, then `migrate --force`, then `route:clear`,
  `view:clear`, `config:clear`.
- **MIGRATIONS: FOUR.**
  - `2026_10_04_100000_add_property_details_to_properties_table`
  - `2026_10_04_100100_backfill_property_details`
  - `2026_10_04_100200_make_property_details_required`
  - `2026_10_04_100300_create_property_documents_table`
- **MariaDB check DONE BEFORE MERGE** against dev MariaDB, per CLAUDE.md:
  both new columns came back plain `varchar NOT NULL` with **no default**,
  `property_documents.uploaded_at` is plain `datetime`, and **no trailing
  `ON UPDATE CURRENT_TIMESTAMP` anywhere on either table** — #18 did not
  bite despite the `change()` in step 3, which was the thing most likely
  to trigger it. FKs: property **cascade**, user **restrict**. Rollback
  was byte-identical. Full detail in
  `docs/cc-report-property-details-implementation.md`.
- **THE BACKFILL RAN FOR REAL ON GAFOL.** Every pre-existing property now
  holds `not_specified` on both new columns. **This is correct, not a
  fault.** It is also INVISIBLE in the UI by design: `not_specified` is
  not offered in either dropdown, so an existing property shows
  "— please choose —" and the owner must pick a real value before
  saving. A test asserts the string never reaches the markup.
- **No `composer.json` / `composer.lock` change**, so the prod composer
  trap (`deploy-pipeline-divergence.md`) does not apply to this release.
- **`storage/app/properties/` is written for the first time** by the lease
  upload. It worked on gafol without intervention.
- **Verified by Charlie on gafol:** the two-row header in Chrome AND
  Edge, wide and narrow; the footer year now 2026; an existing property
  showing "— please choose —" on both new fields; a lease page uploaded,
  viewed and removed.
- **Known and accepted, staging only:** on a narrow window the
  environment badge (`gafol.rent`) pushes the header to three rows. The
  badge is wrapped in `@unless(app()->environment('production'))` so it
  **cannot occur on renters.rent**. Left alone deliberately.

**OUTSTANDING AFTER THIS DEPLOY:** renters.rent is now **two releases
behind** and would take both lots in a single pull, because `main` no
longer has an intermediate commit to stop at. gafol has walked exactly
`337edf0`, which is the mitigation.

### Deploy 19 Sep 2026 — inbound enquiry channel, stage 1

- **Landed on BOTH boxes: `461f3d4`** (`--no-ff` merge of
  `feature/inbound-enquiries`). gafol and renters.rent confirmed on `main`
  by Charlie off the Plesk Git panel.
- **Route:** Plesk Git pull, then `config:cache`. **No `composer install`**
  (no new dependencies) and **no `migrate --force`**.
- **MIGRATIONS: NONE.** The release creates and alters nothing, so the
  CLAUDE.md MariaDB check is not triggered. Stated rather than inferred.
- **NEW ENV KEY: `MAIL_ENQUIRY_FORWARD_TO`**, set on **production only**,
  holding a private mailbox. gafol does not have it — deliberate: the
  sandbox cannot receive, so the enquiry path can never fire there, and
  an unset key logs a warning and drops rather than misdelivering.
  `MAIL_ENQUIRY_LOCAL_PARTS` is unset on both and falls back to the
  production default `landlord-enquiries,privacy,info`.
- **PROD RAN THE BRANCH FIRST, deliberately.** Acceptance required a live
  exercise — case-reply handling exists on no other box, since staging is
  the Mailgun sandbox and is outbound only. So `feature/inbound-enquiries`
  was deployed to production, exercised, and only then merged; prod was
  switched back to `main` afterwards and re-verified. Recorded because a
  reader seeing a branch name in the Plesk panel's history would otherwise
  assume a mistake.
- **Verified on production by Charlie, 19 Sep:**
  - all three enquiry addresses forwarded and arrived
    (`landlord-enquiries@`, `privacy@`, `info@` on `mg.renters.rent`);
  - the header block named the arrival address, sender and time;
  - **Reply answered the original sender**, not the system;
  - **a real case reply still bound to its case** — the regression that
    mattered, since the dispatcher now sits in front of the evidential
    path;
  - **#74 found on the FIRST live send** (SPF/DKIM read `? / ?`), fixed
    the same day, and re-proven after redeploy: `Pass / Pass`;
  - one final send after the switch back to `main`: identical behaviour.
- **Known, accepted, not faults:**
  - **Stage 1 keeps no record.** An enquiry exists only in the
    destination mailbox. Stage 2 is what makes it a record.
  - **`info@` was junked by Outlook**; `landlord-enquiries@` and
    `privacy@` reached the inbox. Recipient-side filtering — `info@` is a
    classic bulk pattern and Microsoft weights the local part. Fixed with
    a safe-senders entry for `mg.renters.rent`. Of the three, `info@` is
    the fragile one.
  - **Replies leave from the destination mailbox's own address** until a
    send-as identity exists, so replying to a landlord exposes it.
- **Suite: 877 passed** (861 before this work), green pre- and post-merge.
- **Unblocked by this deploy, in order:** repoint `privacy.blade.php:60`
  and `cookies.blade.php:85` to `privacy@mg.renters.rent`; write #62's
  letter-1 sentence through the ADMIN TEMPLATE EDITOR on each box, never
  by raw SQL; then #48's remaining half (admin login to Charlie's own
  address, and the two dev seeders).

### Deploy 20 Sep 2026 — `29450ed`

- **Landed on BOTH boxes: `29450ed`.** Deployed and tested by Charlie.
- **Route:** Plesk Git pull, `config:cache`, `view:clear`. **No migrations,
  no composer step typed by hand** (see the finding below — this is the
  release that exposed it).
- **What shipped:**
  - **#75, all three halves.** A signed-in visitor can now reach the reset
    form, reach the page that SENDS the link, and FIND that page from the
    profile form. Each half was found by Charlie asking what the user would
    do next; each time the wall had moved one step earlier in the path.
  - **#76** — the reset form says "New Password" / "Confirm New Password".
  - **#30** — Contact Us notifies on submit with REPLY-TO set to the user,
    and the admin reply now sends from `info@<inbound domain>` instead of
    the dead `noreply@renters.rent`.
  - **#62** — the letter-1 footer sentence, IN THE SEEDER ONLY.
- **Suite: 889 passed.**
- **Verified by Charlie:** the full signed-in reset walk end to end on dev
  (profile link → request → still signed in → email → link → reset form →
  signed out), and both boxes deployed and tested.

#### FINDING — the two boxes DO NOT deploy the same way

Charlie noticed different output between the boxes and was right; an
earlier reading of "display only" was wrong and is corrected here.
Screenshots on 20 Sep show:

- **gafol runs a FULL Laravel deployment:** maintenance mode on → deploy
  files → **install Composer dependencies** → **install Node.js
  dependencies** → maintenance mode off → complete.
- **renters.rent (PROD) does ONE step:** "Deploying files". No maintenance
  mode, no composer, no npm.

Both repositories are configured identically in the Plesk Git panel (same
remote, branch `main`, Deployment mode **Manual**, "additional deployment
actions" **unchecked**), and `composer --version` answers 2.10.3 on both.
So the difference is NOT the Git settings and NOT a missing composer — it
is that gafol's site is driven by Plesk's Laravel/PHP application
integration and prod's is not.

**THE RISK, and it is a production one:** the next release that adds a
Composer package will install cleanly on gafol and **break prod** — new
code against an old `vendor/`, surfacing as fatal errors on whichever page
touches the new library, with nothing in the deploy output to warn anyone.
Every release so far has been safe only because none added a dependency.

**DECISION NEEDED (next session):** either enable the same application
integration on prod so both boxes deploy identically, or make
`composer install --no-dev --optimize-autoloader` a MANDATORY typed step
in the prod deploy routine and say so in this ledger every time. The first
is better; the second is the honest minimum. Until one is chosen, treat
any release touching `composer.json` or `composer.lock` as blocked for
prod.

### Deploy 19 Sep 2026 (second, same day) — `7f183e2`

- **Landed on BOTH boxes: `7f183e2`.** gafol and renters.rent confirmed
  on `main` by Charlie. Second deploy of the day; the first is the entry
  immediately above and this one builds on it.
- **Route:** Plesk Git pull, `config:cache`, **and `view:clear`** — the
  third step mattered this time, since two cached Blade views changed and
  without it both would have kept serving the old address.
- **MIGRATIONS: NONE.** No composer either.
- **Three changes:**
  1. **Sender checks are now EXCEPTION-ONLY** on enquiry forwards. The
     SPF/DKIM line printed "Pass / Pass" on every forward, which is the
     reading that never changes what a reader does, and a block that
     always says the same thing trains the reader to skip it. Suppressed
     when clean; shown as a highlighted warning on a fail, an absent
     verdict, or a DKIM signature that could not be verified.
  2. **`privacy.blade.php` and `cookies.blade.php` now publish
     `privacy@mg.renters.rent`** instead of the dead `admin@renters.rent`
     (#48). Safe only because the forwarder shipped first — the ordering
     was explicit in the brief.
  3. The mail schematic, `docs/inbound-mail-schematic.txt`.
- **Verified on production by Charlie:** `/privacy` serves the new
  address, and a further live enquiry to `landlord-enquiries@` arrived
  **"very fast"** — the extra hop through the webhook costs nothing
  perceptible.
- **Suite: 879 passed** (877 at the previous deploy). One assertion
  INVERTED, none weakened: the message-headers test now pins both the
  parsing and the suppression, where before it pinned only the parsing.
- **Still to do on this line:** #62's letter-1 sentence (seeder in code,
  then each of the three databases through the admin template editor),
  and #48's last half — the admin login row on production, plus
  `DevReset.php:56` and `DevLifecycle.php:29`, which still seed local
  admins with the dead address. Harmless locally, since Mailpit catches
  mail to any address, but they perpetuate the string.


### Deploy 15 Sep 2026 — September fix cycle

- **Landed: `12646e7`** (merge of `feature/fix-cycle-sep-2026`, tag
  `post-fix-cycle-sep-2026`). Confirmed off the Plesk Git panel by
  Charlie, not inferred from this file — the 23 Aug mistake in the header
  above is why that distinction is written down every time.
- **Route:** Plesk Git pull, then `composer install --no-dev
  --optimize-autoloader`, `config:cache`, `route:clear`, `view:clear`.
  All four clean.
- **MIGRATIONS: NONE.** The release creates and alters nothing, so no
  `migrate --force` was run and the CLAUDE.md MariaDB check is not
  triggered. Stated rather than left to be inferred from silence.
- **Verified on the box by Charlie:**
  - the reply flow shows its preview before sending (#69);
  - the password reveal eye is present (#64);
  - **Admin → Settings loads and SAVES** with `attachments.reply_max`
    having no stored row. This is the box that proves the fix made an
    hour before deploy: every field on that form is required, so without
    a default the field would have rendered blank and refused the whole
    save, locking an admin out of editing any setting.
- **Settings now set on gafol:** letter-1 ceiling **0**, reply ceiling
  **3**. That is #73's configuration deliberately — photos refused on the
  cold first letter, allowed once the landlord has engaged.
  - **Correction, same day:** an earlier draft of this entry said gafol
    "no longer mirrors prod's attachment behaviour". That was written
    before prod was set, and prod was then set to the SAME pair. The two
    boxes do mirror each other. Recorded rather than silently edited,
    because this file's own header carries two August cases of a figure
    being corrected from a stale reading instead of from the box.
- **Retaliation sentence (#61) REMOVED** from both templates through the
  admin template editor, which writes `letter_text_change_history`. Both
  `landlord_wakeup_generic` and `exhaustion_landlord_closer`.
- **✅ RECONCILED AGAINST `migrate:status`, 15 Sep 2026.** **43
  migrations, all Ran, none pending** — the IDENTICAL SET to prod, and
  matching the 43 migration files in the repo.
  - **Batch numbers differ from prod and that is not drift.** gafol
    shows **7** batches where prod shows **4**, because gafol was
    deployed more incrementally. A batch records WHEN a migration ran on
    that box, not WHAT ran. The names and the count are what must match,
    and they do.
  - The previous figure in this file (**41 Ran, 4 Sep**) was simply
    older, not wrong: the two extra are the 4–5 Sep delivery-event pair,
    which shipped after it was written.
  - **Both boxes are now reconciled**, which closes the standing item
    open since 27 Jun.
- **Standing limit, unchanged:** gafol's Mailgun is the sandbox —
  outbound only. A reply sends and is recorded; nothing can come back in.
  Inbound and webhook work is proven on prod, by decision (CLAUDE.md).
- Box: gafol.rent is the staging domain. DB `ukrenter_gafol_db` on
  mysql01. (The stale "ukrenters.rent / HUK" label was wrong —
  ukrenters.rent was a separate earlier site scheduled for deletion.)
- Now at: **current `main`** (incl. the registration gate `15ec602`) —
  deployed via Plesk Git pull + composer install + `config:cache`. Plesk
  repo `laravel_093fde` tracks the `main` branch. (Phase A was `859827b`;
  re-pulled to carry the reg gate, 27 Jun 2026 — code only, no new
  migrations since Phase A.)
- **Registration: OPEN.** `.env` `REGISTRATION_OPEN_TO_ALL=true`. Open
  path verified working (the gate didn't break it); the verification
  email hit the Mailgun **sandbox** authorised-recipient limit — expected
  per the Mail rule (staging = sandbox, outbound only), not a gate issue.
- Migrations: the D14/D15 set was already Ran; the **2 D16 admin
  migrations ran clean** this session —
  `2026_06_21_100000_create_letter_text_change_history_table`,
  `2026_06_21_100100_create_settings_change_hist_table`.
- Schema verified against MariaDB (Migrations rule): both new tables
  checked via `information_schema` — `created_at` is `datetime NOT NULL`
  with **BLANK extra** on both (NO implicit `ON UPDATE CURRENT_TIMESTAMP`)
  → **#18-clear**. Columns match D16 intent (A1 version-history shape;
  B3 settings-audit shape).
- Surfaces validated loading against live MariaDB:
  - **A** (template editor) — renders full template inventory,
    version-tracking framing present.
  - **B** (settings editor) — 7 settings load, B2 `apply_inflight` flag
    present, default **No**.
  - **C** (case oversight) — read-only, renders the 8 D14 live-fire cases
    across the full state spread (awaiting tenant review, abandoned,
    dormant, on hold, resolved, open).
- **Content deploy (11 Jul 2026):** pulled `main` → `0e0a4e0`;
  `route:clear` + `view:clear`. **Content-only, NO migrations.** Verified:
  `/about` new repair-notice copy; `/members/how-it-works` single
  four-section page; old `/members/repair-notices` +
  `/members/know-your-landlord` → 404; `/content-archive` → 404
  (local-only gate holds on staging).
- **PWA deploy + install test (11 Jul 2026):** gafol temporarily switched
  to deploy `feature/pwa-wiring` (3 app icons + manifest + service worker
  + offline page + `<head>` wiring); `route:clear` + `view:clear`.
  **Installable PWA verified on a real iPhone over HTTPS** — adds to home
  screen painlessly, launches standalone, offline page renders. Branch
  then merged to `main` (`--no-ff`, merge `cd29c0d`). **Plesk repo switched
  back to `main` — CONFIRMED 13 Jul 2026.** Staging tracks the main line
  again and sits at the same commit as prod (`133a103`). Staging-at-or-
  ahead holds; the stage-then-prod discipline has been kept throughout.
- **Onboarding + content deploy (24 Jul 2026):** pulled `main` → merge
  `b92b907` (`feature/onboarding-nav` via `--no-ff`; onboarding hub +
  dashboard rework, About/home content refresh, and the non-prod hostname
  badge). Plesk Git pull + `config:cache` (+ `view:clear`). **Code-only,
  NO new migrations.** Suite green pre-merge (547 passed, 2265 assertions).
  Verified: yellow `gafol.rent` badge renders next to the logo (server-
  side from the Host header, so it shows in the installed PWA with no
  address bar) — confirms "am I on gafol?" at a glance. Prod renders no
  badge (`@unless(app()->environment('production'))`). Staging-at-or-ahead
  of prod still holds.
- **Usability + mail-identity deploy (1 Aug 2026):** pulled `main` →
  `7507a72` (the `--no-ff` merge of `feature/admin-unverified-users`).
  Plesk Git pull + `config:cache` + `view:clear`. **Code-only, NO
  migrations** (verified: no `database/migrations` changes across
  `133a103..7507a72`). Suite green pre- and post-merge: **550 passed,
  2279 assertions** (was 547/2265; the 3 new tests are the email
  normalisation ones).
  Carries: the 27 Jul UI usability pass, and **one behavioural code
  change** — email case normalisation on registration and profile update
  (Breeze's `lowercase` rule VALIDATED for lowercase rather than applying
  it, so a capitalised address was rejected outright).
  Verified on the box by Charlie: **stage badge** (the yellow
  `gafol.rent` hostname badge — CONFIRM this is what "new stage icon"
  meant), **nav changes** (Properties / Cases split to two top-level
  items), **content changes**, and the **unverified-users list** on the
  admin users page.
  NOT separately confirmed on gafol: the capitalised-email registration
  path itself. Staging-at-or-ahead of prod holds.
- **Release 1 deploy (23 Aug 2026) — NOT RECORDED AT THE TIME; entered
  retrospectively on 24 Aug.** gafol was pulled to the **release-1 line**
  (`65540e1`, or an immediate ancestor of it — the exact commit was not
  captured, and that omission is itself the finding). Carried the
  attachment policy, the new public `/landlords` page, the nav change and
  the cases content line.
  **Migration `2026_08_09_120000_seed_attachments_first_notice_max_setting`
  ran here** — confirmed 24 Aug, when a re-run reported `Nothing to migrate`.
  **Tested thoroughly by Charlie**, and that testing is what produced snags
  **#49, #50, #51, #52, #53, #54, #57 and #58**. Release 1 was promoted to
  renters.rent the same day. Stage-then-prod discipline was kept in fact;
  the ledger simply failed to say so, and for a day the docs asserted gafol
  was three weeks behind prod when it was current with it.
- **Release 2 deploy (23 Aug 2026) — DEPLOYED BUT NOT EXERCISABLE HERE.**
  The delivery-event/webhook work was deployed to gafol before prod, so
  the stage-then-prod order was kept. It **could not be tested on gafol**,
  and that is structural, not an oversight: per the CLAUDE.md Mail rule
  staging runs the **Mailgun sandbox, outbound only — the sandbox cannot
  do inbound at all**. No webhook can be delivered to this box.
  (Exact commit/branch not captured at the time.)
  **STANDING CONSEQUENCE, decide before building #25:** the delivery-event
  receiver is by construction **untestable on gafol**. #25 cannot be
  staged the normal way. Either it gets a non-Mailgun test path
  (synthetic POSTs with a locally computed signature), or it is exercised
  on prod the way the capture run was. This needs settling at design time
  rather than discovering it at deploy time.
- **Pull to main (24 Aug 2026):** Plesk Git pull → **`bd80e12`**. Carries
  release 2's code (`a70065b`, the `case_message_id` custom variable) plus
  the 23 Aug docs. Checked against `7507a72..bd80e12` before the pull:
  **no `composer.json`/`composer.lock` change** (composer step skipped) and
  **no `config/` or `.env.example` change**.
  Artisan, via Laravel Toolkit:
  - `migrate --force` → **`INFO  Nothing to migrate.`** — expected, since
    the only pending migration had already run with release 1.
  - `config:cache` → `Configuration cached successfully.`
  - `view:clear` → `Compiled views cleared successfully.`
  **Pull only — nothing verified on the site for release 2 yet.** Release
  1's surfaces were verified on 23 Aug (above).
  **`attachments.first_notice_max` = 1 on gafol — CHECKED 24 Aug.** Worth
  checking because the migration returns early when the row exists, so
  this pull could not have reset a value that release-1 testing had
  raised. It had not been raised. gafol therefore matches prod, which is
  pinned at 1 by decision, and **#53 is NOT armed on either box** (#53:
  removing one of several staged photos removes them all — unreachable at
  ceiling 1). Re-check this before raising the ceiling anywhere.
- **Property-owned landlord contacts — pre-merge gate (4 Sep 2026).**
  Deployed `feature/property-landlord-contacts` at **`0a7321b`** — NOT
  main. This is the gate: gafol proves the migration chain against real
  MariaDB before `main` ever carries it. Plan:
  `gafol-deploy-plan-property-landlord-contacts.md`.
  - **Deploy route:** Plesk Git. The panel only lists branches it has
    already fetched, so pull the tracked branch (`main`) first — that
    refresh makes the new branch selectable, and it can then be pulled
    directly. No repo repointing, nothing to set back. Then
    `composer install --no-dev --optimize-autoloader`, `config:cache`,
    `route:clear`, `view:clear`.
  - **Migrations: 5, all batch 6, all Ran.** create_property_landlord_-
    contacts_table, add_property_landlord_contact_id_to_cases_table,
    backfill_property_landlord_contacts,
    make_cases_landlord_contact_id_nullable,
    drop_landlord_contacts_table.
  - **Backfill line, verbatim:** `backfill: 10 versions across 10
    properties, 13 cases repointed, 0 orphan contacts will be discarded
    with the table`, then `dropped landlord_contacts: 2 rows discarded`.
  - **Orphan count: 0.** Nothing irreversible was lost — both old
    contacts were reachable from cases and became property versions.
    `landlord_contacts` was exported via phpMyAdmin before the drop and
    kept off the box.
  - **Before-state:** 2 landlord_contacts, 13 cases, 10 properties, all
    13 cases carrying a resolvable landlord_contact_id.
  - **Schema verified (Migrations rule, #18).** `SHOW CREATE TABLE` on
    both tables: `effective_from` and `superseded_at` are plain
    `datetime` with **no `ON UPDATE CURRENT_TIMESTAMP`**; `created_at`
    /`updated_at` are `timestamp NULL DEFAULT NULL`, also clean →
    **#18-clear**. `UNIQUE KEY (property_id, is_current)` present, with
    `is_current` nullable so many superseded rows coexist and only one
    current can. FKs to `properties` and `users` present,
    `superseded_by_user_id` `ON DELETE SET NULL`. On `cases`:
    `landlord_contact_id` and its FK **gone**;
    `property_landlord_contact_id` present, nullable, FK to
    `property_landlord_contacts`. `AUTO_INCREMENT=11` on the new table
    cross-checks the 10 versions reported.
  - **Data verified:** 0 cases with a null contact; no property with more
    than one current version; all 10 backfilled rows `source =
    'backfilled'`, `is_current = 1`, `superseded_at` null, one per
    property, `effective_from` matching each property's first case.
  - **Walk verified:** backfilled history labelled "Reconstructed from
    earlier cases"; a NAME-only correction wrote no
    `landlord_contact_corrected` events (the 28 Aug defect stays fixed);
    the create form inherits and offers no editable landlord fields on a
    property that has a contact; the preview shows the recipient block
    incl. the email (#59); pre-existing cases still show their recipient;
    corrections save and version correctly (property 10 now at v3,
    earlier two superseded).
  - **NOT verified — end-to-end send.** Blocked by the Mailgun sandbox's
    authorised-recipient list. Expected per the Mail rule (staging =
    sandbox, outbound only), not a fault and not worked around.
  - **Queue note.** The rejected send rolled the whole case creation back
    — `Mail::queue` sits inside `CaseController::confirm`'s
    `DB::transaction`, so on a `sync` queue a mail failure destroys the
    case. Safer than the alternative here (no case claiming a letter that
    never left), but **prod may run `database` instead**, where the case
    would commit and the failure surface only in the worker. Worth
    confirming prod's `QUEUE_CONNECTION` — the two environments diverging
    on that path matters evidentially and touches #25.
  - **Ledger debt paid.** Step 0 (reconcile before deploying) was
    SKIPPED — the deploy ran first. Reconciled afterwards against
    `php artisan migrate:status`: **41 migrations, all Ran, none
    pending.** Batch 6 is the five above; batch 5 is
    `2026_08_09_120000_seed_attachments_first_notice_max_setting`, which
    rode in with release 1 on 23 Aug. No drift found, so the skip cost
    nothing this time — but the check is a gate precisely because that is
    not knowable in advance.
  - **Two fixes found during the walk are NOT on gafol:** `c5d94fa` and
    `23b6fb3` (the "Correct it on the property" link pointed at
    `properties.edit`, which carries no landlord details — both the
    server-rendered href and the dropdown's `data-property-url`). Local
    only, unpushed. gafol still misdirects that link until it is
    redeployed.
  - **Merge gate: not yet passed to main.** Prod is a separate decision
    and a separate entry.
- **Back on main (4 Sep 2026, same day).** The branch merged `--no-ff` to
  `main` (`fb03bc9`, tag `post-property-landlord-contacts`, suite 703 on
  the merged main). gafol pulled `main` via Plesk Git + `config:cache`,
  `route:clear`, `view:clear`. **No migrations** — all five were already
  applied as batch 6 by the gate deploy.
  Picks up the two fixes the walk found after the gate deploy (`c5d94fa`,
  `23b6fb3`): the "Correct it on the property" link pointed at
  `properties.edit`, which carries no landlord details — wrong in both the
  server-rendered href AND the dropdown's `data-property-url`, the latter
  overwriting the former via the toggle JS. **Both verified working on
  gafol**, including the dropdown path. Staging-at-or-ahead holds again.
- **5 Sep 2026 — #25 delivery-event receiver, release 1.** Plesk Git pull
  of `main` at `4eed6a8`, then `config:cache`, `route:clear`,
  `view:clear`, then `migrate --force`. **TWO migrations:**
  `2026_09_04_120000_add_contact_failed_to_cases_status_enum` and
  `2026_09_05_120000_seed_contact_failed_tenant_notices`. On gafol these
  are **batch 7**. (An earlier draft of this entry wrongly said the
  release carried no migrations. It does. Corrected 12 Sep from
  `migrate:status` on both boxes.)
  Verified: the receiver route answers **406** to an unsigned
  POST, which is the signature verifier refusing an unauthenticated
  caller. **Nothing further could be proven here.** The Mailgun sandbox
  cannot receive inbound, so gafol can never take a webhook; that is the
  standing accepted limit (CLAUDE.md, Mail), not a gap in this deploy.
- **12 Sep 2026 — the `failed_address` whitelist fix.** Plesk Git pull of
  `main` at `01451b0`, then `config:cache`, `route:clear`, `view:clear`.
  **No migration.** Carries `9645179` (`failed_address` added to
  `LetterTemplateRenderer::WHITELIST`) plus docs-only commits. Verified:
  site loads, login works. The fix itself is not observable here — it
  only shows in a bounce notice, and gafol cannot receive the bounce
  event that produces one.
- **`migrate:status` RECONCILED on gafol, 12 Sep 2026.** **43 Ran, none
  Pending**, against **43** migration files in the repo. **No drift, and
  the migration SET is identical to prod's.** Batches differ only because
  gafol took them in more, smaller deploys — 7 batches here against
  prod's 4. Batch numbers are per-box history, not a comparison key; the
  set is what must match, and it does.
- Last verified: **12 Sep 2026**. Code at `01451b0` (`main`).

## dotrent — preprod (dotrent.net) — 🛑 RETIRED 1 Aug 2026
### Correction 30 Oct 2026: it was NOT gone until today

Found over SSH on 30 Oct: dotrent.net was **still serving HTTP 200**,
from `~/dotrent.net` (157 MB) on the ukrenter subscription, with
`APP_ENV=preprod` (so `dev:*` was enabled) and the **prod Mailgun key**
(`MAILGUN_DOMAIN=mg.renters.rent`). It had no scheduler entry, so it sent
nothing by itself. Its database `ukrenter_dotrent_db` held 28 tables.
"The box is gone" (1 Aug) was wrong.
- Charlie, 30 Oct: Plesk **Remove Website**. That took the site off and
  removed its repo (`~/git/laravel_fa55ba`), but **left the folder and
  the database**.
- Charlie, 30 Oct: **database `ukrenter_dotrent_db` removed** in Plesk.
  Verified: its login now gets access denied.
- **Leftover `~/dotrent.net` folder DELETED** 30 Oct by Claude over SSH
  (Charlie's yes). It held a copy of the prod Mailgun key. Verified absent.
- Domain registration: Charlie to cancel or let lapse.


> **RETIRED 1 Aug 2026.** No longer a live environment. Everything below
> this banner is the HISTORICAL record of the box as it stood when it was
> running — kept because it was the proven production dry-run, and because
> the Phase B build sequence is the reference for a rebuild. Do not treat
> any "ACTION" or "PENDING" item below as outstanding; they died with the
> box. renters.rent is now the only environment on `mg.renters.rent`.
>
> Ledger effect: live entries are now **gafol, renters.rent, main** —
> the end state the housekeeping plan was aiming at, once the old Windows
> prod box's retirement is also recorded.
>
> NOT CAPTURED — worth filling in: what retirement physically meant here
> (Plesk subscription deleted? site disabled but files retained? DB
> `ukrenter_dotrent_db` dropped or kept? DNS for dotrent.net?). The date
> is recorded; the disposal detail is not.

### Historical record (as at 27 Jun 2026) — ✅ WAS AT MAIN (Phase B green)
- Box: dotrent.net, the production candidate for the renters.rent flip.
  DB `ukrenter_dotrent_db` on mysql01. Deploy mechanism: **Plesk Laravel
  Toolkit** (no `.git` in docroot).
- Now at: **current `main`** (incl. the registration gate `15ec602`) —
  code via Toolkit + composer install + `config:cache`. (Phase B build
  was `859827b` via `migrate:fresh --force`, clean rebuild from files per
  the June ruling; re-deployed to carry the reg gate, 27 Jun 2026 — code
  only, no new migrations since the fresh build.)
- Migrations: **all 35 Ran, batch 1** (fresh build). The full silence
  model + D14/D15/D16 are on dotrent for the first time.
- Schema verified (Migrations rule): `cases` and `case_messages` both
  checked via `information_schema` — every timestamp column has **blank
  extra**, NO implicit `ON UPDATE CURRENT_TIMESTAMP`. **#18-clean.**
- Seed: `RepairCategorySeeder` (11) + `LetterTemplateSeeder` (11) +
  `SettingSeeder` (8, `apply_inflight=0`) run **explicitly by class**.
  NO `DatabaseSeeder`, NO Faker Test User, **empty cases table** — clean
  production-candidate shape.
- Admin: `admin@renters.rent`, id 1, `is_admin=1`, `email_verified_at`
  set; created with verification handled (the gafol `markEmailAsVerified`
  trap avoided). **Future-rebuild note:** admin = the `is_admin` flag,
  set manually post-create; the old "ID 13" rule is retired/stale.
- **Registration: LOCKED and VERIFIED.** `.env` set in Plesk:
  `REGISTRATION_OPEN_TO_ALL=false` + `REGISTRATION_ALLOWLIST=<2 real
  family emails>`; `config:cache` run. Lock verified working live
  (27 Jun 2026). **Required `.env` keys — a rebuild must re-add them:**
  code defaults `OPEN_TO_ALL` to false so a rebuild fails SAFE-CLOSED,
  but the allowlist would be EMPTY (nobody registers) until re-added.
  - **Go-live switch (the ONLY one, deliberate later step):** flip
    `REGISTRATION_OPEN_TO_ALL=true` + `php artisan config:cache`.
- **Mail config — B2 CLOSED (Sat 2026-07-04):** dotrent live `.env`
  confirmed to set `MAILGUN_INBOUND_DOMAIN` (= `mg.renters.rent`) and
  `MAILGUN_CASES_FROM_ADDRESS` (= `preprod@mg.renters.rent`). Verified
  via `config:show services.mailgun` on the box. Fail-loud `CaseNotice`
  guard therefore satisfied; **B3 firmed up.** (Secrets not recorded
  here by policy.)
- ~~**ACTION — rotate Mailgun credentials (do now, 2026-07-04):**~~
  **DONE 1 Aug 2026** — both keys rotated in the Mailgun dashboard
  (snagging-list #23, open 28 days). The exposed values from the
  2026-07-04 transcript are dead. No dotrent `.env` update was needed:
  the box was retired the same day, leaving renters.rent as the only
  consumer of `mg.renters.rent`.
- **DECISION PENDING — from-address wording:** `cases_from_address`
  currently reads `preprod@mg.renters.rent` — cosmetic (the From address
  landlords/tenants see). Decide whether to switch to a public-facing
  address (e.g. `cases@` or `notices@`) before real landlords see
  outbound mail.
- Surfaces validated against production MariaDB: **A** (11 templates),
  **B** (settings, B2=No), **C** (empty, clean).
- Last verified: 27 Jun 2026.
- Outcome: **retired 1 Aug 2026**, as planned — not flipped. The "DNS flip
  renters.rent → dotrent" plan was SUPERSEDED; renters.rent was built as
  its own fresh sibling site (see that entry). dotrent served as the
  preprod / proven dry-run and was retired once renters.rent was proven
  live, which is exactly the condition that was set for it.

## prod — renters.rent (Windows, EOL)
- Git tip: UNKNOWN (not reconciled this session). Demo mode. **DNS for
  renters.rent was cut over to the new Linux sibling (`217.194.210.16`) on
  4 Jul 2026** — this box stops being authoritative for renters.rent as
  propagation completes.
- DB: `rentals` + old `file_attachments` still present until the
  `2026_05_24` drop migration runs (per project memory).
- **Retirement trigger:** the new renters.rent sibling site (see its
  entry) replaces this Windows box — DNS for renters.rent points at the
  new Linux sibling install, NOT at dotrent (cut over 4 Jul 2026). When
  renters.rent is proven live and this box is confirmed dark, record that
  as prod's LAST event here ("retired, replaced by renters.rent sibling
  build, <date>") and THEN strike this entry. Recorded before removal, so
  we can prove when the old box stopped being authoritative. End state
  once BOTH this box AND dotrent are retired: three live entries — gafol
  (staging), renters.rent (production), and main.

## renters.rent — production (NEW sibling build) — ✅ LIVE (hardening green)
### Deploy 27 Nov 2026 — prod to `04d6204` — follow-up emails + member Dashboard
- **Route:** Charlie via Plesk (SSH still blocked HUK-side). Toolkit
  Deployment tab → Deploy (pull + composer), then Toolkit Artisan:
  `migrate --force`, `migrate:status`, `db:table engagement_messages`,
  `config:show app.url`, `config:cache`. gafol done first.
- **Migrations:** 2 applied, batch [8]:
  `2026_11_26_100000_create_engagement_messages_table`,
  `2026_11_26_100100_seed_followup_templates`. **52 Ran, none pending**
  (reconciled against `migrate:status`).
- **Verified:** `engagement_messages` built as intended (5 cols, plain
  `datetime` sent_at, 3 indexes + PK, FKs user cascade / case set null);
  same as gafol and dev MariaDB. `app.url` = `https://renters.rent`
  (follow-up mail links come from the CLI, so this matters).
- **Switch:** `engagement.enabled` left OFF (default). Nothing sends until
  Charlie turns it on.
- **In the release:** follow-up emails (sweep, stop link, settings group),
  member Dashboard at /members (nav "Dashboard"), readable
  outline-secondary buttons. Snag #95 open.
- **Site check:** Charlie, 27 Nov: "all good" (Dashboard nav, dark outline
  buttons, follow-up switch No).

### Deploy 13 Nov 2026 — prod to `ccaca88` — admin dashboard + snag #92

- **Method (Charlie, Plesk; SSH down):** Toolkit Deploy, then Artisan tab
  `migrate --force`.
- **Migration:** `2026_11_13_120000_remove_cookies_from_page_views_table`
  DONE (batch 7). **`migrate:status`: 50 Ran, none pending** — same set
  as gafol.
- **Column check (information_schema, prod DB):** cookies GONE; five
  columns as intended. **`view_date_time` has `on update
  current_timestamp()` here too (#93).** Prod page_views was EMPTY, so the
  migration's UPDATE touched nothing — no dates rewritten.
- **Verified:** Charlie logged in as admin
  (`charles.watts1308+admin@gmail.com`) and saw the full dashboard.
- **Tracking still OFF** (`TRACK_PAGE_VIEWS` not set). Turning it on is
  a separate decision; #92 is now fixed so it is safe to.
- **Config change, same evening — TRACK_PAGE_VIEWS=true on PROD.** Was
  absent; added once (with the APP_ lines) via the Toolkit .env editor
  (Charlie). `config:cache`; `config:show app.track_page_views` = true.
  First row recorded 23:21:58 — `/offline`, the service worker's
  background precache, not a person (snag #94). gafol unchanged.
- **Both boxes level again at `ccaca88`, 50 migrations each.**

### Rebuild 6 Nov 2026 — prod reinstalled through Toolkit at `641d80f` (code = `31eccf7`)

- **Why:** close the deploy disparity (`deploy-pipeline-divergence.md`
  §11). Prod now has Toolkit's Deployment tab and installs composer
  dependencies on deploy, like gafol.
- **Route:** full backup → Hosting type "No web hosting" → back to
  Website → Laravel → Install Application → remote repository. Domain,
  DNS and mail settings untouched. The sequence and its traps are in
  §11 of the divergence doc.
- **Prod's repo is now `~/git/laravel_3f335c`** (Toolkit-created). The
  old `rental-platform.git` was removed by the hosting change.
- **Backups:** `~/prod-backup-2026-11-06/` holds the app tarball (minus
  `vendor/`), `prod.env`, `renters_db.sql` (complete), `crontab.txt`,
  Toolkit's discarded `toolkit-generated.env`, and `old-renters.rent/`
  (the leftovers moved out of the folder). Plesk full subscription backup
  6 Nov, 124 MB. Remove both once prod has run cleanly for a while.
- **Restored:** `.env` (verbatim), `storage/app/private` (5 uploaded
  test images), `public/storage` link. Created `storage/framework`
  folders. `config:cache`, `route:clear`, `view:clear`.
- **`migrate:status`: 49 Ran, none pending.** The database is on
  `mysql01.hostinguk.net` and was never touched.
- **Removed and not restored:** `public/info.php` (an untracked phpinfo
  page, publicly visible on prod until today), `.npmrc`, the empty
  `git/plesk-git` folder.
- **SSL:** the hosting change dropped it; prod served the server's own
  certificate. New Let's Encrypt cert for renters.rent + www, expires
  4 Feb 2027, auto-renews.
- **Scheduler:** the old task survived. Removed, then re-created by
  Toolkit's switch. `crontab -l` shows exactly one prod line ("Extension
  laravel") plus gafol's. `schedule:list` shows `silence:sweep` at 06:15.
  **CONFIRMED 13 Nov:** per-day count query (Charlie, phpMyAdmin on
  PROD) shows exactly `1` run every day 7–13 Nov. Scheduler healthy
  after the rebuild. (SSH timed out from this PC on 13 Nov — port 22
  never answered; not yet diagnosed.)
- **Verified:** homepage and login 200; `/.env` and `/info.php` 404;
  certificate CN renters.rent. Live mail through Mailgun, all passed:
  letter out to a landlord address, landlord reply back into the case,
  Contact Us form, enquiry to `info@mg.renters.rent` forwarded. Laravel log
  clean after 17:04 (the only errors were the minute before the storage
  folders existed); the one "delivery event could not be matched" warning
  is routine (60 in the old logs).
- **Deployment script added, both boxes (same evening):** step 6 runs
  `config:cache`, `route:clear`, `view:clear`. gafol Toolkit-deployed to
  `641d80f` at 17:44 to prove it (docs-only move from `31eccf7`), then
  prod at 17:46. Both 200. **From now on a deploy = Toolkit → Deployment
  → Deploy, plus `migrate --force` by hand only when a release carries
  migrations.** Divergence doc §11.
- **Preferred domain is None:** www.renters.rent serves the site rather
  than redirecting. Charlie's choice.
- **Not a regression:** mail to `info@renters.rent` (apex) bounces at
  Hostinguk with 550 Unrouteable, as it has since ~1 Aug. The enquiry
  addresses are on `mg.`.

### Reconciled 30 Oct 2026 — prod at `31eccf7` (pulled by Charlie ~24 Oct, unrecorded until now)

- **How read:** SSH as `ukrenter` (see gafol's 30 Oct entry).
- **Prod's repo is `~/git/rental-platform.git`** — tip `31eccf7`.
  Deployed `welcome-4.blade.php` and `privacy.blade.php` hash-match the
  `31eccf7` blobs. Also in `~/git/`: `laravel_a832c6` (tip `929d2f6`,
  24 May) and `laravel_fa55ba` (tip `b165114`, 27 Jun) — presumably the
  old ukrenters.rent and dotrent.net repos; unused, not removed.
- **Shipped since `c5da36c`:** `fde663c` (#83) + the whole 24 Oct content
  batch `f229e0b`..`31eccf7`. Views only, no migrations, no composer change.
- **`migrate:status`: 49 Ran, none pending** (last two batch 6, the
  18 Oct pair). `about`: environment production, debug OFF, URL
  renters.rent, Laravel 12.58.0.
- **Scheduler PROVEN after the 18 Oct runner swap:** `silence_shadow_log`
  (real sweeps, `pretend_today IS NULL`) shows **exactly 1 run per day,
  17–30 Oct inclusive**. No gap, no double runner. The 19 Oct check is
  closed.

### Deploy 18 Oct 2026 — BOTH BOXES to `c5da36c` (gafol first, then prod)

- **Content:** #81 welcome email (sent once on verification, from the
  `welcome_registered` template); button policy — primary buttons in the
  logo green `#047857` (`partials/theme-overrides`), email buttons
  recoloured to match; Darkly contrast fixes; page copy (home, about,
  landlords, how-it-works, PRS scale, raise-a-case first step).
- **No composer step** — `composer.json`/`.lock` unchanged since `337edf0`.
- **Migrations: TWO, both data-only** (no schema change, so no CLAUDE.md
  MariaDB check): `2026_10_18_120000_seed_welcome_registered_template`,
  `2026_10_18_130000_email_buttons_logo_green`.
- **gafol:** Plesk Git pull; `migrate:status` BEFORE 48 Ran / 2 Pending;
  `migrate --force` both DONE (batch 9); clears done (Charlie confirmed).
  Welcome-email walk **deliberately skipped** on gafol (sandbox mail is an
  incomplete test) and on prod — walked carefully on dev via Mailpit
  instead. Unproven on prod: that the listener fires there, and inbox vs
  spam. Close it by glancing for the welcome mail on the next allowlisted
  prod registration.
- **prod:** Plesk Git pull; `migrate:status` BEFORE 48 Ran / 2 Pending;
  `migrate --force` both DONE (batch 6); AFTER **50 Ran, none pending**;
  `route:clear`, `view:clear`, `config:clear`, **`config:cache`** — all
  succeeded (full log pasted by Charlie).
- **Both boxes at 50 migrations, identical sets.**
- **Pending:** prod scheduler check on 19 Oct (NEXT-SESSION item) — the
  scheduler was swapped to the Toolkit runner earlier the same day.

### Config change 18 Oct 2026 — prod `.env` only (no code, no migrations)

- **Code unchanged** — still at `337edf0` (5 Oct entry above). No pull,
  no migrations; migration set unchanged at 48.
- **Changed in `.env`** (Charlie, via Plesk File Manager):
  - `LOG_LEVEL` `debug` → `warning` — production was logging at debug,
    which accumulates request detail incl. personal data.
  - `SESSION_SECURE_COOKIE=true` added — session cookie now HTTPS-only.
  - `AWS_*` lines **deleted** (Laravel boilerplate for S3; unused).
  - Dead SMTP lines `MAIL_SCHEME`/`MAIL_HOST`/`MAIL_PORT`/`MAIL_USERNAME`/
    `MAIL_PASSWORD` **commented out**, not deleted (inert under
    `MAIL_MAILER=mailgun`).
- Allowlist `+-t1` typo — **not reported as changed**; check the file
  before assuming.
- Then `config:cache` via Laravel Toolkit.
- **Verified:** Charlie logged in OK afterwards.
- Read off the pasted `.env` at the same time: `MAIL_FROM_ADDRESS` is
  `noreply@mg.renters.rent`, so prod sends nothing as the apex (snag #33).
  No duplicate keys. gafol's `.env` not reviewed.
- **Scheduler, both boxes (checked 18 Oct).** Plesk → Scheduled Tasks has
  one every-minute `artisan schedule:run` task per box (gafol, renters.rent),
  both active. Toolkit's Scheduled Tasks tab says "disabled" on prod but not
  on gafol — prod's task was made by hand, so Toolkit does not count it.
  **Do not enable the Toolkit runner on prod** (would double-fire). gafol
  `silence_shadow_log`: exactly 1 real sweep per day, 12–18 Oct — no
  double-firing. Prod `silence_shadow_log`: same, 1 per day 12–18 Oct —
  prod scheduler proven running, not just configured.
- **Prod scheduler SWAPPED, ~13:30 18 Oct** (so the Toolkit stops showing a
  false "disabled"): Toolkit runner enabled on prod → it created its own
  Plesk task (quoted path, description "Extension laravel", PHP 8.4, every
  minute); the hand-made "heartbeat" task then **removed**. Toolkit warning
  gone. The "do not enable the Toolkit runner on prod" note above is
  **superseded** — it IS the runner now; do not add a second task.
  **Pending: confirm one sweep on 19 Oct** with the per-day count query.
  Detail and the open gafol question: `deploy-pipeline-divergence.md` §10.

### Deploy 19 Sep 2026 — inbound enquiry channel, stage 1

- **At `461f3d4`, same commit as gafol.** Full entry is under the gafol
  section above and is not duplicated here; it covers both boxes.
- **Production-only facts, recorded where a prod reader will look:**
  - `MAIL_ENQUIRY_FORWARD_TO` is set **here and nowhere else**, holding a
    private mailbox. It is the destination for every enquiry to
    `landlord-enquiries@`, `privacy@` and `info@`.
  - **This box ran `feature/inbound-enquiries` for about forty minutes**
    on 19 Sep before the merge, because acceptance needed a live exercise
    and inbound mail reaches no other environment. Switched back to
    `main` and re-verified afterwards. A branch name in the Plesk Git
    history for that afternoon is deliberate, not a slip.
  - **Live acceptance was run here**, against real Mailgun payloads: three
    enquiry addresses, a reply round-trip, and a real case reply that
    still bound to its case.


### Deploy 15 Sep 2026 — September fix cycle

- **Landed: `12646e7`** (merge of `feature/fix-cycle-sep-2026`, tag
  `post-fix-cycle-sep-2026`). Confirmed off the Plesk Git panel.
- **Route:** Plesk Git pull, then `composer install --no-dev
  --optimize-autoloader`, `config:cache`, `route:clear`, `view:clear`.
  All clean.
  - Worth recording WHY the composer step is not optional on this
    release even though it installed nothing: it adds new classes
    (`PhotoLimits`, `PostcodeLookup`, `PostcodeIsReal`) and the optimised
    autoloader keeps a prebuilt map. Skipping it risks a 500 on the
    create-case form rather than anything that announces itself.
- **MIGRATIONS: NONE in this release.** Nothing on the branch creates or
  alters a table, so no `migrate --force` was run and the CLAUDE.md
  MariaDB check is not triggered.
- **✅ RECONCILED AGAINST `migrate:status`, 15 Sep 2026 — and this
  clears the standing item open since 27 Jun.** Prod reports **43
  migrations, all Ran, none pending**, against **43 migration files in
  the repo**. Exact match, no drift, nothing orphaned.
  - Batches read as the deployment history they are: **[1]** the
    original build through D16; **[2]** the attachments setting seed
    (9 Aug); **[3]** the five property-landlord-contacts migrations
    (27 Aug, shipped 4 Sep); **[4]** the two delivery-event migrations
    (4–5 Sep).
  - **gafol has NOT been reconciled** in this round. Its last figure
    (41 Ran, 4 Sep) predates nothing — no migration has shipped since —
    but the rule asks for the check itself, so it stays outstanding
    there.
- **Verified on prod by Charlie:** the reply preview (#69), the password
  reveal (#64), and the settings form saving with `attachments.reply_max`
  having had no stored row.
- **Attachment ceilings now set on prod: letter 1 = `0`, replies = `3`.**
  Gafol is set to the same, so the two boxes DO still mirror each other.
  - This is a deliberate reduction: prod ran at **1** for letter 1 from
    23 Aug. Photos are now refused on the first letter entirely and
    allowed, up to three, on a reply.
  - The reasoning is #73's and the attachment policy's: a ceiling of 0
    exists on deliverability grounds, and the risk is a COLD letter to a
    stranger carrying an attachment. Once the landlord has written back,
    that risk has largely gone.
  - **The consequence worth knowing before anyone reads this as odd:** a
    tenant whose landlord never replies never gets to attach a photograph
    at all. The case escalates through the full ladder carrying the
    description alone. That is the accepted cost of the setting, not an
    oversight — but it is the thing to revisit first if evidence quality
    is ever the complaint.
  - The create-case form tells the tenant so, and only in this
    configuration: "You'll be able to attach photos once your landlord
    replies." The sentence is conditional on the reply ceiling being
    above 0, so it cannot become a lie by a later settings change.
- **`BBY6GV` ABANDONED**, 15 Sep. It was the #25 control-send test case
  and would have escalated to letter 2 on **26 Sep 2026**, sending real
  mail to a real address. The standing warning about it is discharged.
- **Retaliation sentence (#61):** removed from prod's templates earlier
  on 15 Sep through the admin template editor, which writes
  `letter_text_change_history`.
- Box: renters.rent, a NEW site on the LX (`ukrenters.rent`) Linux
  subscription — its own folder alongside `dotrent.net` and `gafol.rent`.
  Built FRESH from the rental-platform repo (Git deploy, `main`) rather
  than by flipping DNS onto the dotrent install. `dotrent.net` to be
  retired once renters.rent is proven. (This supersedes the earlier
  "flip renters.rent → dotrent" plan in `dotrent-deploy-plan.md`.)
- DB: **`ukrenter_renters_db`** (created this session) — **CLEAN:** 35
  migrations all batch 1, `cases=0`, `users=1` (admin), reference tables
  seeded (`RepairCategorySeeder` / `LetterTemplateSeeder` /
  `SettingSeeder`, by class). No test data, no old `rentals` schema. NOT
  to be confused with the dead `ukrenters_rent` (see below).
- Admin: created via recipe **Step 10b** (production tinker path, since
  `dev:reset` refuses on `APP_ENV=production`): `is_admin=1` +
  `email_verified_at` set via `forceFill` + `markEmailAsVerified`.
- **DNS — CUT OVER (4 Jul 2026):** renters.rent A records (apex + www)
  pointed at the Linux Plesk server **`217.194.210.16`** via the HUK
  customer-portal DNS (ns1/2/3 — NOT Plesk DNS). renters.rent now
  resolves to the new sibling site; the old Windows box is superseded
  (see the prod retirement trigger).
- **SSL — DONE (11 Jul 2026):** cert installed; `https://renters.rent/`
  serves live over HTTPS (confirmed by external fetch of `/about`). TLS
  1.0/1.1 disable + HSTS not separately confirmed here.
- **Now at: `7507a72`** (2 Aug 2026) — see the 2 Aug deploy entry below.
  Previously `133a103` (13 Jul), which carried the PWA merge (`cd29c0d`)
  and the 11 Jul content rework. **PWA live and tested on prod.**
- **HARDENING TAIL — CLOSED (13 Jul 2026).** All four items proven live:
  - **Scheduler heartbeat — CONFIRMED RUNNING.** Evidence: `silence_shadow_log`
    rows stamped `2026-07-13 06:15:02`, one per non-terminal case. The Plesk
    cron fires `schedule:run`, `silence:sweep` evaluates. This was the last
    untested link — without it no sweep runs and escalations never fire.
  - **Outbound mail — PROVEN.** Landlord letter 1 dispatched from prod
    (Sun 12 Jul, evening) and delivered. Sent inline by the web request
    (`SendCaseNotice`), so this proves the mail chain but NOT the cron.
  - **Mailgun inbound route — LIVE and PROVEN** with real landlord replies
    landing back on cases. Round-trip closed.
  - **Registration gate — LOCKED and VERIFIED (13 Jul).** `config:show app`
    on the prod box: `registration_open_to_all` = **false**,
    `registration_allowlist` populated with **5 family addresses** (not
    recorded here — PII, same policy as the dotrent entry). Front door is
    shut to the public; only allowlisted addresses can register.
    The earlier allowlist failure was root-caused to **duplicate `.env`
    keys** (within one file Laravel takes the LAST `KEY=`, silently
    ignoring earlier ones) — same trap now written into the install
    recipe, Step 8. This also retires the 4 Jul "verification email sends
    nothing, logs nothing" LIVE ISSUE.
- **Escalation ladder — UNDER TEST (in flight, 13 Jul).** Case 3 on prod,
  Surface B set to `escalation.interval_days=1` / `escalation.max_notices=2`
  and snapshotted onto the case (shadow log confirms `0/1 days`, not the
  14-day default — the settings change landed BEFORE clock start, which is
  what B2-off requires). Letter 1 out Sun evening; first escalation due at
  the **06:15 sweep on Tue 14 Jul**. Note the sweep is a daily batch and
  silence is floored to whole days, so a 1-day interval fires ~34h after
  the letter, not 24h — and because each sent letter restarts the clock a
  beat AFTER the sweep timestamp, later rungs drift one sweep. Expected as
  designed; not a defect.
- ~~**Still open: UNCONFIRMED Mailgun credential rotation**~~ — **DONE
  1 Aug 2026.** `MAILGUN_SECRET` + `MAILGUN_WEBHOOK_SIGNING_KEY` rotated
  after 28 days exposed (snag #23, closed). **Proven working 2 Aug** by a
  live landlord reply arriving on a case — inbound signature verification
  passes against the new key, which is the check that actually matters.

- **Usability + mail-identity deploy (2 Aug 2026):** pulled `main` →
  `7507a72`. Plesk Git pull + `config:cache` + `view:clear`. **Code-only,
  NO migrations** (`133a103..7507a72` touches no `database/migrations`).
  Suite green 550/2279. Prod jumped three weeks in one hop: it had never
  carried the 24 Jul onboarding merge (`b92b907`), so this deploy landed
  the onboarding hub + content refresh AND the 27 Jul usability pass AND
  the 1 Aug email normalisation together.
  **VERIFIED LIVE on prod (2 Aug):**
  - **Email case normalisation — PROVEN.** A mixed-case address was keyed
    in at registration, accepted, and stored fully lowercased. This is the
    release's only behavioural code change and gafol did not test it.
  - **Registration + verification complete** — created and verified
    timestamps both correct on the new account.
  - **Auth mail delivered** (exercises `MAIL_FROM_ADDRESS`).
  - **Contact Us reply delivered** — the ONLY code path that sends from
    the apex, so the only live test of the 1 Aug apex SPF record.
  - **Landlord letter outbound delivered** (`cases@mg.renters.rent`).
  - **Landlord reply inbound bound onto the case** — proves the rotated
    signing key end to end.
  **DEFECTS FOUND during the same run** (both recorded, neither blocking):
  snag #27 gained a worse failure mode — opening the verify link in a
  browser signed in as a DIFFERENT user gives a hard 403, not the /login
  redirect previously recorded; and new snag #37 — the post-verification
  welcome banner never fires, because `redirect()->intended()` discards
  the `?verified=1` fallback whenever a `url.intended` exists.
  **HEADER-LEVEL ALIGNMENT — CONFIRMED (2 Aug), two of four paths.**
  Read from received-message headers, not inferred from DNS. The 1 Aug DNS
  change is now proven ALIGNED, not merely not-broken.
  - **Landlord letter → Outlook** (`cases@mg.renters.rent`, tenant-reply
    letter through `CaseNotice`): `spf=pass` `smtp.mailfrom=mg.renters.rent`;
    `dkim=pass` `header.d=mg.renters.rent`; `dmarc=pass action=none`
    `header.from=mg.renters.rent`; `compauth=pass reason=100` (Microsoft
    passed it explicitly on DMARC, not on reputation); `SCL:1` `BCL:0` —
    classified not-spam, not-bulk. `Sender:` and `From:` MATCH, so no
    "on behalf of" on this path. `Reply-To` is the inbound token address
    and does not disturb alignment (DMARC ignores Reply-To).
    `X-Mailgun-Tag: production` — environment tagging confirmed live.
  - **Tenant notification → Gmail** (`noreply@mg.renters.rent`):
    `dkim=pass` on BOTH `d=mg.renters.rent` (selector `s1`) and
    `d=eu.mailgun.org`; `spf=pass`; `dmarc=pass`
    `header.from=mg.renters.rent`. SPF and DKIM each pass independently,
    so a landlord who auto-forwards still receives an authenticated letter
    (DKIM survives forwarding; SPF does not).
  - **DKIM selector is `s1`** on `mg.renters.rent`. Recorded because it is
    not one of Mailgun's guessable defaults and DNS alone will not reveal it.
  - Sending is **Mailgun EU** (`euw1.send.eu.mailgun.net`) — a distinct
    config axis from the US region if this is ever rebuilt from the recipe.
  **STILL NOT HEADER-CONFIRMED:** (a) the stage-1 opening notice — same
  mailable, same envelope, differs only in subject/body, so authentication
  cannot differ; not a real gap. (b) The Contact Us reply, the ONLY apex
  sender (#32). By relaxed DMARC alignment it SHOULD pass — `mg.renters.rent`
  and `renters.rent` share an organizational domain — but this is reasoning,
  not a reading. Confirm from headers before relying on it.
  **UNMEASURED:** every message header-checked so far carried NO
  attachments. Attachment-bearing letters (first send only, up to 6 files
  / 2MB each) have never been spam-scored. Relevant to any decision about
  stripping attachments from the first letter for deliverability — that
  premise is currently untested in either direction.
- Status: **LIVE. Build clean, hardening green, escalation ladder under
  test.** Cron + outbound + inbound all proven on the real box.
- **Content deploy (11 Jul 2026):** pulled `main` → `0e0a4e0`;
  `route:clear` + `view:clear`. **Content-only, NO migrations.** Verified:
  `/about` new repair-notice copy; `/members/how-it-works` single
  four-section page; old `/members/repair-notices` +
  `/members/know-your-landlord` → 404; `/content-archive` → 404
  (local-only gate holds on production). Prod confirmed serving the new
  content live over HTTPS (external `/about` fetch, 11 Jul 2026).
  (The hardening tail referenced here was subsequently CLOSED — see the
  13 Jul entries above.)
- **Attachment policy + landlords page deploy (23 Aug 2026):** pulled
  `main` → **`65540e1`**. Plesk Git pull, `migrate --force`,
  `config:cache`, `view:clear`.
  **ONE MIGRATION RAN, clean:**
  `2026_08_09_120000_seed_attachments_first_notice_max_setting` (2.29ms).
  It INSERTS a settings row only — no table created or altered — so the
  CLAUDE.md MariaDB `SHOW CREATE TABLE` rule does not bite here.
  `SettingSeeder` deliberately NOT run: it is `updateOrCreate` and would
  have reset every other tuned setting to its shipped default. The
  migration exists precisely to avoid that.
  Carries FOUR things, wider than the release title suggests:
  - **Attachment policy** — letter 1 may carry tenant photos under a new
    admin ceiling (0-3). **SHIPPED AT 1 BY DECISION**, not merely by
    default: ceiling 1 is the tested capability (snag #54), and #53
    (removing one of several staged photos removes them all) is
    unreachable at 1 and armed above it. **Do not raise the ceiling on
    prod until #53 is fixed.**
  - **New public page `/landlords`** + nav entry. Publishes ICO
    registration reference **Z229825X**, corrected this release (#55 —
    the previous value was the payment/account number, not the register
    reference, and had never been checked).
  - **Nav change** — Landlords moved to the end, "For" dropped.
  - **Cases content** — the create form now states what a blank landlord
    name does to the letter.
  Suite green pre-deploy: **570 passed, 2330 assertions** (22 Aug, at
  `ded69f2`; the only code change after that is the one-line ICO
  reference, which no test asserts).
  **KNOWN DEFECTS SHIPPED, accepted not overlooked:** #49 (the preview
  shows one landlord name and the letter sends another — needs a REPEAT
  landlord email to trigger, and affects all four letters, not just the
  first), #53, #54, #56. #49(b) was ruled fix-before-deploy on 22 Aug
  and that ruling was REVERSED 23 Aug to prioritise the delivery-failure
  work.
  **NOT YET VERIFIED ON THE BOX** — deploy recorded, verification
  outstanding: `/landlords` renders and shows Z229825X; nav order; admin
  photo ceiling reads 1; an attachment-bearing letter sends, arrives and
  opens; the 4-8MB band produces OUR file-named error rather than PHP's
  generic one; spam-scoring of an attachment-bearing letter (never done
  on any path).
  **PHP LIMITS (23 Aug):** `upload_max_filesize` 8M, `post_max_size` 16M
  — set in CloudLinux PHP Selector -> Options, which is
  **SUBSCRIPTION-WIDE** across all domains. There is no per-domain lever
  (Isolates does not work under LiteSpeed), and no `.user.ini` or
  `php.ini` override exists anywhere (filesystem search across the whole
  home directory, 23 Aug). So gafol and prod necessarily read the same.
  See install recipe STEP 1b.
  **RECONCILE STILL OUTSTANDING:** `php artisan migrate:status` was NOT
  run at this deploy. The ledger has not been reconciled against it
  since 27 Jun, contrary to the CLAUDE.md Deployment-ledger rule. Carry
  to the next deploy.
- **Delivery-event CAPTURE RUN (23 Aug 2026) — deployed, run, and TORN
  DOWN the same evening.** Temporary by design; prod is back on `main`.
  - **On:** Plesk repo pointed at `feature/delivery-capture` (main plus
    a write-only capture endpoint), `MAILGUN_CAPTURE_TOKEN` set in prod
    `.env`, `config:cache`. Domain-level Mailgun webhook on
    `mg.renters.rent` subscribed to Delivered / Permanent Fail /
    Temporary Fail / Complained. No migrations.
  - **Three real sends** from production cases **9RKDKC**, **3YHRKZ**,
    **CZPUAD** — a non-existent domain, a genuinely suppressed address,
    and a real Outlook inbox. All three events captured.
  - **Off:** webhook deleted FIRST, then token removed, `config:cache`,
    capture log deleted from the box, Plesk repo returned to `main` and
    redeployed. **VERIFIED:** GET on the capture path now returns 404
    where it returned 405 while deployed — the route is gone, not
    merely inert. Token burnt (it travelled in the URL and is in the
    access logs).
  - **The redeploy landed on `02f1505`** — established 24 Aug by reading
    the Plesk Git panel, NOT recorded at the time. "Returned to `main`
    and redeployed" did not say which commit that was, so the header
    carried release 1's `65540e1` for a day afterwards. That was
    demonstrably wrong before anyone looked: `65540e1` predates
    `a70065b`, yet the sends captured that evening carried
    `case_message_id`. Prod also gained **#47** (`7bcab73`) at this
    redeploy — confirmed, `7bcab73` is an ancestor of `02f1505` — `CaseStatus.php`,
    `CaseNotice.php`, `SilenceSweep.php`, `RepairCase.php` and
    `SilenceClock.php` all changed after `65540e1`. That is behavioural
    code, not documentation, and it went live unrecorded.
    **Consequence for planning:** #47 is ALREADY ON PROD. Anything that
    treats it as a pending prerequisite for #25 is reading a stale
    baseline.
  - **Findings are in `docs/mailgun-delivery-event-payloads.md`.**
    Headline: the event signature IS nested (so the existing middleware
    would 406 every event and Mailgun would never retry), payloads are
    JSON not form-encoded, there is no `permanent_fail` event —
    `failed` + `severity` — and our `case_message_id` custom variable
    survives the round trip, which is what makes the receiver possible.
  - **A config trap cost an hour and is worth remembering:** the
    endpoint 404'd repeatedly after the token was set, because the
    compiled `bootstrap/cache/config.php` was stale. `config:show` runs
    under the CLI and reported the new value happily while the web
    request used the cached one. `config:clear` fixed it; `config:cache`
    afterwards was then fine. Same CLI-versus-web split as the PHP
    limits (recipe STEP 1b).
  - **Still outstanding from this run:** abandon the three test cases,
    and run the suppression SQL in the release checklist against
    `charles.watts1308-t1@gmail.com` — a real July hard bounce, proven
    this evening to be still silently swallowing letters.
- **Property-owned landlord contacts (4 Sep 2026).** Deployed `main` at
  **`fb03bc9`** (merge `--no-ff` of `feature/property-landlord-contacts`,
  tag `post-property-landlord-contacts`, suite 703 on the merged main).
  Closes **#24**, **#49(a)**, **#49(b)**, **#59**; **#7** dies with
  #49(a). Gated on gafol first — see the gafol entry above.
  - **DATA WIPED FIRST, by decision.** No live customer data existed, so
    cases and properties were cleared in phpMyAdmin before the deploy
    rather than migrated. Removed: 9 cases, 4 properties, 5
    landlord_contacts, 23 case_messages, 194 silence_shadow_log, 18
    magic_login_tokens (message_attachments, case_events and reply_tokens
    were already emptied). **KEPT:** 8 users incl. the admin, and 11
    repair_categories. This also disposed of the three capture-run test
    cases (`9RKDKC`, `3YHRKZ`, `CZPUAD`) — that open action is closed.
    NOTE: `TRUNCATE` was refused (#1701) on tables carrying FK children
    even with `FOREIGN_KEY_CHECKS = 0`, which phpMyAdmin did not honour
    across the batch. `DELETE` in child-first order worked; it does not
    reseed AUTO_INCREMENT, so ids were reset with `ALTER TABLE`.
  - **Consequence: the riskiest migration became a no-op.** The backfill
    ran against empty tables and the `DROP TABLE` discarded nothing. The
    orphan-loss risk that made this deploy delicate did not exist here.
  - **Step 0 reconciliation:** `migrate:status` showed **35 Ran at batch
    1** (the fresh build the ledger records) **plus batch 2**
    (`2026_08_09_120000_seed_attachments_first_notice_max_setting`, which
    rode in with release 1 on 23 Aug), and the **5 new ones Pending**.
    **No drift.** Run after the pull rather than before — the pull moves
    code only, so the reading is identical, and it names the pending set.
  - **Deploy route:** Plesk Git pull `main`, then `composer install
    --no-dev --optimize-autoloader`, `config:cache`, `route:clear`,
    `view:clear`. Then `php artisan migrate --force`.
  - **Migrations: 5, all DONE.** Both printing migrations were SILENT and
    that is correct — the backfill returns early when there are no cases
    and no orphans, and the drop only echoes when it discards rows.
    Silence here is success, not a skipped step.
  - **Schema verified (Migrations rule, #18).** `SHOW CREATE TABLE` on
    both tables, byte-identical to gafol's: `effective_from` and
    `superseded_at` plain `datetime` with **no `ON UPDATE
    CURRENT_TIMESTAMP`**; `created_at`/`updated_at` `timestamp NULL
    DEFAULT NULL` → **#18-clear**. `UNIQUE KEY (property_id,
    is_current)` present with `is_current` nullable. All three FKs, with
    `superseded_by_user_id` `ON DELETE SET NULL`. On `cases`:
    `landlord_contact_id` and its FK **gone**;
    `property_landlord_contact_id` present, nullable, FK in place.
    `SHOW TABLES LIKE 'landlord_contacts'` returns nothing — the table is
    gone. Checked on prod's own server, not inferred from gafol.
  - **Walked on the real Mailgun production path (the thing gafol can
    never show).** New property → landlord contact → case → letter 1
    sent. **The landlord received the email, WITH an attachment, and the
    attachment arrived intact.** Everything else in the walk good.
  - **Found while walking: #60** — the tenant receives no email at all
    when their case is raised. Not a defect (no such mailable exists) but
    a design gap, raised by fresh eyes after a week away. Needs a ruling;
    the design doc is silent.
  - **Suppression assessment, run before the wipe.** Prod's Mailgun bounce
    list holds two addresses: `admin@renters.rent` (unrouteable, 4 Jul —
    that is **#48**) and `charles.watts1308-t1@gmail.com` (5.1.1, 12
    Jul). Against all 9 cases then on prod, **only `3YHRKZ` ever used a
    suppressed address**, and that was the capture-run case raised
    deliberately on 23 Aug *because* it was suppressed. **No genuine case
    ratcheted against never-transmitted letters.** The mechanism is real
    and proven; on prod it cost nothing. That open action is closed.
    **The suppression list lives in MAILGUN and survived the wipe** —
    both entries are still there. Sends to either are still dropped.
  - **Pacing CONFIRMED:** `interval_days` **14** / `max_notices` **4**,
    already correct — the July 1/2 test values had been restored. The
    case raised in the walk snapshotted 14/4 at clock start, so it does
    not escalate for a fortnight.
  - **NOT confirmed this session:** whether `TRACK_PAGE_VIEWS` is set in prod's `.env` (the flag has
    defaulted to OFF since the feature was built, 28 Nov 2025); and
    prod's `QUEUE_CONNECTION` (gafol behaves as `sync` — a rejected send
    rolls the whole case creation back; if prod is `database` the case
    would commit and only the worker would see the failure, which matters
    evidentially and touches #25).
  - Orphaned attachment files from the wiped `message_attachments` rows
    remain under `storage/` — untidy, harmless, worth sweeping.
- **5 Sep 2026 — #25 delivery-event receiver, release 1.** Plesk Git pull
  of `main` at `4eed6a8`, then `config:cache`, `route:clear`,
  `view:clear`, then `migrate --force`. **TWO migrations:**
  `2026_09_04_120000_add_contact_failed_to_cases_status_enum` and
  `2026_09_05_120000_seed_contact_failed_tenant_notices`. On prod these
  are **batch 4**. (An earlier draft of this entry wrongly said the
  release carried no migrations. It does. Corrected 12 Sep from
  `migrate:status` on prod.)
  - **Webhook SUBSCRIBED on prod, 5 Sep 2026.** Name
    `renters-prod-delivery-events`, **domain-level** on
    `mg.renters.rent`, four event types. Mailgun's own test webhook
    returned success, which proves signature verification against a real
    Mailgun signature rather than a synthetic one.
  - Verified on deploy: the receiver route answers **406** to an unsigned
    POST.
  - **Live fire PASSED (5 Sep).** A case raised to
    `landlord@this-domain-does-not-exist-9f3k2.com` bounced, the case
    stopped at `contact_failed`, and the case page showed the explanation
    panel.
  - **DEFECT FOUND BY THE LIVE FIRE.** The tenant notice rendered
    `{{failed_address}}` literally — the field was missing from
    `LetterTemplateRenderer::WHITELIST`. Prod sent that wording from 5 to
    12 Sep. Fixed in `9645179`; deployed 12 Sep, below.
- **12 Sep 2026 — the `failed_address` whitelist fix, and #25 release 1
  fully proven.** Plesk Git pull of `main` at `01451b0`, then
  `config:cache`, `route:clear`, `view:clear`. **No migration.**
  - **Re-ran the live fire.** The tenant notice now names the real
    address: "We were not able to deliver your repair notice to
    landlord@this-domain-does-not-exist-9f3k2.com." Case stopped, panel
    correct.
  - **THE CONTROL SEND — done at last, and it PASSED.** Case `BBY6GV`,
    letter 1 to a real Outlook address. The case stayed at `awaiting
    landlord`, stage 1 of 4, next escalation 26 Sep, **no bounce panel**.
    `case_events` for that case reads `case_opened`, `token_issued`,
    `notice_sent` (`message_id` 7), then **`delivery_confirmed` three
    seconds later** carrying `case_message_id` 7, the Mailgun event id,
    and the recipient. **The correlation key works on the good path, not
    only on failure**, and a delivered letter is NOT caught by the net
    that stops a bounced one. This is the half that had never been run.
  - Read from the live DB `ukrenter_renters_db` via phpMyAdmin. A
    delivery event could only exist on prod — it is the only box with the
    webhook.
  - **Release 1 is therefore proven in BOTH directions on production.**
  - **Still to do from this deploy:** abandon the test cases (the
    `contact_failed` one from the live fire, and `BBY6GV`, which will
    otherwise escalate to letter 2 on **26 Sep 2026** and send real mail).
  - **Surfaced, not fixed:** nothing on the case page shows a successful
    delivery. The bounce gets a panel; the good path shows nothing. Not a
    defect in this release, but an inherited silence worth deciding on.
- **`migrate:status` RECONCILED on prod, 12 Sep 2026.** **43 Ran, none
  Pending**, against **43** migration files in the repo. **No drift.**
  Batches: 1 for the original 35, 2 for the attachments seed, 3 for the
  five property-landlord-contact migrations, 4 for the two #25 ones.
  (Repo note: `ls database/migrations` shows 44 entries because of a
  stray nested `database/migrations/database/migrations/` holding one
  old-style file, `2025_Nov_24_create_uploaded_files_table.php`. Laravel
  does not recurse, so it has never run anywhere. Junk, worth deleting.)
- Last verified: **12 Sep 2026** — #25 release 1 proven both ways on the
  real Mailgun production path: a dead address stops the case with a
  correct notice, a live address delivers and the case runs on. Code at
  `01451b0` (`main`). **Prod and gafol are on the same commit.**

## Dead database — ukrenters_rent (DELETE AFTER go-live)
**✅ DELETED 30 Oct 2026** by Charlie in Plesk. Before deletion: 23
tables, 18 user accounts (early test sign-ups; personal data with no
reason to keep). Verified gone (its login gets access denied); prod and
gafol unaffected (29 tables each, both sites 200). The old app at
ukrenters.rent (`~/httpdocs`) still exists and will now error. See
snag #90.

- `ukrenters_rent` is an OLD leftover database, NOT used by any live
  site. Holds stale May test data (a manual test case to a personal
  Outlook address, `user_id=1`) + the old `rentals` schema.
- **Naming trap:** one/two characters from the LIVE renters DB
  `ukrenter_renters_db`. Do NOT confuse them. `ukrenters_rent` = dead;
  `ukrenter_renters_db` = live renters.rent (35 migrations, clean).
- On 2026-07-04 a phpMyAdmin session was left pointed at this dead DB
  during `SHOW CREATE` / cleanup / migration-count checks — the cause of
  a false "test data arrived in the build" scare. The live DB was clean
  throughout; the repo is clean (no seeder/migration/fixture creates that
  data). Nothing real was touched.
- **Action:** delete AFTER go-live. No destructive DB ops during cutover.
