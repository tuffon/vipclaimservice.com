# Content & Information Architecture Research

**Domain:** Professional services marketing website (public adjusting)
**Researched:** 2026-02-27
**Confidence:** HIGH (established WordPress IA patterns, stable local SEO conventions, mature professional services design patterns)

## Site Architecture Overview

```
HOME
|
+-- /about/
+-- /services/                          [Services Overview — archive/hub page]
|   +-- /services/water-damage/         [CPT single]
|   +-- /services/fire-damage/          [CPT single]
|   +-- /services/storm-wind-damage/    [CPT single]
|   +-- /services/mold-damage/          [CPT single]
|   +-- /services/smoke-damage/         [CPT single]
|   +-- /services/roof-damage/          [CPT single]
|
+-- /our-process/
+-- /testimonials/
+-- /faq/
+-- /areas-served/                      [Hub page]
|   +-- /areas-served/miami/            [City page — post-launch]
|   +-- /areas-served/fort-lauderdale/  [City page — post-launch]
|   +-- /areas-served/{city-slug}/      [City pages as volume grows]
|
+-- /blog/                              [Blog archive]
|   +-- /blog/{post-slug}/             [Blog singles]
|   +-- /blog/category/{cat-slug}/     [Category archives]
|
+-- /contact/
+-- /privacy-policy/
+-- /terms-of-service/
```

**Depth:** Maximum 3 levels. No page is more than 3 clicks from home. This is critical for both crawl efficiency and user navigation in a trust-sensitive domain.

---

## URL Hierarchy

### Recommended URL Structure with SEO Rationale

| URL | Content Type | SEO Rationale |
|-----|-------------|---------------|
| `/` | Homepage | Targets brand + primary keyword ("public adjuster [region]") |
| `/about/` | Static page | Supports E-E-A-T (Experience, Expertise, Authoritativeness, Trust) signals |
| `/services/` | CPT archive | Hub page targeting "public adjuster services"; passes authority to children |
| `/services/water-damage/` | CPT single | Targets "water damage public adjuster" / "water damage claim help" |
| `/services/fire-damage/` | CPT single | Targets "fire damage claim adjuster" |
| `/services/storm-wind-damage/` | CPT single | Targets "storm damage claim" / "wind damage public adjuster" |
| `/services/mold-damage/` | CPT single | Targets "mold damage insurance claim" |
| `/services/smoke-damage/` | CPT single | Targets "smoke damage claim adjuster" |
| `/services/roof-damage/` | CPT single | Targets "roof damage insurance claim" |
| `/our-process/` | Static page | Reduces friction, builds trust; targets "how public adjusters work" |
| `/testimonials/` | Static page (CPT post-launch) | Social proof; supports conversion |
| `/faq/` | Static page (CPT post-launch) | Targets long-tail questions; FAQ schema eligible |
| `/areas-served/` | Static hub page | Geographic authority hub; targets "[service] near me" and regional terms |
| `/areas-served/{city}/` | City landing pages (post-launch) | Targets "public adjuster in [city]" — high-intent local queries |
| `/blog/` | Post archive | Informational content hub |
| `/blog/{post-slug}/` | Blog single | Long-tail informational queries |
| `/blog/category/{cat-slug}/` | Category archive | Topical clustering for authority |
| `/contact/` | Static page | Conversion endpoint |

### URL Rules

1. **Use `/services/` as the CPT slug, not `/claim-types/` or `/service/`.** "Services" is what users search for and expect. Singular vs. plural: use plural for the archive slug, which WordPress then uses as the base for singles.
2. **Hyphens between words.** Standard SEO convention.
3. **No dates in blog URLs.** Use `/blog/{post-slug}/` not `/blog/2026/02/post/`. Evergreen content should not carry date artifacts in URLs.
4. **Trailing slashes consistently.** WordPress default; enforce with permalink settings.
5. **No `/page/` or `/category/` prefixes for service taxonomy.** Keep service URLs flat under `/services/`.

### Permalink Settings (WordPress)

```
Settings > Permalinks:
  Custom Structure: /blog/%postname%/

CPT "service" registered with:
  'rewrite' => array('slug' => 'services', 'with_front' => false)
```

**IMPORTANT:** Set `with_front => false` on the service CPT rewrite so that service URLs are `/services/water-damage/` and NOT `/blog/services/water-damage/`. This is a common WordPress mistake.

---

## Content Types

### Pages (Static WordPress Pages)

Use standard WordPress pages for content that:
- Has a fixed structure unique to that page
- Does not repeat a pattern across multiple entries
- Is not expected to grow into a collection

| Page | Slug | Template | Notes |
|------|------|----------|-------|
| Home | `/` (front page) | `front-page.php` | Custom modular template; most complex layout |
| About | `/about/` | `page-about.php` | Firm story, values, team bios |
| Our Process | `/our-process/` | `page-process.php` | Step-by-step walkthrough |
| Testimonials | `/testimonials/` | `page-testimonials.php` | Static at launch; migrate to CPT archive when volume justifies |
| FAQ | `/faq/` | `page-faq.php` | Block content with FAQ schema; migrate to CPT when volume grows |
| Areas Served | `/areas-served/` | `page-areas-served.php` | Hub page; manually curated city listings with map |
| Contact | `/contact/` | `page-contact.php` | HubSpot form, location info, phone |
| Privacy Policy | `/privacy-policy/` | Default page template | Legal requirement |
| Terms of Service | `/terms-of-service/` | Default page template | Legal requirement |

**Rationale for static pages:** These are all one-off pages with unique layouts. Making them CPTs would add unnecessary abstraction for content that has no repeating pattern.

### Custom Post Types

#### Service (Claim Type) CPT

**Slug:** `service`
**Archive:** Yes, at `/services/`
**Public:** Yes
**Hierarchical:** No (these are not parent-child; they are peers)
**Supports:** `title`, `editor`, `thumbnail`, `excerpt`, `custom-fields`

**Why CPT, not pages:** Service pages share an identical layout pattern (hero, description, scenarios, process, CTA). A CPT enforces structural consistency, enables archive generation, and allows querying by taxonomy. This is the textbook use case for a CPT.

**Custom Fields (ACF or native meta):**

| Field | Type | Purpose |
|-------|------|---------|
| `service_subtitle` | Text | Short tagline below title ("Expert advocacy for water damage claims") |
| `service_icon` | Image/SVG | Icon used in services grid on overview page |
| `service_description` | WYSIWYG | Main content body (alternative to post content if more control needed) |
| `common_scenarios` | Repeater | List of common damage scenarios for this claim type |
| `process_steps` | Repeater | Claim-type-specific process steps (optional override of global process) |
| `faq_items` | Repeater | Service-specific FAQs for inline FAQ section + schema |
| `cta_heading` | Text | Custom CTA heading (default fallback if empty) |
| `cta_text` | Text | Custom CTA body text (default fallback if empty) |
| `related_blog_category` | Taxonomy term selector | Links to blog category for auto-populating related posts |
| `seo_target_keyword` | Text | Primary keyword target (for editorial reference, not output) |

**Single template:** `single-service.php`
**Archive template:** `archive-service.php` (the Services overview page)

**Template sections for single-service.php:**
1. Hero (title, subtitle, background image)
2. Service description (main content)
3. Common scenarios (repeater field, icon list or cards)
4. Our process for this claim type (steps — uses global process with optional overrides)
5. Inline FAQ (repeater, with FAQ schema markup)
6. Related blog posts (auto-pulled from linked category)
7. Testimonial highlight (1-2 relevant testimonials)
8. CTA banner (custom or default)
9. Other services grid (links to sibling services)

#### Service Taxonomy: `service_category`

**Create a custom taxonomy on the service CPT:**

| Term | Slug | Purpose |
|------|------|---------|
| Residential | `residential` | Filter/group residential claim types |
| Commercial | `commercial` | Filter/group commercial claim types |

**Why:** Enables filtering on the services archive page ("View residential services" / "View commercial services"). Many claim types serve both, so services can have both terms. This taxonomy also becomes useful for blog posts (see below).

**Important:** At launch with 6 services, this taxonomy is lightweight. Its real value emerges when services expand (e.g., adding "business interruption," "flood damage," "vandalism") and filtering becomes necessary.

#### Post-Launch CPTs (Planned Upgrades)

These are documented here for IA planning — they affect URL reservation and template architecture even though they ship later.

| CPT | Slug | Archive URL | Trigger to Build |
|-----|------|-------------|-----------------|
| Testimonial | `testimonial` | None (no public archive; displayed via queries) | 10+ testimonials collected |
| Case Study | `case-study` | `/case-studies/` | First completed case narrative available |
| FAQ | `faq-item` | None (no public archive; displayed via queries) | 20+ FAQ items across categories |
| Team Member | `team-member` | None (displayed on About page) | 3+ team members |

### Blog / Posts

**WordPress native posts with custom permalink:** `/blog/%postname%/`

#### Category Structure

Categories should mirror service topics to create content silos. Each service page has a natural blog category counterpart.

| Category | Slug | Mapped Service | Content Focus |
|----------|------|----------------|---------------|
| Water Damage | `water-damage` | Water Damage service | Water damage prevention, claim tips, restoration |
| Fire Damage | `fire-damage` | Fire Damage service | Fire safety, fire claim process, rebuild tips |
| Storm & Wind | `storm-wind` | Storm/Wind service | Storm prep, hurricane claims, wind damage |
| Mold | `mold` | Mold Damage service | Mold prevention, mold claims, remediation |
| Smoke Damage | `smoke-damage` | Smoke Damage service | Smoke damage signs, claim filing, cleanup |
| Roof Damage | `roof-damage` | Roof Damage service | Roof maintenance, roof claim tips, inspection |
| Insurance Claims | `insurance-claims` | None (general) | General claims advice, policyholder rights, industry news |
| Property Maintenance | `property-maintenance` | None (general) | Preventive content that drives awareness |

**Rationale:** 1:1 category-to-service mapping enables automatic "Related Posts" on service pages and creates clear topical silos. The two general categories capture content that spans multiple services.

#### Tag Strategy

Tags are supplementary, not structural. Use for cross-cutting concerns:

- `residential`, `commercial` (property type)
- `hurricane`, `flooding`, `hail` (specific events/causes)
- `insurance-tips`, `claim-process`, `policyholder-rights` (content themes)
- `florida`, `miami`, `south-florida` (geographic, supports local SEO)

**Rule:** No tag should have fewer than 3 posts. Orphan tags dilute crawl budget. Do not create tags speculatively.

---

## Information Architecture Patterns

### Service Page Architecture

Each service single page (`/services/water-damage/`, etc.) is the primary SEO landing page for that claim type. These pages must serve dual intent: informational (what is this type of damage claim?) and transactional (I need help with this claim — contact).

**Section-by-section breakdown:**

```
+--------------------------------------------------+
|  HERO                                             |
|  H1: "Water Damage Public Adjuster"               |
|  Subtitle: "Expert claim advocacy for..."          |
|  CTA Button: "Get Your Free Claim Review"          |
+--------------------------------------------------+
|  TRUST BAR                                         |
|  [Licensed] [X Claims Handled] [$ Recovered]       |
+--------------------------------------------------+
|  SERVICE DESCRIPTION                               |
|  2-3 paragraphs: what this service covers,         |
|  why policyholders need an adjuster for this type  |
|  H2: "How We Help With Water Damage Claims"        |
+--------------------------------------------------+
|  COMMON SCENARIOS                                  |
|  H2: "Types of Water Damage We Handle"             |
|  - Burst pipes                                     |
|  - Flooding                                        |
|  - Appliance leaks                                 |
|  - Roof leaks                                      |
|  (Icon grid or checklist format)                   |
+--------------------------------------------------+
|  PROCESS STEPS                                     |
|  H2: "Our Water Damage Claim Process"              |
|  1. Free inspection  2. Document  3. File          |
|  4. Negotiate  5. Settle                           |
+--------------------------------------------------+
|  FAQ SECTION                                       |
|  H2: "Water Damage Claim FAQs"                    |
|  3-5 Q&A pairs specific to this claim type         |
|  (FAQ schema markup on this section)               |
+--------------------------------------------------+
|  RELATED BLOG POSTS                                |
|  H2: "Water Damage Resources"                     |
|  3 latest posts from "water-damage" category       |
+--------------------------------------------------+
|  TESTIMONIAL                                       |
|  1-2 relevant testimonials (manually selected or   |
|  tagged for this service)                          |
+--------------------------------------------------+
|  CTA BANNER                                        |
|  "Dealing with water damage? Get your free         |
|   claim review today."                             |
|  [Phone] [Form Button]                             |
+--------------------------------------------------+
|  OTHER SERVICES                                    |
|  H2: "Other Claims We Handle"                     |
|  Grid of sibling services (5 remaining)            |
+--------------------------------------------------+
```

**SEO notes for service pages:**
- H1 must contain primary keyword ("Water Damage Public Adjuster" or "Water Damage Claim Help")
- Each section uses H2s targeting secondary keywords
- FAQ section earns FAQ rich snippets via structured data
- "Other Services" section creates internal links to all sibling service pages (critical for interlinking)
- Related blog posts section creates downward links into the content silo
- Word count target: 1,200-2,000 words per service page (sufficient for topical depth without thin content)

### Blog-to-Service Funnel

The blog serves three strategic functions:
1. **Top-of-funnel traffic acquisition** via long-tail informational queries
2. **Topical authority building** to strengthen service page rankings
3. **Internal link equity distribution** to service pages

**Funnel structure:**

```
AWARENESS (Blog)                    CONSIDERATION (Service)         CONVERSION
+------------------------+         +---------------------+         +---------+
| "How to file a water   | ------> | /services/           | ------> | /contact |
|  damage insurance      |  link   |  water-damage/       |  CTA    |          |
|  claim in Florida"     |         |                     |         |          |
+------------------------+         +---------------------+         +---------+

| "Signs of hidden mold  | ------> | /services/           | ------> | /contact |
|  after a flood"        |  link   |  mold-damage/        |  CTA    |          |
+------------------------+         +---------------------+         +---------+
```

**Blog linking rules:**

1. **Every blog post must link to its parent service page** at least once in the body content, using keyword-rich anchor text. Example: a post about "5 mistakes when filing a water damage claim" links to `/services/water-damage/` with anchor text "water damage public adjuster" or "our water damage claim services."

2. **Every blog post must include a CTA** — either inline (contextual link/button mid-content) or end-of-post (CTA banner module). The CTA drives to either the relevant service page or directly to `/contact/`.

3. **Blog posts should link to 1-2 related blog posts** within the same category (sibling linking within the silo).

4. **Service pages link back to blog** via the "Related Posts" section, creating bidirectional linking within each silo.

**Blog content types by intent:**

| Content Type | Example Title | Primary Keyword Intent | Funnel Stage |
|-------------|--------------|----------------------|-------------|
| How-to guide | "How to Document Water Damage for Your Insurance Claim" | Informational | Top |
| Checklist | "Storm Damage Claim Checklist: What to Do First" | Informational | Top |
| Explainer | "What Does a Public Adjuster Do?" | Informational | Middle |
| Comparison | "Public Adjuster vs. Insurance Company Adjuster" | Commercial investigation | Middle |
| Local | "Hurricane Season in South Florida: Preparing Your Property" | Local informational | Top |
| Myth-busting | "5 Myths About Filing a Mold Damage Claim" | Informational | Top |
| News/Update | "New Florida Insurance Regulations: What Policyholders Should Know" | Informational/Timely | Top |

### Areas Served Strategy

**This is critical for local SEO.** Public adjusting is an inherently local service. The Areas Served strategy has two tiers:

#### Tier 1: Hub Page (Launch)

**URL:** `/areas-served/`
**Template:** `page-areas-served.php`

**Content:**
- H1: "Areas We Serve" or "Public Adjusting Services in [Region]"
- Introductory paragraph about service coverage area
- Interactive or static map showing coverage area
- List of cities/counties served, grouped by region/county
- Each city name is either:
  - A link to a dedicated city page (when it exists), OR
  - Plain text with the city name (when no dedicated page yet)
- Brief paragraph about willingness to travel / service radius
- CTA: "Don't see your area? Contact us."

**Schema:** `LocalBusiness` with `areaServed` property listing coverage areas.

#### Tier 2: Individual City Pages (Post-Launch)

**URL:** `/areas-served/{city-slug}/` (e.g., `/areas-served/miami/`)
**Implementation:** WordPress pages with parent page set to "Areas Served" OR a lightweight CPT.

**Recommendation: Use WordPress pages (hierarchical) with the Areas Served page as parent.** Reasons:
- City pages are few (10-30 over time, not hundreds)
- Each needs unique local content (not just a template swap)
- Page hierarchy naturally creates `/areas-served/miami/` URLs
- No need for taxonomies, archives, or custom fields beyond what pages provide

**If the firm later needs 50+ city pages with templated content, migrate to a CPT.** But for a boutique firm, hierarchical pages are simpler and sufficient.

**City page content formula (avoid thin/duplicate content):**

Each city page must have unique, substantive content. The danger zone is creating 20 pages that all say the same thing with the city name swapped. Google penalizes this.

**Required unique content per city page:**
1. H1: "Public Adjuster in [City], [State]"
2. 2-3 paragraphs about public adjusting services specific to that area (local weather patterns, common property types, specific challenges)
3. Common claim types in that area (e.g., Miami = hurricane/wind; inland = flooding/mold)
4. Local knowledge signals (neighborhood names, county references, local building codes)
5. Relevant service links (grid of services with local context)
6. Local testimonial (if available)
7. CTA with phone number
8. Embedded map centered on that city

**Minimum word count:** 500 unique words per city page. Do NOT launch a city page with only 150 words of swapped-city boilerplate.

**Priority cities to launch first:** Start with the 3-5 cities where the firm has the most clients or wants to grow. Quality over quantity.

### Internal Linking Model

Internal linking is the backbone of this site's SEO architecture. The model uses a **hub-and-spoke** pattern with **content silos.**

```
                        HOME
                       / | \ \
                      /  |  \ \
                     /   |   \ \
               ABOUT  SERVICES  AREAS   BLOG
                      (hub)     (hub)   (hub)
                     /|||||\     /|\     /|||\
                    / ||||| \   / | \   / ||| \
                   S1 S2..S6  C1 C2 C3 P1 P2..Pn

   S = Service page    C = City page    P = Blog post

   Linking rules:
   - Home links to all hubs
   - Services hub links to all service singles
   - Each service single links to all sibling services ("Other services" section)
   - Each service single links to related blog posts (same category)
   - Each blog post links UP to its parent service page
   - Each blog post links SIDEWAYS to 1-2 sibling posts (same category)
   - Areas Served hub links to all city pages
   - City pages link to relevant services
   - CTA on every page links to /contact/
```

**Linking priorities (most important first):**

1. **Service singles <-> Blog posts** (bidirectional silo links — this is the primary authority-building mechanism)
2. **Services hub -> Service singles** (distributes hub authority to individual pages)
3. **Service singles <-> Service singles** ("Other services" cross-links keep users in the services section)
4. **Home -> Services hub + key service pages** (passes homepage authority)
5. **City pages -> Service singles** (local + service intent connection)
6. **Blog posts -> Blog posts** (sibling links within categories build silo depth)

**Anchor text rules:**
- Use keyword-rich anchors for service links (e.g., "water damage claim help" not "click here")
- Vary anchor text across pages — do not use identical anchor text for every link to the same page
- Use natural language anchors for blog-to-blog links
- City pages use "[City] public adjuster" variants for links back to services

---

## Content Siloing

Content silos group related content to build topical authority. For VIP Claim Service, there are **six primary silos** (one per claim type) plus **two supporting pillars.**

### Primary Silos (Service-Based)

Each silo has the same structure:

```
SILO: Water Damage
|
+-- /services/water-damage/                 [Pillar page - top of silo]
+-- /blog/how-to-file-water-damage-claim/   [Supporting content]
+-- /blog/water-damage-documentation-tips/  [Supporting content]
+-- /blog/burst-pipe-claim-guide/           [Supporting content]
+-- /blog/category/water-damage/            [Category archive - silo index]
```

**Silo integrity rules:**
- Blog posts in the "water-damage" category link primarily to `/services/water-damage/` and to each other
- They do NOT scatter links to unrelated service pages
- Cross-silo links are acceptable but should be secondary to within-silo links
- The service page is always the TOP of the silo — it receives the most internal links within its cluster

### Supporting Pillars

| Pillar | Purpose | Content |
|--------|---------|---------|
| Insurance Claims (general) | Broader authority | Posts about claim process, policyholder rights, adjuster vs. insurance company — links to multiple service pages |
| Local/Geographic | Local authority | Posts about regional weather, local insurance regulations, area-specific property issues — links to Areas Served pages |

### Silo Maintenance Guidelines

- When publishing a new blog post, assign it to ONE primary category (its silo)
- Add 2-3 internal links: one to the silo's service page, 1-2 to sibling posts in the same category
- Monthly audit: ensure no orphan posts (posts with zero internal links to/from them)
- Quarterly audit: check that service pages' "Related Posts" sections are pulling fresh content

---

## Page-to-Module Mapping

This defines which modular sections appear on which pages. This directly informs template development.

### Module Inventory

| Module ID | Module Name | Description |
|-----------|-------------|-------------|
| `hero` | Hero Section | Full-width hero with background image, H1, subhead, CTA |
| `intro` | Intro / Value Prop | 1-2 column text block with heading and body |
| `services-grid` | Services Grid | Grid of service cards (icon + title + excerpt + link) |
| `process-steps` | Process Steps | Numbered visual walkthrough (3-5 steps) |
| `testimonials` | Testimonials | Carousel or grid of testimonial cards |
| `stats-bar` | Stats/Results Bar | Key metrics: claims handled, $ recovered, years |
| `cta-banner` | CTA Banner | Conversion block with heading, text, button(s) |
| `blog-latest` | Latest Blog Posts | 3 recent posts with thumbnail, title, excerpt |
| `trust-signals` | Trust Signals Bar | Licenses, certifications, association logos |
| `contact-form` | Contact Form | HubSpot form embed with supporting text |
| `faq-section` | FAQ Section | Accordion Q&A with FAQ schema |
| `team-grid` | Team Grid | Team member cards (photo, name, title, bio) |
| `areas-map` | Areas Map | Service area map with city listings |
| `other-services` | Other Services | Grid of sibling service links |
| `related-posts` | Related Blog Posts | 3 posts from a specific category |
| `scenarios-list` | Common Scenarios | Icon list or card grid of damage scenarios |
| `page-content` | Page Content | Standard WYSIWYG content block |

### Page-to-Module Matrix

| Page | Modules (in order) |
|------|-------------------|
| **Home** | `hero` > `intro` > `services-grid` > `stats-bar` > `process-steps` > `testimonials` > `cta-banner` > `blog-latest` > `trust-signals` |
| **About** | `hero` > `page-content` (firm story) > `team-grid` > `trust-signals` > `stats-bar` > `cta-banner` |
| **Services Archive** | `hero` > `intro` > `services-grid` (full set, expanded) > `cta-banner` > `trust-signals` |
| **Service Single** | `hero` > `trust-signals` > `page-content` (service description) > `scenarios-list` > `process-steps` > `faq-section` > `related-posts` > `testimonials` > `cta-banner` > `other-services` |
| **Our Process** | `hero` > `intro` > `process-steps` (expanded, detailed) > `cta-banner` > `testimonials` > `trust-signals` |
| **Testimonials** | `hero` > `testimonials` (full collection) > `cta-banner` |
| **FAQ** | `hero` > `faq-section` (all FAQs, grouped by topic) > `cta-banner` |
| **Areas Served** | `hero` > `intro` > `areas-map` > `services-grid` (compact) > `cta-banner` |
| **City Page** | `hero` > `page-content` (local content) > `services-grid` (compact) > `testimonials` (local if available) > `cta-banner` |
| **Contact** | `hero` > `contact-form` > `areas-map` (compact) > `trust-signals` |
| **Blog Archive** | `hero` (simplified) > post listing with sidebar |
| **Blog Single** | Post content > `related-posts` > `cta-banner` |

**Key observations:**
- `cta-banner` appears on every page (conversion is always one click away)
- `trust-signals` appears on most pages (trust is persistent)
- `hero` appears on every page (consistent visual identity)
- Service singles are the most module-dense pages (they do the most SEO + conversion work)

---

## Taxonomy Design

### Built-in Taxonomies

| Taxonomy | Applied To | Purpose | Archive? |
|----------|-----------|---------|----------|
| Category | Posts (blog) | Content siloing; 1:1 mapping to services | Yes, at `/blog/category/{slug}/` |
| Tag | Posts (blog) | Cross-cutting metadata (property type, event, location) | No (set `noindex` on tag archives to avoid thin content) |

### Custom Taxonomies

| Taxonomy | Slug | Applied To | Purpose | Archive? |
|----------|------|-----------|---------|----------|
| Service Category | `service_category` | Service CPT | Residential vs. Commercial classification | Optional (could enable `/services/category/residential/` if useful) |
| Claim Type | `claim_type` | Posts (blog) | Mirror of service types; allows blog posts to be tagged with specific claim types for cross-reference | No (redundant with categories for now; revisit if content model expands) |

**Recommendation:** At launch, the `service_category` taxonomy on the service CPT (residential/commercial) is the only custom taxonomy needed. The blog category structure handles content siloing adequately. Do not over-taxonomize at launch.

**Post-launch taxonomy additions:**

| Taxonomy | Applied To | Trigger | Purpose |
|----------|-----------|---------|---------|
| Testimonial Service | Testimonial CPT | When testimonial CPT ships | Links testimonials to service types for filtered display |
| Case Study Outcome | Case Study CPT | When case study CPT ships | Categorize by outcome type (full recovery, partial, etc.) |
| FAQ Topic | FAQ CPT | When FAQ CPT ships | Group FAQs by topic for organized display |

---

## Schema / Structured Data Strategy

Structured data is critical for rich snippets in search results. Each page type gets specific schema.

| Page | Schema Type(s) | Key Properties | Rich Result Potential |
|------|---------------|----------------|---------------------|
| **All pages** | `LocalBusiness` (site-wide via JSON-LD in header) | name, address, phone, url, areaServed, priceRange, image | Business Knowledge Panel |
| **Home** | `Organization` + `LocalBusiness` | Same as above + sameAs (social profiles) | Knowledge Panel, logo |
| **Service Singles** | `Service` + `FAQPage` (for FAQ section) | name, description, provider, areaServed + FAQ Q&A pairs | FAQ rich snippets |
| **FAQ Page** | `FAQPage` | All Q&A pairs on the page | FAQ rich snippets |
| **Blog Posts** | `Article` + `BreadcrumbList` | headline, datePublished, author, image + breadcrumb trail | Article rich results, breadcrumbs |
| **Testimonials** | `Review` + `AggregateRating` (if multiple) | reviewBody, author, ratingValue | Star ratings (use cautiously -- Google's policy requires genuine third-party reviews) |
| **About** | `Organization` + `Person` (for team members) | Team member structured data | Knowledge Panel enrichment |
| **Contact** | `LocalBusiness` (reinforced) | Full contact details, hours | Contact info in Knowledge Panel |
| **Areas Served / City Pages** | `LocalBusiness` with `areaServed` | Specific city/region as areaServed | Local pack eligibility |

**Implementation approach:**
- Use a single JSON-LD block in the `<head>` of each page
- Generate schema server-side in the theme (not via plugin if possible, for control)
- If using a plugin, Yoast SEO or Rank Math can handle most schema automatically; supplement with custom JSON-LD for `Service` and `FAQPage` types that plugins may not fully support
- Validate all schema with Google's Rich Results Test before launch

**Schema warnings:**
- Do NOT use `Review` schema for self-published testimonials unless they reflect genuine customer reviews. Google's guidelines require reviews to be about the business by real customers. Self-serving fake reviews can result in manual action.
- `AggregateRating` should only be used when you have genuine aggregate data.
- `FAQPage` schema must match the visible FAQ content exactly (no hidden FAQ content with schema).

---

## Content Governance

How content should be managed post-launch via the CMS.

### Content Ownership

| Content Type | Who Manages | Update Frequency | Workflow |
|-------------|-------------|-----------------|---------|
| Service pages | Marketing / Owner | Quarterly review | Edit in WordPress admin; fields are structured |
| Blog posts | Marketing / Content writer | 2-4x per month target | Draft > Review > Publish in WordPress |
| Testimonials | Marketing / Owner | As received | Add new testimonial; ensure permission obtained |
| Areas Served | Marketing / Owner | As service area expands | Add new city pages; update hub page |
| FAQ | Marketing / Support | Monthly additions | Add Q&A pairs based on common inquiries |
| Home page | Marketing / Owner | Quarterly refresh | Update stats, featured testimonial, hero |

### Blog Publishing Checklist (for content team)

Before publishing any blog post:
1. Assigned to exactly ONE primary category (content silo)
2. Contains at least one link to the parent service page with keyword-rich anchor
3. Contains end-of-post CTA (form or link to contact)
4. Has a featured image (properly sized and compressed)
5. Meta title and meta description are set (via Yoast/Rank Math)
6. 2-3 relevant tags applied (only existing tags; do not create new orphan tags)
7. 1-2 internal links to related blog posts in the same category
8. Alt text on all images

### Content Expansion Roadmap

| Priority | Content Addition | SEO Impact | Effort |
|----------|-----------------|-----------|--------|
| 1 | First 5 blog posts (one per silo) | Establishes all content silos | Medium |
| 2 | Top 3 city pages | Captures local search for priority markets | Medium |
| 3 | Blog cadence: 2x/month | Compounds organic traffic over time | Ongoing |
| 4 | Case studies (when CPT built) | Massive trust signal + long-tail keywords | High |
| 5 | Additional city pages | Expands local search footprint | Low per page |
| 6 | FAQ expansion (when CPT built) | Rich snippet opportunities | Low |

---

## SEO Technical Notes

### Canonical URLs
- Every page must have a `<link rel="canonical">` pointing to itself
- Blog category archives should be self-canonical (they have unique value as silo indexes)
- Tag archives should be `noindex, follow` (they aggregate content but are not unique landing pages)
- Paginated archives use `rel="next"` / `rel="prev"` (though Google has deprioritized these, they do not hurt)

### XML Sitemap Structure
Include:
- All static pages
- All service CPT singles
- All published blog posts
- Blog category archives
- City pages (when created)

Exclude:
- Tag archives
- Author archives (single author site)
- Date-based archives
- Media attachment pages

### Breadcrumbs
Implement breadcrumbs on all pages. Structure:

```
Home > Services > Water Damage
Home > Blog > [Category] > [Post Title]
Home > Areas Served > [City]
Home > [Page Name]
```

Use `BreadcrumbList` schema markup. GeneratePress has breadcrumb support; supplement with Yoast/Rank Math breadcrumb schema if needed.

### Robots.txt Recommendations
```
User-agent: *
Disallow: /wp-admin/
Allow: /wp-admin/admin-ajax.php
Sitemap: https://vipclaimservice.com/sitemap_index.xml
```

---

## Sources

### Primary (HIGH confidence)
- WordPress CPT and taxonomy registration patterns: established WordPress developer documentation (Developer Resources at developer.wordpress.org). These are stable APIs that have not changed materially in years.
- Local SEO patterns (service area business pages, LocalBusiness schema): based on Google Search Central documentation for structured data and local business guidelines. These patterns are well-established and stable.
- Content siloing / hub-and-spoke IA: this is a mature SEO architecture pattern documented extensively across authoritative SEO sources (Moz, Ahrefs, Search Engine Journal) and is the standard recommendation for service businesses.
- GeneratePress theme architecture: GeneratePress documentation for hooks, template hierarchy, and theme structure.

### Methodology Note
WebSearch and WebFetch were unavailable during this research session. All recommendations are based on well-established, stable patterns in WordPress development, local SEO architecture, and professional services website design. These domains change slowly — the core patterns documented here have been standard practice for 3+ years and remain current.

**Areas where live verification would have increased confidence:**
- Google's latest structured data requirements (minor changes possible in 2025-2026)
- Any new GeneratePress features affecting template architecture
- Current WordPress block editor / FSE implications for CPT templates

These are LOW-risk gaps: the patterns documented here are backward-compatible and unlikely to have been deprecated.

---

## Confidence Assessment

| Area | Level | Reason |
|------|-------|--------|
| URL hierarchy | HIGH | Standard WordPress permalink patterns; well-established SEO conventions |
| CPT vs page decisions | HIGH | Textbook WordPress architecture; clear criteria applied |
| Internal linking model | HIGH | Hub-and-spoke with silos is the dominant pattern for service businesses |
| Blog-to-service funnel | HIGH | Standard content marketing architecture |
| Areas Served strategy | HIGH | Well-documented local SEO pattern for service area businesses |
| Content siloing | HIGH | Mature SEO strategy; core pattern is stable |
| Page-to-module mapping | MEDIUM | Derived from project requirements + industry patterns; specific module needs may shift during design |
| Schema strategy | MEDIUM | Schema types are correct but Google's implementation guidelines evolve; validate with Rich Results Test before launch |
| Taxonomy design | HIGH | Conservative, appropriate for scale; designed with expansion path |

---
*Content & IA research for: Professional services marketing (public adjusting)*
*Researched: 2026-02-27*
