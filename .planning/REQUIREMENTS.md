# Requirements: VIP Claim Service — Marketing Website

**Defined:** 2026-02-27
**Core Value:** Generate qualified inbound leads by establishing VIP Claim Service as a credible, trustworthy authority in property claim advocacy — every design choice, content surface, and technical decision serves conversion or trust-building.

## v1 Requirements

Requirements for initial release. Each maps to roadmap phases.

### Design System & Theme (DSYS)

- [ ] **DSYS-01**: Site is built on GeneratePress parent theme with a custom child theme — no page builder dependency
- [ ] **DSYS-02**: Design system implements deep charcoal base (#2B2B2B range) with champagne gold accent applied sparingly via CSS custom properties
- [ ] **DSYS-03**: Typography pairs a refined serif for headings with a clean sans-serif for body text
- [ ] **DSYS-04**: Alternating section backgrounds (soft warm neutrals and white) establish visual rhythm across all pages
- [ ] **DSYS-05**: All pages render responsively across mobile, tablet, and desktop breakpoints

### Global Components (GLOB)

- [ ] **GLOB-01**: Sticky header remains visible at all scroll depths and includes a persistent CTA button
- [ ] **GLOB-02**: Phone number is tap-to-call on mobile and visible in the header on every page
- [ ] **GLOB-03**: Multi-column footer displays contact info, navigation, and legal/license information
- [ ] **GLOB-04**: Trust signals bar displays PA license numbers, certifications, and association logos
- [ ] **GLOB-05**: Alert/banner component exists in theme to support temporary emergency or incident-specific messaging — inactive at launch, activatable via WordPress admin without a code deploy

### Modular Page Sections (SECT)

- [ ] **SECT-01**: Hero section — full-width, dark overlay, headline, subheadline, single CTA
- [ ] **SECT-02**: Intro/value proposition block — empathy-first lead-in with core benefit statement
- [ ] **SECT-03**: Services grid — icon, title, excerpt, and link per service for each claim type
- [ ] **SECT-04**: Process steps — numbered visual walkthrough of the claim handling process (3–5 steps)
- [ ] **SECT-05**: Testimonials block — attributable testimonials with name, location, and claim type
- [ ] **SECT-06**: Stats/results bar — claims handled, dollars recovered, years in business
- [ ] **SECT-07**: CTA banner — conversion block composable between any page sections
- [ ] **SECT-08**: Latest blog posts — post grid or list module for homepage and interior pages
- [ ] **SECT-09**: Contact form section — HubSpot embed container with reassurance microcopy slot
- [ ] **SECT-10**: Fee transparency explainer block — reusable module: how payment works (contingency), no upfront cost, when firm is paid
- [ ] **SECT-11**: Outcome contrast block — narrative component contrasting prospect's current state (insurer's initial offer, confusion, overwhelm) with post-engagement state (fair settlement, guided process, peace of mind); composable on service pages and case studies
- [ ] **SECT-12**: Recognition/media placeholder module — surface for press mentions, speaking appearances, awards, and associations; renders cleanly when empty at launch

### Core Pages (PAGE)

- [x] **PAGE-01**: Homepage built from modular sections via front-page.php
- [x] **PAGE-02**: About page — firm story, values, team
- [x] **PAGE-03**: Services overview page — grid linking to all individual service landing pages
- [x] **PAGE-04**: Our Process page — step-by-step claim handling walkthrough with numbered sections
- [x] **PAGE-05**: Testimonials page — static testimonials block at launch
- [x] **PAGE-06**: FAQ page — block content structured Q&A (not CPT at launch)
- [x] **PAGE-07**: Areas Served hub page — geographic coverage with local SEO context; individual city sub-pages deferred post-launch
- [x] **PAGE-08**: Contact page — HubSpot form, location info, click-to-call, and all consultation scheduling paths

### Service CPT & Landing Pages (SRVC)

- [ ] **SRVC-01**: `vip_service` custom post type registered with clean URL structure (`/services/{slug}/`) and no archive collision with Services overview page
- [ ] **SRVC-02**: Six service posts at launch: water damage, fire damage, storm/wind, mold damage, smoke damage, roof damage
- [ ] **SRVC-03**: Single service template composes: description, process, common scenarios, outcome contrast block, inline testimonial quote, and CTA
- [ ] **SRVC-04**: Service taxonomy registered supporting blog-to-service content silos

### Blog Templates & Architecture (BLOG)

- [ ] **BLOG-01**: Blog archive template with pagination
- [ ] **BLOG-02**: Blog single post template with SEO-optimized structure
- [ ] **BLOG-03**: Category and tag taxonomy with archive templates
- [ ] **BLOG-04**: Blog categories mirror service silos (one per claim type plus supporting general categories)

### Trust & Credibility Surfaces (TRST)

- [ ] **TRST-01**: PA license numbers visible in footer and trust signals bar on every page
- [ ] **TRST-02**: Real testimonials carry full attribution: name, location, claim type, and outcome reference
- [ ] **TRST-03**: Results/outcomes data bar displays quantified proof: claims handled, total dollars recovered, settlement multiplier
- [ ] **TRST-04**: Team bios include credentials, headshots, and experience — real people with verifiable expertise
- [ ] **TRST-05**: Association and partner logos displayed: NAPIA, BBB, state PA association where applicable
- [ ] **TRST-06**: Google Business Profile integration — Google reviews embedded or linked, Google Maps embed on Contact page
- [ ] **TRST-07**: Case studies section component and individual case study template exist and render structured narratives (damage type, initial offer, VIP outcome, dollar delta) — v1 deliverable is the template; actual case study content published separately when firm provides narratives (not a launch blocker)

### Conversion & CTA Patterns (CONV)

- [ ] **CONV-01**: Primary CTA is consistently "Get Your Free Claim Review" (or equivalent zero-risk framing) across all pages
- [ ] **CONV-02**: Consultation scheduling surface on Contact page and CTA sections — phone scheduling, form submission, and optional calendar link slot are all explicitly supported as contact paths with consistent "Schedule a Consultation" framing
- [ ] **CONV-03**: Response-time trust signal present on all primary CTA surfaces and Contact page — specific, committed messaging (e.g., "Same-day response", "We respond within X hours", "Emergency claim guidance available")
- [ ] **CONV-04**: Reassurance microcopy layer present at every form and CTA point — pattern covers: "No obligation", "Confidential", "No upfront cost", "You remain in control"
- [ ] **CONV-05**: Social proof placed adjacent to conversion points on service pages and Contact page — testimonial quote near forms, not siloed to Testimonials page only
- [ ] **CONV-06**: Empathy-first messaging hierarchy applied across all pages — prospect's situation acknowledged before firm credentials are introduced
- [ ] **CONV-07**: Risk reversal framing on all CTA sections — explicitly states no upfront cost and that the prospect pays only on a successful settlement increase
- [ ] **CONV-08**: Outcome contrast narrative pattern applied across service pages and case studies — before (insurer's frame, confusion, overwhelm) to after (advocate-supported, fair outcome) arc

### HubSpot & Analytics Integration (INTG)

- [ ] **INTG-01**: HubSpot tracking code installed in site header (async/defer to protect Core Web Vitals)
- [ ] **INTG-02**: HubSpot JS embed forms on Contact page and all CTA section embed containers
- [ ] **INTG-03**: Google Analytics 4 property configured and collecting pageview and event data
- [ ] **INTG-04**: Google Tag Manager container installed and managing GA4 and HubSpot tags

### Technical Foundations (TECH)

- [ ] **TECH-01**: Schema.org structured data implemented: LocalBusiness, FAQPage, Review
- [ ] **TECH-02**: Images served in WebP with lazy loading
- [ ] **TECH-03**: XML sitemap and robots.txt configured correctly for indexing
- [ ] **TECH-04**: WordPress security hardening baseline applied (login protection, file permissions, xmlrpc disabled)
- [ ] **TECH-05**: SSL active and security headers configured (HSTS, X-Frame-Options, CSP baseline)
- [ ] **TECH-06**: Caching strategy configured and compatible with managed WordPress hosting (WP Engine or SiteGround)
- [ ] **TECH-07**: Core Web Vitals pass: LCP under 2.5s, FID under 100ms, CLS under 0.1
- [ ] **TECH-08**: Accessibility baseline meets WCAG 2.1 AA (keyboard navigation, color contrast, alt text, ARIA landmarks)

## v2 Requirements

Deferred to future release. Tracked but not in current roadmap.

### Content Systems

- **CTNT-01**: Editorial blog content publishing established (ongoing content calendar)
- **CTNT-02**: "What your insurance company won't tell you" content series on blog
- **CTNT-03**: Rich local expertise signals on Areas Served — city-specific content beyond geographic listing
- **CTNT-04**: Individual city sub-pages under `/areas-served/` for local SEO depth
- **CTNT-05**: Resources/guides hub with downloadable lead magnets for email capture
- **CTNT-06**: Video testimonials (when firm invests in video production)
- **CTNT-07**: Interactive claim calculator (when firm has sufficient data to model estimates)

### Conversion Enhancements

- **CONV-V2-01**: Multi-step claim intake qualifier (damage type → timeline → prior claim → contact info) via HubSpot
- **CONV-V2-02**: SMS/text contact option on Contact page and CTA sections (when firm has dedicated business text number)
- **CONV-V2-03**: Exit-intent or scroll-triggered CTA (30 days post-launch after baseline analytics established)

### Content CPTs

- **CPT-01**: Testimonials CPT with structured fields (when testimonial count exceeds 10–15)
- **CPT-02**: Team Members CPT with schema markup (when team exceeds 3–4 members)
- **CPT-03**: FAQ CPT with categorization (when FAQ count exceeds 20–25 questions)

### HubSpot Expansion

- **HUBS-01**: HubSpot chat widget (only when real-time monitoring is operationally committed)
- **HUBS-02**: HubSpot email workflows for lead nurture

## Out of Scope

Explicitly excluded. Documented to prevent scope creep.

| Feature | Reason |
|---------|--------|
| Page builders (Elementor, Divi, WPBakery) | Conflicts with modular architecture, adds bloat, loses codebase control |
| E-commerce / payment processing | Not a transactional site |
| Client portal / document management | Operational tool, not marketing |
| Multi-language support | English-only market |
| User registration / membership | No gated content at launch |
| Partner / referral page | Low priority, future optional |
| Careers page | Future if firm grows |
| Hero image carousels / sliders | Abysmal engagement, slow load, dilutes message |
| Social media feed embeds | Slow, stale content risk, diverts from conversion |
| Auto-playing video | Hostile UX, accessibility violation, page speed hit |
| Aggressive page-load popups | Damages editorial feel, increases bounce rate |
| Unmonitored live chat at launch | Abandoned chats destroy trust more than no chat |

## Traceability

Which phases cover which requirements. Updated by create-roadmap.

| Requirement | Phase | Status |
|-------------|-------|--------|
| DSYS-01 | Phase 1 | Pending |
| DSYS-02 | Phase 1 | Pending |
| DSYS-03 | Phase 1 | Pending |
| DSYS-04 | Phase 1 | Pending |
| DSYS-05 | Phase 1 | Pending |
| GLOB-01 | Phase 2 | Pending |
| GLOB-02 | Phase 2 | Pending |
| GLOB-03 | Phase 2 | Pending |
| GLOB-04 | Phase 2 | Pending |
| GLOB-05 | Phase 2 | Pending |
| SRVC-01 | Phase 3 | Pending |
| SRVC-02 | Phase 3 | Pending |
| SRVC-03 | Phase 3 | Pending |
| SRVC-04 | Phase 3 | Pending |
| BLOG-01 | Phase 3 | Pending |
| BLOG-02 | Phase 3 | Pending |
| BLOG-03 | Phase 3 | Pending |
| BLOG-04 | Phase 3 | Pending |
| SECT-01 | Phase 4 | Pending |
| SECT-02 | Phase 4 | Pending |
| SECT-03 | Phase 4 | Pending |
| SECT-04 | Phase 4 | Pending |
| SECT-05 | Phase 4 | Pending |
| SECT-06 | Phase 4 | Pending |
| SECT-07 | Phase 4 | Pending |
| SECT-08 | Phase 4 | Pending |
| SECT-09 | Phase 4 | Pending |
| SECT-10 | Phase 4 | Pending |
| SECT-11 | Phase 4 | Pending |
| SECT-12 | Phase 4 | Pending |
| PAGE-01 | Phase 5 | Complete |
| PAGE-02 | Phase 5 | Complete |
| PAGE-03 | Phase 5 | Complete |
| PAGE-04 | Phase 5 | Complete |
| PAGE-05 | Phase 5 | Complete |
| PAGE-06 | Phase 5 | Complete |
| PAGE-07 | Phase 5 | Complete |
| PAGE-08 | Phase 5 | Complete |
| TRST-01 | Phase 6 | Pending |
| TRST-02 | Phase 6 | Pending |
| TRST-03 | Phase 6 | Pending |
| TRST-04 | Phase 6 | Pending |
| TRST-05 | Phase 6 | Pending |
| TRST-07 | Phase 6 | Pending |
| CONV-01 | Phase 6 | Pending |
| CONV-02 | Phase 6 | Pending |
| CONV-03 | Phase 6 | Pending |
| CONV-04 | Phase 6 | Pending |
| CONV-05 | Phase 6 | Pending |
| CONV-06 | Phase 6 | Pending |
| CONV-07 | Phase 6 | Pending |
| CONV-08 | Phase 6 | Pending |
| INTG-01 | Phase 7 | Pending |
| INTG-02 | Phase 7 | Pending |
| INTG-03 | Phase 7 | Pending |
| INTG-04 | Phase 7 | Pending |
| TECH-01 | Phase 7 | Pending |
| TRST-06 | Phase 7 | Pending |
| TECH-02 | Phase 8 | Pending |
| TECH-03 | Phase 8 | Pending |
| TECH-04 | Phase 8 | Pending |
| TECH-05 | Phase 8 | Pending |
| TECH-06 | Phase 8 | Pending |
| TECH-07 | Phase 8 | Pending |
| TECH-08 | Phase 8 | Pending |

**Coverage:**
- v1 requirements: 65 total
- Mapped to phases: 65
- Unmapped: 0 ✓

---
*Requirements defined: 2026-02-27*
*Last updated: 2026-02-27 after initial definition*
