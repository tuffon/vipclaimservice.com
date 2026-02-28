# Pitfalls Research

**Domain:** WordPress/GeneratePress marketing website with HubSpot
**Researched:** 2026-02-27
**Confidence:** MEDIUM (based on training knowledge through May 2025; WebSearch/WebFetch unavailable for live verification. GeneratePress and WordPress are mature, stable platforms where pitfalls are well-documented and unlikely to have shifted significantly.)

## Critical Pitfalls

### Pitfall 1: GeneratePress Hook Priority Collisions

**What goes wrong:** Child theme functions hooked at default priority (10) collide with GeneratePress parent actions on the same hook. Result: duplicated output, missing elements, or broken layouts. Common with `generate_after_header`, `generate_before_content`, and `generate_footer` hooks.

**Why it happens:** Developers add_action to GP hooks without checking what the parent theme already registers at the same priority. GP uses its own priority scheme internally, and blindly using priority 10 can fire before or after intended insertion points.

**How to avoid:**
- Always inspect the parent theme's hook usage before registering child theme hooks. Use `generate_` prefixed hooks (not generic WordPress hooks) for theme structure.
- Set explicit priorities: use 15 or 20 for additions that should run after GP defaults. Use 5 for items that must run before.
- Use `remove_action()` before `add_action()` when replacing a parent behavior, not just adding alongside it.
- Keep a documented hook map in the child theme showing every registered hook, its priority, and purpose.

**Warning signs:** Duplicate headers/footers in dev; sections appearing in wrong order; layout breaks after GP parent update.

**Phase to address:** Phase 1 (Theme Foundation)

---

### Pitfall 2: CSS Specificity Wars with GeneratePress

**What goes wrong:** Child theme CSS fails to override parent styles, leading developers to pile on `!important` declarations, overly specific selectors, or inline styles. The result is an unmaintainable stylesheet that breaks on GP updates.

**Why it happens:** GeneratePress uses moderately specific selectors (e.g., `.site-content .entry-content`). The GP Customizer also outputs inline CSS via `wp_add_inline_style`. Child theme stylesheets loaded via `wp_enqueue_style` may have lower specificity than GP's inline output or may load before GP's styles.

**How to avoid:**
- Enqueue child theme CSS with GP's stylesheet as a dependency: `wp_enqueue_style('child-theme', ..., array('generate-style'))` so it loads after the parent.
- Use GP's built-in CSS hooks and Customizer settings wherever possible instead of fighting them with overrides.
- Establish a CSS custom property (variable) system in the child theme for the design tokens (charcoal, gold, typography) and override GP's defaults at the `:root` level.
- Reserve `!important` for exactly one use case: overriding third-party plugin styles (e.g., HubSpot form embeds). Document every use.
- Use the body class `.gp-child-theme` or a custom body class as a specificity anchor for child-theme-only rules.

**Warning signs:** More than 3 `!important` declarations in child CSS; styles that work in dev but break on GP minor update; CSS file growing past 500 lines without modular structure.

**Phase to address:** Phase 1 (Theme Foundation / Design System)

---

### Pitfall 3: GeneratePress Update Breaks Child Theme

**What goes wrong:** A GP parent update changes hook signatures, removes deprecated functions, or restructures template output. Child theme breaks silently -- layouts shift, sections vanish, or PHP notices appear.

**Why it happens:** Child themes that override parent template files (copying them into the child theme) are fragile. When GP updates those templates, the child's copies become stale. Similarly, relying on internal GP functions not documented in the public API creates hidden coupling.

**How to avoid:**
- Never copy parent template files into the child theme unless absolutely necessary. Use GP's hook system and the `generate_` action/filter API instead.
- If a template must be overridden, add a comment at the top: `// Overrides parent template [filename] from GP version [X.X.X] -- check on update`.
- Pin GP to a known-good version in staging and test updates there before applying to production.
- Use only documented GP hooks and filters. Avoid calling internal GP functions prefixed with `_generate_` or functions not in the official docs.
- Subscribe to GP release notes (generatepress.com/blog) to catch breaking changes early.

**Warning signs:** PHP deprecated notices after update; visual regression on staging after parent theme update; child theme using `get_template_part` overrides for more than 2 templates.

**Phase to address:** Phase 1 (Theme Foundation), ongoing through maintenance

---

### Pitfall 4: HubSpot Tracking Script Tanks Core Web Vitals

**What goes wrong:** The HubSpot tracking code (`hs-script-loader`) is a render-blocking JavaScript resource that degrades Largest Contentful Paint (LCP) and Total Blocking Time (TBT). On mobile, it can push LCP beyond the 2.5s threshold.

**Why it happens:** HubSpot's embed script loads synchronously by default. It fetches additional resources (analytics, forms library, chat widget) creating a chain of network requests. Each blocks the main thread. The combined payload can be 150-300KB of JavaScript.

**How to avoid:**
- Load the HubSpot script with `defer` or `async` attribute: `<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/YOUR_ID.js"></script>`.
- Delay HubSpot script loading until after user interaction (scroll, click, mousemove) using a JavaScript loader pattern. This keeps the initial page load clean.
- If using HubSpot forms only on specific pages (Contact, CTA sections), conditionally enqueue the script only on those pages using `wp_enqueue_script` with conditional checks (`is_page()`, etc.) rather than loading it site-wide.
- Separate tracking and forms: use a lightweight GA4/GTM setup for analytics, and load HubSpot forms script only where forms appear.
- Measure impact: test with and without HubSpot script using Lighthouse/PageSpeed Insights to quantify the CWV hit.

**Warning signs:** LCP above 2.5s on mobile; TBT above 200ms; Lighthouse flagging "Reduce unused JavaScript" pointing to hs-scripts; noticeable flash of unstyled form content.

**Phase to address:** Phase 1 (Technical Foundation) for script loading strategy; Phase 2 or whenever HubSpot forms are integrated

---

### Pitfall 5: HubSpot Form Styling Conflicts

**What goes wrong:** HubSpot's embedded forms inject their own CSS that conflicts with the charcoal/gold design system. Forms look like a foreign element on the page -- different fonts, spacing, input styles, button colors. Attempts to override trigger specificity battles with HS inline styles.

**Why it happens:** HubSpot forms load with their own stylesheet and apply inline styles to many elements. The `.hs-form` container has deeply nested selectors. The form markup is generated by HubSpot's JS and injected into the DOM, making it impossible to control at the template level.

**How to avoid:**
- Use the HubSpot Forms API `hbspt.forms.create()` with the `cssRequired` option set to empty string (`''`) to prevent HubSpot's default CSS from loading. Then style from scratch.
- Alternatively, use `cssClass` parameter to add a custom class and target it with high-specificity child theme CSS.
- Build a dedicated `_hubspot-forms.scss` partial that handles all HS form overrides in one place. Use the `.hs-form` parent selector for specificity.
- Test form styling after every HubSpot portal configuration change -- form field additions in HubSpot's UI can introduce new elements the CSS doesn't account for.
- For the charcoal/gold design: explicitly style `.hs-form input[type="text"]`, `.hs-form textarea`, `.hs-form .hs-button` with your design tokens using `!important` (this is the one acceptable use case).

**Warning signs:** Forms visually mismatched from rest of site; form styling breaks after HubSpot-side field edits; multiple competing stylesheets targeting `.hs-form`.

**Phase to address:** Phase where HubSpot forms are integrated (likely Phase 2 or 3)

---

### Pitfall 6: Custom Post Type URL Structure Baked In Wrong

**What goes wrong:** The CPT slug is registered with a poor rewrite slug (e.g., `/service/water-damage/` instead of `/services/water-damage/`), or worse, the default slug which creates URLs like `/?service_type=water-damage`. Changing slugs after launch causes 404s and SEO ranking loss.

**Why it happens:** `register_post_type()` slug is set once and permalink structures are built around it. WordPress stores rewrite rules in the database. Changing the slug later requires redirects for every indexed URL. Developers often use the CPT name as the slug without thinking about the public-facing URL hierarchy.

**How to avoid:**
- Decide the URL structure BEFORE registering the CPT. For this project, recommend: `/services/water-damage-claims/` (slug: `services`).
- Register with `'rewrite' => array('slug' => 'services', 'with_front' => false)` to keep URLs clean.
- Set `with_front => false` to prevent the blog prefix (if any) from prepending to CPT URLs.
- Flush rewrite rules only once after CPT registration changes (visit Settings > Permalinks, or programmatically on activation hook). Never flush on every page load.
- Document the URL structure decision in the project spec and treat it as immutable after launch.

**Warning signs:** URLs containing `?post_type=` in the frontend; 404 on CPT singles despite posts existing (rewrite not flushed); slug mismatch between CPT registration and what content team expects.

**Phase to address:** Phase 1 (CPT Architecture)

---

### Pitfall 7: Missing or Incorrect Schema Markup

**What goes wrong:** LocalBusiness schema is incomplete (missing `areaServed`, `priceRange`, `geo`), FAQPage schema doesn't match visible page content (Google penalty), or Review schema is added without actual reviews (rich snippet rejection).

**Why it happens:** Schema is added as an afterthought, copy-pasted from a generator, and never validated. Developers add FAQPage schema to the FAQ page but the markup doesn't match the DOM structure Google expects. Or schema is added globally when it should be page-specific.

**How to avoid:**
- Define schema requirements per page type upfront:
  - Homepage + Contact: `LocalBusiness` with `PublicAdjuster` or `ProfessionalService` type
  - FAQ page: `FAQPage` only if content is rendered as visible Q&A pairs
  - Service singles: `Service` schema with `provider` referencing the LocalBusiness
  - Blog posts: `Article` schema
  - Testimonials: `Review` schema only when real, attributed testimonials exist
- Output schema as JSON-LD in `wp_head` via a dedicated function, not a plugin that adds schema everywhere.
- Validate with Google's Rich Results Test and Schema.org validator before launch.
- Never add Review/AggregateRating schema for placeholder testimonials.

**Warning signs:** Google Search Console "Unparsable structured data" errors; rich snippets not appearing after 2+ weeks; schema validator showing errors.

**Phase to address:** Phase where SEO foundations are built (likely Phase 2 or 3)

---

### Pitfall 8: Images Not Optimized for Core Web Vitals

**What goes wrong:** Hero images and section backgrounds are uploaded as full-resolution PNGs/JPGs. No WebP conversion, no responsive `srcset`, no explicit width/height attributes. Result: LCP fails, CLS from images loading without dimensions, massive page weight.

**Why it happens:** Content is uploaded through WordPress media library without optimization pipeline. The theme doesn't define proper image sizes. Hero sections use CSS background images (no `srcset` support, no lazy loading).

**How to avoid:**
- Register custom image sizes in `functions.php` for every section type: hero (1920x800, 1200x500), service cards (600x400), blog thumbnails (800x450).
- Use `<img>` tags with `srcset` and `sizes` attributes for hero images, not CSS `background-image`. This enables responsive loading and lazy loading.
- Always set explicit `width` and `height` attributes on images to prevent CLS.
- Enable WebP conversion: either via a plugin (ShortPixel, Imagify) or server-level (WP Engine has built-in WebP support).
- Implement `loading="lazy"` on all images below the fold. The hero/LCP image must NOT be lazy-loaded -- use `loading="eager"` or `fetchpriority="high"`.
- Add `<link rel="preload" as="image" href="hero.webp">` for the LCP image in the head.

**Warning signs:** Page weight exceeding 3MB; LCP image loading after 2.5s; CLS score above 0.1; no WebP files in media uploads.

**Phase to address:** Phase 1 (Technical Foundation) for image pipeline; every content phase for implementation

---

### Pitfall 9: Modular Section Architecture Over-Engineering

**What goes wrong:** Each section becomes a complex ACF field group with 15+ fields, conditional logic, and nested repeaters. Building a simple homepage requires filling out 100+ fields in the admin. Content editors can't use it without training. Developers spend more time on the admin UX than the front-end.

**Why it happens:** The natural instinct is "make everything configurable." Each section gets options for background color, padding, alignment, animation, visibility rules, custom classes. This is page-builder thinking applied to custom code.

**How to avoid:**
- Start with hardcoded templates that pull from a single content source (post content, custom fields). Add configurability only when a real editing need emerges.
- Limit ACF field groups to 5-7 fields per section maximum. If it needs more, the section is too complex.
- Use WordPress's native block editor for content-heavy sections (FAQ, process steps) instead of ACF repeaters.
- Define a strict section API: each section gets `heading`, `content`, and 1-3 section-specific fields. That's it.
- For the charcoal/gold design system, bake the alternating background pattern into the template logic rather than making it a per-section choice.

**Warning signs:** Admin UI takes more than 2 minutes to populate a section; content editors asking "which field do I use?"; more than 50% of ACF fields having conditional visibility rules.

**Phase to address:** Phase 1 (Section Architecture), enforced through all content phases

---

### Pitfall 10: WP Engine Git Push Overwrites wp-content Only

**What goes wrong:** Developer Git-pushes to WP Engine expecting a full deployment, but WP Engine's Git only deploys to `wp-content/`. Database changes (CPT registrations visible in admin, permalink settings, plugin activations) must be done separately. Result: theme deploys but CPTs return 404, plugins aren't active, settings are missing.

**Why it happens:** WP Engine's Git deployment is file-based, not full WordPress deployment. It maps the repo to `wp-content/` (or a subdirectory). There's no database migration, no `wp-cli` auto-run, no activation hooks triggered by Git push.

**How to avoid:**
- Structure the Git repo to map to `wp-content/` or specifically to `wp-content/themes/your-child-theme/`.
- CPTs must be registered in code (theme or mu-plugin), NOT via a plugin like CPT UI that stores config in the database. Code-registered CPTs work immediately on deploy.
- After first deploy, manually flush permalinks via WP Admin > Settings > Permalinks (or via WP-CLI SSH if available).
- Create a deployment checklist: (1) Git push, (2) verify files on server, (3) flush permalinks, (4) activate plugins if new, (5) run any needed WP-CLI commands.
- Store plugin dependencies in the repo (`wp-content/plugins/`) or use Composer for managed plugin installs. Do not rely on WP Admin plugin installation on production.

**Warning signs:** CPT pages returning 404 after deploy; plugins showing as "inactive" after deploy; changes visible locally but not on staging.

**Phase to address:** Phase 1 (Development Environment / Deployment Pipeline)

---

### Pitfall 11: SiteGround Caching Conflicts with Dynamic Content

**What goes wrong:** SiteGround's aggressive server-level caching (SuperCacher) serves stale pages. HubSpot form tokens expire, logged-in admin users see cached frontend, and newly published posts don't appear for minutes.

**Why it happens:** SiteGround caches at multiple levels: static cache, dynamic cache (Memcached), and CDN. WordPress pages that appear "static" but contain dynamic elements (forms with CSRF tokens, user-specific content) get cached and served to all visitors.

**How to avoid:**
- Configure SiteGround cache exclusions for pages with HubSpot forms (or ensure HubSpot forms load client-side via JS after page cache is served, which they do by default with the JS embed approach).
- Exclude admin-ajax.php and wp-cron.php from caching.
- Use SiteGround's Purge Cache hook on post publish/update.
- Test form submissions on staging with caching enabled -- if forms break, the cache is serving stale form tokens.
- The HubSpot JS embed approach (vs iframe) actually avoids most caching issues since the form is rendered client-side. This is one reason JS embed is the right choice for this project.

**Warning signs:** Form submissions failing with token errors; blog posts not appearing after publish; admin bar showing on cached pages.

**Phase to address:** Deployment/hosting configuration phase

---

### Pitfall 12: Canonical URL Issues with CPT Archives

**What goes wrong:** WordPress generates both an archive page (`/services/`) and individual singles (`/services/water-damage/`), but the Services overview page (a regular Page) competes with the CPT archive for the `/services/` URL. Duplicate content and canonical confusion result.

**Why it happens:** If the CPT slug matches an existing Page slug, WordPress has conflicting rewrite rules. Or the CPT archive is enabled (`has_archive => true`) while a manually created Page exists at the same URL, creating two routes to similar content.

**How to avoid:**
- Set `'has_archive' => false` on the CPT registration. Use a regular WordPress Page for the Services overview page.
- On that Page, use a custom template that queries and displays the CPT posts (service types) in a grid.
- This gives you full control over the services listing page layout without archive/page slug collision.
- Add canonical tags explicitly if using an SEO plugin (Yoast, Rank Math) -- verify they point where expected.
- In `register_post_type()`, set the slug to `services` but archive to `false`:
  ```php
  'has_archive' => false,
  'rewrite' => array('slug' => 'services', 'with_front' => false),
  ```

**Warning signs:** Two different pages rendering at the same URL depending on query order; Yoast/Rank Math showing duplicate canonical warnings; Google indexing both archive and page versions.

**Phase to address:** Phase 1 (CPT Architecture)

---

### Pitfall 13: Click-to-Call Not Properly Implemented for Tracking

**What goes wrong:** `tel:` links work but aren't tracked. No data on how many mobile visitors tap the phone number. Or worse: the phone number is hardcoded in 12 places, and changing it requires editing every template.

**Why it happens:** Click-to-call is treated as a simple `<a href="tel:">` link with no event tracking. The phone number is copied into templates as a string literal.

**How to avoid:**
- Store the phone number in a single location: either WordPress Customizer setting, ACF options page, or a constant in `functions.php`.
- Create a helper function: `vip_get_phone()` and `vip_phone_link()` that all templates use.
- Add GA4 event tracking on `tel:` links via GTM or inline: track as a conversion event.
- If using HubSpot tracking, ensure `tel:` clicks are captured as behavioral events.
- Test on actual mobile devices, not just browser responsive mode.

**Warning signs:** Phone number appears different in header vs footer; no call conversion data in analytics; tel: links not working on certain mobile browsers due to formatting.

**Phase to address:** Phase 1 (Header/CTA components) for centralized number; analytics phase for tracking

---

### Pitfall 14: Ignoring WordPress Security Hardening

**What goes wrong:** Default WordPress installation exposes author enumeration (`?author=1`), XML-RPC attacks, wp-login brute force, REST API user listing, and file editor access. Marketing sites are frequent targets for SEO spam injection.

**Why it happens:** "It's just a marketing site" mindset leads to skipping security basics. Managed hosting handles some (WAF, updates) but not all vectors.

**How to avoid:**
- Disable file editor: `define('DISALLOW_FILE_EDIT', true)` in `wp-config.php`.
- Disable XML-RPC if not needed (it isn't for this project): via `.htaccess` or a simple filter.
- Restrict REST API user enumeration: filter `rest_endpoints` to remove `/wp/v2/users` for unauthenticated requests.
- Block author enumeration: redirect `?author=N` queries.
- Use strong admin credentials, limit login attempts (both WP Engine and SiteGround offer this).
- Keep WordPress core, GP parent theme, and all plugins on auto-update or a regular update schedule.
- Set proper file permissions (managed hosts typically handle this).
- Add security headers: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Content-Security-Policy` (basic).

**Warning signs:** Spam comments appearing; unknown admin users; Google Search Console flagging "hacked content"; random redirects to spam sites.

**Phase to address:** Phase 1 (Technical Foundation)

---

### Pitfall 15: Thin Content on Service Landing Pages

**What goes wrong:** Each service CPT page (water damage, fire damage, etc.) launches with 100-200 words of generic content. Google classifies them as thin content, doesn't rank them, and may flag the site for doorway pages (multiple low-quality pages targeting slight keyword variations).

**Why it happens:** Content creation is deferred ("we'll add real content later") and each service page launches with boilerplate text. Six service pages with similar 150-word descriptions look like doorway pages to Google.

**How to avoid:**
- Set a minimum content standard per service page: 500+ words of unique, specific content covering the claim type, common scenarios, the firm's approach, and what policyholders should expect.
- Differentiate each page with specific details: water damage pages discuss burst pipes, flooding, vs. roof leaks; fire damage discusses smoke damage mitigation, temporary housing, etc.
- If content isn't ready at launch, launch with fewer service pages (the 3 most important) with strong content, rather than 6 pages with thin content.
- Template structure should encourage substantive content: include sections for "Common Scenarios," "Our Process for [Type]," "What to Expect," and "FAQ" specific to that claim type.
- Add unique schema markup per page with service-specific details.

**Warning signs:** Service pages with fewer than 300 words; multiple service pages with 80%+ similar phrasing; Google Search Console showing "Soft 404" or "Crawled - not indexed" for service pages.

**Phase to address:** Content creation phase, enforced by template design in Phase 1

## Technical Debt Patterns

| Shortcut | Immediate Benefit | Long-term Cost | When Acceptable |
|----------|-------------------|----------------|-----------------|
| ACF JSON sync disabled (editing fields in production) | Quick field changes | Field configs diverge between environments; no version control of field definitions | Never -- always use ACF Local JSON |
| Hardcoding phone/address in templates | Ship faster | Every update requires code changes across files | First prototype only; refactor before Phase 1 ends |
| Using `!important` liberally in CSS | Overrides work immediately | Specificity spiral; every future change needs !important too | Only for HubSpot form overrides, documented |
| Skipping responsive image sizes | Simpler image handling | Failed CWV, massive mobile data usage | Never for a CWV-targeted project |
| Inline scripts in header.php | Quick GA/HubSpot integration | No dependency management, can't conditionally load, breaks CSP | Never -- always `wp_enqueue_script` |
| CPT registered via plugin (CPT UI) instead of code | Faster initial setup | Database dependency, not version controlled, breaks on deploy without plugin | Never for this project |
| Single `style.css` file for all custom CSS | Simpler build | 1000+ line CSS file, no modularity, hard to maintain | Only for projects under 200 lines of custom CSS |
| Skipping local development (editing on staging) | No local setup time | No version control, risk of losing work, can't test offline | Never |

## Integration Gotchas

### HubSpot + WordPress

| Gotcha | Detail | Prevention |
|--------|--------|------------|
| HubSpot script loads chat widget by default | Even if you don't use chat, the script checks for it, adding latency | Disable chat widget in HubSpot portal settings if not using it |
| Form embed creates FOUC | HubSpot form JS renders after page load, causing a flash of empty space then form appearing | Reserve exact height/width for the form container via CSS to prevent CLS; add a loading skeleton |
| HubSpot cookie banner conflicts | If HubSpot's cookie banner is enabled, it competes with any custom/plugin cookie consent solution | Use one or the other, not both. If GDPR compliance is needed, use a dedicated cookie consent plugin and disable HubSpot's |
| Form submission tracking requires JS | If HubSpot JS fails to load (ad blocker, script error), form submissions are lost with no fallback | Add a simple `<noscript>` fallback message; consider server-side HubSpot API submission as a backup for critical forms |
| HubSpot non-page-view tracking | Custom events and behavioral tracking require `_hsq.push()` calls that must fire after the tracking script loads | Wrap all `_hsq` calls in a check: `var _hsq = window._hsq = window._hsq || [];` |
| Multiple HubSpot forms on one page | Embedding two forms on the same page (e.g., contact form + newsletter signup) can cause ID conflicts | Use unique `target` selectors and unique `formId` values for each `hbspt.forms.create()` call |

### GeneratePress Parent/Child

| Gotcha | Detail | Prevention |
|--------|--------|------------|
| GP Premium required for full hook system | Some hooks and features (Elements module, full Layout control) require GP Premium, not just the free parent theme | Confirm GP Premium is in the budget/plan; if not, implement equivalent functionality via child theme code |
| GP Customizer CSS overrides child CSS | GP writes Customizer settings as inline CSS in `<head>`, which can override child theme stylesheet rules | Minimize Customizer color/spacing settings; use child theme CSS with higher specificity instead |
| GP Elements module vs child theme templates | If GP Premium Elements module is used alongside child theme template overrides, they can conflict | Choose one approach: either Elements module OR child theme template files. Don't mix for the same template. For this project, child theme templates are the better choice for version control |
| Child theme `functions.php` load order | Child theme `functions.php` loads before the parent's. Functions that depend on parent theme functions being defined must use `after_setup_theme` hook | Always hook into `after_setup_theme` (priority 15+) for GP-dependent code, not bare function calls in `functions.php` |

## Performance Traps

### Core Web Vitals Specific to This Stack

| Metric | Trap | Cause | Fix |
|--------|------|-------|-----|
| LCP | Hero image loads late | CSS background-image with no preload; image not in initial HTML | Use `<img>` tag with `fetchpriority="high"` and `<link rel="preload">` |
| LCP | Web fonts block rendering | Google Fonts loaded synchronously in `<head>` | Use `font-display: swap`; preload the primary font file; consider self-hosting fonts |
| CLS | HubSpot form injection causes layout shift | Form container has no reserved dimensions; form appears and pushes content down | Set `min-height` on form container matching form's rendered height |
| CLS | Images without dimensions | `<img>` tags missing `width` and `height` attributes | Always include intrinsic dimensions; CSS `aspect-ratio` as backup |
| CLS | Sticky header not accounted for | Sticky header activates on scroll, pushing body content down | Add `scroll-padding-top` matching header height; use `position: sticky` not JS-based solutions |
| TBT | HubSpot + GA4 + GTM combined | Three third-party scripts competing for main thread | Delay all non-critical scripts; use `requestIdleCallback` or interaction-based loading |
| TBT | Unoptimized WordPress plugins | Plugins loading JS/CSS on every page even when not needed | Audit plugin asset loading; dequeue plugin styles/scripts on pages that don't need them |
| INP | Click handlers on CTA buttons delayed | Third-party scripts blocking main thread during interaction | Ensure critical interaction handlers are in inline/first-party JS, not dependent on third-party load |

### Font Loading Strategy (Specific to Serif + Sans-Serif Pairing)

The project uses two font families (serif headings, sans-serif body). This doubles the font performance risk:
- Preload only the two most critical font files (body regular, heading regular).
- Use `font-display: swap` for all weights.
- Subset fonts to Latin characters only if not using extended characters.
- Self-host fonts (copy to theme directory) instead of Google Fonts CDN for better cache control and elimination of the DNS lookup to fonts.googleapis.com.

## Security Mistakes

| Mistake | Risk | Prevention |
|---------|------|------------|
| Leaving `WP_DEBUG` enabled on production | Exposes file paths, PHP errors, database info to attackers | Set `WP_DEBUG` to `false` in production `wp-config.php`; use a debug log file if needed: `WP_DEBUG_LOG` |
| Exposing WordPress version | Version-specific exploits become trivial | Remove version from `<head>`: `remove_action('wp_head', 'wp_generator')` |
| Not restricting REST API | User enumeration, content scraping | Filter REST API to require authentication for sensitive endpoints; leave public endpoints (needed for Gutenberg) accessible |
| Plugin sprawl | Each plugin is an attack surface; abandoned plugins are unpatched vulnerabilities | Minimize plugins to essential only; audit quarterly; remove inactive plugins (don't just deactivate) |
| Admin on primary domain | Bots target `/wp-admin` and `/wp-login.php` constantly | Use managed host's bot protection; add rate limiting; consider login URL change (minor benefit) |
| Missing Content-Security-Policy | XSS risks from third-party scripts (HubSpot, GA4) | Add CSP header allowing only known script sources: self, HubSpot domains, Google Analytics domains |
| Not backing up before updates | An update breaks the site with no rollback path | WP Engine has automatic backups; SiteGround has daily backups. Verify backup exists before any core/theme/plugin update |

## UX Pitfalls

### Public Adjuster / Professional Services Specific

| Pitfall | Why It Hurts | Fix |
|---------|-------------|-----|
| Stock photos of smiling agents | Looks generic and untrustworthy in a trust-critical industry; visitors have seen the same stock photos on competitor sites | Use real team photos, or if not available, use abstract/editorial imagery (property details, damage documentation process, claim documents) rather than people stock photos |
| Burying the phone number | Public adjusting clients often want to talk to a human immediately, especially after property damage. Making them hunt for the phone number loses warm leads | Phone number visible in header at all times; sticky mobile CTA bar with click-to-call; phone number in every CTA section |
| Generic "Contact Us" CTAs | "Contact Us" doesn't tell the visitor what happens next; creates friction | Use action-specific CTAs: "Get Your Free Claim Review," "Talk to an Adjuster," "Start Your Claim" |
| No urgency/empathy in hero | Visitors landing from a "water damage claim help" search are stressed. A corporate hero with "Welcome to VIP Claim Service" misses the emotional moment | Hero headline should address the visitor's situation: "Dealing with Property Damage? We Fight for Your Full Settlement." |
| Too much industry jargon | Policyholders don't know what "public adjuster" means, let alone "proof of loss" or "scope of damage" | Use plain language; define terms inline; lead with outcomes ("We get you more money on your claim") not process ("We prepare and submit your proof of loss") |
| Missing social proof near forms | Asking for contact info without adjacent trust signals reduces conversion | Place a testimonial quote, star rating, or "X claims handled" stat directly adjacent to every form |
| Slow-loading above-the-fold on mobile | Property damage emergencies often happen on mobile. If the site takes 4+ seconds to become interactive, the visitor calls the next Google result | Prioritize mobile performance above all; hero must render in under 2s on 3G |
| No clear geographic signals | Visitor can't quickly tell if the firm serves their area | "Areas Served" prominent in navigation and footer; city/state name in hero subheading or nearby |

## "Looks Done But Isn't" Checklist

Items frequently missed before launch that cause real problems:

- [ ] **Favicon and web app manifest** -- Missing favicon shows the generic browser icon; looks unprofessional
- [ ] **Open Graph / Twitter Card meta tags** -- First social share looks broken without them
- [ ] **404 page** -- Default WordPress 404 is a dead end; custom 404 should include search, popular pages, and CTA
- [ ] **XML sitemap** -- Verify it includes all CPT singles, pages, and blog posts; excludes tag archives and author archives
- [ ] **Robots.txt** -- Confirm it doesn't accidentally block staging (`Disallow: /` left from staging)
- [ ] **Form submission testing** -- Submit every form variant and verify it arrives in HubSpot with correct field mapping
- [ ] **Mobile menu** -- Test on actual devices; hamburger menu issues are invisible in browser dev tools
- [ ] **Scroll anchors with sticky header** -- Internal links jump to correct position accounting for sticky header height
- [ ] **All links functional** -- Check all internal links, CTA buttons, phone links, email links
- [ ] **Page speed on real mobile** -- Test with real throttled connection, not just Lighthouse desktop
- [ ] **Schema validation** -- Run every page type through Google's Rich Results Test
- [ ] **Search Console connected** -- Verify Google Search Console ownership and sitemap submitted
- [ ] **Analytics firing** -- Verify GA4 and HubSpot tracking are receiving data on all pages
- [ ] **Print stylesheet** -- Contact page and service pages should print cleanly (clients may print)
- [ ] **Cookie consent** -- If tracking scripts are present, cookie consent may be legally required depending on jurisdiction
- [ ] **Accessibility audit** -- Run axe-core or WAVE on every page template; test keyboard navigation on forms and mobile menu
- [ ] **Cross-browser testing** -- Test on Safari (iOS), Chrome (Android), Edge, Firefox at minimum
- [ ] **Image alt text** -- Every image has descriptive alt text; decorative images have `alt=""`
- [ ] **Heading hierarchy** -- Every page has exactly one H1; headings don't skip levels
- [ ] **Legal pages** -- Privacy Policy and Terms of Service pages exist and are linked in footer

## Recovery Strategies

### If a pitfall occurs after launch, how to fix it:

| Pitfall | Recovery | Effort | Risk |
|---------|----------|--------|------|
| CPT slug is wrong | Add 301 redirects from old URLs to new URLs; change slug; flush permalinks; submit updated sitemap to Search Console | Medium | Medium -- redirects may not transfer all SEO equity |
| HubSpot tanking CWV | Implement delayed loading immediately; move to interaction-based loading; re-test CWV | Low | Low -- no content change, just script loading strategy |
| CSS specificity mess | Audit all custom CSS; create specificity map; refactor to BEM-like approach with GP body class anchor; deploy incrementally | High | Medium -- visual regressions during refactor |
| GP update breaks child theme | Roll back parent theme to previous version (WP Engine snapshot restore); identify breaking change in GP changelog; fix child theme; re-apply update | Medium | Low if backups exist, High if no backup |
| Thin content penalized | Prioritize content creation for affected pages; add 500+ words of unique content per page; request re-indexing in Search Console | High (content effort) | Low (content fix, not technical) |
| Schema markup errors | Fix JSON-LD output; re-validate; wait for Google re-crawl (can take weeks for rich snippets to update) | Low | Low |
| Security breach / SEO spam injection | Restore from backup; change all passwords; audit all files for injected code; update all plugins/themes/core; request Google review if flagged | High | High -- may require professional cleanup |
| Image performance failure | Install optimization plugin; regenerate all image sizes; add WebP conversion; add explicit dimensions to all img tags | Medium | Low |

## Pitfall-to-Phase Mapping

| # | Pitfall | Prevention Phase | Verification |
|---|---------|-----------------|--------------|
| 1 | Hook priority collisions | Phase 1: Theme Foundation | Code review of all `add_action`/`add_filter` calls with documented priorities |
| 2 | CSS specificity wars | Phase 1: Design System | CSS audit: zero `!important` outside HS form overrides |
| 3 | GP update breaks child | Phase 1: Theme Foundation | Zero parent template file overrides; documented hook-only approach |
| 4 | HubSpot tanks CWV | Phase 1: Technical Foundation | Lighthouse mobile score > 90 with HubSpot loaded |
| 5 | HubSpot form styling | Phase 2/3: HubSpot Integration | Visual QA of forms matching design system on 3 browsers |
| 6 | CPT URL structure wrong | Phase 1: CPT Architecture | URL structure documented and approved before code |
| 7 | Missing/incorrect schema | Phase 2/3: SEO Implementation | All page types pass Google Rich Results Test |
| 8 | Images not optimized | Phase 1: Technical Foundation | LCP < 2.5s on mobile; all images have dimensions |
| 9 | Section over-engineering | Phase 1: Section Architecture | Max 7 fields per ACF group; content editor can populate in < 2 min |
| 10 | WP Engine Git deployment | Phase 1: Dev Environment | Documented deployment checklist; tested deploy-to-staging pipeline |
| 11 | SiteGround caching conflicts | Deployment Phase | Form submissions tested with caching enabled |
| 12 | Canonical URL issues | Phase 1: CPT Architecture | `has_archive => false`; no duplicate URLs in sitemap |
| 13 | Click-to-call not tracked | Phase 2/3: Analytics Setup | Call clicks appear as events in GA4 |
| 14 | Security not hardened | Phase 1: Technical Foundation | Security checklist completed; REST API restricted |
| 15 | Thin service content | Content Phase | Minimum 500 words per service page; unique content verified |

## Sources

### Confidence Notes

All findings in this document are based on training knowledge through May 2025. WebSearch and WebFetch were unavailable during this research session, preventing live verification against current documentation. However:

- **GeneratePress** is a mature, stable theme framework. Its hook system, child theme approach, and GP Premium features have been stable since GP 3.x. Pitfalls documented here are well-established in the GP community. **Confidence: MEDIUM-HIGH**
- **HubSpot JS embed** behavior (script loading, form styling, tracking) is well-documented and has been consistent for several years. Performance impact is a known, widely-reported issue. **Confidence: MEDIUM-HIGH**
- **WordPress CPT, security, and SEO** pitfalls are foundational WordPress knowledge that hasn't changed significantly in years. **Confidence: HIGH**
- **WP Engine and SiteGround** hosting-specific behaviors (Git deployment, caching) are based on their documented architectures as of early 2025. Minor hosting feature changes are possible but core behaviors are stable. **Confidence: MEDIUM**
- **Core Web Vitals** thresholds and measurement methodology are based on Google's published standards as of 2025. These are stable and change infrequently. **Confidence: HIGH**

### Recommended Verification

Before relying on these pitfalls for phase planning, verify:
1. Current GeneratePress version and any breaking changes since GP 3.x (check generatepress.com/blog)
2. Current HubSpot tracking script behavior and loading recommendations (check developers.hubspot.com)
3. Current WP Engine Git deployment documentation (check wpengine.com/support/git)
4. Current SiteGround caching documentation if SiteGround is chosen as host

---
*Pitfalls research for: WordPress/GeneratePress marketing website with HubSpot*
*Researched: 2026-02-27*
