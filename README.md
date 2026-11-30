# Falcon Trail Summit — WordPress Theme

A lightweight, Elementor-ready theme built from the provided static HTML.
WCAG 2.1 AA oriented (contrast-checked palette, visible focus, skip link,
ARIA menu states), mobile-first responsive with a hamburger menu, and
Customizer-driven header CTA.

## 1. File structure

```
falcon-trail-summit/
├── style.css                 Theme header only (visual CSS lives in assets/css)
├── functions.php             Bootstrap; requires the inc/ files below
├── header.php                Branding, Primary menu, hamburger toggle, CTA
├── footer.php                Footer content: text, legal links, disclaimer (see section 5)
├── front-page.php            Front page: hero + Elementor content canvas
├── page.php                  Default interior page (Elementor-aware)
├── index.php                 Fallback: blog index / archives / search
├── template-parts/
│   └── hero.php              Customizer-editable front-page hero
├── inc/
│   ├── setup.php             Theme supports, menus, Elementor support, content width
│   ├── enqueue.php           Stylesheet/script loading rules (section 2)
│   ├── customizer.php        Header CTA + hero + footer controls, inline CSS tokens
│   ├── widgets.php           (intentionally empty — no footer sidebars)
│   └── template-functions.php Elementor detection, body classes, hero image
└── assets/
    ├── css/
    │   ├── global.css        Every page: tokens, base elements, header/footer, components
    │   ├── frontpage.css      Front page only (is_front_page())
    │   └── page.css          Interior pages only (pages / single posts, not front page)
    └── js/
        ├── navigation.js         Hamburger menu (accessibility-aware)
        ├── customizer-preview.js Customizer preview (postMessage bindings)
        └── customizer-controls.js Customizer sidebar: hero control visibility
```

## 2. Stylesheet loading (enqueue rules)

| File              | Loaded when                                    | Contents                                             |
|-------------------|------------------------------------------------|------------------------------------------------------|
| `global.css`      | Every page                                     | Color tokens, typography, buttons, forms, header, footer, components, Elementor adaptation |
| `frontpage.css`   | `is_front_page()` only                         | Hero and front-page section layouts                  |
| `page.css`        | `is_page() && !is_front_page()`, or `is_single()` | Interior-page title/prose styling, loop styles      |

Scripts: `navigation.js` loads in the footer on every page (deferred);
`customizer-preview.js` loads only inside the Customizer preview iframe and
binds background/text changes via `postMessage`; `customizer-controls.js` loads
only in the Customizer sidebar and shows/hides the Front Page Hero controls
(background image, video file/YouTube, overlay) as the type dropdown changes.
All assets are cache-busted with `filemtime()`.

Elementor's default styling can be turned off in **Elementor → Settings →
Global Styles**: base elements (headings, paragraphs, links, buttons,
inputs) inherit `global.css`, and the reusable component classes below can
be pasted into a widget's **CSS Classes** field.

## 3. Header CTA (Appearance → Customize → Falcon Trail Theme → Header CTA Button)

- **Show header CTA button** — enable/disable toggle.
- **Button label** — text.
- **Link type** — *Select a page* (dropdown of published pages) or *Custom URL*.
- **Page to link to** / **Custom URL** — destination; external URLs open in a new tab with `rel="noopener"`.
- **Style controls** — background color, text color, font size, font weight,
  border color, border width, border radius.
- Visual changes apply live in the Customizer via `postMessage`; link/enable
  changes refresh the preview. The button markup renders only when enabled.

## 4. Front-page hero (Customize → Front Page Hero)

**Text** — eyebrow line, title, and an optional media-note badge (leave
empty to hide).

**Background type** (all settings preview live via `postMessage`):

- **Solid color** — color picker; defaults to the deep site green.
- **Image** — pick an image in the WordPress Media Library (attachment ID stored); rendered with `cover` cropping. Legacy saved image URLs are also resolved automatically.
- **Video** — two sources:
  - *Upload video file* — an MP4/WebM file from the media library; plays
    muted, looping, and automatically, with an optional poster image shown
    before playback.
  - *YouTube link* — paste a watch URL, `youtu.be` link, Shorts, `/live/`,
    `/embed/`, or bare 11-character ID; embeds muted, looping, cover-cropped to
    fill the hero. The video must allow embedding (YouTube → video Settings →
    "Allow embedding"); if the owner disabled embedding, the hero shows the
    dark fallback layer/poster instead — use the MP4/WebM upload option.
  - If the chosen source has no file, the hero falls back to image, then color.
  - Media settings accept either an attachment ID (Media control) or a direct
    URL; `falcon_trail_attachment_url()` in `inc/template-functions.php`
    resolves both.

**Readability overlay** — toggle plus overlay color and opacity (%). The scrim
paints between the media and the copy; a bottom gradient beneath the eyebrow
and title adds contrast, and the heading copy carries a subtle text shadow.

## 5. Footer (Customizer → Falcon Trail Theme → Footer Content)

- **Left line** — brokerage/address text (textarea, live preview).
- **Right links** — three legal links, each with label + URL: Information About
  Brokerage Services, Consumer Protection Notice, Privacy. Assigning a menu to
  the **Footer Menu** location overrides these defaults.
- **Disclaimer line** — full-width text below the links.
- No widget areas are rendered; all footer content is edited in the Customizer.

## 6. Private Showings Band (Customizer → Falcon Trail Theme → Private Showings Band)

Renders directly above the footer on every page (`template-parts/showing-band.php`).

- Show/hide toggle; eyebrow label, heading, intro paragraph.
- Agent name, role/company, phone label and `tel:` link URL.
- **Form content (WYSIWYG editor)** — paste a form shortcode
  (`[wpforms id="123"]`, `[gravityform id="1"]`, `[contact-form-7 id="1"]`, …)
  or any custom HTML; shortcodes render automatically. Leave empty to show
  the built-in request-a-showing form.
- Built-in form only: submit button label and footnote beside the button;
  field names are `sf_name`, `sf_phone`, `sf_email`, `sf_role`,
  `sf_timeframe`, `sf_preferred`, `sf_message` — connect to a plugin or
  backend handler when ready.

## 7. Menus

- **Primary Menu** — header navigation (desktop row; mobile hamburger panel).
- **Footer Menu** location, if assigned, replaces the three default legal links.

## 8. CSS classes reusable in Elementor widgets

Add these to a widget's **CSS Classes** box to match the original design:

- `.container` — 1120px centered container.
- `.eyebrow` — small uppercase green label.
- `.section-title`, `.section-head`, `.section-lede`.
- `.section`, `.section--tint`, `.section--dark`.
- `.btn`, `.btn--outline`.
- `.stats-grid` > `.stat` > `.stat__value` / `.stat__label`.
- `.card-grid` > `.figure-card` > `.figure-card__media` / `.figure-card__caption` / `.badge-note`.
- `.detail-list` > `.detail-list__item` > `.detail-list__term` / `.detail-list__desc`.
- `.fact-rows` > `.fact-row` > `.fact-row__value`.
- `.form-grid` > `.form-field` (`.form-field--wide`) / `.form-control`.
- Front-page-only layouts: `.hero`, `.overview__top`, `.overview__lead`,
  `.overview__price`, `.community-grid`, `.fact-list`, `.build-grid`,
  `.build-callout`, `.drive-grid`, `.drive-map`, `.press-strip`.
- Hero layers (rendered by `template-parts/hero.php`; background chosen in
  Customizer → Front Page Hero): `.hero__bg--color`, `.hero__bg--image`,
  `.hero__bg--video` (`.hero__video`, `.hero__youtube`), `.hero__scrim`,
  `.hero__overlay`, `.hero__inner`, `.hero__eyebrow`, `.hero__title`,
  `.hero__media-note`.
- Footer band: `.showing-band__copy`, `.showing-band__title`,
  `.showing-band__agent`, `.showing-band__form`
  (`.showing-band__form--editor` for WYSIWYG/shortcode content),
  `.showing-band__button`.

## 9. Accessibility notes (WCAG 2.1 AA)

- All text/background pairs from the design were checked at ≥ 4.5:1 contrast.
- Visible `:focus-visible` outline on links, buttons, inputs (cream outline
  on dark sections).
- "Skip to main content" link; hamburger button exposes `aria-expanded` /
  `aria-controls` / `aria-label` that update with state; `Escape` closes the menu.
- Touch targets in the header/menu/footer are at least 44px high.
- Form labels are associated with their controls; decorative badges use `aria-hidden`.
- `prefers-reduced-motion` disables transitions.

## 10. Building content with Elementor

1. Set a static front page (**Settings → Reading**) and assign that page.
2. Edit the page with Elementor; the theme renders header + hero (front page)
   and footer around a full-width canvas when Elementor detects the post.
3. On non-Elementor pages the theme renders the standard title/prose layout
   styled by `page.css`.
