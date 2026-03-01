---
phase: 05-core-page-templates
verified: 2026-02-28T17:00:00Z
status: passed
score: 8/8 must-haves verified
re_verification:
  previous_status: gaps_found
  previous_score: 7/8
  gaps_closed:
    - "front-page.php testimonials now use name/location/claim_type keys matching testimonials-block.php signature (fixed in commit 0b80ae2)"
  gaps_remaining: []
  regressions: []
---

# Phase 5: Core Page Templates Verification Report

**Phase Goal:** All 8 core pages assembled from section library and live -- homepage through contact page, all navigable without errors
**Verified:** 2026-02-28T17:00:00Z
**Status:** passed
**Re-verification:** Yes -- after gap closure (commit 0b80ae2)

## Goal Achievement

### Observable Truths

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | front-page.php exists and composes sections via get_template_part() with no broken references | VERIFIED | 146 lines. All 8 section get_template_part() calls use correct paths. Testimonial items now pass name/location/claim_type keys matching testimonials-block.php signature (lines 98-113). Key mismatch gap closed in commit 0b80ae2. |
| 2 | All 8 core page template files exist | VERIFIED | front-page.php, page-about.php, page-our-process.php, page-testimonials.php, page-faq.php, page-services.php, page-areas-served.php, page-contact.php all present in root |
| 3 | page-services.php references services-grid section (auto-queries vip_service CPT) | VERIFIED | services-grid.php confirmed: WP_Query post_type=vip_service, posts_per_page=-1, the_permalink() links to CPT slugs |
| 4 | page-contact.php includes contact-form section with HubSpot container and click-to-call link | VERIFIED | contact-form.php renders .hs-embed-container with data-portal/data-form attrs; page-contact.php has explicit tel: click-to-call block |
| 5 | FAQ and Areas Served pages use the_content() for editor-managed content with CTA below | VERIFIED | page-faq.php: WP loop, the_content() inside .vip-faq-content, cta-banner below. page-areas-served.php: identical WP loop pattern, the_content() in .vip-container, cta-banner below |
| 6 | All templates include generate_do_attr(content) and generate_do_attr(main) wrappers | VERIFIED | All 8 files confirmed: content=1 main=1 each |
| 7 | inc/data-seed.php seeder is at v2.0 and seeds 7 interior pages | VERIFIED | Guard checks 2.0. 7 slugs confirmed: about, services, our-process, testimonials, faq, areas-served, contact. Loaded via require_once in functions.php |
| 8 | assets/css/sections.css contains .vip-page-header styles | VERIFIED | sections.css (732 lines): .vip-page-header, .vip-page-header__title, .vip-page-header__sub, .vip-faq-content h2, .vip-faq-content p all present using design-system custom properties |

**Score:** 8/8 truths verified

### Required Artifacts

| Artifact | Expected | Status | Details |
|----------|----------|--------|---------|
| `front-page.php` | Homepage composing 8 sections | VERIFIED | 146 lines, substantive. All 8 section get_template_part() calls use correct file paths. Testimonials pass name/location/claim_type -- gap closed. |
| `page-about.php` | About page, 5 sections | VERIFIED | 81 lines. value-prop, outcome-contrast, fee-transparency, recognition (empty array, renders nothing per SECT-12 guard), cta-banner. GP wrappers present. |
| `page-our-process.php` | Our Process, 3 sections | VERIFIED | 79 lines. process-steps (4 steps), fee-transparency, cta-banner. GP wrappers present. |
| `page-testimonials.php` | Testimonials, 6 items + CTA | VERIFIED | 89 lines. testimonials-block with 6 items using correct name/location/claim_type keys, cta-banner. GP wrappers present. |
| `page-faq.php` | FAQ with the_content() + CTA | VERIFIED | 55 lines. WP loop, the_content() in .vip-faq-content, cta-banner. GP wrappers present. |
| `page-services.php` | Services grid auto-query + CTA | VERIFIED | 59 lines. services-grid (headline empty), fee-transparency, cta-banner. GP wrappers present. |
| `page-areas-served.php` | Areas Served with the_content() + CTA | VERIFIED | 53 lines. WP loop, the_content() in .vip-container, cta-banner. GP wrappers present. |
| `page-contact.php` | Contact form + click-to-call + CTA | VERIFIED | 77 lines. contact-form (empty HubSpot IDs), inline click-to-call block, fee-transparency, cta-banner with phone CTA. GP wrappers present. |
| `inc/data-seed.php` | v2.0 seeder, 7 interior pages | VERIFIED | 191 lines. Guard at 2.0, 7 interior pages, idempotency via get_page_by_path(). Wired via require_once in functions.php. |
| `assets/css/sections.css` | .vip-page-header styles present | VERIFIED | 732 lines. .vip-page-header + __title + __sub + .vip-faq-content styles present. Enqueued as vip-sections in functions.php. |
| `template-parts/sections/services-grid.php` | WP_Query vip_service CPT, permalink output | VERIFIED | WP_Query post_type=vip_service, the_permalink() links cards, wp_reset_postdata() called. |
| `template-parts/sections/contact-form.php` | HubSpot .hs-embed-container with data attrs | VERIFIED | .hs-embed-container with data-portal and data-form attrs, both esc_attr() escaped. |
| `template-parts/sections/testimonials-block.php` | Reads name/location/claim_type keys | VERIFIED | Lines 42-44 read name, location, claim_type from each testimonial array. Does NOT read attribution. |

### Key Link Verification

| From | To | Via | Status | Details |
|------|----|-----|--------|---------|
| front-page.php | template-parts/sections/hero.php | get_template_part() | WIRED | Path resolves, $args keys match hero.php signature |
| front-page.php | template-parts/sections/testimonials-block.php | get_template_part() | WIRED | $args testimonials items now use name/location/claim_type keys (commit 0b80ae2). testimonials-block.php reads those exact keys at lines 42-44. Cite elements will render. |
| page-testimonials.php | template-parts/sections/testimonials-block.php | get_template_part() | WIRED | $args uses correct name/location/claim_type keys, confirmed by file read |
| page-services.php | template-parts/sections/services-grid.php | get_template_part() | WIRED | services-grid auto-queries vip_service CPT, outputs the_permalink() per card |
| page-contact.php | template-parts/sections/contact-form.php | get_template_part() | WIRED | HubSpot portal/form ID attrs pass through esc_attr(). Click-to-call is inline in page-contact.php per design. |
| page-faq.php | the_content() | WP post loop | WIRED | have_posts()/the_post() wraps the_content() inside .vip-faq-content |
| page-areas-served.php | the_content() | WP post loop | WIRED | have_posts()/the_post() wraps the_content() inside .vip-container |
| inc/data-seed.php | WordPress DB (7 pages) | wp_insert_post() | WIRED | Loaded via require_once in functions.php; add_action init vip_seed_content 100 |
| functions.php | assets/css/sections.css | wp_enqueue_style(vip-sections) | WIRED | Enqueued with vip-global-components as dependency; child-style depends on vip-sections |

### Requirements Coverage

| Requirement | Status | Blocking Issue |
|-------------|--------|----------------|
| front-page.php exists and composes sections via get_template_part() with no broken references | SATISFIED | Gap closed: attribution key mismatch fixed in commit 0b80ae2 |
| All 8 core page template files exist | SATISFIED | All 8 files confirmed in root |
| page-services.php references services-grid section (auto-queries vip_service CPT) | SATISFIED | Confirmed in services-grid.php |
| page-contact.php includes contact-form section with HubSpot container and click-to-call link | SATISFIED | Both confirmed present and wired |
| FAQ and Areas Served use the_content() for editor-managed content with CTA below | SATISFIED | Both templates confirmed |
| All templates include generate_do_attr(content) and generate_do_attr(main) | SATISFIED | All 8 confirmed 1:1 |
| inc/data-seed.php seeder at v2.0 seeds 7 interior pages | SATISFIED | Confirmed version guard, 7 slugs, require_once wiring |
| assets/css/sections.css contains .vip-page-header styles | SATISFIED | .vip-page-header, __title, __sub, .vip-faq-content confirmed present |

### Anti-Patterns Found

| File | Line | Pattern | Severity | Impact |
|------|------|---------|----------|--------|
| page-testimonials.php | 5 (docblock) | Static placeholder testimonials note | Info | Expected -- Phase 6 replaces with real client testimonials |
| page-contact.php | 5-6 (docblock) | HubSpot IDs empty, phone placeholder | Info | Expected -- Phase 7 wires HubSpot SDK, Phase 6 sets real phone number |

The previous blocker (front-page.php lines 96-107: wrong attribution key) has been resolved. No blocker anti-patterns remain.

### Human Verification Required

#### 1. Homepage Testimonial Attribution

**Test:** Load the homepage in a browser, scroll to the testimonials section.
**Expected:** Each testimonial card shows name (e.g. Sarah M.), city, and claim type below the blockquote.
**Why human:** The cite element renders valid HTML regardless of content -- only human inspection confirms name, location, and claim type text is visually present.

#### 2. Services Grid CPT Links

**Test:** Load /services/ and click a service card Learn More link.
**Expected:** Navigates to the vip_service CPT single URL and single-vip_service.php renders without error.
**Why human:** Permalink structure depends on WordPress CPT registration and Reading Settings, not statically verifiable from code.

#### 3. FAQ and Areas Served Editor Content

**Test:** Load /faq/ and /areas-served/ in a browser.
**Expected:** Page renders the dark page-header band, then the post block editor content, then the CTA banner. No duplicate header or raw PHP visible.
**Why human:** the_content() output depends on what is stored in the WordPress database for those pages.

### Re-Verification Summary

One gap was identified in the initial verification (2026-02-28T23:53:37Z): front-page.php passed a single attribution key per testimonial item, but testimonials-block.php reads only name, location, and claim_type. The mismatch caused all three homepage testimonial cite elements to render empty.

Commit 0b80ae2 (fix(05-01): correct testimonial args keys in front-page.php) resolved this by splitting each of the three testimonial items from a combined attribution string into separate name, location, and claim_type keys. The fix is confirmed at three levels:

- **Exists:** front-page.php line 98 name => Sarah M., line 99 location => Philadelphia, line 100 claim_type => Water Damage Claim (and equivalent for James R. / Linda K.)
- **Template match:** testimonials-block.php lines 42-44 read $testimonial[name], $testimonial[location], $testimonial[claim_type] -- exact match
- **Commit scope:** Commit 0b80ae2 touches only front-page.php (1 file, 18 insertions/deletions), confirming no unintended regressions

All 7 previously verified must-haves pass regression check (no files outside front-page.php were modified by the gap-fix commit). Phase 5 goal is fully achieved.

---

_Initial verification: 2026-02-28T23:53:37Z_
_Re-verification: 2026-02-28T17:00:00Z_
_Verifier: Claude (gsd-verifier)_
