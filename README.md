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
├── footer.php                Two widget rows (see section 5)
├── front-page.php            Front page: hero + Elementor content canvas
├── page.php                  Default interior page (Elementor-aware)
├── index.php                 Fallback: blog index / archives / search
├── template-parts/
│   └── hero.php              Customizer-editable front-page hero
├── inc/
│   ├── setup.php             Theme supports, menus, Elementor support, content width
│   ├── enqueue.php           Stylesheet/script loading rules (section 2)
│   ├── customizer.php        Header CTA controls + hero controls, inline CSS tokens
│   ├── widgets.php           Four footer widget areas
│   └── template-functions.php Elementor detection, body classes, hero image
└── assets/
    ├── css/
    │   ├── global.css        Every page: tokens, base elements, header/footer, components
    │   ├── frontpage.css      Front page only (is_front_page())
    │   └── page.css          Interior pages only (pages / single posts, not front page)
    └── js/
        ├── navigation.js      Hamburger menu (accessibility-aware)
        └── customizer-preview.js Live preview bindings
```

## 2. Stylesheet loading (enqueue rules)

| File              | Loaded when                                    | Contents                                             |
|-------------------|------------------------------------------------|------------------------------------------------------|
| `global.css`      | Every page                                     | Color tokens, typography, buttons, forms, header, footer, components, Elementor adaptation |
| `frontpage.css`   | `is_front_page()` only                         | Hero and front-page section layouts                  |
| `page.css`        | `is_page() && !is_front_page()`, or `is_single()` | Interior-page title/prose styling, loop styles      |

Scripts: `navigation.js` loads in the footer on every page (deferred);
`customizer-preview.js` loads only inside the Customizer preview.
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

Eyebrow line, title, optional media note badge, and a background image.
With no image set, the hero uses the deep-green base color with the
readability gradient from the original design.

## 5. Footer widget areas (Appearance → Widgets)

- **Footer — Row 1, Left** — editable column (address, brokerage text, etc.).
- **Footer — Row 1, Right** — form-capable column; place any form widget or
  plugin embed here. No form markup is hard-coded in the theme.
- **Footer — Row 2, Left** / **Row 2, Right** — widgets flanking the menu.
- **Footer Menu** location appears between the two Row 2 widgets.

Rows render only when they contain widgets/menu items, so empty areas leave
no placeholder markup.

## 6. Menus

- **Primary Menu** — header navigation (desktop row; mobile hamburger panel).
- **Footer Menu** — center links in Row 2.

## 7. CSS classes reusable in Elementor widgets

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
  `.build-callout`, `.drive-grid`, `.drive-map`, `.press-strip`,
  `.showing-grid`, `.agent-block`.

## 8. Accessibility notes (WCAG 2.1 AA)

- All text/background pairs from the design were checked at ≥ 4.5:1 contrast.
- Visible `:focus-visible` outline on links, buttons, inputs (cream outline
  on dark sections).
- "Skip to main content" link; hamburger button exposes `aria-expanded` /
  `aria-controls` / `aria-label` that update with state; `Escape` closes the menu.
- Touch targets in the header/menu/footer are at least 44px high.
- Form labels are associated with their controls; decorative badges use `aria-hidden`.
- `prefers-reduced-motion` disables transitions.

## 9. Building content with Elementor

1. Set a static front page (**Settings → Reading**) and assign that page.
2. Edit the page with Elementor; the theme renders header + hero (front page)
   and footer around a full-width canvas when Elementor detects the post.
3. On non-Elementor pages the theme renders the standard title/prose layout
   styled by `page.css`.
