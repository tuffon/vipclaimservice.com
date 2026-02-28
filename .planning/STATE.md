# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-02-27)

**Core value:** Generate qualified inbound leads by establishing VIP Claim Service as a credible, trustworthy authority in property claim advocacy
**Current focus:** Phase 6 — Trust & Credibility (Phase 5 complete)

## Current Position

Phase: 5 of 8 (Core Page Templates) — COMPLETE
Plan: 3/3 complete (05-01, 05-02, 05-03 all done)
Status: Phase 5 complete — ready for Phase 6
Last activity: 2026-02-28 — 05-03 checkpoint resolved (user approved visual verification); Phase 5 complete

Progress: ██████░░░░ 63% (Phase 5 complete: 3 plans; Phases 1–5 done: ~13 plans total)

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

### Pending Todos

None yet.

### Blockers/Concerns

- **Phase 7 research flag**: HubSpot embed API, GA4 setup patterns in 2026, and schema rich result eligibility need research before Phase 7 planning
- **Content dependency**: Firm must provide license numbers, real testimonials, results data, team photos, and association membership details before Phase 6 can complete
- **Phase 6 content**: page-testimonials.php has 6 placeholder testimonials — replace with real client quotes in Phase 6
- **Phase 6 content**: page-contact.php uses tel:+1XXXXXXXXXX placeholder — replace with real phone number in Phase 6

## Session Continuity

Last session: 2026-02-28T15:30:00Z (Phase 5 completion — 05-03 SUMMARY created)
Stopped at: Phase 5 complete — all 3 plans done; ready to begin Phase 6
Resume file: None — begin .planning/phases/06-trust-credibility/ (next phase)
