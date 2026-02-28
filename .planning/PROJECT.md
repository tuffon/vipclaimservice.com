# VIP Claim Service — Marketing Website

## What This Is

A professional marketing website for VIP Claim Service, a boutique public adjusting firm handling both residential and commercial property claims. The site serves as the firm's primary inbound lead generation and credibility platform, built on WordPress with a GeneratePress child theme using modular, component-based architecture. The design follows a modern editorial aesthetic — charcoal base, champagne gold accents, serif/sans-serif typography pairing — positioned to feel confident, understated, and boutique.

## Core Value

Generate qualified inbound leads by establishing VIP Claim Service as a credible, trustworthy authority in property claim advocacy — every design choice, content surface, and technical decision serves conversion or trust-building.

## Requirements

### Validated

(None yet — ship to validate)

### Active

**Theme & Design System**
- [ ] GeneratePress parent theme with custom child theme architecture
- [ ] Design system: deep charcoal base (#2B2B2B range), champagne gold accent applied sparingly (dividers, icons, hover states, micro-details)
- [ ] Typography: clean sans-serif body font + refined serif headings
- [ ] Alternating section backgrounds (soft warm neutrals / white) for visual rhythm
- [ ] Generous whitespace, premium editorial feel
- [ ] Full responsiveness across mobile, tablet, and desktop
- [ ] Sticky header with CTA button
- [ ] Click-to-call on mobile

**Modular Page Sections (Reusable Components)**
- [ ] Hero section (full-width, dark overlay, headline, subhead, CTA)
- [ ] Intro / value proposition block
- [ ] Services grid (icon + title + excerpt, links to service singles)
- [ ] Process steps (numbered visual walkthrough)
- [ ] Testimonials carousel/grid
- [ ] Stats/results bar (claims handled, dollars recovered, years experience)
- [ ] CTA banner (conversion block for use between sections)
- [ ] Latest blog posts section
- [ ] Trust signals bar (licenses, certifications, associations)
- [ ] Contact form section (inline HubSpot embed)
- [ ] Multi-column footer (contact info, navigation, legal)

**Core Pages**
- [ ] Custom homepage template composed of modular sections
- [ ] About page (firm story, values, team — static content at launch)
- [ ] Services overview page (grid linking to individual service pages)
- [ ] Our Process page (step-by-step claim handling walkthrough)
- [ ] Testimonials page (static testimonials block at launch)
- [ ] FAQ page (block content, not CPT — structured Q&A)
- [ ] Areas Served page (geographic coverage with local SEO value)
- [ ] Contact page (HubSpot form, location info, click-to-call)

**Custom Post Types**
- [ ] Claim/Service Type CPT (water damage, fire damage, storm/wind, mold, smoke damage, roof damage) with individual landing pages per type
- [ ] Single service template with structured content: description, process, common scenarios, CTA

**Blog**
- [ ] Blog archive and single post templates
- [ ] Category and tag taxonomy support
- [ ] SEO-optimized post structure

**HubSpot Integration**
- [ ] HubSpot tracking code (header script installation)
- [ ] HubSpot forms embedded via JS embed on Contact page and CTA sections
- [ ] Lead capture forms throughout conversion points

**Technical Foundations**
- [ ] Schema.org structured data (LocalBusiness, FAQPage, Review)
- [ ] Image optimization (WebP support, lazy loading)
- [ ] Google Analytics 4 / Tag Manager setup
- [ ] XML sitemap and robots.txt configuration
- [ ] WordPress security hardening baseline
- [ ] SSL and security headers
- [ ] Caching strategy compatible with managed hosting
- [ ] Performance fundamentals (Core Web Vitals targets)
- [ ] Accessibility fundamentals (WCAG 2.1 AA baseline)

### Recommended After Launch

- Case Studies page + Case Studies CPT (claim type, outcome, amount recovered, narrative)
- Resources / Guides hub (downloadable content, lead magnets)
- Testimonials CPT (structured: name, location, claim type, quote, rating)
- Team Members CPT (structured bios, schema markup)
- FAQ CPT (categorized, FAQ schema for rich snippets)
- Exit-intent or scroll-triggered CTA
- HubSpot expansion (CTAs, email workflows, chat widget, blog integration)

### Out of Scope

- Page builders (Elementor, Divi, WPBakery) — conflicts with custom modular architecture, adds bloat
- E-commerce / payment processing — not a transactional site
- Client portal / document management — operational tool, not marketing
- Multi-language support — English-only market
- User registration / membership — no gated content at launch
- Partner / referral page — low priority, future optional
- Careers page — future if firm grows

## Context

**Industry:** Public adjusting is a trust-intensive service. Policyholders hire public adjusters after property damage — often during stressful situations. The website must immediately communicate competence, legitimacy, and empathy. Competitors range from generic template sites to polished multi-location firms. The charcoal/gold editorial aesthetic deliberately differentiates from the typical navy/white insurance industry look.

**Content status:** Some copy and photography exists but not complete. Site will launch with a mix of real content and polished placeholder content, with real content backfilled post-launch via WordPress CMS.

**Claim types at launch:** Water damage, fire damage, storm/wind damage, mold damage, smoke damage, roof damage — serving both residential and commercial properties.

**SEO strategy:** Individual service landing pages per claim type + Areas Served page + blog content targeting long-tail property damage queries. This three-pronged approach covers service intent, local intent, and informational intent.

**Ongoing updates:** Most content changes happen at the CMS layer (blog posts, testimonials, FAQs) — not through code deployments. The theme architecture must support this cleanly.

## Constraints

- **Theme framework**: GeneratePress parent + custom child theme — lightweight, no page builder dependency
- **CMS**: WordPress (latest stable) — content team manages via admin, not code
- **Integration**: HubSpot free/starter tier — forms and tracking only at launch, expandable later
- **Hosting**: Managed WordPress (WP Engine or SiteGround — TBD) — must be compatible with both
- **Development**: Local development first, Git-managed, eventual deployment to managed host
- **Performance**: Core Web Vitals passing scores targeted
- **Accessibility**: WCAG 2.1 AA baseline

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| GeneratePress + child theme over fully custom | Lightweight foundation, strong hook system, avoids reinventing responsive/accessibility basics | — Pending |
| Charcoal + champagne gold over navy/white | Boutique differentiation from generic insurance industry aesthetic | — Pending |
| Static testimonials at launch, CPT later | Reduces launch scope; CPT adds value only at volume | — Pending |
| FAQ as block content, not CPT at launch | Simpler implementation; CPT upgrade path exists when FAQ volume grows | — Pending |
| Areas Served page at launch | High SEO leverage for local service business; geographic authority from day one | — Pending |
| HubSpot JS embed over iframe for forms | Better styling control, tracking integration, and UX | — Pending |
| No page builder | Maintains clean codebase, avoids bloat, preserves modular architecture control | — Pending |

---
*Last updated: 2026-02-27 after initialization*
