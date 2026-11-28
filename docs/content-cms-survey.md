# Content CMS — survey (28 Nov 2026)

Charlie wants the pure-content pages as text files he edits in VS Code;
save + refresh shows the change in the dev app. Route chosen: Markdown
files in `content/`, in git, deployed like code (NOT a browser editor /
DB — dev and prod would drift). Survey only; no code written.

## Pages surveyed (9)

| Page | View today | Dynamic bits | Verdict |
|---|---|---|---|
| Homepage | `welcome-4` | guest/member button block at end | Text → file; button = placeholder |
| How it works | `members/how-it-works` | same button block TWICE, mid-page | Text → file; 2 placeholders |
| About Us | `about` | link to How it works; button block | Text → file; button = placeholder |
| Contact Us | `contact` | the form; success flash | NO words on the page today (h1 + form). Nothing to move; optional intro file |
| Privacy | `privacy` | none (lists, mailto) | Whole page → file |
| Cookies | `cookies` | none (link to /privacy, mailto) | Whole page → file |
| Landlords | `landlords` | two links to Contact Us | Whole page → file (links as plain /contact) |
| The Long Game | `members/the-long-game` | none (one list); route is members-only, stays so | Whole page → file |
| Background | `prs-scale` | 5 tables, two with hand-shaded % bars; green dividers; source lines | Data-heavy. Recommend tables stay code, prose in file with table placeholders — or leave page as code |

## Design points to settle with Charlie

- **Button placeholder.** One line, e.g. `[[signup-button]]`, renders Sign
  Up (visitor) or the member button. Wording differs today: "Raise a
  repair case" (Home, About) vs "Start a Repair Case" (How it works);
  "Sign Up" vs "Sign up". Unify or keep per page?
- **Page title** (browser tab) differs from the heading on some pages
  (Home vs "Welcome to Renters…"): first line of each file `title: …`.
- **Styling parity.** Existing pages use Bootstrap spacing (mb-3/mb-4),
  small h2 (h5/h4) headings, green `<hr>` on Background. Content wrapper
  CSS must reproduce these so pages look unchanged; check side by side.
- **Blade comments** holding page history (e.g. "26 Nov Charlie's
  rewrite") would become visible in page source if moved into Markdown
  as HTML comments. Leave history to git / this doc; files hold only
  what readers see.
- **Safety.** Markdown rendered with raw HTML allowed (Charlie is sole
  author, files are in git), so a table or `<small>` can still be typed
  in where needed.
