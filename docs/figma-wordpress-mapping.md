# Figma → WordPress mapping

Figma file: **TS Portfolio**. The source is the original page "New TS Portfolio"; exact copies are on the pages that start with "TS —". All measurements below are on the 1920px canvas.

## Homepage — "TS — Homepage" (original frame 2733:2)

| Figma layer | Position / spec | WordPress source | CSS class | Where to edit |
|---|---|---|---|---|
| Phone card group (2733:189) | x32 y163, 480×868, gradient border, inner #0F0F0F | `ts_side_card()` in `inc/template-tags.php`, from `header.php` | `.ts-card-panel` (sticky) | Customizer › Phone card |
| "Available For Work" tab | White tab with a pink dot | same | `.ts-card-panel__badge`, `.ts-dot` | Phone card › Badge |
| Glass phone (2733:230) | 319×339, 9:41 status bar | CSS | `.ts-phone__screen` | — |
| 3D stars art (2733:252) | 184×184 | `assets/images/phone-art.png` | `.ts-phone__art` | Phone card › Image |
| Floating labels (2733:261 / 272 / 283) | Ngetic on a pink→blue gradient | same | `.ts-float-label--1..3` | Phone card › Labels (one per line) |
| Arrow button + "Let's talk" | 40px #AB066F circle and pill | same | `.ts-card-panel__cta` | Phone card › Button text / link |
| Date / time (2733:6–7) | Top right, 56% white | `ts_clock()` + `main.js` | `.ts-clock` | Phone card › Show date and time |
| Icon rail (2733:137) | x1816 y436, 40px glass, first icon pink, back-to-top below | `ts_rail()` | `.ts-rail`, `.ts-rail__top` | Appearance › Menus › Primary. A CSS class `icon-<name>` on a menu item sets its icon |
| Logo circle + "Typespace Studios / Creative Agency" (2733:8–10) | 48px circle at x786 y95 | `ts_brand_block()` · `[ts_brand]` | `.ts-brand` | Site Identity (logo, title) · Intro › Tagline |
| Hero "We building {websites} & {brands} that people remember" (2733:172–183) | Arial 60/64 (Figma Arimo), chip words Georgia italic; glass chips with the TS arrow in #1B98D5 / #DF068A | `ts_hero_heading_html()` · `[ts_hero]` | `.ts-hero`, `.ts-chip-word--blue/--pink` | Intro › Hero heading (`{word}` = chip) |
| Hero Coin component (01 — Components Library; reference node 3444:172) | 240px, spins on Y (3.84s) and floats 16px (1.6s each way) | `template-parts/home/artwork.php` · `[ts_artwork]`; `assets/images/ts-coin.webp` + `ts-coin-static.webp` | `.ts-coin`, `@keyframes ts-coin-float` | Artwork › Coin |
| Hero Ribbon component (Reveal=Hidden → Visible) | 1440×483 from x480 y430, wipe-in 2.4s cubic-bezier(.65,0,.35,1) | same | `.ts-artwork__ribbon`, `@keyframes ts-ribbon-reveal` | Artwork › Ribbon |
| Stats group (2733:90) | 175×100 boxes, #231F20 fill, #848081 stroke, 4×64 bar in #E82AA1, Bai Jamjuree 50 / 16 | `ts_stats_html()` · `[ts_stats]` | `.ts-stat` | Stats (`value \| label` per line) |
| "Our Clients" (2733:80) | Inter Bold 21, eye icon | `ts_clients_html()` · `[ts_clients]` | `.ts-clients` | Typespace Setup › Client logos |
| "Services" pill (2733:101) | 122×32, #231F20 | `ts_services_accordion()` · `[ts_services]` | `.ts-pill-label` | Services › Label |
| Accordion rows BRAND … PERFORMANCE (2733:81–88) | Inter 37 uppercase, 20px arrow, 39px toggle with #AB066F stroke, rows about 109px apart | same; one row per **project category** | `.ts-acc__item`, `.ts-acc__toggle` | Projects › Categories (tick "Show in the homepage Services accordion"; order = Order field) |
| Open row images (2733:105 / 111) | Two 468×215 frames overlapping, #E82AA1 border, #DD3B95 18px glow | same | `.ts-acc__media--pair`, `.ts-acc__frame` | Category › Accordion images |
| Tags "Visual Design …" (2733:117 / 123 / 124) | 32px pills | same | `.ts-tag` | Category › Tags |
| Sub-services with dots (2733:118–129) | 9px #AB066F dots | same | `.ts-dots` | Category › Sub-services |
| Contact heading (2733:136) | 33px | `ts_contact_block()` · `[ts_contact]` | `.ts-contact__title` | Contact › Heading |
| Form lines (2733:67 / 72 / 77) | Labels at 56% white, underline inputs about 70px apart | same; posts to `admin-post.php` | `.ts-field` | — |
| "Send Message" + email (2733:130 / 78) | 210×40, Inter Bold 23 | same | `.ts-form__submit`, `.ts-form__email` | Contact › Button / Email |
| Divider y3100 + "design with a pulse" (2733:184, 286, 287) | Ngetic 153 / 102 / 153 italic; magnifier 123, cloud 174 | `ts_footer_statement()` in `footer.php` · `[ts_statement]` | `.ts-statement` | Footer › Words 1–3 |

## Category pages — "TS — Campaigns / Digital / Social Media / Film & Motion / Spaces / Performances"

| Figma layer | Spec | WordPress | Class |
|---|---|---|---|
| Centred title | Inter 57 | `taxonomy-project_category.php` → `ts_page_heading()` | `.ts-page-head__title` (text = category "Page title") |
| Breadcrumb "Home / All Portfolio items / …" | 13px #797C7F | same | `.ts-crumbs` |
| Project block | 1290 container: 426 details \| 51 gap \| 813 images | `ts_project_showcase()` | `.ts-showcase` |
| Uppercase project title | Inter 32 | post title | `.ts-showcase__title` |
| Description | DM Sans 17 #797C7F | Project details › Short description | `.ts-showcase__desc` |
| Client / Year / Author rows | 128px label column | Project details | `.ts-showcase__meta` |
| Four share icons | — | `ts_share_links()` (Facebook, X, LinkedIn, copy link) | `.ts-share` |
| 402×391 pair + 813×415 wide | 9px gap | Gallery images, in groups of three | `.ts-imgs`, `.ts-imgs__item--wide` |
| Story heading + paragraph | 35px #797C7F / DM Sans 17 | Story heading / Story text | `.ts-showcase__story` |
| About 80px between projects | — | — | `.ts-showcase + .ts-showcase` |
| Centred "design with a pulse" | — | `footer.php` (wide layout) | `.ts-statement--center` |

## Project page — "TS — Brand" (original Project Detail Page 2892:235)

`single-project.php` renders the same project block (title as `h1`) under the category title and breadcrumb. Below it come the sections from the **Case-study sections** builder (`template-parts/case-study/*.php`). By default these are Content, Related projects, Previous/next and Contact form.

## Not in Figma, added for a working site

- Work archive `/work/`, with category pills (`archive-project.php`).
- Pagination, 404 page, search, blog/page templates in the same visual language.
- Lightbox on every project image.
- Mobile layout (the Figma file has desktop frames only): below 1024px the card moves to the top and the rail becomes a bottom dock.

## Fonts

| Figma | Theme | Note |
|---|---|---|
| Inter | Inter (self-hosted variable) | — |
| Arimo (Display/Hero) | Arial | Live site's hero font; `--ts-font-hero` |
| Gelasio Italic (Display/Hero Italic) | Georgia italic | Live site's accent font; `--ts-font-display` |
| Familjen Grotesk (Headings, Stat, Button, Form) | Apfel Grotezk → Inter | Commercial; add it in a child theme; `--ts-font-heading` |
| Bai Jamjuree | Bai Jamjuree 400/600 | Kept as a fallback only |
| DM Sans | DM Sans (variable) | Project text |

## 2026-12-11 update — Figma pages 00–05 (auto layout rebuild)

The Figma pages 00 — Design System … 05 — Prototype were rebuilt from Naoman's "Homepage Desktop / Tablet / Mobile" frames (the live-site look). Every frame there uses auto layout. Token names match `design-tokens/tokens.json` and `assets/css/tokens.css`:

| Figma variable | CSS custom property | Value |
|---|---|---|
| Color/brand/primary | `--ts-color-brand-primary` | pink/600 #AB066F |
| Color/brand/accent | `--ts-color-brand-accent` | pink/450 #ED2495 |
| Color/text/secondary · muted | `--ts-color-text-secondary` · `-muted` | white 72% · 56% |
| Color/border/subtle · default · strong | `--ts-color-border-*` | white 6% · 8% · 32% |
| Layout/sidebar/width | `--ts-sidebar-width` | 480 / 400 / 0 |
| Layout/content/width | `--ts-content-width` | 688 / 640 / 720 / 358 / 328 |
| Motion/duration/float · coin-spin · ribbon | `--ts-duration-float` · `-coin-spin` · `-ribbon` | 1600 · 3840 · 2400 ms |
| Motion/distance/float | `--ts-distance-float` | 16px |
