# Requirements: VIP Claim Service — v1.1 Brand Authority Consolidation

**Defined:** 2026-03-01
**Core Value:** Generate qualified inbound leads by establishing VIP Claim Service as a credible, trustworthy authority in property claim advocacy — every design choice serves conversion or trust-building.

## v1 Requirements

### Structural Correction (STRUCT) — Phase 9

- [ ] **STRUCT-01**: All page sections are horizontally centered within the defined max-width container — no content breaks outside container bounds
- [ ] **STRUCT-02**: Max-width container (1200px) defined in design-system.css and applied consistently across all sections — no fluid-width outliers
- [ ] **STRUCT-03**: Baseline section padding set to 80px top/bottom desktop, 48px top/bottom mobile during structural correction — values updated to 120px/80px in Phase 12 (ELEV-06); these phases must not conflict
- [ ] **STRUCT-04**: All text on page backgrounds is legible without hover or interaction — no white-on-white, no low-contrast text at rest
- [ ] **STRUCT-05**: Gold CTA button text is readable at rest (not just on hover) — contrast ratio ≥ 4.5:1 against button background
- [ ] **STRUCT-06**: All primary CTA surfaces pass WCAG AA contrast — ≥ 4.5:1 for text, ≥ 3:1 for UI components
- [ ] **STRUCT-07**: Headline-to-body typographic hierarchy is visually dominant — headings at ≥ 1.618× scale relative to body text
- [ ] **STRUCT-08**: Hero content area max-width 1000px within the full-viewport hero section — headline and CTA never span the full 1200px container
- [ ] **STRUCT-09**: Prose text blocks constrained to 65–75ch max-width inside the container — enforced at the element level, not just the container
- [ ] **STRUCT-10**: CTA banner sections may intentionally break the 1200px container (full-bleed background) — all other content sections must remain contained

### Color Theme System (THEME) — Phase 10

- [ ] **THEME-01**: Three CSS palette variants implemented as `data-theme` attribute overrides on `<html>`: `charcoal-bold`, `oxide-red`, `deep-navy`
- [ ] **THEME-02**: `charcoal-bold` variant deepens primary to ~#1a1a1a range — emotional frame: restraint, luxury, understated confidence
- [ ] **THEME-03**: `oxide-red` variant uses deep red primary ~#7B2D2D range — emotional frame: advocacy, urgency, "we fight for you"
- [ ] **THEME-04**: `deep-navy` variant uses dark navy primary ~#1a2744 range — emotional frame: authority, legal-grade institutional trust
- [ ] **THEME-05**: Each variant applied consistently to header/nav, CTA buttons, accent borders, and section background bands
- [ ] **THEME-06**: Each variant previewed on homepage, one service landing page, and contact page — not homepage only
- [ ] **THEME-07**: Floating theme-switcher UI toggles `data-theme` on `<html>`, persists choice in localStorage, no page reload required
- [ ] **THEME-08**: All three variants pass WCAG AA contrast (≥ 4.5:1 text, ≥ 3:1 UI components) — no accessibility regressions introduced
- [ ] **THEME-09**: One palette selected and documented in STATE.md with articulated reason (authority / advocacy / restraint / trust) — Phase 11 does not begin until this decision is recorded
- [ ] **THEME-10**: Theme switcher is dev-only — hidden in production via admin-only visibility gate; site visitors never see it
- [ ] **THEME-11**: Theme switcher does not overlap or obscure any primary CTA button at any scroll position
- [ ] **THEME-12**: Theme switcher hidden on viewports below 768px
- [ ] **THEME-13**: Theme variants implemented via CSS custom property overrides only — no duplicate CSS blocks, no separate compiled stylesheets per theme; CSS weight increase must be minimal
- [ ] **THEME-14**: After palette selection, microcopy is reviewed for tone alignment — oxide-red win → advocacy/urgency framing; navy win → institutional trust framing; charcoal win → restraint/luxury framing; verbal and visual systems must not conflict

### Hero & Header (HERO) — Phase 11

- [ ] **HERO-01**: Hero section is full-viewport height with editorial stock photo background + dark overlay
- [ ] **HERO-02**: Stock photo is ≤200kb optimized WebP, editorial/natural light — subject does not include visible faces looking directly into camera; no hard shadows across the headline zone; composition supports top-third headline placement; no handshake clichés, no dramatic disaster imagery
- [ ] **HERO-03**: Header is fully transparent with visible light nav text over hero photo when page is at top
- [ ] **HERO-04**: Header transitions to solid brand color at 40px scroll threshold — 200ms ease transition
- [ ] **HERO-05**: Scrolled header has subtle bottom shadow (`0 2px 8px rgba(0,0,0,0.15)`)
- [ ] **HERO-06**: Logo renders correctly in both transparent and solid header states
- [ ] **HERO-07**: Nav link hover state defined and visible in both transparent and solid header states
- [ ] **HERO-08**: Scroll behavior implemented via vanilla JS IIFE class toggle only — adds/removes `.is-scrolled` on `.site-header` at 40px threshold; no library
- [ ] **HERO-09**: Vertical "Our Services" anchor button in hero — rotated 90deg, thin stroke, uppercase, letter-spaced, understated; anchors to services section
- [ ] **HERO-10**: LCP measured before and after hero redesign — if LCP worsens >300ms the image must be further optimized or approach revised before phase closes
- [ ] **HERO-11**: Header fixed at 88px desktop height in both transparent and solid states — no shrink-on-scroll behavior

### Design Elevation (ELEV) — Phase 12

- [ ] **ELEV-01**: H1 typography: 52px desktop / 36px mobile
- [ ] **ELEV-02**: H2 typography: 36px desktop / 28px mobile
- [ ] **ELEV-03**: Body typography: 17px desktop / 16px mobile, line-height 1.6
- [ ] **ELEV-04**: Heading line-height: 1.2
- [ ] **ELEV-05**: Max text width 65–75ch applied to all prose blocks — reinforces STRUCT-09 with updated typographic spec
- [ ] **ELEV-06**: Section vertical cadence increased to 120px desktop / 80px mobile top and bottom per section — supersedes STRUCT-03 baseline
- [ ] **ELEV-07**: Alternating section background bands (warm neutral / white) applied systematically across all pages — not case-by-case
- [ ] **ELEV-08**: Subtle rule separators or visual anchors between sections where background bands alone don't differentiate sufficiently
- [ ] **ELEV-09**: 3-column promise block implemented — short declarative kicker + 1-sentence payoff per column, equal-height columns, strong typographic contrast between kicker and payoff
- [ ] **ELEV-10**: Button system defined and applied consistently — primary (solid dominant color), ghost (outlined), secondary (text-link with underline animation)
- [ ] **ELEV-11**: Button hover transition: 150–200ms ease on background and border — no jump, no transform-scale pop
- [ ] **ELEV-12**: Nav link hover: underline slides in from left — consistent across both transparent and solid header states
- [ ] **ELEV-13**: No heavy motion — no parallax, no transform-scale pop, no auto-playing keyframe animations beyond simple fades or underline slides
- [ ] **ELEV-14**: Gold used only for CTAs and accent borders — not backgrounds, not body text, no gradients, no multi-accent layering
- [ ] **ELEV-15**: Dominant brand color (from Phase 10 selection) never used as background for long body text
- [ ] **ELEV-16**: Primary CTA appears at minimum 3 positions on all long-form pages: above fold, mid-page, and bottom
- [ ] **ELEV-17**: CTA placement pattern verified across homepage, service landing page, and contact page
- [ ] **ELEV-18**: Above-fold CTA is visible without scrolling at 1440px desktop viewport width
- [ ] **ELEV-19**: Contact phone number visible in header at all scroll states — both transparent and solid
- [ ] **ELEV-20**: No more than 2 competing CTA styles visible per viewport at any time

### Visual Restraint (STYLE) — applies across all phases

- [ ] **STYLE-01**: Maximum 2 accent colors in use across the entire site at any time — one primary accent (gold), one supporting accent (from dominant palette) maximum
- [ ] **STYLE-02**: No drop shadows on section backgrounds or background elements — shadows limited to UI components (cards, buttons, modals)
- [ ] **STYLE-03**: Border radius maximum 6px on any UI element — premium restraint over decorative softness

## v2 (Deferred)

### Content Expansion

- Multi-step claim intake qualifier (HubSpot multi-step form) — requires baseline conversion data before optimizing
- Additional editorial stock photos for interior pages and service landing pages
- Dark mode toggle — not brand-appropriate for authority positioning at launch

### Animation

- Scroll-reveal entrance animations — validate performance impact before adding; conservative approach first

### Conversion Optimization

- Exit-intent or scroll-triggered CTA — 30 days post-launch after baseline analytics established
- A/B testing CTA copy (requires analytics infrastructure and traffic volume)

## Out of Scope

| Feature | Reason |
|---------|--------|
| CSS frameworks (Tailwind, Bootstrap) | Conflicts with existing design-system.css; no new dependencies |
| JS animation libraries (AOS, Framer Motion, GSAP) | No new JS dependencies — vanilla IIFE only |
| Color hybridization across all three palettes | One palette wins; hybrid palettes dilute brand identity |
| Background video in hero | LCP regression guaranteed; not compatible with performance guardrail |
| Parallax scrolling | Complexity vs. value ratio too high; accessibility concern |
| Shrink-on-scroll header | SaaS aesthetic, not editorial authority — explicitly excluded (HERO-11) |
| Border radius above 6px | Decorative softness conflicts with premium/authority positioning |
| Social media feed embeds | Slow, stale content risk, diverts from conversion — carried from v1.0 |
| Page builders or theme customizer reliance | Modular PHP template-part architecture must be preserved |

## Traceability

Which phases cover which requirements. Populated by create-roadmap.

| Requirement | Phase | Status |
|-------------|-------|--------|
| STRUCT-01 | Phase 9 | Pending |
| STRUCT-02 | Phase 9 | Pending |
| STRUCT-03 | Phase 9 | Pending |
| STRUCT-04 | Phase 9 | Pending |
| STRUCT-05 | Phase 9 | Pending |
| STRUCT-06 | Phase 9 | Pending |
| STRUCT-07 | Phase 9 | Pending |
| STRUCT-08 | Phase 9 | Pending |
| STRUCT-09 | Phase 9 | Pending |
| STRUCT-10 | Phase 9 | Pending |
| THEME-01 | Phase 10 | Pending |
| THEME-02 | Phase 10 | Pending |
| THEME-03 | Phase 10 | Pending |
| THEME-04 | Phase 10 | Pending |
| THEME-05 | Phase 10 | Pending |
| THEME-06 | Phase 10 | Pending |
| THEME-07 | Phase 10 | Pending |
| THEME-08 | Phase 10 | Pending |
| THEME-09 | Phase 10 | Pending |
| THEME-10 | Phase 10 | Pending |
| THEME-11 | Phase 10 | Pending |
| THEME-12 | Phase 10 | Pending |
| THEME-13 | Phase 10 | Pending |
| THEME-14 | Phase 10 | Pending |
| HERO-01 | Phase 11 | Pending |
| HERO-02 | Phase 11 | Pending |
| HERO-03 | Phase 11 | Pending |
| HERO-04 | Phase 11 | Pending |
| HERO-05 | Phase 11 | Pending |
| HERO-06 | Phase 11 | Pending |
| HERO-07 | Phase 11 | Pending |
| HERO-08 | Phase 11 | Pending |
| HERO-09 | Phase 11 | Pending |
| HERO-10 | Phase 11 | Pending |
| HERO-11 | Phase 11 | Pending |
| ELEV-01 | Phase 12 | Pending |
| ELEV-02 | Phase 12 | Pending |
| ELEV-03 | Phase 12 | Pending |
| ELEV-04 | Phase 12 | Pending |
| ELEV-05 | Phase 12 | Pending |
| ELEV-06 | Phase 12 | Pending |
| ELEV-07 | Phase 12 | Pending |
| ELEV-08 | Phase 12 | Pending |
| ELEV-09 | Phase 12 | Pending |
| ELEV-10 | Phase 12 | Pending |
| ELEV-11 | Phase 12 | Pending |
| ELEV-12 | Phase 12 | Pending |
| ELEV-13 | Phase 12 | Pending |
| ELEV-14 | Phase 12 | Pending |
| ELEV-15 | Phase 12 | Pending |
| ELEV-16 | Phase 12 | Pending |
| ELEV-17 | Phase 12 | Pending |
| ELEV-18 | Phase 12 | Pending |
| ELEV-19 | Phase 12 | Pending |
| ELEV-20 | Phase 12 | Pending |
| STYLE-01 | Phase 12 | Pending |
| STYLE-02 | Phase 12 | Pending |
| STYLE-03 | Phase 12 | Pending |

**Coverage:**
- v1 requirements: 58 total
- Mapped to phases: 58
- Unmapped: 0 ✓

---
*Requirements defined: 2026-03-01*
*Last updated: 2026-03-01 after v1.1 Brand Authority Consolidation milestone start*
