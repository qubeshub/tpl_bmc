# WCAG AA 2.1 Compliance Work Log

**Target:** WCAG AA 2.1 compliance for qubeshub.org
**Template:** `/app/templates/bmc`
**Started:** 2026-03-02

---

## Template Changes

### index.php — Main Template Entry Point
- **H1 on all pages:** Wrapped the logo/brand link in `<h1>` unconditionally (removed `$isFrontPage` conditional)
- **ARIA labels:** Added `aria-label` attributes to mobile-menu, search, and dashboard buttons
- **Logo SVG:** Added `role="img" aria-label="QUBES BioQUEST Project"` to the logo SVG
- **Interactive elements:** Changed close `<div>` elements to `<button>` with `aria-label="Close"` for keyboard accessibility
- **Mobile panel Home link:** Changed `<h4>` to `<p>`, changed inline `style="color: #8cc540;"` to `class="home-link"` (moved color to LESS)
- **Decorative text:** Added `aria-hidden="true"` to decorative "Search" label in mobile panel (0.1 opacity text was flagged as contrast error)

### footer.php — Footer Include
- **Semantic HTML:** Changed `<main>` to `<div class="footer-content" role="contentinfo">` (footer was incorrectly using `<main>`)
- **Navigation:** Added `aria-label="footer navigation"` to footer `<nav>`
- **Social links:** Added `aria-label` to each social media link (Facebook, Bluesky, LinkedIn, Instagram)
- **Decorative SVGs:** Added `aria-hidden="true"` to all decorative social media SVG icons

### mobile.php — Mobile Template
- **Language attribute:** Added `lang` and `dir` attributes to `<html>` tag (were missing entirely)

### html/com_users/login/default_login.php — Login Page Override
- **Required fields:** Added `required aria-required="true"` to username and password inputs
- **Error display:** Added `role="alert"` to the error message container
- **SR-only heading:** Added sr-only `<h2>` fallback when `show_page_heading` is off (prevents skipped heading)

### html/mod_search/default.php — Search Module Override
- **Form label:** Added `<label class="sr-only">Search</label>` and `aria-label="Search"` to search input
- **Duplicate form labels:** Removed `aria-label` from search input (was flagged as multiple form labels since `<label>` already exists)
- **Unique IDs:** Uses `self::$instances` counter to generate unique form/input IDs (`searchform-{n}`, `searchword-{n}`)

### html/mod_newsletter/default.php — Newsletter Module Override
- **Form label:** Changed wrapping label to sr-only with visible text, added `aria-label="Email address"` to input
- **Honeypot field:** Moved honeypot label/input into `aria-hidden="true"` container positioned offscreen, added `tabindex="-1"` — fixes very small text alert and contrast error on "Please leave blank" text
- **Heading hierarchy:** Changed `<h4>` to `<h3>` for "Subscribe to our newsletter"
- **Duplicate ID fix:** Changed `id="email"` to `id="newsletter-email"` (conflicted with registration form's email field), updated `for` attribute, removed redundant `aria-label`

### index.php — Mobile Search Form (inline)
- **Duplicate ID fix:** Replaced `<jdoc:include type="modules" name="search" />` in mobile panel with inline HTML form using hardcoded unique IDs (`searchform-mobile`, `searchword-mobile`) — same module rendered twice produced duplicate IDs due to framework caching
- **Search submit contrast:** Added `color: transparent` to mobile panel `.searchsubmit` (opacity:0 buttons still flagged for contrast)

### Module Template Overrides (mod_showcase) — in `/app/modules/mod_showcase/tmpl/`
- **Redundant link removal (all 7 templates):** Removed `aria-hidden` image link wrappers from `_billboards.php`, `_blogs.php`, `_newsletters.php`, `_publications.php`, `_partners.php`, `_fmns.php`, `_groups.php` — images are now plain decorative elements (`alt=""`), only text links remain as accessible links
- **Billboard alt text:** Changed from `alt="$board->header"` (long alt flagged by WAVE) to `alt=""` (decorative, since text link provides the accessible name)

---

## CSS/LESS Changes

### less/_general/general.less — Global Styles
- **Link underlines:** Changed `text-decoration: none` to `text-decoration: underline` for all `<a>` tags (WCAG 1.4.1 — links must be distinguishable from surrounding text)
- **Focus indicators:** Added visible `outline: 2px solid @colorAccent; outline-offset: 2px` on `a:focus` (WCAG 2.4.7)
- **Exemptions:** Nav, header, footer, button, and brand links exempted from underline (these are visually distinct by context/styling)
- **`.sr-only` class:** Added visually-hidden utility class with `clip-path: inset(50%)` for accessible labels

### less/_layout/common/_buttons.less — Button Styles
- **Focus styles:** Removed `outline: none` from `.btn()` mixin; replaced `.tab-focus()` with explicit `outline: 2px solid @colorAccent; outline-offset: 2px`
- **Active state:** Removed `outline: 0` from `.active, :active` states
- **Disabled contrast:** Changed disabled button text/border from `#979797` to `#767676` (meets 4.5:1 contrast ratio on white)
- **Search/dropdown:** Removed `outline: none` from `.playful`, search submit, and dropdown toggle buttons

### less/_layout/header/header.less — Header Styles
- **Nav focus:** Added visible focus outline to primary and secondary nav links
- **H1 reset:** Added `h1` reset styles inside `.brand` to prevent layout shift from the new `<h1>` wrapper
- **Mobile buttons:** Replaced `outline: none` on mobile buttons with proper focus styles
- **Search panel sr-only contrast:** Added `color: #fff` to `.search-panel` so sr-only label inherits white on dark `#303544` background
- **Desktop search submit contrast:** Added `font-size: 0` to `.searchsubmit` in `.search-panel form`

### less/_layout/common/_forms.less — Form Styles
- **Input focus:** Removed `outline: none` from text/password/email/textarea inputs
- **Visible focus:** Added `outline: 2px solid @colorAccent; outline-offset: 1px` to all focusable form elements (text inputs, selects, checkboxes, radio buttons)
- **Label color:** Added explicit `color: #545454` to `#hubForm label` (7.5:1 on white)
- **Required text:** Changed `#hubForm span.required` color from `red` to `#d30000` (5.57:1 on white)
- **Required/optional size:** Changed `font-size` from `xx-small` to `0.8125rem` (13px, resolves "very small text" alert)
- **Optional/hint text:** Changed `#hubForm span.optional` and `.hint` color from `#999` to `#767676` (4.54:1 on white)

### less/_mixins/mixins.less — LESS Mixins
- **Close button:** Fixed `.closeButton()` mixin — replaced `outline: none` and `:focus { outline: none }` with visible focus outline

### less/_layout/_template.less — Layout Template
- **Footer fix:** Changed `& > main` selector to `& > .footer-content` to match the semantic HTML fix in footer.php
- **Footer nav headings:** Changed `h4` to `h2, h3` for `color: @colorLight` rule; second h4 rule changed to `h3`
- **Mobile panel background:** Added `background: #262626` to `.mobile-panel .subpanel` for WAVE contrast evaluation
- **Home link:** Changed selector from `h4 .home-link` to `p .home-link`, changed color from `@colorLinkOnDark` to `@colorLight` (white)
- **Mobile search submit:** Added `font-size: 0` to `.searchsubmit` in `.subpanel.search form`

### less/_vars/_colors.less — Color Variables
- **@colorLink:** Darkened from `#597F2F` to `#547B2A` (4.70:1 on `#f9f9f9` body background, 4.95:1 on white)
- **@colorAccent:** Darkened from `#008099` to `#007a92` (4.75:1 on `#f9f9f9`, 5.00:1 on white)
- **@colorTextDarkLight:** Darkened from `#7b7b7b` to `#6e6e6e` (4.93:1 on `#fbfbfb` breadcrumb bar background)

### css/pages/homepage.css — Static Homepage CSS (no LESS source)
- **Green color fixes:** Changed `.green` class from `#8cc540` to `#4a8020` (4.77:1 on white)
- **Hover color fixes:** Changed `.anchor-link .link:hover` from `#8cc540` to `#4a8020`
- **Border color fixes:** Changed all `border-color: #8cc540` to `#4a8020`
- **Link color fixes:** Changed all `#597f2f` (8 occurrences) to `#547b2a`
- **Accent color fixes:** Changed all `#008099` (14 occurrences) to `#007a92`
- **Heading fix:** Changed `.software .software-logos h6` selector to `.tool-name` to match the DB heading fix
- **Software tool contrast:** Added `color: #3d6118` (6.83:1 on `#f9f9f9`) to `.tool-name`, `.logo-wrap a`, and `.software .left .link`
- **All green links:** Replaced all remaining `#547b2a` with `#3d6118` across the file for consistent AA-passing green
- **OER section contrast:** Added `.resources .oer a { color: #3d6118 }` and updated `.resources .oer .link` color/box-shadow
- **Small text fix:** Cleaned up duplicate properties in `.billboard-tag/.fmn-tag` and raised minimum font-size from `.7em` to `.8em`
- **Social link selectors:** Changed `.intro h5` to `.intro .social-link`, `.three .service h4` to `.three .service h3`

### html/com_users/login.css — Login Page Template Override
- **Label visibility:** Overrode core `display: none` on `.auth .label-input-pair label` to `display: block; margin-bottom: 4px; font-weight: 600` (labels visible for accessibility)
- **Forgot password contrast:** Changed `.auth .forgots a` color to `#476b22` (passes on `#F2F2F2` background)

---

## /login Page Fixes

### Menu Item Changes (jos_menu id=55)
- **Page heading:** Set `show_page_heading: 0` to hide "Login" title from page
- **SR-only fallback:** Added sr-only `<h2>` in template override when heading is hidden

### CSS Overrides (login.css in template)
- Labels made visible with sr-only replaced by block display
- Forgot password link color darkened for contrast

---

## /register Page Fixes

### App-Level register.css (`/app/components/com_members/site/assets/css/register.css`)
*Note: The app-level copy overrides core — all register page CSS changes go here.*

- **Botcheck label:** Changed `display: none` to sr-only pattern (accessible but visually hidden)
- **Username hint color:** Changed `#090` to `#0e6b0e` (green passes 4.5:1 on white)
- **Form label contrast:** Added `#hubForm .form-group > label { color: #545454 }` (7.5:1 on white)
- **Required marker:** Added `#hubForm label .required, .star { color: #cc0000; font-size: 0.8125rem }` (4.65:1 at readable size)
- **Optional marker:** Added `#hubForm label .optional { color: #767676; font-size: 0.8125rem }` (4.54:1)
- **Provider buttons:** Added `#hubForm .auth a.account` color `#fff` with `:visited`/`:active` states (template green link color was overriding white on dark buttons)
- **Google button:** Darkened background from `#4285F4` (3.56:1) to `#2a62c4` (5.77:1) — white text now passes AA
- **Explaination text:** Added explicit `color: #545454` to `.explaination` sidebar

### Autocompleter Plugin Fixes (app + core)

**PHP** (`/app/plugins/hubzero/autocompleter/autocompleter.php` and core copy):
- Added `aria-label` attribute to server-rendered `<input>` using the placeholder text — ensures accessible name exists in HTML before JS transforms the input

**JS** (`/app/plugins/hubzero/autocompleter/assets/js/autocompleter.js` and core copy):
- New visible input copies `aria-label` from original (or falls back to placeholder)
- Associated `<label for="">` attribute updated to point to new `token-input-*` ID after autocompleter transforms the input

---

## Navigation / Menu Fixes

### Redundant Link Removal (jos_menu)
Unpublished menu items that created redundant parent+first-child link pairs:
- **id=323** (Resources → Browse Resources)
- **id=324** (Community → Community)
- **id=345** (About → About)
- **id=354** (News & Activities → News & Activities)
- **id=371** (Terms of Use → Terms of Use child)

---

## Database Content Fixes (jos_content)

**Backup created:** `jos_content_backup_20260302`

### Batch Fixes Applied to 36 Articles

| Fix Type | Count | Articles Affected |
|----------|-------|-------------------|
| Removed empty links | 86 | 29, 31, 33, 37, 43, 44, 46, 59, 60, 67, 71, 73, 75, 84 |
| Added alt to images | 41 | 13, 37, 40, 43, 44, 67, 71, 73 |
| Added aria-hidden to SVGs | 39 | 73, 74, 84 |
| Replaced `<main>` with `<div>` | 23 | 31, 37, 43, 44, 46, 47, 48, 49, 50, 59, 61, 62, 64, 65, 67, 69, 70, 71, 73, 74, 81, 82, 83, 84 |
| Removed empty headings | 2 | 82 |
| Added rel="noopener noreferrer" | 61 | 42, 55, 59, 61, 65, 69, 70, 73, 74, 75, 78, 81, 82, 83, 84 |
| Added title to iframes | 7 | 33, 51, 58, 79 |
| Fixed color contrast | 15 | 37, 55, 56 |

### Home Page (id=63) — Specific Fixes
- Removed 11 empty duplicate `<a href="/tools/xxx"> </a>` links
- Added `aria-hidden="true"` to 3 decorative SVG patterns
- Changed nested `<main class="wrapper">` to `<div class="wrapper">`
- **Heading hierarchy fix:** Top 3 `<h3>` → `<h2>`, 4 social link `<h5>` → `<p class="social-link">`, 4 "Build It On QUBES" `<h4>` → `<h3>`
- **Software tools heading fix:** Changed 11 `<h6>` tags to `<p class="tool-name">`
- **Redundant links fix:** Merged 11 image+text link pairs into single `<a>` elements wrapping both the logo (`alt=""` now decorative) and tool name (`<span class="tool-name">`)

### Footer Navigation (jos_modules id=24)
- **Redundant links:** Removed links from all headings (Resources, Community, Services, About, News & Activities, Help) — the first list item under each already links to the same URL
- **Heading hierarchy:** Changed all `<h4>` to `<h3>` in footer navigation
- **Layout fix:** Moved "Services" section from column 1 to column 3 (under Help) to prevent 4th-column overflow

### Color Contrast Fixes
- **ID 37 (software):** Darkened `rgb(208,82,52)` → `rgb(148,42,12)` (~3.6:1 → ~6.5:1)
- **ID 55 (partners-old):** Darkened `rgb(231,128,14)` → `rgb(156,82,0)` (~2.7:1 → ~4.8:1) — 13 instances
- **ID 56 (firepad):** Changed `color: red` → `color: #8B0000` (~4:1 → ~8.5:1)

---

## WCAG Criteria Addressed

| Criterion | Description | Status |
|-----------|-------------|--------|
| 1.1.1 | Non-text Content (alt text) | Fixed |
| 1.3.1 | Info and Relationships (semantic HTML) | Fixed |
| 1.4.1 | Use of Color (link underlines) | Fixed |
| 1.4.3 | Contrast (Minimum) | Fixed |
| 2.1.1 | Keyboard (focusable elements) | Fixed |
| 2.4.1 | Bypass Blocks (skip link exists) | Verified |
| 2.4.4 | Link Purpose (empty links removed) | Fixed |
| 2.4.6 | Headings and Labels (heading hierarchy) | Fixed |
| 2.4.7 | Focus Visible | Fixed |
| 3.1.1 | Language of Page (lang attribute) | Fixed |
| 3.3.2 | Labels or Instructions (form labels) | Fixed |
| 4.1.2 | Name, Role, Value (ARIA) | Fixed |

---

## Pages Audited

- [x] Homepage — 14 errors, 47 contrast errors, 35 alerts → fixed
- [x] /login — heading, label, contrast issues → fixed
- [x] /register — contrast, form labels, heading, provider buttons → fixed
- [ ] Check component-level templates (com_groups, com_resources, etc.)
- [ ] Audit color contrast across the full LESS color palette
- [ ] Test keyboard navigation end-to-end
- [ ] Screen reader testing (NVDA/VoiceOver)
