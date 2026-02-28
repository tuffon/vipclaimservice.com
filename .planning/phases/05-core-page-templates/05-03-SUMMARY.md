---
phase: 05-core-page-templates
plan: 03
subsystem: ui
tags: [wordpress, php, template-parts, get_template_part, hubspot, cpt]

# Dependency graph
requires:
  - phase: 05-01
    provides: front-page.php, seeder v2.0, sections.css page-header styles, GP wrapper fix
  - phase: 05-02
    provides: page-about.php, page-our-process.php, page-testimonials.php, page-faq.php
  - phase: 04-modular-section-library
    provides: all 12 section template parts consumed here
provides:
  - page-services.php (services-grid auto-querying vip_service CPT, fee-transparency, cta-banner)
  - page-areas-served.php (page-header, the_content(), cta-banner)
  - page-contact.php (contact-form HubSpot container, click-to-call, fee-transparency, cta-banner)
  - Complete 8-page template set — all core site pages covered
affects: [06-trust-credibility, 07-analytics-integrations, phase-6-content-population]

# Tech tracking
tech-stack:
  added: []
  patterns:
    - "Page template GP wrapper pattern: generate_do_attr('content'/'main') required for GP flex layout"
    - "HubSpot embed pattern: empty portal/form ID placeholders in contact-form $args — wired in Phase 7"
    - "Geographic content pattern: page-areas-served uses the_content() for editor-managed copy"
    - "Services page: empty headline $arg to services-grid — cards self-label, no redundant heading"

key-files:
  created:
    - page-services.php
    - page-areas-served.php
    - page-contact.php
  modified: []

key-decisions:
  - "page-contact.php uses placeholder tel:+1XXXXXXXXXX — real number inserted in Phase 6"
  - "HubSpot portal/form IDs left empty in page-contact.php — wired via Phase 7 script enqueue"
  - "page-services.php passes empty headline to services-grid — 6 CPT cards are self-explanatory"
  - "page-areas-served.php uses the_content() for geographic copy — editor-managed, no code changes needed to update"

patterns-established:
  - "Contact page pattern: form section → click-to-call block → fee transparency → CTA (conversion funnel order)"
  - "Areas Served pattern: page-header → the_content() in vip-container → cta-banner (editor-managed geo content)"

# Metrics
duration: ~35min (including post-checkpoint GP fix session)
completed: 2026-02-28
---

# Phase 5 Plan 03: Services, Areas Served, Contact Templates Summary

**Three remaining page templates (Services, Areas-Served, Contact) created, completing the full 8-page WordPress template set with GP flex wrapper fix applied across all templates**

## Performance

- **Duration:** ~35 min (tasks executed at 01:20 UTC; GP fix applied at 15:25 UTC after checkpoint)
- **Started:** 2026-02-28T01:20:17Z
- **Completed:** 2026-02-28T15:27:57Z
- **Tasks:** 3 (Task 1 auto, Task 2 auto, Task 3 checkpoint — resolved via user approval)
- **Files modified:** 3 created + post-checkpoint fixes to all 8 templates (committed separately)

## Accomplishments

- page-services.php: composes services-grid (auto-queries all 6 vip_service CPT posts), fee-transparency, and cta-banner with a clean dark page-header
- page-areas-served.php: page-header + the_content() in .vip-container + cta-banner — geographic copy fully editor-managed
- page-contact.php: full conversion funnel — HubSpot embed container (Phase 7 IDs), click-to-call link, fee-transparency, CTA banner with phone override
- All 8 core page templates exist and are visually confirmed working in local WordPress (user approval at checkpoint)

## Task Commits

Each task was committed atomically:

1. **Task 1: Create page-services.php and page-areas-served.php** - `96ad310` (feat)
2. **Task 2: Create page-contact.php** - `3ed944f` (feat)
3. **Task 3: Visual verification checkpoint** - resolved via user approval (no commit — checkpoint only)

**Post-checkpoint fixes (applied during GP layout debugging, committed before checkpoint resolution):**

- **GP wrapper fix** - `9ff5dd9` — Added `generate_do_attr('content')` / `generate_do_attr('main')` to all 8 templates; GP `.site-content` uses `display:flex` and requires these attributes for correct layout
- **Syntax fix** - `e3b448a` — Missing `?>` before `</main>` in front-page.php (introduced during GP wrapper fix)

**Plan metadata:** committed with this SUMMARY

## Files Created/Modified

- `page-services.php` — Services overview: page-header, services-grid (empty headline), fee-transparency, cta-banner
- `page-areas-served.php` — Areas Served: page-header, the_content() in .vip-container, cta-banner
- `page-contact.php` — Contact: page-header, contact-form (empty HubSpot IDs), click-to-call block, fee-transparency, cta-banner with phone CTA override

## Decisions Made

- `page-contact.php` uses `tel:+1XXXXXXXXXX` placeholder — real phone number inserted in Phase 6 content population
- HubSpot `hubspot_portal_id` and `hubspot_form_id` left as empty strings — Phase 7 wires the SDK and populates these values
- `page-services.php` passes `'headline' => ''` to services-grid — the 6 CPT cards are self-labeling; a redundant section heading would be visually noisy
- `page-areas-served.php` uses `the_content()` — geographic service area copy updates without any code changes

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] GP flex layout fix applied to all 8 page templates**

- **Found during:** Post-Task 2 visual verification (checkpoint review)
- **Issue:** GeneratePress `.site-content` has `display:flex` — page templates must call `generate_do_attr('content')` on the content wrapper `<div>` and `generate_do_attr('main')` on `<main>` for GP to inject its layout attributes. Without these, the flex container did not size the main content area correctly.
- **Fix:** Added `<?php generate_do_attr('content'); ?>` and `<?php generate_do_attr('main'); ?>` to all 8 page templates (front-page.php, page-about.php, page-our-process.php, page-testimonials.php, page-faq.php, page-services.php, page-areas-served.php, page-contact.php)
- **Files modified:** All 8 page template files
- **Verification:** User visually confirmed all 8 pages render correctly in local WP at checkpoint
- **Committed in:** `9ff5dd9`

**2. [Rule 1 - Bug] Missing PHP closing tag in front-page.php**

- **Found during:** GP wrapper fix application
- **Issue:** During GP wrapper fix edits to front-page.php, the `?>` closing tag before `</main>` was dropped, causing a PHP parse error on the homepage
- **Fix:** Restored the missing `?>` before `</main>`
- **Files modified:** front-page.php
- **Verification:** Homepage loaded without PHP error after fix
- **Committed in:** `e3b448a`

---

**Total deviations:** 2 auto-fixed (2 bugs)
**Impact on plan:** Both fixes were necessary for correct rendering. The GP wrapper fix affects all 8 templates but is a single structural pattern — not scope creep. The syntax fix is a direct consequence of the wrapper fix edits.

## Authentication Gates

None — no external service authentication required during this plan.

## Issues Encountered

The GP `generate_do_attr()` requirement was not documented in the plan. GeneratePress child themes that define their own page templates must replicate this pattern or GP's flex layout does not engage. This is now documented in the pattern registry (see `patterns-established` in frontmatter) for all future custom templates in Phase 6+.

## User Setup Required

None — no external service configuration required.

## Next Phase Readiness

- All 8 core page templates exist and are visually verified working
- Phase 5 is complete — all 3 plans (05-01, 05-02, 05-03) done
- Phase 6 (Trust & Credibility) can proceed immediately
- Content dependency: Firm must provide real testimonials, license numbers, team photos, and association membership details before Phase 6 can fully complete
- HubSpot portal/form IDs: Phase 7 concern — placeholders in place in page-contact.php

---
*Phase: 05-core-page-templates*
*Completed: 2026-02-28*
