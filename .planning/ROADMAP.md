# Roadmap: VIP Claim Service — Marketing Website

## Overview

Eight sequential phases build a WordPress marketing site from local environment to launch-ready. Phases 1–3 establish the foundation (dev environment, global components, content architecture). Phases 4–5 build the site structure (section library, page templates). Phases 6–8 deliver trust surfaces, integrations, and technical polish. Every v1 requirement maps to exactly one phase; all 65 requirements are covered.

## Phases

- [x] **Phase 1: Dev Environment & Theme Foundation** — GP child theme, design system CSS, asset pipeline
- [x] **Phase 2: Global Components** — Sticky header, footer, trust bar, alert/banner component
- [x] **Phase 3: Content Architecture & CPT** — Service CPT, URL structure, blog taxonomy and templates
- [ ] **Phase 4: Modular Section Library** — All 12 reusable PHP template parts
- [x] **Phase 5: Core Page Templates** — All 8 core pages assembled from section library
- [ ] **Phase 6: Trust & Conversion Implementation** — Content population and conversion patterns applied site-wide
- [ ] **Phase 7: Integrations** — HubSpot, GA4, GTM, schema markup, Google Business Profile
- [ ] **Phase 8: Technical Polish & Launch Prep** — Core Web Vitals, accessibility, security, images, sitemap

## Phase Details

### Phase 1: Dev Environment & Theme Foundation
**Goal**: Working local WordPress with GeneratePress child theme active, full design system via CSS custom properties, asset pipeline, Git tracking child theme only
**Depends on**: Nothing (first phase)
**Requirements**: DSYS-01, DSYS-02, DSYS-03, DSYS-04, DSYS-05
**Success Criteria** (what must be TRUE):
  1. Child theme is active on local WordPress without errors or warnings
  2. CSS custom properties for the full design system (charcoal base, champagne gold, type scale) are defined at `:root` and render on the site
  3. Serif heading + clean sans-serif body typography pairing renders correctly across breakpoints
  4. Child theme CSS and JS enqueue correctly — no 404s, no console errors
  5. Git repository tracks child theme source only (not WordPress core or plugins)
**Research**: Unlikely — standard WordPress child theme scaffolding; well-documented patterns
**Plans**: TBD (~2 plans)

Plans:
- [x] 01-01: Child theme scaffold + environment bootstrap (LocalWP checkpoint)
- [x] 01-02: Design system CSS custom properties + typography + enqueue pipeline

---

### Phase 2: Global Components
**Goal**: All site-wide inherited components built — sticky header with CTA, tap-to-call, multi-column footer, trust signals bar, and alert/banner component activatable from admin
**Depends on**: Phase 1
**Requirements**: GLOB-01, GLOB-02, GLOB-03, GLOB-04, GLOB-05
**Success Criteria** (what must be TRUE):
  1. Sticky header with CTA button remains visible and interactive at all scroll depths on desktop and mobile
  2. Phone number in header is a functional tap-to-call link on mobile
  3. Multi-column footer renders with contact info, nav links, and license/legal info at all screen sizes
  4. Trust signals bar renders correctly (real content populated in Phase 6)
  5. Alert/banner component can be shown/hidden from WordPress admin without a code deploy
**Research**: Likely — GP-specific hook names, CSS custom property overrides, and GP Premium module behavior need verification against installed GeneratePress source code
**Research topics**: GP action hook priorities (generate_before_header, generate_after_header, etc.), CSS custom property names in GP 3.x (--color-background, --font-size-body, etc.), GP Premium Elements module for site-wide injections, sticky header implementation via GP Customizer vs hooks
**Plans**: TBD (~2 plans)

Plans:
- [x] 02-01: PHP foundation — constants, nav menus, hook callbacks, admin settings, enqueue chain
- [x] 02-02: Global components CSS + alert dismiss JS
- [x] 02-03: GP Customizer config + visual verification (GLOB-01 through GLOB-05)

---

### Phase 3: Content Architecture & CPT
**Goal**: Service CPT registered with locked URL structure, single service template wired, blog taxonomy and templates in place — all content architecture committed before page templates are built on top of it
**Depends on**: Phase 1
**Requirements**: SRVC-01, SRVC-02, SRVC-03, SRVC-04, BLOG-01, BLOG-02, BLOG-03, BLOG-04
**Success Criteria** (what must be TRUE):
  1. A `vip_service` post is accessible at `/services/{slug}/` with correct URL structure — no prefix collision with Services overview page, no archive URL conflict
  2. All six service posts (water, fire, storm/wind, mold, smoke, roof) are created and accessible at their individual URLs
  3. Single service template renders with description area, process sections, inline testimonial slot, and CTA — wired to real CPT data, not hardcoded
  4. Blog posts appear at `/blog/{slug}/` and blog archive renders at `/blog/` with pagination
  5. Blog categories mirror service silos and category archive pages render correctly
**Research**: Unlikely — standard WordPress CPT registration, taxonomy, and template hierarchy APIs
**Plans**: TBD (~3 plans)

Plans:
- [x] 03-01: CPT + taxonomy + idempotent seeder (6 posts, terms, categories, blog page, permalink config)
- [x] 03-02: Single service template (single-vip_service.php) + testimonial meta box
- [x] 03-03: Blog archive (home.php) + category/tag archive (archive.php) + Phase 3 verification

---

### Phase 4: Modular Section Library
**Goal**: All 12 reusable PHP template parts built and styled — composable via `get_template_part()` with `$args`, fully responsive, no hardcoded content in template logic
**Depends on**: Phase 2 (design system and GP patterns established)
**Requirements**: SECT-01, SECT-02, SECT-03, SECT-04, SECT-05, SECT-06, SECT-07, SECT-08, SECT-09, SECT-10, SECT-11, SECT-12
**Success Criteria** (what must be TRUE):
  1. All 12 section template parts render without errors when called with `$args`
  2. Sections accept dynamic data (WP_Query results, passed variables) — no hardcoded text in template logic
  3. Any combination of sections can be composed on a page without CSS conflicts or layout breaks
  4. SECT-10 (fee transparency), SECT-11 (outcome contrast), SECT-12 (recognition) render cleanly — recognition displays graceful empty state when no content is present
  5. All sections are fully responsive across mobile, tablet, and desktop
**Research**: Unlikely — standard WordPress template part patterns with `$args` (WP 5.5+); follows design system from Phase 1
**Plans**: TBD (~3 plans)

Plans:
- [ ] 04-01: Core content sections — hero, value prop, services grid, process steps
- [ ] 04-02: Social proof + utility sections — testimonials block, stats/results bar, CTA banner, blog posts module
- [ ] 04-03: Conversion-specific sections — contact form (with microcopy slot), fee transparency explainer, outcome contrast block, recognition placeholder

---

### Phase 5: Core Page Templates
**Goal**: All 8 core pages assembled from section library and live — homepage through contact page, all navigable without errors
**Depends on**: Phases 3 + 4 (CPT and section library must exist)
**Requirements**: PAGE-01, PAGE-02, PAGE-03, PAGE-04, PAGE-05, PAGE-06, PAGE-07, PAGE-08
**Success Criteria** (what must be TRUE):
  1. Homepage loads with full section composition from `front-page.php` — no broken template part references
  2. All 8 core pages exist and are navigable without PHP errors
  3. Services overview page links to all 6 service landing pages
  4. Contact page template includes HubSpot embed container, click-to-call link, and all consultation path slots (phone, form, calendar link placeholder)
  5. FAQ page renders structured Q&A block content with correct markup
**Research**: Unlikely — assembles existing template parts using patterns established in Phases 3–4
**Plans**: TBD (~3 plans)

Plans:
- [x] 05-01: Homepage (front-page.php) — full section composition
- [x] 05-02: About + Our Process + Testimonials + FAQ page templates
- [x] 05-03: Services overview + Areas Served + Contact page templates

---

### Phase 6: Trust & Conversion Implementation
**Goal**: All trust surfaces populated with real content and all conversion patterns applied consistently site-wide — license numbers, static testimonials, case study template, results data, team bios, CTA framing, consultation scheduling, response-time signals, reassurance microcopy, outcome contrast pattern

**Key scope note:** Static testimonials (TRST-02, PAGE-05) are block content — separate from and independent of the deferred Testimonials CPT (v2). Case studies (TRST-07) delivers the template; real narratives are published when the firm provides content, not required at launch.

**Depends on**: Phase 5
**Requirements**: TRST-01, TRST-02, TRST-03, TRST-04, TRST-05, TRST-07, CONV-01, CONV-02, CONV-03, CONV-04, CONV-05, CONV-06, CONV-07, CONV-08
**Success Criteria** (what must be TRUE):
  1. PA license numbers, association logos (NAPIA, BBB), and quantified results data (claims handled, $ recovered) are live on all appropriate surfaces
  2. Static testimonials with full attribution (name, location, claim type) appear on the Testimonials page and adjacent to CTAs on service pages — rendered as static block content, not from a CPT
  3. Case study template renders structured narrative format correctly; at least one entry exists to demonstrate the template — publishing real narratives happens when firm delivers content
  4. All primary CTA buttons carry consistent zero-risk framing, consultation scheduling paths (phone/form/calendar slot), and a specific response-time trust signal
  5. Reassurance microcopy pattern ("No obligation. Confidential. No upfront cost. You remain in control.") is present at every form and CTA point across all pages
**Research**: Unlikely — content and copy work applying patterns established in Phases 4–5
**Plans**: 4/4

Plans:
- [x] 06-01: Phone wiring + team bios (placeholder) + recognition items on About page
- [x] 06-02: Case study CPT + meta box + single template (TRST-07)
- [x] 06-03: CTA framing audit + response-time signals + risk reversal + calendar link + contact social proof
- [x] 06-04: Reassurance microcopy audit + empathy-first copy + outcome contrast confirmation + checkpoint

---

### Phase 7: Integrations
**Goal**: HubSpot tracking and form embeds live, GA4 + GTM collecting data, schema.org markup validated, Google Business Profile integrated on Contact page
**Depends on**: Phase 5 (pages must exist for forms to embed in and schema to describe)
**Requirements**: INTG-01, INTG-02, INTG-03, INTG-04, TECH-01, TRST-06
**Success Criteria** (what must be TRUE):
  1. HubSpot tracking script fires on all pages; form submissions appear in HubSpot dashboard
  2. HubSpot form embeds are live on Contact page and CTA section containers — submissions complete without errors
  3. GA4 is collecting pageview and form submission events (verified in GA4 DebugView)
  4. Schema.org LocalBusiness, FAQPage, and Review markup validates in Google Rich Results Test without errors
  5. Google Maps embed and Google reviews reference are live on the Contact page
**Research**: Likely — HubSpot WordPress plugin current behavior, GA4 + GTM setup patterns in 2026, schema rich result eligibility status (Google has modified FAQPage and Review eligibility in recent years)
**Research topics**: HubSpot plugin slug and form embed JS SDK current API, GA4 measurement protocol and GTM data layer setup 2026, Google Rich Results eligibility for Review and FAQPage schema, HubSpot script async/defer loading to protect Core Web Vitals
**Plans**: 3/3

Plans:
- [x] 07-01: HubSpot tracking snippet + Form SDK v2 initialisation (INTG-01, INTG-02)
- [x] 07-02: Schema.org LocalBusiness + FAQPage JSON-LD (TECH-01)
- [x] 07-03: GTM head/body snippets + Google Maps + GBP link on Contact page + checkpoint (INTG-03, INTG-04, TRST-06)

---

### Phase 8: Technical Polish & Launch Prep
**Goal**: Passing Core Web Vitals, WCAG 2.1 AA compliance, security hardened, images optimized (WebP + lazy load), sitemap and robots.txt configured, caching active — site is launch-ready
**Depends on**: Phases 6 + 7 (all content and integrations must be in place before optimizing)
**Requirements**: TECH-02, TECH-03, TECH-04, TECH-05, TECH-06, TECH-07, TECH-08
**Success Criteria** (what must be TRUE):
  1. Core Web Vitals pass for key pages: LCP < 2.5s, FID < 100ms, CLS < 0.1 (verified via Lighthouse in production-like environment)
  2. WCAG 2.1 AA audit passes: keyboard navigation works throughout, color contrast meets 4.5:1, all images have descriptive alt text, ARIA landmarks are present
  3. Security hardening baseline applied: login URL protected, xmlrpc.php disabled, security headers present (HSTS, X-Frame-Options, CSP baseline)
  4. All images are served in WebP format with lazy loading (verified via browser devtools network panel)
  5. XML sitemap is accessible and includes all key pages; robots.txt correctly allows crawling of all public pages
**Research**: Unlikely — standard WordPress optimization and security checklist
**Plans**: 4/4

Plans:
- [ ] 08-01: Google Fonts preconnect + wp_head cleanup (TECH-07)
- [ ] 08-02: Security hardening — .htaccess headers + gzip + browser caching + xmlrpc disable (TECH-04, TECH-05, TECH-06)
- [ ] 08-03: Accessibility — skip nav + focus-visible styles (TECH-08)
- [ ] 08-04: Sitemap + robots.txt + pre-launch checkpoint (TECH-03, TECH-07)

---

## Progress

**Execution Order:** 1 → 2 → 3 → 4 → 5 → 6 → 7 → 8

**Notes:**
- Phase 3 depends only on Phase 1 (can theoretically parallel Phase 2 in a multi-developer scenario; sequential in solo execution)
- Phases 6 and 7 both depend on Phase 5 and can be sequenced in either order; Phase 7 scheduled before Phase 8 to catch any CWV issues introduced by HubSpot script

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. Dev Environment & Theme Foundation | 2/2 | Complete | 2026-02-28 |
| 2. Global Components | 3/3 | Complete | 2026-02-28 |
| 3. Content Architecture & CPT | 3/3 | Complete | 2026-02-28 |
| 4. Modular Section Library | 0/3 | Not started | — |
| 5. Core Page Templates | 3/3 | Complete | 2026-02-28 |
| 6. Trust & Conversion Implementation | 4/4 | Complete | 2026-03-01 |
| 7. Integrations | 3/3 | Complete | 2026-03-01 |
| 8. Technical Polish & Launch Prep | 0/4 | Planned — ready to execute | — |
