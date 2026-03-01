# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-02-27)

**Core value:** Generate qualified inbound leads by establishing VIP Claim Service as a credible, trustworthy authority in property claim advocacy
**Current focus:** Execution complete — all roadmap phases delivered

## Current Position

Phase: 8 of 8 (Technical Polish & Launch Prep) — COMPLETE
Plan: 4/4 complete (08-01 through 08-04 complete)
Status: Phase 8 completed with approved checkpoint; project execution complete pending manual launch checklist items
Last activity: 2026-03-01 — Phase 8 closed (08-04 checkpoint approved)

Progress: ██████████ 100% (Phases 1–8 complete)

## Performance Metrics

**Velocity:**
- Total plans completed: 10
- Average duration: ~28 min
- Total execution time: ~4.6 hours

**By Phase:**

| Phase | Plans | Total | Avg/Plan |
|-------|-------|-------|----------|
| 1. Dev Environment & Theme Foundation | 2 | ~95 min | ~47 min |
| 2. Global Components | 3 | ~70 min | ~23 min |
| 3. Content Architecture & CPT | 3 | ~95 min | ~32 min |
| 4. Modular Section Library | 1 | ~2 min | ~2 min |
| 5. Core Page Templates | 3 | ~55 min | ~18 min |

**Recent Trend:**
- Last 5 plans: 03-03, 05-01, 05-02, 05-03
- Trend: Accelerating

## Accumulated Context

### Decisions

Decisions are logged in PROJECT.md Key Decisions table.
Recent decisions affecting current work:

- **Scope**: TRST-07 (case studies) = template built in Phase 6; content published when firm provides narratives — not a launch blocker
- **Scope**: Static testimonials (TRST-02, PAGE-05) are block content; Testimonials CPT is deferred v2 — these are distinct and must not be conflated
- **Architecture**: No page builders; modular PHP template parts with `$args` composed in page templates
- **Architecture**: CSS custom properties override GP's own design tokens at `:root` — no `!important` battles except for HubSpot form overrides
- **Architecture**: `vip_service` CPT URL structure (`/services/{slug}/`) locked before any content creation — changing after launch is painful
- **Foundation**: Child theme scaffold + LocalWP activation path established; project root is linked into LocalWP via junction
- **Design System**: GP-compatible token overrides (`--base*`, `--contrast*`, `--accent`) and typography layer (`design-system.css`, `typography.css`) are in place
- **Global Components**: Alert bar, trust bar, nav CTA/phone styling, footer dark theme, and admin toggle workflow are configured and verified
- **Content Architecture**: `vip_service` CPT + `vip_service_type` taxonomy seeded with 6 service posts; blog index at `/blog/` and category archives now working
- **Phase 5**: Homepage (front-page.php) composes 8 sections; process steps copy matches single-vip_service.php for brand consistency; seeder versioned at '2.0'
- **Phase 5**: .vip-page-header in sections.css (not global-components.css) — it is a section-level pattern, not global chrome
- **Phase 5 (05-02)**: Testimonial $args use `name`, `location`, `claim_type` keys (not combined `attribution`) — matches testimonials-block.php template signature
- **Phase 5 (05-02)**: FAQ page uses the_content() — editor-managed Q&A content requires no code changes to add/update
- **Phase 5 (05-02)**: recognition section on About page intentionally passed empty items array — SECT-12 guard renders nothing with no orphan markup
- **Phase 5 (05-03)**: GP child theme page templates must call generate_do_attr('content') and generate_do_attr('main') — GP .site-content has display:flex and requires these attributes for correct layout
- **Phase 5 (05-03)**: page-contact.php HubSpot IDs left empty (wired Phase 7); tel: placeholder updated Phase 6
- **Phase 5 (05-03)**: page-services.php passes empty headline to services-grid — 6 CPT cards are self-labeling
- **Phase 5 (05-03)**: page-areas-served.php uses the_content() — geographic copy is editor-managed
- **Phase 7 (07-01)**: HubSpot tracking: `//js.hs-scripts.com/{id}.js` (async defer); Form SDK v2: `//js.hsforms.net/forms/embed/v2.js` with hbspt.forms.create() — all conditional on non-empty constants
- **Phase 7 (07-02)**: FAQPage schema implemented for content crawling — Google restricted rich results for standard business sites (2023); Review schema intentionally omitted (first-party reviews not eligible for rich results per Google 2023 policy)
- **Phase 7 (07-03)**: GTM head snippet via wp_head priority 1; noscript via wp_body_open (GP supports this hook); GA4 configured inside GTM — no separate GA4 snippet needed in theme
- **Phase 7**: All integration IDs (HubSpot portal/form, GTM container, Maps embed URL, GBP URL) are empty string constants in inc/setup.php — code wired but dormant until client provides real values
- **Phase 8 (08-01)**: Google Fonts preconnect hints at wp_head priority 1; wp_head cleanup (emoji, wlwmanifest, rsd_link, shortlink, wp_generator) via after_setup_theme
- **Phase 8 (08-02)**: CSP intentionally omitted from .htaccess (HubSpot/GTM/GA4/Fonts require complex allowlists); HSTS included but commented — enable only after SSL confirmed
- **Phase 8 (08-03)**: Skip nav targets #main (GP's native main element ID); :focus-visible ring uses var(--color-gold) at 3px offset; blog thumbnails already have lazy loading via WP 5.5+ built-in
- **Phase 8 (08-04)**: WordPress built-in sitemap (/wp-sitemap.xml); users sitemap provider excluded; robots_txt filter adds Sitemap: directive only when site is public (prevents dev leakage)
- **Phase 8**: WebP requires server-side ImageMagick or a plugin — not implementable in pure theme code; DISALLOW_FILE_EDIT must go in wp-config.php (documented as pre-launch checklist item)

### Pending Todos

None yet.

### Blockers/Concerns

- **Content dependency**: Firm must provide license numbers, real testimonials, results data, team photos, and association membership details before Phase 6 can complete
- **Integration dependency**: Phase 7 constants in `inc/setup.php` remain placeholders until real HubSpot/GTM/Maps/GBP IDs are provided

## Session Continuity

Last session: 2026-03-01 (Phase 8 execution complete)
Stopped at: All planned phases complete; proceed with manual launch checklist and deployment prep
Resume file: None — optional next step is $gsd-audit-milestone
