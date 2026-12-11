# Typespace Studios Portfolio — WordPress theme

A custom WordPress theme for Typespace Studios, built to match the **TS Portfolio** Figma file. The Figma pages it replicates are "TS — Homepage", "TS — Brand" and "TS — Campaigns / Digital / Social Media / Film & Motion / Spaces / Performances".

It works on a plain WordPress install. Elementor Free is optional, and no paid plugins are needed (no Elementor Pro, ACF Pro, Crocoblock or JetEngine).

---

## 1. Requirements

- WordPress 6.3 or newer (tested on 6.5.5), PHP 7.4 or newer (tested on 8.3).
- Optional: Elementor (free) 3.x, for editing the homepage visually.
- Optional: an SMTP plugin such as WP Mail SMTP. Your host may not deliver `wp_mail()` email without one. Contact messages are also stored in the dashboard, so none are lost.

## 2. Installation

1. Go to **Appearance › Themes › Add New › Upload Theme**, choose `typespace-studios-portfolio.zip`, then **Install** and **Activate**.
2. Go to **Settings › Permalinks** and click **Save** once, so the `/work/` URLs work.
3. Open **Appearance › Typespace Setup**. Its checklist shows what is left to do.

On activation the theme creates the project categories from the Figma file:

- Brand, Campaigns, Digital, Social, Film & Motion, Spaces and Performance;
- Web Design, Product Design and Other.

The first seven appear in the homepage Services accordion. Each comes with its tags and sub-services.

## 3. Setup page (Appearance › Typespace Setup)

| Card | What it does |
|---|---|
| Checklist | Shows whether permalinks, the rail menu, a published project, category accordion images, the homepage choice and (optionally) a logo are set. |
| Sample content | Imports or removes three sample projects with images: Omar Hospital and Awareness Months (Campaigns), and DRL (Brand). It also sets the accordion images for Brand and Campaigns. Only items it created are removed. |
| Menu | Creates the nine-item **Primary** menu that feeds the right-hand icon rail: Home, Services, Work, five categories and Contact. |
| Client logos | Choose logos for "Our Clients". The section is hidden while no logos are chosen. |
| Elementor | "Sync design tokens to Elementor" copies the brand colours, fonts and the 708px content width into Elementor Site Settings. It also links the JSON templates for download. |
| Shortcodes | Lists every shortcode. |

## 4. Projects (Projects › Add New)

**Project details** box:

- **Short description** is the grey text under the title.
- **Client**, **Year** and **Author** fill the meta rows.
- **Story heading** and **Story text** appear between the first and second image groups.
- **Gallery images** are shown in groups of three: two squares, then one wide image. The order you set is kept.
- **External link** and its label are optional.
- **Featured** is optional.
- **Services** is optional.

Category pages also use the featured image as a fallback.

**Case-study sections** box: below the project block you can add, reorder, show/hide or remove these sections:

- Text
- Content (the block editor content)
- Media
- Video
- Stats
- Testimonial
- Extra images
- Related projects
- Previous / next
- Contact form

Reorder with the arrows or by dragging the handle. Untick **Show** to hide a section without deleting it.

## 5. Categories (Projects › Categories)

Each category has these fields, all edited on the category's edit screen:

- **Page title**: for example "Performances" for the Performance category.
- **Accordion images**: two images, shown overlapping with a pink border.
- **Tags**: one per line, shown as pills.
- **Sub-services**: one per line, shown with pink dots.
- **Show in the homepage Services accordion**: a checkbox.
- **Icon**.
- **Order**.

The category page (`/work/category/<slug>/`) shows the title, the breadcrumb and then every project in that category as a project block.

## 6. Homepage

There are two ways to build the homepage. Choose either one.

**A. Theme homepage (no plugin).** Under **Settings › Reading**, set "Your homepage displays" to *Your latest posts*, or to a static page that is *not* built with Elementor. Then edit everything in **Appearance › Customize › Typespace Studios**:

- **Phone card**:
  - badge text ("Available For Work");
  - phone image;
  - the three floating labels;
  - the "Let's talk" button text and link;
  - the date/time display.
- **Intro**:
  - tagline ("Creative Agency");
  - the hero heading. Words in `{curly braces}` become the glass chips with the TS arrow, for example `We building {websites} & {brands} that people remember`.
- **Artwork**: the coin and ribbon images. The default coin spins and floats (see "Hero coin and ribbon" in section 10). Uploading your own coin replaces the animated one.
- **Stats**: one per line as `value | label`, for example `10+ | Year of Experience`. A trailing `+` or `x` is shown raised.
- **Services**: the pill label, and whether the first row starts open.
- **Contact**:
  - the heading, button text and email shown;
  - the success message;
  - the address that receives messages.
- **Footer**:
  - the three statement words ("design", "with a", "pulse");
  - the copyright line, where `{year}` is replaced with the current year.
- **Social links**.
- **Homepage layout**: the order of the sections, and which ones appear.

The logo circle uses **Site Identity › Logo**, or the site icon. Without either, it shows the TS arrow.

**B. Elementor homepage.** See section 8.

The phone card, icon rail, clock and footer statement are part of the theme layout. They appear on every page, as in the Figma file.

## 7. Contact form

The form works without a plugin. It posts to `admin-post.php` and protects against spam in four ways:

- a nonce;
- a hidden honeypot field;
- a minimum fill time of 3 seconds;
- a limit of 5 messages per hour per visitor.

Each message is:

- saved privately under **Projects › Messages**;
- emailed to the address set in Customizer › Contact, or to the site admin email if none is set, with Reply-To set to the sender.

Use `[ts_contact]` to place the form anywhere.

## 8. Elementor (free)

Elementor Free has **no Theme Builder**, so here is what is and isn't possible:

- **Can be built in Elementor:** the homepage content and any normal page. Elementor content sits in the 708px column next to the phone card, so the Figma layout is kept.
- **Always rendered by the theme:**
  - the phone card, rail, clock and footer;
  - category pages;
  - the work archive;
  - single project pages.

  Elementor Free cannot replace these. If Elementor Pro is installed, its header and footer locations are respected.

**Importing the templates**

1. Open **Templates › Saved Templates › Import Templates**.
2. Choose the files in the theme's `elementor/` folder. They can also be downloaded from the setup page:
   - `homepage.json`: the full homepage (logo and hero, artwork, stats, clients, services, contact).
   - `sections/intro.json`, `artwork.json`, `stats.json`, `services.json`, `contact.json` and `projects.json`: one section each.

**Making it the homepage**

1. Create a page and click **Edit with Elementor**.
2. Insert `homepage.json` from the folder icon.
3. Publish the page.
4. Set it as the static homepage under **Settings › Reading**.

The templates use Elementor's free **Shortcode** and **Heading** widgets. Text you want to change is in the shortcode attributes, for example `[ts_hero text="…"]`. Run **Sync design tokens to Elementor** on the setup page so Elementor's colour and font pickers show the Figma palette and fonts.

## 9. Shortcodes

| Shortcode | Output |
|---|---|
| `[ts_brand]` | Round logo, studio name and tagline |
| `[ts_hero text="We building {websites} & {brands} that people remember" tag="h1"]` | Hero heading with glass chips |
| `[ts_artwork]` | Sticker and 3D ribbon |
| `[ts_stats items="10+ \| Year of Experience; 6x \| Industry Award"]` | Stat boxes |
| `[ts_clients]` | "Our Clients" logos |
| `[ts_services open_first="yes" label="Services"]` | Services accordion |
| `[ts_contact heading="…"]` | Contact heading and form |
| `[ts_statement align="left\|center"]` | "design with a pulse" |
| `[ts_projects category="campaigns" limit="0" featured="no" layout="blocks\|cards"]` | Project blocks (category page layout) or cards |
| `[ts_home_section name="stats"]` | Any homepage section |

## 10. Design tokens and CSS

- `assets/css/tokens.css` holds the `--ts-*` design tokens. It is generated from `design-tokens/tokens.json` in the project files.
- `assets/css/main.css` holds the layout and components. The values below are taken from the 1920px Figma canvas:

  | Element | Values |
  |---|---|
  | Card | x32, 480×868 |
  | Content column | 708px at x786 |
  | Rail | 40px wide, 64px from the right edge |
  | Category container | 1290px |
  | Project block | 426px details, 51px gap, 813px images |
  | Image group | 402×391 pair with a 9px gap, then 813×415 |

  Extra colours from the file are `--ts-ink-raised` (#231f20), `--ts-pink-deep` (#ab066f), `--ts-pink-bright` (#e82aa1) and `--ts-text-meta` (#797c7f).

**Breakpoints**

| Width | Layout |
|---|---|
| 1439px and below | Narrower card |
| 1199px and below | Card 340px, the clock hides |
| 1023px and below | One column. The card moves to the top, project blocks stack, the rail becomes a bottom dock |
| 767px and below | Phone layout |
| 375px and below | Small phones |

**Fonts** are self-hosted, with no Google requests:

- Inter (UI);
- DM Sans (project text).

The rest follow the live site and use system fonts, so nothing extra downloads:

- hero lines: Arial (`--ts-font-hero`);
- "websites" / "brands" and other accents: Georgia italic (`--ts-font-display`);
- headings and stats: **Apfel Grotezk** (`--ts-font-heading`). It is a commercial font, so the theme falls back to Inter until you add its licensed `@font-face` in a child theme.

Figma can't use Arial, Georgia or Apfel Grotezk, so its text styles use Arimo, Gelasio and Familjen Grotesk, which have the same metrics or a close look. Ngetic Modern is not used: the live site doesn't load it.

**Matching the Figma frames (v1.2.0)**

The homepage follows the Figma page "New TS Portfolio": Homepage Desktop (3444:123), Homepage Tablet — 768 (3502:155) and Homepage Mobile — 390 (3502:301). The styles are in `assets/css/figma.css`.

- Desktop (1200px and wider) is set in rem. The root font size follows the viewport width, so the page is an exact scale of the Figma frame: 1:1 at a 1440px viewport, and the same as the 1920px canvas at 1920.
- Tablet (768–1199px) and phone (767px and narrower) use the pixel values from the tablet and mobile frames. On those sizes the studio name and a menu button replace the card and the rail.
- Bundled defaults from the design:
  - the card artwork, coin, ribbon and arrows;
  - the client logos, which you replace in Appearance › Typespace Setup;
  - the "design with a pulse" artwork, which you can replace in Customizer › Footer.
- Fonts: Familjen Grotesk (headings), Arimo (hero, the same widths as Arial) and Gelasio Italic (the same widths as Georgia) are self-hosted, so every device shows what Figma shows.

**Hero coin and ribbon**

- The coin is `assets/images/ts-coin.webp`, an animated WebP made from the live site's coin GIF (96 frames, a 3.84s spin on its vertical axis, about 0.8 MB against 4.6 MB for the GIF).
- CSS floats it 16px up and down, 1.6s each way (`ts-coin-float`). This matches the Figma "Hero Coin" component's Float=Up/Down loop.
- The ribbon wipes in from left to right over 2.4s (`ts-ribbon-reveal`, a `clip-path` animation), like the Figma "Hero Ribbon" Reveal variant.
- With **reduced motion** turned on, `<picture>` serves the still coin (`ts-coin-static.webp`), and neither the float nor the wipe runs.
- Timings are tokens: `--ts-duration-float`, `--ts-duration-coin-spin`, `--ts-duration-ribbon`, `--ts-distance-float` and `--ts-ease-reveal`.

**Accessibility and motion**

- skip link;
- visible focus ring;
- the accordion uses `aria-expanded` and `aria-controls`, and every panel is open without JavaScript;
- the lightbox is a native `<dialog>` with keyboard arrows;
- `prefers-reduced-motion` turns off the float and pulse animations.

## 11. SEO

The theme outputs:

- the meta description;
- Open Graph and Twitter tags;
- JSON-LD for the Organization, each project (CreativeWork) and the breadcrumb.

All of this is skipped automatically when Yoast, Rank Math, SEOPress, AIOSEO, The SEO Framework or Slim SEO is active.

## 12. Known limits

- **Elementor:** only page content is editable in Elementor Free (see section 8). The theme was **not tested with Elementor installed**, because Elementor could not be downloaded in the build environment. The JSON follows Elementor's standard template export format (version 0.4) and uses only free widgets.
- **Heading font:** Apfel Grotezk is commercial, so headings and stats use Inter until you add it (see section 10).
- **Figma assets:**
  - the phone mock-up is built in CSS;
  - the coin, ribbon, phone art and 3D footer objects are exported from the Figma file or the live site, and can be replaced in the Customizer;
  - the "Our Clients" logos are not in the Figma file, so add your own.
- **Email delivery** depends on your host (see section 1).

---

Files: `inc/` (PHP), `template-parts/`, `assets/` (CSS, JS, fonts, images), `elementor/` (JSON templates), `sample-content/`. See `docs/figma-wordpress-mapping.md` for how each Figma layer maps to a template, class and setting.
