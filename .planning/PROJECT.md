# VIP Claim Service — Marketing Website

## What This Is

A professional marketing website for VIP Claim Service, a boutique public adjusting firm handling both residential and commercial property claims. The site serves as the firm's primary inbound lead generation and credibility platform, built on WordPress with a GeneratePress child theme using modular, component-based architecture. The design follows a modern editorial aesthetic — charcoal base, champagne gold accents, serif/sans-serif typography pairing — positioned to feel confident, understated, and boutique.

v1.0 (shipped 2026-03-01): Full launch-ready site with 12 modular PHP sections, 8 core pages, 2 CPTs (services + case studies), HubSpot/GTM/GA4/Schema wired, and technical polish complete. Real client content and integration credentials pending.

v1.1 (in progress): Brand Authority Consolidation — fixing structural layout failures, committing to a dominant color position (bold charcoal / oxide red / deep navy test), engineering a premium boutique visual experience with measurable typographic and conversion discipline.

## Core Value

Generate qualified inbound leads by establishing VIP Claim Service as a credible, trustworthy authority in property claim advocacy — every design choice, content surface, and technical decision serves conversion or trust-building.

## Requirements

### Validated (v1.0)

**Theme & Design System**
- ✓ GeneratePress parent theme with custom child theme architecture — v1.0
- ✓ Design system: charcoal base, champagne gold accent via CSS custom properties — v1.0
- ✓ Typography: Playfair Display headings + DM Sans body — v1.0
- ✓ Alternating section backgrounds for visual rhythm — v1.0
- ✓ Full responsiveness across mobile, tablet, desktop — v1.0
- ✓ Sticky header with CTA button — v1.0
- ✓ Click-to-call on mobile — v1.0

**Modular Page Sections (12 reusable template parts)**
- ✓ Hero section — v1.0
- ✓ Intro / value proposition block — v1.0
- ✓ Services grid (CPT-driven) — v1.0
- ✓ Process steps (numbered, $args-driven) — v1.0
- ✓ Testimonials block with full attribution — v1.0
- ✓ Stats/results bar — v1.0
- ✓ CTA banner (composable, zero-risk framing) — v1.0
- ✓ Latest blog posts section — v1.0
- ✓ Trust signals bar (license, certifications, associations) — v1.0 (placeholder content)
- ✓ Contact form section (HubSpot embed container) — v1.0
- ✓ Fee transparency explainer block — v1.0
- ✓ Outcome contrast block — v1.0
- ✓ Recognition / media placeholder — v1.0

**Core Pages**
- ✓ Homepage (front-page.php, 8-section composition) — v1.0
- ✓ About page — v1.0
- ✓ Services overview page — v1.0
- ✓ Our Process page — v1.0
- ✓ Testimonials page — v1.0
- ✓ FAQ page (block content) — v1.0
- ✓ Areas Served hub page — v1.0
- ✓ Contact page (HubSpot form, maps, click-to-call) — v1.0

**Custom Post Types**
- ✓ vip_service CPT (6 service posts, /services/{slug}/) — v1.0
- ✓ Single service template (description, process, outcome contrast, testimonial, CTA) — v1.0
- ✓ vip_case_study CPT + single template (TRST-07 scope: template delivered) — v1.0

**Blog**
- ✓ Blog archive + pagination — v1.0
- ✓ Blog single post template — v1.0
- ✓ Category and tag taxonomy + archives — v1.0
- ✓ Blog categories mirror service silos — v1.0

**Trust & Conversion Surfaces**
- ✓ PA license in footer and trust bar (placeholder — backfill via setup.php) — v1.0
- ✓ Testimonials with full attribution (placeholder — backfill via CMS) — v1.0
- ✓ Results data bar (placeholder — backfill via CMS) — v1.0
- ✓ Team bios (placeholder — backfill via CMS) — v1.0
- ✓ Association logos (placeholder slots — backfill via CMS) — v1.0
- ✓ Zero-risk CTA framing + response-time signals + risk reversal — v1.0
- ✓ Reassurance microcopy at all CTAs and forms — v1.0
- ✓ Outcome contrast narrative + empathy-first copy — v1.0
- ✓ Social proof adjacent to conversion points — v1.0
- ✓ Case study template (real narratives published when firm provides content) — v1.0

**HubSpot Integration**
- ✓ HubSpot tracking code (wired, dormant until VIP_HUBSPOT_PORTAL_ID provided) — v1.0
- ✓ HubSpot form embeds (wired, dormant until IDs provided) — v1.0

**Technical Foundations**
- ✓ Schema.org LocalBusiness + FAQPage (Review omitted: ineligible per Google 2023) — v1.0
- ✓ Lazy loading (WP 5.5+ native; WebP deferred to plugin/hosting) — v1.0
- ✓ GA4 + GTM (wired inside GTM, dormant until VIP_GTM_CONTAINER_ID provided) — v1.0
- ✓ XML sitemap + robots.txt Sitemap: directive — v1.0
- ✓ WordPress security hardening (xmlrpc disabled, .htaccess headers, caching) — v1.0
- ✓ Google Fonts preconnect + wp_head cleanup (emoji, wlwmanifest, generator removed) — v1.0
- ✓ Accessibility baseline: skip nav, :focus-visible gold ring — v1.0
- ✓ Google Maps embed + GBP link on Contact (wired, dormant until URLs provided) — v1.0

### Active (v1.1 — Brand Authority Consolidation)

**Phase 9: Structural Correction**
- [ ] Fix spacing and centering failures site-wide
- [ ] Fix white-on-white text contrast failures
- [ ] Fix gold CTA button legibility (text readable without hover)
- [ ] Normalize section padding system (document desktop + mobile values)
- [ ] Define and apply consistent max-width container
- [ ] CTA contrast ratio ≥ 4.5:1 (WCAG AA)
- [ ] Headline-to-body typographic scale locked at 1.618 ratio

**Phase 10: Color Theme System + Decision Gate**
- [ ] 3 palette variants as CSS `data-theme` overrides: bold charcoal (~#1a1a1a), oxide red (~#7B2D2D), deep navy (~#1a2744)
- [ ] Floating theme-switcher UI (toggles `data-theme` on `<html>`, localStorage persistence)
- [ ] Each variant previewed on: homepage, one service page, contact page
- [ ] DECISION GATE: one palette selected, documented in STATE.md with rationale, no WCAG failures

**Phase 11: Hero Redesign + Transparent Header**
- [ ] Full-viewport hero with stock photo (≤200kb WebP, editorial, natural light, negative space for headline)
- [ ] Transparent header → solid brand color on scroll (40px threshold, 200ms ease, subtle shadow, class toggle only)
- [ ] Vertical "Our Services" button in hero (rotated 90deg, thin stroke, uppercase, letter-spaced)
- [ ] LCP measured before and after; regression >300ms requires fix

**Phase 12: Design Elevation + Conversion Discipline**
- [ ] Typographic system: H1 52px/36px, H2 36px/28px, body 17px/16px, line-height 1.6 body/1.2 headings, max 65–75ch
- [ ] Section vertical cadence: 120px desktop / 80px mobile
- [ ] Section rhythm: alternating background bands + subtle rule separators
- [ ] 3-column promise block (kicker + 1-sentence payoff + equal height)
- [ ] Button system: primary (solid), ghost (outlined), secondary (text-link)
- [ ] Micro-interactions: 150–200ms button hover, nav underline slide-in, no heavy motion
- [ ] CTA placement: above fold, mid-page, bottom — verified across homepage/service/contact pages
- [ ] Gold used only for CTAs and accent borders (no body text backgrounds, no gradients)

**Pre-launch (client-dependent, not blocked on v1.1):**
- [ ] Activate integrations — client provides HubSpot portal/form IDs, GTM container ID, Maps URL, GBP URL
- [ ] Backfill real content: PA license number, testimonials, results data, team photos, association logos
- [ ] Enable HSTS in `.htaccess` (after SSL confirmed on production)
- [ ] Add `define('DISALLOW_FILE_EDIT', true)` to `wp-config.php`
- [ ] Submit sitemap to Google Search Console
- [ ] WebP image conversion (ImageMagick/plugin at hosting layer)
- [ ] Publish first real case study narratives (firm to provide content)

### Recommended After v1.0 Launch

- Testimonials CPT (when volume exceeds 10–15)
- Team Members CPT (when team exceeds 3–4)
- FAQ CPT with categorization (when FAQ count exceeds 20–25)
- Resources / Guides hub (downloadable lead magnets)
- City sub-pages under /areas-served/ for local SEO depth
- HubSpot chat widget (only when real-time monitoring committed)
- HubSpot email workflows for lead nurture
- Exit-intent or scroll-triggered CTA (30 days post-launch)
- Editorial blog content calendar

### Out of Scope

- Page builders (Elementor, Divi, WPBakery) — conflicts with modular architecture, adds bloat
- E-commerce / payment processing — not a transactional site
- Client portal / document management — operational tool, not marketing
- Multi-language support — English-only market
- User registration / membership — no gated content
- Partner / referral page — low priority, future optional
- Careers page — future if firm grows

## Context

**Current codebase:** 4,524 lines PHP/CSS/JS, 101 files, WordPress child theme on GeneratePress. All major surfaces built; real content + credentials pending.

**Industry:** Public adjusting is trust-intensive. Site must immediately communicate competence, legitimacy, and empathy. Charcoal/gold editorial aesthetic deliberately differentiates from navy/white insurance industry look.

**Content status:** Placeholder content throughout. Real content (license numbers, testimonials, results data, team photos, association logos) backfilled post-launch via WordPress CMS. Integration IDs provided by client when ready.

**SEO strategy:** Individual service landing pages + Areas Served hub + blog content targeting long-tail property damage queries.

**Hosting:** Managed WordPress (WP Engine or SiteGround — TBD). Theme architecture confirmed compatible.

## Constraints

- **Theme framework**: GeneratePress parent + custom child theme — lightweight, no page builder dependency
- **CMS**: WordPress (latest stable) — content team manages via admin, not code
- **Integration**: HubSpot free/starter tier — forms and tracking only at launch, expandable later
- **Development**: Git-managed child theme; eventual deployment to managed host
- **Performance**: Core Web Vitals passing scores targeted
- **Accessibility**: WCAG 2.1 AA baseline

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| GeneratePress + child theme over fully custom | Lightweight foundation, strong hook system, avoids reinventing responsive/accessibility basics | ✓ Good — GP hook system proved predictable; priority management (generate_before_header, wp_head) worked cleanly |
| Charcoal + champagne gold over navy/white | Boutique differentiation from generic insurance industry aesthetic | ✓ Good — visual identity is distinct and intentional |
| GP token overrides (`--base*`, `--contrast*`, `--accent`) at `:root` | GP 3.x uses these real token names; overriding at `:root` avoids specificity battles | ✓ Good — only `!important` needed in GP nav CTA overrides |
| `vip_service` CPT at `/services/{slug}/` with `has_archive=false` | URL structure locked before content creation — changing post-launch is painful | ✓ Good — no archive collision with Services overview page |
| Static testimonials as block content; CPT deferred | Reduces launch scope; CPT adds value only at volume | ✓ Good — simpler implementation, CMS-editable |
| FAQ as `the_content()`, not CPT | Simpler; CPT upgrade path when FAQ count grows | ✓ Good — editor-managed, no code changes needed to update |
| HubSpot JS embed over iframe | Better styling control, tracking integration, UX | — Pending (IDs not yet provided; code wired) |
| No page builder | Clean codebase, no bloat, full modular architecture control | ✓ Good — section library proved the value of this approach |
| All integration IDs as empty string constants in `inc/setup.php` | Code wired but dormant; firm activates by filling constants | ✓ Good — clean conditional pattern, no dead code |
| GA4 inside GTM, no separate snippet | Single GTM container manages all tags | — Pending (dormant until GTM ID provided) |
| Review schema omitted | Google 2023 policy: first-party reviews not eligible for rich results | ✓ Good — saves maintenance burden |
| CSP omitted from .htaccess | HubSpot/GTM/GA4/Fonts require complex allowlists; too risky without testing | — Pending (revisit with real integration IDs) |
| WebP deferred to plugin/hosting | Theme cannot do server-side image conversion | ✓ Good — correct scope boundary |
| HSTS commented in .htaccess | Enable only after SSL confirmed on production | — Pending |
| `generate_do_attr()` wrappers required in all page templates | GP `.site-content` has `display:flex`; omitting wrappers renders sections as horizontal row | ✓ Good — documented in MEMORY.md for all future templates |

---
*Last updated: 2026-03-01 after v1.1 milestone start*
