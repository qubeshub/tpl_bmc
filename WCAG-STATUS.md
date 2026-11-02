# WCAG 2.1 AA Compliance Status

**Site:** QUBESHub (qubeshub.org)
**Template:** BMC
**Standard:** WCAG 2.1 Level AA
**Scanner:** axe-core 4.10.3 via Selenium/Chromium headless
**Last scan:** April 13, 2026 — 200 pages scanned
**Score:** 190/200 pages clean (95%), 19 remaining issues (down from 825)

## Summary of Remediation

A comprehensive accessibility audit was performed using automated axe-core scanning
across 200-300 pages. Issues were fixed in template CSS/LESS, PHP templates, group
template files, and database-stored user content. All CSS changes are in the template
layer; core CSS was not modified.

### Results by scan iteration

| Scan | Pages | Issues | Clean | Reduction |
|------|-------|--------|-------|-----------|
| Initial baseline | 100 | 825 | 21% | — |
| After template fixes | 200 | 168 | 83% | 80% |
| After DB content fixes | 200 | 105 | 84% | 87% |
| After group CSS fixes | 200 | 64 | 88% | 92% |
| After bulk group fixes | 200 | 30 | 92% | 96% |
| After all fixes | 200 | 19 | 95% | 97.7% |

## Fixes Applied

### Color Contrast (WCAG 1.4.3)

**Template LESS/CSS** (all in `app/templates/bmc/`):
- `less/_general/general.less` — blockquote color `#888` → `#595959`
- `less/_layout/common/_generic_hub_elements.less` — entry details, item counts,
  activity text, metadata icons, blog entry-meta, resource metadata, usage labels,
  notice close button sr-only pattern
- `less/_layout/common/_item_listings.less` and `.css` — listing details and
  metadata `#999` → `#767676`
- `less/_layout/common/_forms.css` — form hints `#999` → `#767676`
- `less/_layout/_comments.less` — comment timestamps
- `less/_layout/footer.less` and `.css` — footer text
- `less/_vars/_colors.less` — site link color `#547B2A` → `#4A6E24` (passes on
  `#f1f1f1` backgrounds)
- `less/_vars/vars.less` — tab background `#b5b5b5` → `#767676`
- `css/pages/community.css` and 8 other page CSS files — link color `#597f2f` → `#4a6e24`
- `html/mod_notices/mod_notices.css` — notice bar background `#f36d06` → `#c24e00`,
  close button `rgba(0,0,0,0.25)` overlay for contrast

**App component CSS overrides:**
- `app/components/com_groups/site/assets/css/groups.css` — toolbar spans `#aaa` → `#767676`,
  content headers `#777` → `#595959`, group-info opacity removed (was causing
  `#444` to compute as `#777` at 0.7 opacity), group alias, group meta colors
- `app/components/com_publications/site/assets/css/browse.css` — search label styling

**Group template CSS** (per-group `app/site/groups/*/template/`):
- Footer link color `#8bc240` → `#b5e076` with `text-decoration: underline` (all supergroups)
- `#999`, `#777`, `#aaa` text colors replaced in all group main.css files
- Bioquest (1119): nav green `#358c64` → `#2d7a56`
- Coursesource (2745): badge blue `rgb(67,150,70)` → `rgb(53,122,56)` in publications.css
- Ocelots (2658): Gala button `rgb(67,150,70)` → `rgb(53,122,56)` in publications.css

**Group template CSS — link underlines for WCAG 1.4.1:**
- `app/templates/bmc/css/group.css` — added underline rules for links in text blocks
  (`p a, li a, td a, dd a, h1-h6 a, span a, div a`) with exclusions for nav elements
- All per-group main.css files — same underline rules appended

### Image Alt Text (WCAG 1.1.1)

**Template fixes:**
- `app/components/com_publications/site/views/browse/tmpl/_card.php` — publication
  card images: added `alt` from publication title
- `app/templates/bmc/super/includes/header.php` — supergroup header logo: added
  `alt` from group description
- All per-group `template/includes/header.php` files (235 files) — same fix
- `app/components/com_publications/site/views/oer/tmpl/oer.php` — decorative images
- `app/site/groups/2745/template/includes/course-menu.php` — CourseSource logo

**Database content:**
- 909 group page versions: empty `alt=""` replaced with descriptive text derived
  from image filename
- 17 resource `fulltxt` fields: same treatment
- ImageJ (442), Mesquite (450): logo alt text added
- pplane (342): equation image alt from `data-equation` attribute

**Core PHP:**
- `core/plugins/editors/ckeditor/assets/plugins/hubzeroequation/dialogs/equation.js` —
  equation plugin now sets `alt` attribute from equation source on generated images

### Form Labels (WCAG 1.3.1, 4.1.2)

- `app/components/com_publications/site/views/browse/tmpl/default.php` — search
  `<h5>` replaced with `<label for="search">`
- `app/components/com_members/site/views/credentials/tmpl/remind.php` — added
  `id="email"` to match existing `<label for="email">`
- `app/components/com_members/site/views/credentials/tmpl/reset.php` — added
  `id="username"` to match existing `<label for="username">`
- CMS content articles (jos_content): added `<label>` to search forms on
  /community and /resources pages

### Link Accessible Names (WCAG 2.4.4)

- `app/components/com_publications/site/views/publications/tmpl/intro.php` — modal
  info link: added `aria-label`
- `app/components/com_fmns/site/views/fmns/tmpl/intro.php` — FMN anchor navigation
  links: added `aria-label` attributes
- All supergroup footer templates — NSF SVG icon link: added
  `aria-label="National Science Foundation"`
- `core/components/com_groups/site/views/pages/tmpl/_view.php` — don't render empty
  `<a>` for user ID 0, show plain text instead

**Database content:**
- Group page versions: empty links to nsf.gov fixed with "NSF" text
- Group page versions: images with `alt=""` inside links given descriptive alt text

### Frame Titles (WCAG 4.1.2)

**Database content:**
- 70 group page versions: YouTube, Vimeo, Google Maps, and dataviewer iframes
  given `title` attribute
- NEON overview: `[[Video()]]` macro call updated with `title` parameter

### List Structure (WCAG 1.3.1)

- `app/site/groups/2745/template/html/com_publications/view/default.php` — nested
  `<ul>` wrapped in `<li>` for valid list structure
- 39 publication versions: removed Google Docs `role="presentation"` artifact from
  `<li>` elements

### ARIA (WCAG 4.1.2)

- `app/plugins/content/qubesmacros/publications.php` — tag wrapper `<div>` given
  `role="group"` to validate `aria-label` attribute
- CMS content articles: removed invalid `role="software"` from content wrappers

### Spam Content Removed

During the accessibility audit, SEO spam was discovered in the collections system.
10 spam accounts were blocked and all spam content removed (42 collection items,
26 collections, 22 assets, 14 posts, 43 activity log entries). Spam patterns:
"Buy Verified [Binance/PayPal/LinkedIn] Account" from domains egpva.com,
usasafebiz.com, digitalusapro, textfrees.us.

## Remaining Issues (19)

| Rule | Count | Pages | Nature |
|------|-------|-------|--------|
| color-contrast | 11 | 3 | Group-specific dark themes where template overrides don't apply |
| label | 3 | 3 | `#rsearch` on /software pages — label exists but axe flags it |
| link-in-text-block | 2 | 2 | "Purdue" links in supergroup footers |
| link-name | 1 | 1 | Runtime-rendered empty member link (template fix deployed) |
| frame-title | 1 | 1 | NEON video macro iframe — wiki parser limitation |
| scrollable-region-focusable | 1 | 1 | Wide table in CourseSource publication content |

## Scanner Configuration

The axe-core scanner is installed at `~/axescan/axescan.py`. Usage:

```bash
python3 ~/axescan/axescan.py --max-pages 200 https://qubeshub.org/
python3 ~/axescan/axescan.py --max-pages 50 --include-path /groups https://qubeshub.org/
```

Reports are saved to `~/axescan/reports/` as HTML and JSON.

## Database Backups

Content fixes required database modifications. Backups were created before each batch:

- `jos_xgroups_pages_versions_a11y_backup_20260412_181056`
- `jos_resources_a11y_backup_20260412_181056`
- `jos_wiki_pages_a11y_backup_20260412_181056`
- `jos_content_a11y_backup_20260412_181056`
- `jos_xgroups_pages_versions_a11y2_backup_20260413_034758`
- `jos_resources_a11y2_backup_20260413_034758`
- `jos_publication_versions_a11y2_backup_20260413_034758`
- `jos_*_spam_backup_20260412_193559` (spam cleanup backups)
