EDITING THE SITE'S CONTENT PAGES
--------------------------------------------------------------------

Each file here is the words of one page. Edit, save, refresh the page
in the dev app (http://127.0.0.1:8000) - the change is there.
Live sites get it with the next deploy.

File                        Page
home.md                     Homepage  /
repair-service.md           /repair-service
about.md                    /about
privacy.md                  /privacy
cookies.md                  /cookies
landlords.md                /landlords
members/outcomes.md         /members/outcomes  (members only)

--------------------------------------------------------------------
FORMATTING

First line      title: Some Words      -> the browser tab name
# Heading       the big page heading (one per page)
## Heading      a section heading
### Heading     a section heading (used on Landlords, Repair Service)
blank line      starts a new paragraph
**words**       bold
[words](/privacy)                 link within the site
[words](https://www.gov.uk/)      outside link (opens in a new tab)
- item          a bullet point (one per line)
---             a dividing line - MUST have a blank line above it,
                otherwise the line above turns into a heading
{.lead}         on the line above a paragraph: makes it the larger
                intro style
<!-- note -->   a note to yourself - never shown on the page

--------------------------------------------------------------------
DON'T TOUCH

[[about-button]], [[home-buttons]], [[repair-service-button]]
These lines are where the Sign up / Raise a repair case buttons go.
[[repair-service-flow]] is the step-by-step diagram on Repair Service.
Move them if you like; don't change the spelling. A misspelt one stops
the page loading on dev, so you'll see it straight away.

--------------------------------------------------------------------
TIP

Ctrl+K then V opens a formatted preview beside the file (the preview
won't show the buttons or the site's styling - refresh the dev app
for the real thing).
