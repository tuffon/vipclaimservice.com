# Project Research Summary

**Project:** VIP Claim Service — Marketing Website
**Domain:** WordPress marketing website for boutique professional services (public adjusting)
**Researched:** 2026-02-27
**Confidence:** MEDIUM-HIGH

## Executive Summary

VIP Claim Service is a well-scoped WordPress marketing website for a boutique public adjusting firm. The stack (GeneratePress + child theme + ACF Pro + HubSpot) is a well-trodden, performant combination with no architectural surprises. The primary risks are not technical — they are content readiness and implementation discipline.

The recommended approach: build a modular child theme on GeneratePress using PHP template parts composed in page templates, with a single CPT for claim/service types. HubSpot forms embed via JS SDK with custom styling; tracking via the official plugin. The design system (charcoal/gold, serif/sans-serif) is implemented through CSS custom properties that override GP's built-in design token system. No page builders, no jQuery, minimal JavaScript.

The most critical insight from research is that this site's success is determined by **content architecture and trust surfaces** more than technology. The information architecture — content silos, internal linking model, service-to-blog funnel, and Areas Served strategy — is the dominant factor for both SEO and conversion. The editorial design aesthetic is itself a major differentiator in an industry dominated by generic navy/white templates.

## Key Findings

### Recommended Stack

See: [STACK.md](./STACK.md) for full details.

**Core technologies:**
- **WordPress 6.7+** (verify current stable): CMS platform
- **GeneratePress 3.5+ / GP Premium**: Lightweight parent theme with hook system and module architecture
- **ACF Pro**: Structured content fields for CPTs and modular sections
- **HubSpot official plugin + JS embed forms**: Lead capture and tracking
- **Yoast SEO**: SEO metadata, sitemaps, schema (safer for client handoff than Rank Math)

**Key stack decisions:**
- No page builders, no jQuery, no CSS frameworks beyond GP
- GP Premium Elements module for site-wide hook-based injections; child theme template parts for core sections
- CSS custom properties for design system; override GP's own custom properties at `:root`
- Optional SCSS pipeline only if CSS exceeds ~500 lines
- LocalWP for development, Git tracks only child theme

### Expected Features

See: [FEATURES.md](./FEATURES.md) for full details.

**Table stakes (must have — site feels broken without):**
- License/certification display, real testimonials, physical address/phone everywhere
- Professional visuals, mobile responsive, SSL, schema markup
- Click-to-call on mobile, contact forms on multiple pages, clear CTAs
- Process walkthrough, FAQ section, Core Web Vitals performance

**Differentiators (competitive advantage):**
- Quantified results bar (claims handled, $ recovered)
- Editorial design quality (charcoal/gold — top 5% of PA sites visually)
- Fee transparency, process transparency, empathy-first messaging
- Service-specific landing pages with genuine depth (not thin content)

**Anti-features (deliberately NOT building):**
- Aggressive popups, unmonitored chat, auto-play video, hero carousels
- Stock photos of people in hard hats, keyword-stuffed content
- Multiple competing CTAs, social media feed embeds

**Trust patterns (conversion through credibility):**
- Empathy-first messaging hierarchy
- Risk reversal framing ("free claim review, no upfront cost")
- Social proof adjacent to conversion points
- Specificity over superlatives (real numbers, not "we're the best")

### Architecture Approach

See: [ARCHITECTURE.md](./ARCHITECTURE.md) for full details.

**Major components:**
1. **GeneratePress parent** — responsive grid, accessibility, hook system, CSS framework
2. **Child theme design system** — CSS custom properties, typography, color tokens
3. **Template parts (/template-parts/sections/)** — modular PHP components composed in page templates
4. **CPT architecture** — `vip_service` post type with taxonomy, registered in theme
5. **GP hook customizations** — header CTA, footer, mobile elements via action hooks
6. **HubSpot integration** — tracking script in head, JS embed forms in containers

**Key architectural pattern:** Template parts with `$args` (WordPress 5.5+) for modular section composition. Homepage uses `front-page.php` that calls `get_template_part()` for each section. This is preferred over block patterns because sections need dynamic data (WP_Query) and programmatic composition.

### Content & Information Architecture

See: [CONTENT-IA.md](./CONTENT-IA.md) for full details.

**This is the most impactful research dimension.** Key findings:

1. **Hub-and-spoke IA** with content silos per claim type. Each service page is the top of its silo; blog posts in matching categories feed authority upward.
2. **Blog-to-service funnel**: Every blog post links to its parent service page → service pages have CTAs → contact page captures leads.
3. **Areas Served strategy**: Hub page at launch, individual city pages post-launch for local SEO. Use hierarchical WordPress pages, not a CPT.
4. **Page-to-module matrix**: Service singles are the most module-dense pages (9+ sections). Every page includes CTA banner and hero.
5. **URL structure**: `/services/{slug}/` for CPT, `/blog/{slug}/` for posts, `/areas-served/{city}/` for city pages. Set `with_front => false` on CPT rewrite.
6. **Content siloing**: 6 primary silos (one per claim type) + 2 supporting pillars (general insurance, local/geographic).

### Critical Pitfalls

See: [PITFALLS.md](./PITFALLS.md) for full details.

**Top 5 pitfalls to prevent:**

1. **HubSpot script tanks Core Web Vitals** — Load async/defer, delay until interaction or conditionally load per page. Measure impact with Lighthouse.
2. **CSS specificity wars with GeneratePress** — Override GP via CSS custom properties, not selector battles. Never use `!important` (except HubSpot form overrides). Namespace all custom classes `vip-`.
3. **CPT URL structure baked in wrong** — Decide URL structure before `register_post_type()`. Set `with_front => false`. Use `has_archive => false` to avoid collision with Services page. Cannot easily change after launch.
4. **Thin content on service pages** — Minimum 1,200-2,000 words per service page with unique content. Launch with fewer strong pages rather than 6 thin pages.
5. **Section architecture over-engineering** — Limit ACF fields to 5-7 per section. Start hardcoded, add configurability only when real editing needs emerge.

## Implications for Roadmap

Based on research, suggested phase structure:

### Phase 1: Development Environment & Theme Foundation
**Rationale:** Everything depends on the child theme scaffold, design system, and local dev environment.
**Delivers:** Working local WordPress with GeneratePress child theme, CSS custom properties, GP Customizer settings, asset pipeline, Git repo.
**Addresses:** Foundation for all features; sets up deployment pipeline.
**Avoids:** Pitfall 2 (CSS specificity), Pitfall 3 (GP update resilience), Pitfall 10 (deployment).

### Phase 2: Design System & Global Components
**Rationale:** Global elements (header, footer, navigation, CTA, mobile bar) must exist before page templates can be assembled. The charcoal/gold design system is the visual foundation everything inherits.
**Delivers:** Complete design system in CSS, global header with CTA, multi-column footer, mobile CTA bar, sticky header, button system, section patterns.
**Addresses:** D8 (editorial design aesthetic), V1 (click-to-call), V4 (sticky header), trust signals bar.
**Avoids:** Pitfall 1 (hook priority), Pitfall 13 (centralized phone number).

### Phase 3: CPT & Content Architecture
**Rationale:** Can run parallel to Phase 2. Service CPT registration, single template, and services grid are independent of global design components. URL structure must be locked before content creation.
**Delivers:** `vip_service` CPT, single-service template with all sections, services grid module, taxonomy registration.
**Addresses:** C6 (service landing pages), CPT architecture from CONTENT-IA.md.
**Avoids:** Pitfall 6 (URL structure), Pitfall 12 (canonical issues), Pitfall 15 (thin content template encourages depth).

### Phase 4: Homepage & Core Page Templates
**Rationale:** Depends on Phases 2 + 3. Composes modular sections into complete page templates.
**Delivers:** Homepage (front-page.php), About, Our Process, Testimonials, FAQ, Areas Served, Contact page templates.
**Addresses:** All core page requirements from PROJECT.md. Page-to-module matrix from CONTENT-IA.md.
**Avoids:** Pitfall 9 (over-engineering sections — start lean).

### Phase 5: Blog & Dynamic Content
**Rationale:** Blog templates depend on design system (Phase 2). Blog category structure supports content silos from CONTENT-IA.md.
**Delivers:** Blog archive, blog single, latest-posts module, category archives, blog sidebar.
**Addresses:** D3 (editorial blog), blog-to-service funnel from CONTENT-IA.md.

### Phase 6: HubSpot, Analytics & Integrations
**Rationale:** Integration layer sits on top of completed templates. Forms need pages to embed in. Tracking needs content to track.
**Delivers:** HubSpot tracking script, HubSpot form embeds with custom styling, GA4/GTM setup, schema.org markup.
**Addresses:** All HubSpot requirements, V8 (analytics), C9 (schema markup).
**Avoids:** Pitfall 4 (HubSpot CWV impact), Pitfall 5 (form styling), Pitfall 7 (schema correctness).

### Phase 7: Performance, Accessibility & Launch Prep
**Rationale:** Polish and verification pass. Cannot optimize until everything is built.
**Delivers:** Core Web Vitals passing scores, accessibility audit, SEO configuration, cross-browser testing, security hardening, pre-launch checklist.
**Addresses:** V5 (CWV), WCAG 2.1 AA, security, all "looks done but isn't" items from PITFALLS.md.
**Avoids:** Pitfall 8 (image optimization), Pitfall 14 (security hardening).

### Phase Ordering Rationale

- **Phases 2 and 3 can run in parallel** — they share only a dependency on Phase 1 (foundation). This is the primary parallelization opportunity.
- **Phase 4 requires both 2 and 3** — homepage composes sections (Phase 2) that query CPT data (Phase 3).
- **Phase 5 (blog) can overlap with Phase 4** — blog templates need the design system but not the homepage.
- **Phase 6 (integrations) comes after page templates** — forms need pages to live on; schema needs content to describe.
- **Phase 7 is always last** — optimization and verification require a complete site.

### Research Flags

Phases likely needing deeper research during planning:
- **Phase 2:** Verify GP hook names, CSS custom property names, and GP Premium module behavior against installed GP source code. Install GP locally first.
- **Phase 6:** Verify HubSpot plugin slug, form embed API current behavior, GA4 setup in 2026.

Phases with standard patterns (skip research-phase):
- **Phase 1:** Standard child theme scaffolding — well-documented.
- **Phase 3:** Standard CPT registration — core WordPress API.
- **Phase 5:** Standard blog template customization.
- **Phase 7:** Standard optimization checklist.

## Confidence Assessment

| Area | Confidence | Notes |
|------|------------|-------|
| Stack | MEDIUM | Architecture patterns HIGH; version numbers need verification |
| Features | MEDIUM-HIGH | Established professional services patterns; competitor audit would increase to HIGH |
| Architecture | MEDIUM | WP patterns HIGH; GP-specific hook names need local verification |
| Pitfalls | MEDIUM-HIGH | Well-documented, stable platform pitfalls |
| Content & IA | HIGH | Mature SEO architecture patterns; stable conventions |

**Overall confidence:** MEDIUM-HIGH

### Gaps to Address

1. **Version verification pass:** Before development begins, verify current versions of WordPress, GeneratePress, GP Premium, ACF Pro, and HubSpot plugin at their official sites. 10-minute task.
2. **GP hook verification:** After installing GeneratePress locally, inspect source code to confirm exact hook names and CSS custom property names.
3. **Live competitor audit:** Review 5-10 top-ranking PA sites in VIP's service area to validate differentiation opportunities identified in FEATURES.md.
4. **Content readiness audit:** Determine which features have real content (testimonials, stats, team photos, license numbers) vs. need content creation. Content is the biggest launch risk.
5. **HubSpot tier confirmation:** Verify that the multi-step intake qualifier form (X1, post-launch) is feasible on HubSpot's free/starter tier.

## Sources

### Primary (HIGH confidence)
- WordPress template hierarchy, CPT registration, child theme mechanics — stable core APIs
- GeneratePress architecture patterns — stable framework, well-documented
- Professional services web conversion patterns — established behavioral research
- Content siloing and hub-and-spoke IA — mature SEO architecture pattern
- Local SEO for service businesses — well-documented Google guidelines

### Secondary (MEDIUM confidence)
- GeneratePress specific hook names and CSS properties — based on GP 3.x; verify against installed source
- Plugin version numbers — projected from May 2025 training data
- HubSpot embed API — stable but verify current documentation
- Competitor landscape claims — based on industry knowledge, not live audit

### Tertiary (LOW confidence)
- PHP 8.4 compatibility with WordPress ecosystem
- Current pricing for licensed plugins (ACF Pro, GP Premium)
- SiteGround vs WP Engine specific feature comparison in 2026

---
*Research completed: 2026-02-27*
*Ready for roadmap: yes*
