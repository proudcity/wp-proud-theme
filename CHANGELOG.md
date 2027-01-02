## 2027.01.01.2056

- Links in the footer actions dropdowns no longer turn white on their white menu on hover (wp-proudcity#3060, regression in 2027.01.01.2053, never on prod).
- Headings and links in the photo Heroes follow the color of the box behind them (WCAG 1.4.3).

References: https://github.com/proudcity/wp-proudcity/issues/3060

## 2027.01.01.2053

- Text on mid-tone site colors reads at 4.5:1 (wp-proudcity#3060, WCAG 1.4.3). `proud_needs_dark_text()` replaces the lightness test behind the `light-background-*` body classes: backgrounds where white misses 4.5:1, like `#00A99D`, now get dark text. Sites whose white text already passes keep it. Dark text on light backgrounds is black instead of `#101010`.
- The simple Hero, inverse icon and button cards, side navigation hover, and navbar, top bar and footer action hover states follow the same rule. Cards that use Primary as text on white darken it just enough to pass.
- Also readable now: Primary buttons in every state, toolbar and menu button hover, the current page in the top bar, headings and links in the simple Hero, and forms in the footer actions bar. With the transparent navbar, the bar and Hero box turn solid only where their text could miss 4.5:1 over a photo.

References: https://github.com/proudcity/wp-proudcity/issues/3060

## 2027.01.01.2034

- Meeting page (wp-proudcity#2575, WCAG 1.3.1, 4.1.2): the Share menu's `aria-labelledby` points at its trigger, the trigger is a button that starts collapsed, and each document preview iframe has a title and its own ID. `class="doc-preview"` replaces the shared `id="doc-preview"` as the CSS hook.
- Alert bar (wp-proudcity#2515): a bar with content is a region named "Site alert". Empty bars are unchanged. Removed the dead IE notice from `base.php`.
- Gravity Forms buttons (wp-proudcity#3027, WCAG 1.4.3): Previous, Next, Submit and Save & Continue text is black or white, whichever contrasts more with the site's Primary color, in normal and hover states.
- Hidden screen-reader text (wp-proudcity#2956): `.sr-only` text is black on white while hidden, so checkers stop measuring it against the navbar color. Focused skip links keep their style.
- Content and job labels (wp-proudcity#2573, WCAG 1.4.3): category, part-time, temporary and internship labels now reach 4.5:1 with white text. Meeting table labels pick black or white against Primary.
- Site colors with a `00` channel (wp-proudcity#3060, WCAG 1.4.3, 2.4.7): `get_color_lightness()` treated them as dark, so a color like `#FFCC00` got white text. Navbar active items, meeting calendar events and the menu button use the WCAG black/white pick. Light navbars and top bars show a focus outline again, and the open dropdown parent, footer links and buttons, and the simple Hero stay readable on light sites.

References: https://github.com/proudcity/wp-proudcity/issues/2575, https://github.com/proudcity/wp-proudcity/issues/2515, https://github.com/proudcity/wp-proudcity/issues/3027, https://github.com/proudcity/wp-proudcity/issues/2956, https://github.com/proudcity/wp-proudcity/issues/2573, https://github.com/proudcity/wp-proudcity/issues/3060

## 2026.12.28.0845

- WordPress 7.2 admin bar (wp-proudcity#3055): rebuilt `dist/styles/proud-vendor.css` and `editor.css` from proudcity-patterns so the WordPress logo's `.ab-icon` is hidden. 7.2 renders it as an inline SVG, which the old `:before { content: none }` rule did not reach.

## 2026.12.15.0714

- Events Manager templates (pc-dev-issues#570, CVE-2026-145346): escape event and location fields that guests can submit. `plugins/events-manager/templates/event-single.php` printed the event name and slug raw into the add-to-calendar `data-title`/`data-slug` attributes, so a guest event named `x" onmouseover="..."` ran script on the single event page, even on Events Manager 7.10.1, whose own escaping does not reach our override template. They now use `esc_attr()`, and the location name and address use `esc_html()`. `lib/extras.php` `build_atcb_json()` escapes every `<add-to-calendar-button>` attribute with `esc_attr()`; `location` (a guest-supplied address) only had `sanitize_text_field()`, which leaves quotes. `events-list.php` escapes the title and permalink.

## 2026.12.03.0735

- Department and topic icon teasers (wp-proudcity#3019, WCAG 1.1.1): the decorative Font Awesome `<i>` in `templates/teaser-items/teaser-agency-icons.php` and `teaser-proud-topic-icons.php` now has `aria-hidden="true"`, so screen readers read only the link text. Both print the icon class through `\Proud\Core\sanitize_html_classes()` with a `?? ''` fallback. The agency template previously echoed `agency_icon` unescaped into the class attribute.

## 2026.11.05.1505

- Meeting Calendar widget (wp-proudcity#2768): styles for the category color swatch in the meeting calendar filter (`.proud-meeting-calendar-swatch`), sized like wp-fullcalendar's `.wpfc-cat-icon`. Categories without a color show the Primary color, the same default the calendar uses.

## 2026.11.05.1045

- Meeting Calendar widget (wp-proudcity#2768): meetings without a category color use the Primary color, with dark text on light Primary colors. Category colors still take priority.
- The meeting calendar's category filter matches the Events calendar dropdown in size and spacing.
- Fixed the site-font selector for the meeting calendar, which targeted a class the widget never prints.

## 2026.11.05.0939

- Fixed printing on pages with a sidebar menu (wp-proudcity#3009, San Rafael job descriptions). The theme had no print styles of its own, only Bootstrap 3's, so the `make-sm-column()` layout (768px and up) collapsed at Letter print width and the `<aside class="sidebar">` printed full width above `<main>`. wp-proud-core's `proud-menu.js` also sets `.menu-slider` to the menu's on-screen height (8,319px for San Rafael's job titles) with `overflow: hidden`, which printed as about 7 blank pages before the content. New `assets/styles/layouts/_print.scss` (one `@media print` block, loaded from `proud.scss`):
  - Hides the header, top/external navbars, language switcher, alert banner, `#offcanvas-toggle`, the sidebar (`#content-main > .sidebar`, including any contact widgets under the menu), `.menu-slider`, footer actions, footer and overlays. Navbar rules use classes, not IDs, because the San Rafael child theme's navbar template has no `#navbar-*` IDs.
  - Resets `.wrap` and `#content-main` width, margins, padding and overflow, and makes `#content-main > .main` full width with no float.
  - Stops Bootstrap printing link URLs after every link (`a[href]:after`, `abbr[title]:after`).
- `base.php` adds a print-only `Printed from: <url>` line after `</main>` (`visible-print-block`, hidden on screen). The URL is `home_url( $wp->request )` (path only, no query string), escaped with `esc_url()` / `esc_html()`.
- Screen layout is unchanged; every rule is inside `@media print`. A local print of the job descriptions page went from 24 pages (10 blank) to 11 (none blank).
- Only `dist/styles/proud.css` was rebuilt (see the 2026.11.04.1540 note on `proud-vendor.css` / `editor.css`).

References: https://github.com/proudcity/wp-proudcity/issues/3009

## 2026.11.04.1540

- Fixed the search overlay opening blank on pages where the Search Box widget sits in a SiteOrigin row with a parallax background (Santa Ana intranet homepage, saintra#60). SiteOrigin Panels gives every child of a parallax row `position: relative; z-index: 1` (`front-flex.css`: `.panel-grid .so-parallax > :not(.simpleParallax)`), which makes the cell a stacking context. The search form's `.search-active #wrapper-search { position: fixed; z-index: 1051 }` then only applies inside that cell, and the whole cell paints under `#overlay-search` (`z-index: 1050`), so both the toolbar Search button and the hero search box showed an empty white panel. New `assets/styles/plugins/_siteorigin.scss` sets `z-index: auto` on the parallax cell that holds `#wrapper-search` while `.search-active` is set. Parallax layering is unchanged when search is closed. This complements the existing `.search-active *:has(#wrapper-search)` rule, which clears `transform`, `filter` and similar on the form's ancestors but not `z-index`.
- Only `dist/styles/proud.css` was rebuilt. `proud-vendor.css` and `editor.css` are unchanged: a local `npm run build` regenerates them without patches that aren't in the `proudcity-patterns` package (for example the 2026.10.07.1023 `menu-button` `z-index: 1049`), so commit only `proud.css` for theme-only SCSS changes.

References: https://github.com/proudcity/saintra/issues/60

## 2026.11.04.1107

- Meeting Calendar widget (new in wp-proud-core 2026.11.04.1056) now uses the site's default font (wp-proudcity#2768). Added `.widget-meeting-calendar .wpfc-calendar-wrapper *` to the customizer default-font selectors in `lib/customizer.php`. No `section` qualifier so it also matches SiteOrigin's `<div>` widget wrapper. The Events Calendar selectors are unchanged.

References: https://github.com/proudcity/wp-proudcity/issues/2768

## 2026.10.26.1425

- Fixed PHP 8 warnings that started showing in Cloud Logging once PHP errors were routed to stderr (wp-proudcity#2997). Missing values now default to empty instead of warning; rendered output is unchanged.
  - `templates/teaser-items/teaser-meeting-table.php`: meetings with no `video_style` meta (about 1,000 warnings an hour fleet-wide, the largest single source).
  - `templates/content-single-document.php`: documents with no `document_meta` (null `$meta`). Removed a commented-out `<img>` line that still ran `echo $meta->icon` inside the HTML comment.
  - `templates/teaser-items/teaser-document-table.php`: missing `size` on document meta.
  - `templates/content-single-meeting.php`: attachments whose `sm_cloud` meta has no `filesize` (still computes 0, as before).
  - `sslp-templates/single-staff-member.php`: staff members missing any of the custom fields.
  - `lib/wrapper.php`: `parent_title()` when `$pageInfo` is not set.

References: https://github.com/proudcity/wp-proudcity/issues/3006

## 2026.10.09.1240

- Fixed single location pages showing the featured image twice. `templates/content-single-location.php` already prints `the_post_thumbnail()` above `the_content()`, and Events Manager 7.4.5's own `templates/formats/single_location_format.php` (which filters `the_content` for location pages) also prints `#_LOCATIONIMAGE{medium}` in its own `em-item-image` block. Added `plugins/events-manager/formats/single_location_format.php` as a theme override — EM's `em_locate_template()` checks the theme before falling back to its own file — with the `{has_loc_image}`/`#_LOCATIONIMAGE{medium}` block and the `{no_loc_image}`/`{/no_loc_image}` wrappers removed, so the meta section is always two columns and the image renders only once, from the theme template. Two behavior changes follow from this: locations with the `hide_featured_image` post meta set now show no image at all, since EM's copy was the one ignoring that toggle; and locations with a hidden title now show no image either, since the theme only prints the thumbnail when the title isn't hidden. Re-sync this override against the upstream EM file on EM updates.

References: https://github.com/proudcity/wp-proudcity/issues/2963

## 2026.10.07.1023

- Fixed the mobile hamburger covering the search overlay's close X. #2757 moved `#menu-button` (`.navbar-external .menu-button`, `position: fixed`) from the bottom-left to the top-right (`top: 62px; right: 15px`). It kept `z-index: 1052` (`$nav-user-overlay-z + 2`), which is above the overlay backdrop (1050) and the promoted search box (1051). With the overlay open, the button now sat on top of the close X in the same corner. Seen in the Firefox iPhone 14 emulator on the SR mini beta homepage, and the deployed `proud-vendor.css` on the beta has the same rules. Added a rule to `node_modules/proudcity-patterns/app/pattern-scss/_overlay.scss` that drops the button to `z-index: $nav-user-overlay-z - 1` (1049) under `.search-active` and `.active-311`, so it sits behind both the search and the 311/answers overlays. I lowered the `z-index` rather than hiding the button. `positionMenuButton()` in wp-proud-core's `proud-navbar.js` clears its inline `top` when the button reads `display: none`, so a resize while the overlay was open would have lost its position. Rebuilt with `npm run build`, which updates `dist/styles/proud-vendor.css` and `dist/styles/editor.css`; both import `_overlay.scss`. The SCSS source is in the untracked proudcity-patterns clone and is lost on the next `npm run projectupdate` unless it also goes into proudcity-patterns. Not yet checked in a browser. If the button still shows over the X, an ancestor stacking context is the likely cause, and `visibility: hidden` is the fallback.

- Related, shipped in wp-proud-search: on iOS Safari the hero search field opened above the visible area when the page was scrolled. That fix is a `scrollTo(0, 0)` reset on the in-content focus path.

References: https://github.com/proudcity/wp-proudcity/issues/2948

## 2026.10.02.1318

- Fixed Gravity Forms dropdowns turning the site's primary hover color on hover, which on Windows Chrome made the open option list the same color with dark option text (a WCAG contrast failure, reported on San Rafael's contact form). The `:hover` rule in `functions.php` that sets `background-color: <primary hover> !important` on Gravity Forms buttons also listed the field controls: native `select`, `select[multiple]`, the chosen single/multi selects, and `.gform-theme-field-control` (text inputs and textareas). Windows Chrome paints the native option list with the `<select>` element's background, so the colour carried into the dropdown. On macOS and iOS the OS draws the list, so it only showed on the closed control behind it. Moved those selectors into their own `:hover` rule that sets only `border-color` to the primary hover colour. Controls now keep the Gravity Forms default white background and the browser/OS option highlight. Buttons are unchanged. Also fixed a malformed selector in the same button hover rule where three selectors had been joined without commas, so it never matched. Kept the submit button `:hover` selector, and dropped a non-hover selector that did not belong in the rule and a repeat of `.gform_wrapper .button:hover`. No visible change, since `.gform_button:hover` already applied the same colour.

References: https://github.com/proudcity/wp-proudcity/issues/2949

## 2026.09.18.1211

- Added `assets/styles/components/_cards.scss` and wired it into `proud.scss`, the styling half of the ImageSet "cards" full-bleed change (#2934). The request came from SR mini beta: its front page achieves the desired look by hand-building three SiteOrigin image widgets each followed by an editor widget, and the ask was for the ImageSet widget to produce that out of the box. Everything is scoped under `.image-set-cards`, the class wp-proud-core now puts on that widget's grid wrapper. `.card` loses `border`, `border-radius`, `background-color` and `box-shadow` — only the visible box, since `font-size`, `margin-bottom`, `position` and `min-width` from the `card()` mixin are all still wanted. `.card-img-top` becomes a fixed-ratio box (`padding-top: 56.6667%`, derived with `math.div()` from variables documented as tracking the `card-thumb` registration in wp-proud-core, so a mismatch is visible at the source rather than as a jump on load), its `border-radius` zeroed, with the template's existing anchor absolutely positioned to fill it so the whole image stays clickable, and the `<img>` at `width/height: 100%` with `object-fit: cover`. **`.card-block` padding is deliberately left at `1.25rem`** — the image goes edge to edge, the text stays inset; that is Curtis's call, not an oversight.
- The fixed-ratio box, rather than simply widening the `<img>`, is what handles the real content. Alongside the expected landscape photos, production sites store logo-shaped images in this widget — 147x55, 321x90, 330x100, 354x100 — and a few attachments that report `0x0` or have no `card-thumb` at all and fall back to the full-size file. Sizing the image directly would let those render at wildly different heights inside a row the `card-columns-equalize` JS then tries to equalise. `cover` over `contain` is likewise deliberate: photos are the common case and must fill the card, which is what the issue asks for, so the logo-shaped minority gets cropped top and bottom rather than letterboxed.
- **The rules could not go in `proudcity-patterns`,** for two independent reasons: the `card()` mixin and `vendor/_card.scss` are shared by every card on the site, and that clone is untracked and wiped by `npm run projectupdate`, so nothing put there reaches this repo. Scoping to `.image-set-cards` also survives the child themes — SR and Petaluma dequeue the parent `proud-vendor/css` but keep `proud/css`, and load their own patterns copy *after* it, so a later-loaded single-class `.card` rule would otherwise win. Two classes of specificity beats it regardless of order. SR's own `.card { background-color: #f5f5f5 }` is one class and loses.
- **Ships with wp-proud-core 2026.09.18.1209 or later and should not be split from it.** Neither half breaks alone — theme-first the CSS matches nothing, core-first the class matches no CSS — but neither does anything useful without the other.
- **Rebuilding this theme produces unrelated drift, which was reverted rather than committed.** `npm run build` also rewrote `dist/styles/editor.css` and `dist/styles/proud-vendor.css`, dropping a `z-index: auto !important` declaration from a rule in each. That is the committed `dist` disagreeing with what the current `proudcity-patterns` clone compiles to, not anything this issue did, so both files were restored with `git checkout --`. A byte-level diff confirms `dist/styles/proud.css` contains **only** the four new `.image-set-cards` rules. Anyone rebuilding will hit the same thing; worth a separate look at why the committed dist does not match the current patterns source.
- **Not visually verified.** No browser was available in the environment this was built in, so the compiled output is confirmed correct — the four rules are present and the ratio resolved to `56.6666666667%` — but nobody has looked at the rendered cards, and it has only been exercised on the standard theme, not in either child theme. Needs an eye before it goes near a real site.

References: https://github.com/proudcity/wp-proudcity/issues/2934

## 2026.09.03.1410

- Sanitized every Customizer colour setting, on both the save path and the read path. `color_topnav`, `color_nav_topbar`, `color_link`, `color_highlight`, `color_secondary`, `color_footer`, `color_footer_actions` and `color_background` were all registered with only `default` and `transport`, and `background_image` was registered with no arguments at all. `WP_Customize_Setting::sanitize()` with no callback and no registered filter returns the POSTed value unchanged, and `WP_Customize_Color_Control` is a JavaScript picker that validates nothing server side, so the stored value was whatever was submitted. Those values are interpolated straight into the `<style>` block `proud_customize_css()` emits on `wp_head`, which made a user holding `edit_theme_options` able to inject arbitrary CSS — for example `#fff; } body { background-image: url(https://attacker.tld/log) } .x {` on every page of the site. `$navbar_background` additionally lands in `<meta name="theme-color" content="…">`, an attribute rather than a CSS declaration, so that one was straightforward XSS. Added `'sanitize_callback' => 'sanitize_hex_color'` to all nine colour settings and `'sanitize_callback' => 'esc_url_raw'` to `background_image`, which closes the save path: a non-hex value now returns `null` from `sanitize()`, which `post_value()` treats as "not saved" and `validate_setting_values()` surfaces as an `invalid_value` error on the control. That alone is not sufficient, because the callback runs only on save — `WP_Customize_Setting::value()` does not call `sanitize()` and neither does `get_theme_mod()`, so a value stored before this change would still have been emitted verbatim. New `proud_hex_theme_mod()` provides the read-side half and is used at every assignment in `proud_customize_css()`; `get_color_if_not_white()`, which was returning the raw stored value, now sanitizes as well. Sanitising on read also covers the `theme_mod_{$name}` filter, since `get_theme_mod()` applies it before returning. The helper deliberately does **not** call into wp-proud-core, where the sibling `Proud\Core\action_button_color()` lives: `functions.php` runs on every request, and a hard dependency on a plugin would white-screen the site if that plugin were ever deactivated — `sanitize_hex_color()` is WordPress core and always present. It checks `is_string()` before delegating rather than casting, because core's `sanitize_hex_color()` hands its argument straight to `preg_match()` with no type guard, which on PHP 8 is a hard `TypeError` for an array and a deprecation notice for `null`; a theme mod can hold either after an import, a migration, or through the `theme_mod_*` filter. Fixed a latent fatal uncovered while doing this: `sanitize_hex_color()` accepts 3-digit shorthand such as `#abc`, but `hex_to_rgb()` matches three 2-digit groups and returns `null` for it. That `null` reached `implode(',', $header_rgb)` at the top of `proud_customize_css()`, which is an uncaught `TypeError` on PHP 8 — a white screen on every affected page, since the function runs on `wp_head`. It was reachable whenever the `proud_navbar_transparent` option was on, the page had a full jumbotron header, and a shorthand colour was stored, which the Customizer accepts without complaint. New `proud_expand_hex_shorthand()` normalises to six digits before the value is returned. Normalising in the helper rather than widening `hex_to_rgb()` also fixes two silent bugs that shared the same root: `get_color_if_not_white()` failed to recognise `#FFF` as white, and `Proud\Core\proud_contrast_color()` (which does `substr($hex, 2, 2)` and `substr($hex, 4, 2)`) read `#0f0` as r=`0f`, g=`0`, b=`''` and returned white text on bright green — a WCAG contrast failure produced by the very function whose job is to prevent one. Changed `background-image: url("…")` to use `esc_url_raw()` rather than `esc_url()`: `<style>` is an HTML raw-text element, so the parser does not decode character references inside it, and `esc_url()` in display context rewrites `&` to `&#038;` and `'` to `&#039;`, which would reach CSS as those literal characters and 404 the image. `esc_url_raw()` still strips `"`, `<`, `>`, `\` and newlines and still enforces the protocol allowlist, so the value cannot close the `url()`, the declaration or the `<style>` element. Verified against a running WordPress rather than in isolation, since the theme has no PHPUnit harness: all ten settings carry a callback after registration, hostile values reject to `null` on save, ten payload classes (CSS injection, `</style>` breakout, attribute breakout, named colour, missing hash, empty, array, null, valid 3-digit, valid 6-digit) all resolve to a safe hex colour on read, and the shorthand fatal path now returns a usable RGB array. Repeatable check scripts are saved alongside the issue notes. Found during the security review for the widget output escaping work in wp-proud-core; not reported from a site. Two sinks for the same setting in wp-proud-actions-app were fixed in the same change.

References: https://github.com/proudcity/wp-proudcity/issues/2916

## 2026.08.31.1619

- Fixed the site search overlay opening with no visible search field on pages that render a Search Box widget inside the hero. When the hero already has a search box, `wp-proud-search` skips rendering a second one in the overlay (the `$proud_search_box_rendered` guard in `SearchBox::printWidget()`), so `#overlay-search` renders empty and `.search-active #wrapper-search { position: fixed; z-index: 1051 }` lifts the in-content form over the overlay instead. Any `backdrop-filter`, `filter`, `transform`, `perspective`, `contain` or `container-type` on an ancestor makes that ancestor the containing block *and* stacking context for the fixed form, trapping it inside the hero behind the overlay — the field renders off-screen and the overlay looks empty. San Rafael hit this with `backdrop-filter: blur(2px)` on `.jumbotron-bg` in per-site Additional CSS; other pages were unaffected because they have no in-content search box and the overlay renders its own form at root level. `_overlay.scss` in `proudcity-patterns` now resets that property family while `.search-active` is set, both across the hero widget subtree and via `*:has(#wrapper-search)` for wrappers above it. The `.jumbo-image-container` subtree is exempt because it legitimately needs `transform` for the `-50%` image centring, and `overflow` is left alone so wrapper clipping still applies. Rebuilt `dist`.

References: https://github.com/proudcity/wp-proudcity/issues/2897

## 2026.08.18.1309

- Fixed the Gravity Forms date picker toggle rendering with the site primary color as its background instead of the expected transparent/white. Gravity Forms 3.0 renders the date picker trigger as a real `<button>` carrying `gform-theme-button gform-theme-button--simple`, and two selectors in `functions.php` — `.gform-theme-button` and the generic `:where(:not(.mce-splitbtn))>button:not([id*="mceu_"]):not(.mce-open)` — matched it and forced `background-color: <primary> !important`. In Gravity Forms 2.x the submit button was an `<input type="submit">` and nothing carried `gform-theme-button`, so these selectors only ever hit the submit button. Added `:not(.gform-theme-button--simple)` to both selectors and their `:hover` counterparts, using Gravity Forms' own modifier for unfilled icon buttons. Excludes the date picker toggle and the calendar popup prev/next arrows; filled buttons including the form submit button are unchanged.

References: https://github.com/proudcity/wp-proudcity/issues/2884

## 2026-07-29

- Fixed logo and hamburger hiding behind the fixed mobile-only action toolbar on sites using `proud-navbar-topbar-mobile-only-active` (e.g. Wendell, Carnation, Holyoke, Vigo) when the WordPress admin bar is present. The compiled `body.proud-navbar-active.admin-bar { padding-top: 47px !important }` rule beat the non-important mobile-only override because `!important` wins over specificity alone. Added a higher-specificity `!important` rule in `functions.php` (tracked; survives `npm run projectupdate`) that reserves 99px (47px admin bar + 52px mobile-only toolbar) so the logo row clears the fixed toolbar.

References: https://github.com/proudcity/wp-proudcity/issues/2757

## 2026-07-20

- Updated Proud Document and Meeting templates to use Proud Core's provider-neutral durable HTML preview URL when available. Durable PDF HTML previews are independent of Google Viewer's 20 MB limit. Original PDF Download buttons remain unchanged; Office documents, disabled previews, invalid records, and unavailable artifacts retain the existing fallback behavior. HTML preview iframes are titled, lazy-loaded, same-origin sandboxed, and use a no-referrer policy.

References: https://github.com/FileToWeb/filetoweb-integration/issues/12

## 2026-07-09

- Changed contact/staff email link text from the static word "Email" to the actual email address, escaped with `esc_html()`, in `teaser-staff-member-table.php` and `teaser-agency-table.php`. Prevents Cloudflare Email Address Obfuscation from leaving users with an unclickable link they cannot read or copy.

References: https://github.com/proudcity/wp-proudcity/issues/2851

## 2026-05-11

- Fixed top navigation font selector in `customize_font_regions_css()`: changed `.nav-pills` (action-box pattern) to `.navbar-nav`, and moved `.navbar-brand` to `.navbar-header-region` where it actually renders. The previous selectors matched zero elements, so the "Apply headings font to top navigation" checkbox had no effect.

References: https://github.com/proudcity/wp-proudcity/issues/2793

## 2026-05-06

- Added five boolean Customizer checkboxes under the Headings font control to apply the headings font to specific UI regions: top navigation, side menu, breadcrumbs, alert bar, and action toolbar (Translate + Search). All default to false — no behavior change on existing sites unless an admin opts in.

References: https://github.com/proudcity/wp-proudcity/issues/2793

## 2026-04-27

### Remove h3 margin-top inside card-block to center content
References: https://github.com/proudcity/wp-proudcity/issues/2812

- `assets/styles/layouts/_pages.scss` — added `.card-block h3 { margin-top: 0; }` to remove top spacing on headings inside card blocks
- `dist/styles/proud.css` — compiled output

### Remove hover drop-shadow, inner glow, and fix icon colors on card-btn links
References: https://github.com/proudcity/wp-proudcity/issues/2811

- `assets/styles/layouts/_pages.scss` — removed `box-shadow` inset glow from `a.card.card-btn` (default and hover/focus states); set FA icon `color: inherit` so icons match surrounding text; added override to suppress the `0 5px 15px` drop-shadow on hover within `.widget_proud_text_card_widget .text-card`
- `dist/styles/proud.css` — compiled output

## 2026-04-20

- Removed deprecated `$wp_styles->add_data(..., 'conditional', 'lte IE 9')` calls and the now-unused `global $wp_styles` declaration from `lib/setup.php`. WordPress 6.9 deprecated the `conditional` argument; IE conditional comments are ignored by all supported browsers.

References: https://github.com/proudcity/wp-proudcity/issues/2808

## 2026-03-30

### Hero colors and local script fixes
References: https://github.com/proudcity/wp-proudcity/issues/2779

- `dist/styles/editor.css`, `dist/styles/proud-vendor.css` — fixed hero universal colors
- `lib/setup.php` — fixed links to minified scripts for local environments

## 2026-03-25

### Topic subpage sidebar/breadcrumb support
References: https://github.com/proudcity/wp-proudcity/issues/2665

- `lib/setup.php` — registered new `sidebar-proud-topic` widget area
- `lib/wrapper.php` — added `sidebar_proudtopic_path()` helper function
- `templates/sidebar-proud-topic.php` — new template that renders the `sidebar-proud-topic` widget area
- `base.php` — added `page_parent_info('proud-topic')` condition to display topic sidebar on subpages

## 2026-03-05

### Build system modernisation
- Upgraded `sass` from `^1.56.0` to `^1.97.0`
- Upgraded `@fortawesome/fontawesome-free` from `^5.15.4` to `^6.7.2`
- Removed `bourbon ^4.3.4` dependency (replaced with custom `_bourbon-replacement.scss`)
- Added `patch-package ^8.0.1` for patching node_modules (bootstrap-sass, fontawesome)
- Added `postinstall` script to run `patch-package` automatically on `npm install`
- Updated `projectsetup` and `projectupdate` scripts to use HTTPS clone URL for proudcity-patterns
- Updated `patch-patterns` script for FontAwesome v6 compatibility:
  - Adds `functions.scss` import before `variables.scss` in proudcity-patterns `_font-awesome.scss`
  - Strips `node_modules/` prefix from FA paths in `_font-awesome-loader.scss`
  - Updates CDN font path from `v5.13.0` to `v6.7.0`
  - Patches proudcity-patterns `_card.scss` to remove bourbon-dependent mixins (`border-radius`, `transition`, `hover-focus`)
  - Patches proudcity-patterns `_form.scss` to add bourbon-replacement and bootstrap-mixins-bridge modules
  - Patches proudcity-patterns `_font-awesome.scss` to replace placeholder `@extend` with direct mixin/property calls (module-boundary compatibility)
  - Patches proudcity-patterns `_datepicker.scss` to inline FA icon CSS (module-boundary compatibility)
  - Removes `core.scss` import from proudcity-patterns `_font-awesome.scss` to prevent our CSS overriding FA plugin CDN icon content values
- Changed Vite SCSS API from `legacy` to `modern-compiler` with `loadPaths` (replaces `includePaths`)
- Replaced broad `silenceDeprecations` with targeted list: `['import', 'if-function', 'global-builtin', 'color-functions', 'slash-div']`

### SCSS module migration
- Created `assets/styles/loaders/_bourbon-replacement.scss` with 8 bourbon mixin replacements
- Created `assets/styles/loaders/_bootstrap-mixins-bridge.scss` for namespaced bootstrap mixin access
- Migrated `_load-variables.scss` to `@forward` with conflict resolution for `$page-section-spacing`
- Migrated `_load-local.scss` to `@forward` chain (variables, bourbon, proudcity-mixins)
- Migrated `_load-vendor.scss` to use `@import` chain (bootstrap, bourbon, proudcity-patterns, proudcity-wp)
- Migrated all SCSS entry points (`proud.scss`, `proud-vendor.scss`, `editor.scss`, `ie9-and-below.scss`) from `@import` to `@use`
- Added `@use 'loaders/load-local' as *` to all component/layout files that reference variables or mixins
- Added `@use 'loaders/bootstrap-mixins-bridge' as bs` to files using bootstrap mixins (`_grid.scss`, `_gravity-forms.scss`, `_job_manager.scss`)
- Fixed slash-division deprecations in `_wp-classes.scss` and `_gravity-forms.scss` with `calc()`

---

### 8.4.0: December 1st, 2015
* Update to Bootstrap 3.3.6 ([#1578](https://github.com/roots/sage/pull/1578))
* Remove unnecessary underscore ([#1577](https://github.com/roots/sage/pull/1577))
* Drop support for older browsers ([#1571](https://github.com/roots/sage/pull/1571))
* Add support for theme customizer ([#1573](https://github.com/roots/sage/pull/1573))
* Remove extraneous no-js ([#1562](https://github.com/roots/sage/pull/1562))
* Simplify/speed up editor style process ([#1560](https://github.com/roots/sage/pull/1560))

### 8.3.0: October 13th, 2015
* Setup organization ([#1558](https://github.com/roots/sage/pull/1558))
* Remove redundancy with WAI-ARIA in HTML ([#1557](https://github.com/roots/sage/pull/1557))
* Rename config.php to setup.php ([#1556](https://github.com/roots/sage/pull/1556))
* Move init.php to config.php ([#1555](https://github.com/roots/sage/pull/1555))
* Use Sass to style search form, remove search template ([#1545](https://github.com/roots/sage/pull/1545))
* Remove Modernizr ([#1541](https://github.com/roots/sage/pull/1541))
* Remove references to WP_ENV ([#1554](https://github.com/roots/sage/pull/1554))
* Use WP core's HTML5 gallery markup ([#1546](https://github.com/roots/sage/pull/1546))
* Use slash in handle names for theme CSS and JS ([#1537](https://github.com/roots/sage/pull/1537))
* Add compatibility with WooCommerce Multilingual plugin ([#1530](https://github.com/roots/sage/pull/1530))
* Remove ConditionalTagCheck class ([#1494](https://github.com/roots/sage/pull/1494))
* Add search templates ([#1459](https://github.com/roots/sage/issues/1459))
* Allow `debugger` statements in development JavaScript ([#1487](https://github.com/roots/sage/issues/1487))

### 8.2.1: May 7th, 2015
* Update BrowserSync ([#1457](https://github.com/roots/sage/issues/1457))
* Bump dependencies ([#1448](https://github.com/roots/sage/issues/1448))
* Allow revved files to resolve in development if they exist ([#1456](https://github.com/roots/sage/issues/1456))
* Disable advanced minification features to fix incorrect file path in compiled CSS ([#1452](https://github.com/roots/sage/issues/1452))
* Fix Glyphicon font path ([#1455](https://github.com/roots/sage/issues/1455))

### 8.2.0: April 29th, 2015
* Use Sass Bootstrap by default ([#1437](https://github.com/roots/sage/issues/1437))
* Remove nav walker and Bootstrap navbar ([#1427](https://github.com/roots/sage/issues/1427))
* Remove Bootstrap gallery ([#1421](https://github.com/roots/sage/issues/1421))
* Remove hardcoded feed link ([#1426](https://github.com/roots/sage/issues/1426))
* Move jQuery CDN feature to Soil ([#1422](https://github.com/roots/sage/issues/1422))
* Bump `gulp-load-plugins` to 0.10.0 ([#1419](https://github.com/roots/sage/issues/1419))
* Switch from [yargs](https://github.com/bcoe/yargs) to [minimist](https://github.com/substack/minimist) ([#1418](https://github.com/roots/sage/issues/1418))
* Remove `$content_width` ([#1417](https://github.com/roots/sage/issues/1417))
* Lowercase `X-UA-Compatible` ([#1409](https://github.com/roots/sage/issues/1409))
* Remove mention of Google Analytics from the config ([#1384](https://github.com/roots/sage/issues/1384))

### 8.1.1: March 31st, 2015
* Remove pleeease dependency in favor of vanilla gulp-autoprefixer and gulp-minify-css ([#1402](https://github.com/roots/sage/issues/1402))
* Fix `gulp --production` race condition ([#1398](https://github.com/roots/sage/issues/1398))
* Update to Bootstrap 3.3.4 ([#1387](https://github.com/roots/sage/issues/1387))

### 8.1.0: March 13th, 2015
* Move HTML5 Boilerplate's Google Analytics snippet to Soil ([#1382](https://github.com/roots/sage/issues/1382))
* Run `gulp build` if `bower.json` is changed ([#1378](https://github.com/roots/sage/issues/1378))
* Remove namespace from base.php ([#1372](https://github.com/roots/sage/issues/1372))
* Allow build directory to be customized ([#1352](https://github.com/roots/sage/issues/1352), [#1366](https://github.com/roots/sage/issues/1366))
* Update ConditionalTagCheck and usage docs ([#1365](https://github.com/roots/sage/issues/1365))
* Change default gallery columns to 3 ([#1364](https://github.com/roots/sage/issues/1364))
* Apply `script_loader_src` filter to jQuery fallback ([#1363](https://github.com/roots/sage/issues/1363))

### 8.0.1: February 26th, 2015
* Update asset-builder version to fix Windows compatibility ([#1351](https://github.com/roots/sage/issues/1351))
* Fix broken wiredep imports with main.scss.example ([Discussion](https://discourse.roots.io/t/issue-with-sage-sass-version/2962))

### 8.0.0: February 25th, 2015
* Change theme name from Roots to Sage
* Bump required PHP version to >=5.4
* Add coding standards based on PSR-2
* Add Travis CI
* Add namespace
* Use short array syntax
* Use short echo syntax
* Switch from Grunt to gulp, new front-end development workflow
* Switch from Livereload to [BrowserSync](http://www.browsersync.io/)
* Use wiredep for Sass and Less injection
* Implement JSON file based asset pipeline with [asset-builder](https://github.com/austinpray/asset-builder)
* Re-organize asset file structure
* Re-organize stylesheet file structure
* Add main.scss.example and instructions for using Sass
* Use the primary theme stylesheet for the editor stylesheet
* Remove theme activation, move to [wp-cli-theme-activation](https://github.com/roots/wp-cli-theme-activation)
* Simplify 404 page
* Convert Sidebar to ConditionalTagCheck
* Update to jQuery 1.11.2
* Use new core navigation template tag
* Update sidebar to fix default template check
* Update nav walker to correctly assign `active` classes for custom post types
* Better support for CPT templates

### 7.0.3: December 18th, 2014
* Use `get_the_archive_title`
* Remove `wp_title`, add title-tag theme support
* Remove `Roots_Nav_Walker` as default for all menus
* Update to Bootstrap 3.3.1
* Add some base comment styling
* Make search term `required` in search form

### 7.0.2: October 24th, 2014
* Simplify comments, use core comment form and list
* Remove HTML5 shiv from Modernizr build
* Move JavaScript to footer
* Update hEntry schema to use `updated` instead of `published`
* Move variables into `main.less`
* Add `roots_body_class` function that checks for page slug in `body_class`
* Move `wp_footer` from footer template into `base.php`

### 7.0.1: August 15th, 2014
* Move `<main>` and `.sidebar` markup out of PHP and into LESS
* Define `WP_ENV` if it is not already defined
* Only load Google Analytics in production environment

### 7.0.0: July 3rd, 2014
* Updated Grunt workflow
* Use grunt-modernizr to make a lean Modernizr build
* Use Bower for front-end package management
* Update to Bootstrap 3.2.0
* Update to Modernizr 2.8.2
* Update to jQuery 1.11.1
* Move clean up, relative URLs, and nice search to [Soil](https://github.com/roots/soil)
* Update LESS organization
* Move [community translations](https://github.com/roots/roots-translations) to separate repository

### 6.5.2: February 4th, 2014
* Update to Bootstrap 3.1.0
* Move DOM routing into an anonymous function to support jQuery noConflict
* Update to jQuery 1.11.0
* Add notice to theme activation, tidy activation table markup
* Remove changing media folder from theme activation (use [Bedrock](https://github.com/roots/bedrock) for clean URLs out of the box)
* Switch `div.main` to `main` element now that Modernizr uses the latest HTML5 Shiv
* Update to Modernizr 2.7.0
* Don't run JSHint on plugins (`assets/js/plugins/`)
* Disable warnings about undefined variables (JSHint)
* Merge in updates from HTML5 Boilerplate
* Add JS source map (disabled by default)
* Replace `grunt-recess` with `grunt-contrib-less`, add LESS source map support

### 6.5.1: November 5th, 2013
* Move clean URLs to a [plugin](https://github.com/roots/roots-rewrites)
* Update to Bootstrap 3.0.1

### 6.5.0: August 23rd, 2013
* Reference new site, [http://roots.io/](http://roots.io/)
* Remove bundled docs, reference [http://roots.io/docs/](http://roots.io/docs/)
* Use Bootstrap variables for media queries
* Update to Bootstrap 3.0.0
* Update to jQuery 1.10.2
* Change media directory from `/assets/` to `/media/`
* Update to Google Universal Analytics
* Show author display name for author archives
* Add Serbian translation
* Remove post tags from templates
* Remove TinyMCE valid elements tweaks (no longer necessary)
* Remove additional widget classes
* Move `/assets/css/less/` to `/assets/less/`
* Add wrapper templates filter
* Fix relative external URLs issue

### 6.4.0: May 1st, 2013
* Fix Theme Activation page issues
* Fix issues with root relative URLs and rewrites on non-standard setups
* Make sure rewrites are added to `.htaccess` immediately after activation
* Move HTML5 Boilerplate's `.htaccess` to a [plugin](https://github.com/roots/wp-h5bp-htaccess)
* Rename `page-custom.php` to `template-custom.php`
* Don't warn about unwritable htaccess if that option is disabled
* Add missing collapse class for top navbar
* Add comment template
* Update is_dropdown evaluation in nav walker
* Re-organize archives template
* Add missing comment ID
* hNews consistency with entry-title class
* Add `wp_title()` filter
* Fix missing closing div in comments
* Fix for navbar dropdowns
* Add option for using jQuery on Google CDN
* Correct logic in `roots_enable_root_relative_urls`
* Add Greek translation, update Brazilian Portuguese translation
* Update to Bootstrap 2.3.1
* Simplify alerts
* Remove disabled post nav links
* Use Bootstrap media object for listing comments
* Move Google Analytics to `lib/scripts.php`
* Static top navbar instead of fixed

### 6.3.0: February 8th, 2013
* Update to Bootstrap 2.3.0
* Update to jQuery 1.9.1
* Output author title with `get_the_author()`
* Add EditorConfig
* Update 404 template based on H5BP
* Update H5BP's included .htaccess
* Don't show comments on passworded posts
* Add `do_action('get_header')` for WooSidebars compatibility
* Simplify entry meta
* Allow `get_search_form()` to be called more than once per request
* Move plugins.js and main.js to footer
* JavaScript clean up (everything is now enqueued)
* Remove conditional feed
* Introduce `add_theme_support('bootstrap-gallery')`
* Rewrites organization (introduce `lib/rewrites.php`)
* Fix `add_editor_style` path
* Updated translations: French, Bulgarian, Turkish, Korean
* Enable `add_theme_support` for Nice Search
* Replace ID's with classes
* Add support for dynamic sidebar templates
* Fix PHP notice on search with no results
* Update to jQuery 1.9.0

### 6.2.0: January 13th, 2013
* Implement latest Nice Search
* Update [gallery] shortcode
* Add Simplified Chinese, Indonesian, Korean translations
* Move template title to `lib/utils.php`
* Update to Bootstrap 2.2.2
* Update to jQuery 1.8.3
* Use `entry-summary` class for excerpts per Readability's Article Publishing Guidelines
* Cleanup/refactor `lib/activation.php`
* Remove `lib/post-types.php` and `lib/metaboxes.php`
* Make sure Primary Navigation menu always gets created and has the location set upon activation, update activation permalink method
* Update to Bootstrap 2.2.1
* Update conditional feed method
* Update to Bootstrap 2.2.0
* Return instead of echo class names in `roots_main_class` and `roots_sidebar_class`
* Move nav customizations into `lib/nav.php`

### 6.1.0: October 2nd, 2012
* Change roots_sidebar into a more explicit configuration array
* Re-organize configuration/setup files
* Update to jQuery 1.8.2
* Refactor/simplify Roots vCard Widget
* Move custom entry_meta code into template
* Move Google Analytics code into footer template
* Add CONTRIBUTING.md to assist with the new GitHub UI
* Add nav walker support for CSS dividers and nav-header

### 6.0.0: September 16th, 2012
* Simplify nav walker and support 3rd level dropdowns
* Update to Bootstrap 2.1.1, jQuery 1.8.1, Modernizr 2.6.2
* Add bundled docs
* Update all templates to use [PHP Alternative Syntax](http://php.net/manual/en/control-structures.alternative-syntax.php)
* Add MIT License
* Implement scribu's [Theme Wrapper](http://scribu.net/wordpress/theme-wrappers.html) (see `base.php`)
* Move `css/`, `img/`, and `js/` folders within a new `assets/` folder
* Move templates, `comments.php`, and `searchform.php` to `templates/` folder
* Rename `inc/` to `lib/`
* Add placeholder `lib/post-types.php` and `lib/metaboxes.php` files
* Rename `loop-` files to `content-`
* Remove all hooks
* Use `templates/page-header.php` for page titles
* Use `head.php` for everything in `<head>`

### 5.2.0: August 18th, 2012
* Update to jQuery 1.8.0 and Modernizr 2.6.1
* Fix duplicate active class in `wp_nav_menu` items
* Merge `Roots_Navbar_Nav_Walker` into `Roots_Nav_Walker`
* Add and update code documentation
* Use `wp_get_theme()` to get the theme name on activation
* Use `<figure>` & `<figcaption>` for captions
* Wrap embedded media as suggested by Readability
* Remove unnecessary `remove_action`'s on `wp_head` as of WordPress 3.2.1
* Add updates from HTML5 Boilerplate
* Remove well class from sidebar
* Flush permalinks on activation to avoid 404s with clean URLs
* Show proper classes on additional `wp_nav_menu()`'s
* Clean up `inc/cleanup.php`
* Remove old admin notice for tagline
* Remove default tagline admin notice, hide from feed
* Fix for duplicated classes in widget markup
* Show title on custom post type archive template
* Fix for theme preview in WordPress 3.3.2
* Introduce `inc/config.php` with options for clean URLs, H5BP's `.htaccess`, root relative URLs, and Bootstrap features
* Allow custom CSS classes in menus, walker cleanup
* Remove WordPress version numbers from stylesheets
* Don't include HTML5 Boilerplate's `style.css` by default
* Allow `inc/htaccess.php` to work with Litespeed
* Update to Bootstrap 2.0.4
* Update Bulgarian translation
* Don't use clean URLs with default permalink structure
* Add translations for Catalan, Polish, Hungarian, Norwegian, Russian

### 5.1.0: April 14th, 2012
* Various bugfixes for scripts, stylesheets, root relative URLs, clean URLs, and htaccess issues
* Add a conditional feed link
* Temporarily remove Gravity Forms customizations
* Update to Bootstrap 2.0.2
* Update `roots.pot` for translations
* Add/update languages: Vietnamese, Swedish, Bulgarian, Turkish, Norwegian, Brazilian Portugese
* Change widgets to use `<section>` instead of `<article>`
* Add comment-reply.js
* Remove optimized robots.txt
* HTML5 Boilerplate, Modernizr, and jQuery updates

### 5.0.0: February 5th, 2012
* Remove all frameworks except Bootstrap
* Update to Bootstrap 2.0
* Remove `roots-options.php` and replaced with a more simple `roots-config.php`
* Now using Bootstrap markup on forms, page titles, image galleries, alerts and errors, post and comment navigation
* Remove Roots styles from `style.css` and introduced `app.css` for site-specific CSS
* Remove almost all previous default Roots styling
* Latest updates from HTML5 Boilerplate

### 4.1.0: February 1st, 2012
* Update translations
* HTML5 Boilerplate updates
* Fix for Server 500 errors
* Add `roots-scripts.php`, now using `wp_enqueue_script`
* Re-organize `roots-actions.php`
* Allow `<script>` tags in TinyMCE
* Add full width class and search form to 404 template
* Remove Blueprint CSS specific markup
* Use Roots Nav Walker as default
* Add author name and taxonomy name to archive template title
* Add Full Width CSS class options

### 4.0.0: January 4th, 2012
* Add theme activation options
* HTML5 Boilerplate updates
* Add CSS frameworks: Bootstrap, Foundation
* Add translations: Dutch, Italian, Macedonian, German, Finnish, Danish, Spanish, and Turkish
* Update jQuery
* Remove included jQuery plugins
* Clean up whitespace, switched to two spaces for tabs
* Clean up `body_class()` some more with `roots_body_class()`
* Post meta information is now displayed using a function (similar to Twenty Eleven)
* Bugfixes for 1140 options
* Add first and last classes to widgets
* Fix bug with initial options save
* Remove sitemap and listing subpages templates
* Child themes can now unregister sidebars
* Add fix for empty search query
* Update README
* Blocking access to readme.html and license.txt to hide WordPress version information

### 3.6.0: August 12th, 2011
* HTML5 Boilerplate 2.0 updates
* Cleaner output of enqueued styles and scripts
* Adde option for root relative URLs
* Small fixes to root relative URLs and clean assets
* Update included jQuery plugins
* Add French translation (thanks @johnraz)
* Add Brazilian Portuguese translation (thanks @weslly)
* Switch the logo to use `add_custom_image_header`
* Add a function that strips unnecessary self-closing tags
* Code cleanup and re-organization

### 3.5.0: July 30th, 2011
* Complete rewrite of theme options based on Twenty Eleven
* CSS frameworks: refactor code and add default classes for each framework
* CSS frameworks: add support for Adapt.js and LESS
* CSS frameworks: add option for None
* Add support for WPML and theme translation
* Add option for cleaner nav menu output
* Add option for FOUT-B-Gone
* Add authorship rel attribute to post author link
* Activation bugfix for pages being added multiple times
* Bugfixes to the root relative URL function
* Child themes will now load their CSS automatically and properly
* HTML5 Boilerplate updates (including Normalize.css, Modernizr 2.0, and Respond.js)
* Introduce cleaner way of including HTML5 Boilerplate's `.htaccess`
* Add hooks &amp; actions
* Rename `includes/` directory to `inc/`
* Add a blank `inc/roots-custom.php` file

### 3.2.4: May 19th, 2011
* Bugfixes
* Match latest changes to HTML5 Boilerplate and Blueprint CSS
* Update jQuery to 1.6.1

### 3.2.3: May 10th, 2011
* Bugfixes
* Add `language_attributes()` to `<html>`
* Match latest changes to HTML5 Boilerplate and Blueprint CSS
* Update jQuery to 1.6

### 3.2.2: April 24th, 2011
* Bugfixes

### 3.2.1: April 20th, 2011
* Add support for child themes

### 3.2.0: April 15th, 2011
* Add support for the 1140px Grid
* Update the conditional comment code to match latest changes to HTML5 Boilerplate

### 3.1.1: April 7th, 2011
* Fix relative path function to work correctly when WordPress is installed in a subdirectory
* Update jQuery to 1.5.2
* Fix comments to show avatars correctly

### 3.1.0: April 1st, 2011
* Add support for 960.gs thanks to John Liuti
* Add more onto the `.htaccess` from HTML5 Boilerplate
* Allow the theme directory and name to be renamable

### 3.0.0: March 28th, 2011
* Change name from BB to Roots and release to the public
* Update various areas to match the latest changes to HTML5 Boilerplate
* Change the theme markup based on hCard/Readability Guidelines and work by Jonathan Neal
* Create the navigation menus and automatically set their locations during theme activation
* Set permalink structure to `/%year%/%postname%/`
* Set uploads folder to `/assets/`
* Rewrite static folders in `/wp-content/themes/roots/` (`css/`, `js/`, `img/`) to the root (`/css/`, `/js/`, `/img/`)
* Rewrite `/wp-content/plugins/` to `/plugins/`
* Add more root relative URLs on WordPress functions
* Search results (`/?s=query`) rewrite to `/search/query/`
* `l10n.js` is deregistered
* Change [gallery] to output `<figure>` and `<figcaption>` and link to file by default
* Add more `loop.php` templates
* Made the HTML editor have a monospaced font
* Add `front-page.php`
* Update CSS for Gravity Forms 1.5
* Add `searchform.php template`

### 2.4.0: January 25th, 2011
* Add a notification when saving the theme settings
* Add support for navigation menus
* Create function that makes sure there is a Home page on theme activation
* Update various areas to match the latest changes to HTML5 Boilerplate

### 2.3.0: December 8th, 2010
* Logo is no longer an `<h1>`
* Add ARIA roles again
* Change `ul#nav` to `nav#nav-main`
* Add vCard to footer
* Made all URL's root relative
* Add Twitter and Facebook widgets to footer
* Add SEO optimized `robots.txt` from WordPress codex

### 2.2.0: September 20th, 2010
* Add asynchronous Google Analytics
* Update `.htaccess` with latest changes from HTML5 Boilerplate

### 2.1.0: August 19th, 2010
* Remove optimizeLegibility from headings
* Update jQuery to latest version
* Implement HTML5 Boilerplate `.htaccess`

### 2.0.1: August 2nd, 2010
* Add some presentational CSS classes
* Add footer widget
* Add more Gravity Forms default styling

### 2.0.0: July 19th, 2010
* Add HTML5 Boilerplate changes
* Implement `loop.php`
* wp_head cleanup
* Add `page-subpages.php` template

### 1.5.0: April 15th, 2010
* Integrate Paul Irish's frontend-pro-template (the original HTML5 Boilerplate)

### 1.0.0: December 18th, 2009
* Add Blueprint CSS to Starkers
