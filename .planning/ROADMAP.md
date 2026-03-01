# Roadmap: VIP Claim Service — Marketing Website

## Milestones

- ✅ **v1.0 MVP** — Phases 1–8 (shipped 2026-03-01) → [archive](.planning/milestones/v1.0-ROADMAP.md)
- 🔄 **v1.1 Brand Authority Consolidation** — Phases 9–12 (in progress)

## Phases

<details>
<summary>✅ v1.0 MVP (Phases 1–8) — SHIPPED 2026-03-01</summary>

- [x] Phase 1: Dev Environment & Theme Foundation (2/2 plans) — completed 2026-02-28
- [x] Phase 2: Global Components (3/3 plans) — completed 2026-02-28
- [x] Phase 3: Content Architecture & CPT (3/3 plans) — completed 2026-02-28
- [x] Phase 4: Modular Section Library (1 plan, consolidated) — completed 2026-02-28
- [x] Phase 5: Core Page Templates (3/3 plans) — completed 2026-02-28
- [x] Phase 6: Trust & Conversion Implementation (4/4 plans) — completed 2026-03-01
- [x] Phase 7: Integrations (3/3 plans) — completed 2026-03-01
- [x] Phase 8: Technical Polish & Launch Prep (4/4 plans) — completed 2026-03-01

Full details: [milestones/v1.0-ROADMAP.md](milestones/v1.0-ROADMAP.md)

</details>

---

## v1.1 Brand Authority Consolidation

- [x] Phase 9: Structural Correction
- [ ] Phase 10: Color Theme System + Deferred Palette Decision
- [ ] Phase 11: Hero & Header
- [ ] Phase 12: Design Elevation + Visual Restraint

---

### Phase 9: Structural Correction

**Goal:** Fix all layout, spacing, and contrast failures so the site is visually coherent and accessible before any visual design evolution begins.

**Requirements:** STRUCT-01, STRUCT-02, STRUCT-03, STRUCT-04, STRUCT-05, STRUCT-06, STRUCT-07, STRUCT-08, STRUCT-09, STRUCT-10

**Success Criteria:**
1. All page sections centered within 1200px max-width container — no content bleeds outside container bounds at any viewport width
2. Section padding uniformly 80px top/bottom desktop / 48px top/bottom mobile across all sections (full-bleed CTA banners explicitly exempted per STRUCT-10)
3. No white-on-white or low-contrast text at rest on any page — all body text legible without hover or interaction
4. Gold CTA button text contrast ratio ≥ 4.5:1 verified against button background at rest
5. H1/H2 headings measurably larger than body text at ≥ 1.618× scale ratio; headline zone hierarchy is visually dominant

**Plans:** 2/2

Plans:
- [x] 09-01: Structural baseline fixes (tokens + layout constraints)
- [x] 09-02: Heading scale + contrast documentation + visual checkpoint

---

### Phase 10: Color Theme System + Decision Gate

**Goal:** Implement 3 CSS palette variants and a dev-only theme switcher, then select and document the winning palette before Phase 11 can begin.

**Requirements:** THEME-01, THEME-02, THEME-03, THEME-04, THEME-05, THEME-06, THEME-07, THEME-08, THEME-09, THEME-10, THEME-11, THEME-12, THEME-13, THEME-14

**Success Criteria:**
1. Three `data-theme` variants (`charcoal-bold`, `oxide-red`, `deep-navy`) render correctly on homepage, a service page, and contact page from a single compiled stylesheet — no duplicate CSS blocks
2. Floating dev switcher toggles palettes without page reload and persists choice in localStorage
3. Switcher is hidden in production and on viewports below 768px; does not overlap any primary CTA button at any scroll position
4. All three variants pass WCAG AA contrast (≥ 4.5:1 text, ≥ 3:1 UI components) with no accessibility regressions
5. One palette selected, documented in STATE.md with articulated rationale — Phase 11 does not start until this record exists

**DECISION NOTE:** Palette selection is deferred. Phase 11 is explicitly unblocked by user directive and may proceed before final palette lock.

**Plans:** 2/4 (decision deferred)

Plans:
- [x] 10-01: CSS palette variants (`charcoal-bold`, `oxide-red`, `deep-navy`)
- [x] 10-02: Admin-only dev theme switcher with localStorage persistence
- [ ] 10-03: WCAG audit + palette decision gate (selection deferred)
- [ ] 10-04: Microcopy tone alignment audit (depends on selected palette)

---

### Phase 11: Hero & Header

**Goal:** Replace the flat hero with a full-viewport editorial photo hero and implement a transparent-to-solid scroll header with all specified behaviors.

**Requirements:** HERO-01, HERO-02, HERO-03, HERO-04, HERO-05, HERO-06, HERO-07, HERO-08, HERO-09, HERO-10, HERO-11

**Prerequisites:** Phase 10 implementation baseline complete (palette decision may remain deferred)

**Success Criteria:**
1. Hero is full-viewport height with ≤200kb optimized WebP editorial stock photo and dark overlay — headline and CTA legible at all viewport widths
2. Header is fully transparent with light nav text over the hero photo at page-top; transitions to solid brand color at 40px scroll via `.is-scrolled` class toggle (200ms ease, `0 2px 8px rgba(0,0,0,0.15)` shadow) — vanilla JS IIFE only
3. Header maintains exactly 88px height in both transparent and solid states — no shrink-on-scroll at any scroll position
4. Vertical "Our Services" anchor button renders at correct rotation (90°), thin stroke, uppercase, letter-spaced, and anchors to services section correctly
5. LCP measured before and after hero redesign — phase does not close if LCP worsens >300ms without image optimization or approach revision

**Plans:** TBD — run `/gsd:plan-phase 11`

---

### Phase 12: Design Elevation + Visual Restraint

**Goal:** Apply a disciplined typographic system, consistent section rhythm, refined button hierarchy, conversion-optimized CTA placement, and visual restraint rules across all pages.

**Requirements:** ELEV-01, ELEV-02, ELEV-03, ELEV-04, ELEV-05, ELEV-06, ELEV-07, ELEV-08, ELEV-09, ELEV-10, ELEV-11, ELEV-12, ELEV-13, ELEV-14, ELEV-15, ELEV-16, ELEV-17, ELEV-18, ELEV-19, ELEV-20, STYLE-01, STYLE-02, STYLE-03

**Success Criteria:**
1. Typographic system applied site-wide: H1 52px/36px, H2 36px/28px, body 17px/16px, line-height 1.6 body / 1.2 headings, all prose blocks constrained to 65–75ch max-width at element level
2. Section vertical cadence is 120px desktop / 80px mobile uniformly applied; alternating background bands and rule separators create clear visual rhythm across all pages
3. Button system (primary solid, ghost outlined, secondary text-link with underline animation) defined and applied consistently — hover transitions 150–200ms ease, no transform-scale pop, no heavy motion
4. Primary CTA appears at ≥ 3 positions (above fold, mid-page, bottom) on homepage, service landing page, and contact page — above-fold CTA visible at 1440px without scrolling
5. Gold used exclusively for CTAs and accent borders site-wide (no body text, no backgrounds, no gradients); maximum 2 accent colors in use across the entire site; border-radius ≤ 6px on all UI elements; no drop shadows on section backgrounds

**Plans:** TBD — run `/gsd:plan-phase 12`

---

## Requirement Coverage

| Phase | Requirements | Count |
|-------|-------------|-------|
| Phase 9 | STRUCT-01 through STRUCT-10 | 10 |
| Phase 10 | THEME-01 through THEME-14 | 14 |
| Phase 11 | HERO-01 through HERO-11 | 11 |
| Phase 12 | ELEV-01 through ELEV-20, STYLE-01 through STYLE-03 | 23 |
| **Total** | | **58** |

---

*Roadmap created: 2026-03-01*
*Last updated: 2026-03-01 — Phase 11 unblocked; palette decision deferred to later milestone*
