# Architecture Research

**Domain:** WordPress / GeneratePress child theme marketing website
**Researched:** 2026-02-27
**Confidence:** MEDIUM

> **Note on sources:** WebSearch and WebFetch were unavailable during this research session. Findings are based on established WordPress and GeneratePress architecture knowledge. GeneratePress hook names, GP Elements behavior, and current GP Premium module names should be verified against GeneratePress documentation before implementation. Core WordPress template hierarchy and child theme mechanics are stable, well-established patterns (HIGH confidence). GeneratePress-specific hooks and module details carry MEDIUM confidence.

---

## Standard Architecture

### System Overview

```
+------------------------------------------------------------------+
|                        BROWSER / VISITOR                          |
+------------------------------------------------------------------+
          |                                          ^
          | HTTP Request                             | HTML + CSS + JS
          v                                          |
+------------------------------------------------------------------+
|                     WORDPRESS CORE                                |
|  - Routing (permalink → query → template resolution)             |
|  - The Loop (WP_Query)                                           |
|  - Block Editor (Gutenberg) for content authoring                |
|  - REST API (used by editor, available for HubSpot if needed)    |
+------------------------------------------------------------------+
          |                                          ^
          | Hooks (actions + filters)                | Template files
          v                                          |
+------------------------------------------------------------------+
|                  GENERATEPRESS PARENT THEME                       |
|  - Base templates (header.php, footer.php, content.php, etc.)    |
|  - Hook system (generate_* action/filter hooks)                  |
|  - CSS framework (utility classes, CSS custom properties)        |
|  - Layout engine (sidebars, containers, grid)                    |
|  - GP Elements module (hook-based content injection)             |
|  - Customizer settings (colors, typography, spacing)             |
+------------------------------------------------------------------+
          |                                          ^
          | Child overrides + hooks                  | Inherited templates
          v                                          |
+------------------------------------------------------------------+
|                VIP CLAIM SERVICE CHILD THEME                      |
|  - style.css (design system tokens + component styles)           |
|  - functions.php (bootstrap: hooks, CPT, enqueues)               |
|  - Template files (homepage, service singles, archive)           |
|  - Template parts (modular sections: hero, services grid, etc.)  |
|  - /inc/ (organized PHP includes)                                |
|  - /assets/ (compiled CSS, JS, images, fonts)                    |
+------------------------------------------------------------------+
          |
          | Embed / Script
          v
+------------------------------------------------------------------+
|                     HUBSPOT (External)                            |
|  - Tracking script (loaded in <head>)                            |
|  - Form embeds (JS-rendered into containers)                     |
+------------------------------------------------------------------+
```

### Component Responsibilities

| Component | Responsibility | Implementation |
|-----------|---------------|----------------|
| **WordPress Core** | Routing, content storage, user auth, block editor, REST API | Managed — no custom code |
| **GeneratePress Parent** | Base HTML structure, responsive grid, accessibility, hook system | Installed via WP admin — never modified directly |
| **Child Theme: Design System** | CSS custom properties, typography, colors, spacing scale | `style.css` + `/assets/css/` partials |
| **Child Theme: Layout Hooks** | Header CTA, sticky header, footer columns, section spacing | `functions.php` → `/inc/hooks.php` |
| **Child Theme: Template Parts** | Modular sections (hero, services grid, testimonials, etc.) | `/template-parts/sections/` directory |
| **Child Theme: Page Templates** | Homepage, service single, about, contact, etc. | Root-level template files or `/templates/` |
| **Child Theme: CPT** | Service/claim type registration + taxonomy | `/inc/post-types.php` |
| **Child Theme: Assets** | CSS compilation, minimal JS, image optimization | `/assets/css/`, `/assets/js/`, `/assets/img/` |
| **HubSpot** | Lead capture forms, visitor tracking | JS embed via `wp_enqueue_scripts` + inline containers |
| **Plugins (minimal)** | SEO (Yoast/RankMath), caching, security | Installed separately — theme does not depend on them |

---

## Recommended Project Structure

```
vipclaimservice-theme/              # Child theme root
|
|-- style.css                       # Theme header (metadata) + design tokens (CSS custom properties)
|-- functions.php                   # Bootstrap file — requires /inc/ files, nothing else
|-- screenshot.png                  # Theme preview image
|
|-- /inc/                           # PHP includes (all business logic)
|   |-- setup.php                   # Theme supports, menus, image sizes, textdomain
|   |-- enqueue.php                 # wp_enqueue_scripts / wp_enqueue_styles
|   |-- hooks.php                   # GeneratePress hook customizations
|   |-- post-types.php              # CPT + taxonomy registration
|   |-- template-functions.php      # Helper functions for templates (e.g., vip_get_cta_data())
|   |-- schema.php                  # Schema.org structured data output
|   |-- hubspot.php                 # HubSpot tracking script + form helper
|   +-- customizer.php              # Additional Customizer options (if needed)
|
|-- /template-parts/                # Reusable partial templates
|   |-- /sections/                  # Modular page sections
|   |   |-- hero.php                # Full-width hero with overlay
|   |   |-- intro.php               # Value proposition block
|   |   |-- services-grid.php       # Services icon grid
|   |   |-- process-steps.php       # Numbered process walkthrough
|   |   |-- testimonials.php        # Testimonials carousel/grid
|   |   |-- stats-bar.php           # Key metrics bar
|   |   |-- cta-banner.php          # Conversion CTA block
|   |   |-- latest-posts.php        # Recent blog posts
|   |   |-- trust-signals.php       # Licenses, certifications bar
|   |   |-- contact-form.php        # HubSpot form embed section
|   |   +-- areas-served.php        # Geographic coverage section
|   |-- /content/                   # Content display partials
|   |   |-- content-service.php     # Single service CPT content
|   |   |-- content-post.php        # Blog post content (archive loop item)
|   |   +-- content-single.php      # Blog single post content
|   +-- /global/                    # Site-wide partials
|       |-- header-cta.php          # Header CTA button
|       |-- footer-columns.php      # Multi-column footer content
|       +-- mobile-cta.php          # Click-to-call mobile bar
|
|-- front-page.php                  # Homepage template (composes sections)
|-- single-vip_service.php          # Single service landing page template
|-- archive-vip_service.php         # Services archive (optional, may redirect)
|-- page-contact.php                # Contact page template (slug-based)
|-- page-about.php                  # About page template (if needs custom layout)
|
|-- /assets/
|   |-- /css/
|   |   |-- components.css          # Section-specific styles
|   |   |-- utilities.css           # Utility classes (spacing, visibility)
|   |   +-- hubspot-overrides.css   # HubSpot form style overrides
|   |-- /js/
|   |   |-- main.js                 # Minimal JS (mobile menu enhancements, scroll)
|   |   +-- hubspot-forms.js        # HubSpot form initialization
|   |-- /img/                       # Theme images (icons, patterns, fallbacks)
|   +-- /fonts/                     # Self-hosted web fonts (if not using Google Fonts via GP)
|
+-- /languages/                     # Translation files (future-proofing)
    +-- vipclaimservice.pot
```

### Structure Rationale

**Why `/inc/` for PHP logic:** Keeps `functions.php` clean as a bootstrap loader. Each concern gets its own file. This is the standard WordPress pattern for maintainable themes.

**Why `/template-parts/sections/` for modular sections:** WordPress's `get_template_part()` function is designed for exactly this pattern. Each section is a self-contained PHP file that receives data via template variables (`$args` parameter in WP 5.5+). Sections can be composed into any page template by calling `get_template_part('template-parts/sections/hero', null, $args)`.

**Why `front-page.php` for homepage:** WordPress template hierarchy gives `front-page.php` highest priority for the front page, regardless of Settings > Reading configuration. This is more reliable than `page-home.php` or custom page template approaches.

**Why slug-based page templates (`page-contact.php`):** For a small set of known pages with custom layouts, slug-based templates are simpler than the `Template Name:` header approach. WordPress automatically uses `page-{slug}.php` when a page with that slug is visited.

**Why separate `/assets/css/` instead of everything in `style.css`:** Design tokens and theme metadata go in `style.css` (loaded by WordPress automatically). Component styles go in separate files enqueued via `wp_enqueue_style`. This enables cache-busting, conditional loading, and keeps files manageable.

---

## Architectural Patterns

### Pattern: GeneratePress Hook-Based Customization

GeneratePress exposes a comprehensive action hook system that lets child themes inject content at specific layout points without overriding parent templates.

**Key hooks (verify exact names against GP docs):**

| Hook | Location | Use Case |
|------|----------|----------|
| `generate_before_header` | Before entire header | Announcement bar, skip-to-content |
| `generate_after_header` | After header closes | Below-header elements |
| `generate_before_main_content` | Before main content area | Page-specific banners |
| `generate_after_main_content` | After main content area | Pre-footer CTAs |
| `generate_before_footer` | Before footer | Above-footer sections |
| `generate_after_footer` | After footer closes | Tracking scripts, modals |
| `generate_before_entry_title` | Before post/page title | Category badges, breadcrumbs |
| `generate_after_entry_title` | After post/page title | Meta info, reading time |
| `generate_after_entry_content` | After content area | Author bio, related posts |
| `generate_credits` | Footer credits area | Copyright, legal links |

**Implementation pattern in `/inc/hooks.php`:**

```php
<?php
/**
 * GeneratePress hook customizations.
 */

// Add CTA button to header navigation
add_action('generate_after_header_content', 'vip_header_cta_button');
function vip_header_cta_button() {
    get_template_part('template-parts/global/header-cta');
}

// Add mobile click-to-call bar
add_action('generate_before_header', 'vip_mobile_cta_bar');
function vip_mobile_cta_bar() {
    if (wp_is_mobile()) {
        get_template_part('template-parts/global/mobile-cta');
    }
}

// Replace footer credits
add_filter('generate_copyright', 'vip_custom_copyright');
function vip_custom_copyright() {
    return sprintf(
        '&copy; %s VIP Claim Service. All rights reserved.',
        date('Y')
    );
}

// Add structured data to head
add_action('wp_head', 'vip_schema_output');
function vip_schema_output() {
    // Delegate to schema.php logic
    vip_render_schema_markup();
}
```

**When to use hooks vs template override:**
- **Use hooks:** Adding content to existing layout positions (header CTA, footer content, before/after content areas). This is the preferred approach because it survives parent theme updates.
- **Use template override:** When the entire page structure needs to change (homepage composition, service single page layout). Copy parent template to child, modify as needed.

### Pattern: Modular Section Components

Each modular section follows a consistent architecture: a PHP template part that accepts data arguments and renders self-contained HTML.

**Section template contract:**

```php
<?php
/**
 * Section: Hero
 * template-parts/sections/hero.php
 *
 * @param array $args {
 *     @type string $headline     Required. Main heading text.
 *     @type string $subheadline  Optional. Supporting text.
 *     @type string $cta_text     Optional. Button text. Default 'Get a Free Consultation'.
 *     @type string $cta_url      Optional. Button URL. Default '/contact/'.
 *     @type string $bg_image     Optional. Background image URL.
 *     @type string $overlay      Optional. Overlay opacity class. Default 'overlay-dark'.
 * }
 */

$defaults = [
    'headline'    => '',
    'subheadline' => '',
    'cta_text'    => 'Get a Free Consultation',
    'cta_url'     => '/contact/',
    'bg_image'    => '',
    'overlay'     => 'overlay-dark',
];

$args = wp_parse_args($args ?? [], $defaults);

if (empty($args['headline'])) {
    return; // Don't render without required data
}
?>

<section class="vip-hero <?php echo esc_attr($args['overlay']); ?>"
    <?php if ($args['bg_image']) : ?>
        style="background-image: url('<?php echo esc_url($args['bg_image']); ?>');"
    <?php endif; ?>
    aria-label="<?php echo esc_attr($args['headline']); ?>">

    <div class="vip-hero__inner inside-article">
        <h1 class="vip-hero__headline"><?php echo esc_html($args['headline']); ?></h1>

        <?php if ($args['subheadline']) : ?>
            <p class="vip-hero__subheadline"><?php echo esc_html($args['subheadline']); ?></p>
        <?php endif; ?>

        <a href="<?php echo esc_url($args['cta_url']); ?>" class="vip-btn vip-btn--primary">
            <?php echo esc_html($args['cta_text']); ?>
        </a>
    </div>
</section>
```

**Composing sections in `front-page.php`:**

```php
<?php
/**
 * Template Name: (none needed — front-page.php is auto-selected)
 * Homepage template — composes modular sections.
 */

get_header();

// Hero
get_template_part('template-parts/sections/hero', null, [
    'headline'    => 'Your Property Damage Claim Deserves an Advocate',
    'subheadline' => 'Licensed public adjusters fighting for the settlement you deserve.',
    'bg_image'    => get_theme_file_uri('assets/img/hero-home.jpg'),
]);

// Intro / Value Prop
get_template_part('template-parts/sections/intro', null, [
    'headline' => 'Why Work With a Public Adjuster?',
    'body'     => 'Insurance companies have adjusters working for them. You deserve one working for you.',
]);

// Services Grid (pulls from CPT)
get_template_part('template-parts/sections/services-grid');

// Process Steps
get_template_part('template-parts/sections/process-steps');

// Stats Bar
get_template_part('template-parts/sections/stats-bar', null, [
    'stats' => [
        ['value' => '500+',  'label' => 'Claims Handled'],
        ['value' => '$25M+', 'label' => 'Recovered for Clients'],
        ['value' => '15+',   'label' => 'Years Experience'],
    ],
]);

// Testimonials
get_template_part('template-parts/sections/testimonials');

// CTA Banner
get_template_part('template-parts/sections/cta-banner', null, [
    'headline' => 'Don\'t Settle for Less Than You Deserve',
    'cta_text' => 'Start Your Free Claim Review',
    'cta_url'  => '/contact/',
]);

// Latest Blog Posts
get_template_part('template-parts/sections/latest-posts', null, [
    'count' => 3,
]);

// Trust Signals
get_template_part('template-parts/sections/trust-signals');

// Contact Form
get_template_part('template-parts/sections/contact-form', null, [
    'headline'   => 'Get Your Free Consultation',
    'hubspot_id' => 'YOUR_FORM_ID', // Set during HubSpot integration
]);

get_footer();
```

**Why template parts over block patterns:** For this project, PHP template parts are the right choice because:
1. Sections need dynamic data (WP_Query for services, blog posts) that block patterns cannot provide without custom blocks.
2. Template parts support the `$args` parameter for data injection (WP 5.5+).
3. Sections compose programmatically in page templates rather than requiring content editor assembly.
4. No risk of content team accidentally breaking layout structure.
5. Block patterns are better when content editors need to assemble pages — this site has fixed compositions.

**When to use GP Elements module instead:** GP Elements (part of GP Premium) can inject content at hook positions via the WordPress admin UI. Use GP Elements for content the client needs to edit without code (e.g., announcement bars, seasonal promotions). Do NOT use GP Elements for core structural sections — those should be in version-controlled template parts.

### Pattern: CPT Architecture

**Registration approach: Theme, not plugin.**

WordPress best practice generally says "CPTs belong in plugins" so content survives theme switches. However, for this project:
- The service types ARE the theme's core content model
- Switching themes would require rebuilding templates anyway
- Keeping CPT in theme avoids plugin dependency management
- If portability becomes needed later, extract to mu-plugin (5-minute refactor)

**Registration in `/inc/post-types.php`:**

```php
<?php
/**
 * Custom Post Types and Taxonomies.
 */

add_action('init', 'vip_register_post_types');
function vip_register_post_types() {

    register_post_type('vip_service', [
        'labels' => [
            'name'               => 'Services',
            'singular_name'      => 'Service',
            'add_new_item'       => 'Add New Service',
            'edit_item'          => 'Edit Service',
            'view_item'          => 'View Service',
            'all_items'          => 'All Services',
            'search_items'       => 'Search Services',
            'not_found'          => 'No services found.',
        ],
        'public'             => true,
        'has_archive'        => 'services',      // /services/ archive URL
        'rewrite'            => ['slug' => 'services', 'with_front' => false],
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'          => 'dashicons-shield',
        'show_in_rest'       => true,            // Block editor support
        'menu_position'      => 5,
    ]);
}

// Optional taxonomy for service categories (residential vs commercial)
add_action('init', 'vip_register_taxonomies');
function vip_register_taxonomies() {

    register_taxonomy('service_type', 'vip_service', [
        'labels' => [
            'name'          => 'Service Types',
            'singular_name' => 'Service Type',
        ],
        'public'            => true,
        'hierarchical'      => true,             // Category-like
        'rewrite'           => ['slug' => 'service-type'],
        'show_in_rest'      => true,
    ]);
}
```

**Template hierarchy for CPT:**

```
Single service:  single-vip_service.php  →  single.php  →  singular.php  →  index.php
Services archive: archive-vip_service.php →  archive.php  →  index.php
By taxonomy:     taxonomy-service_type-{slug}.php  →  taxonomy-service_type.php  →  taxonomy.php  →  archive.php
```

**Single service template structure (`single-vip_service.php`):**

```php
<?php
get_header();

// Service-specific hero
get_template_part('template-parts/sections/hero', null, [
    'headline'   => get_the_title(),
    'subheadline' => get_the_excerpt(),
    'bg_image'    => get_the_post_thumbnail_url(null, 'full'),
]);

// Service content (uses block editor content)
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('vip-service-single'); ?>>
    <div class="inside-article">
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </div>
</article>
<?php

// Related sections
get_template_part('template-parts/sections/process-steps');

get_template_part('template-parts/sections/cta-banner', null, [
    'headline' => 'Need Help With Your ' . get_the_title() . ' Claim?',
    'cta_text' => 'Get a Free Consultation',
    'cta_url'  => '/contact/',
]);

get_template_part('template-parts/sections/testimonials');

get_footer();
```

### Pattern: CSS Architecture

**Principle: Extend GeneratePress, never fight it.**

GeneratePress uses CSS custom properties (since GP 3.x) for its design system. The child theme should:
1. Override GP's custom properties to set the design system
2. Add component-specific styles namespaced with `vip-` prefix
3. Never use `!important` to override GP styles (indicates wrong approach)

**Layer 1: Design tokens in `style.css`:**

```css
/*
Theme Name: VIP Claim Service
Template: developer-starter
Text Domain: vipclaimservice
*/

/* ========================================
   DESIGN TOKENS (CSS Custom Properties)
   Override GeneratePress defaults
   ======================================== */

:root {
    /* Brand Colors */
    --vip-charcoal:       #2B2B2B;
    --vip-charcoal-light: #3D3D3D;
    --vip-charcoal-dark:  #1A1A1A;
    --vip-gold:           #C9A84C;
    --vip-gold-light:     #D4B96A;
    --vip-gold-dark:      #B8933A;
    --vip-white:          #FFFFFF;
    --vip-off-white:      #F8F6F2;
    --vip-warm-gray:      #F0EDE8;
    --vip-text:           #333333;
    --vip-text-light:     #666666;

    /* Typography */
    --vip-font-heading:   'Playfair Display', Georgia, serif;
    --vip-font-body:      'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --vip-font-size-base: 1rem;
    --vip-line-height:    1.7;

    /* Spacing Scale */
    --vip-space-xs:  0.5rem;
    --vip-space-sm:  1rem;
    --vip-space-md:  2rem;
    --vip-space-lg:  4rem;
    --vip-space-xl:  6rem;
    --vip-space-2xl: 8rem;

    /* Layout */
    --vip-container-width: 1200px;
    --vip-section-padding: var(--vip-space-xl) 0;

    /* GeneratePress overrides (GP uses these internally) */
    --contrast:      var(--vip-charcoal);
    --contrast-2:    var(--vip-charcoal-light);
    --contrast-3:    var(--vip-text-light);
    --base:          var(--vip-white);
    --base-2:        var(--vip-off-white);
    --base-3:        var(--vip-warm-gray);
    --accent:        var(--vip-gold);
}

/* GeneratePress typography overrides */
body {
    font-family: var(--vip-font-body);
    color: var(--vip-text);
    line-height: var(--vip-line-height);
}

h1, h2, h3, h4, h5, h6 {
    font-family: var(--vip-font-heading);
    color: var(--vip-charcoal);
    font-weight: 700;
}
```

**Layer 2: Component styles in `/assets/css/components.css`:**

```css
/* ========================================
   SECTION COMPONENTS
   All prefixed with .vip- to avoid GP conflicts
   ======================================== */

/* Shared section pattern */
.vip-section {
    padding: var(--vip-section-padding);
}

.vip-section--alt {
    background-color: var(--vip-off-white);
}

.vip-section--dark {
    background-color: var(--vip-charcoal);
    color: var(--vip-white);
}

/* Hero */
.vip-hero {
    position: relative;
    min-height: 60vh;
    display: flex;
    align-items: center;
    background-size: cover;
    background-position: center;
    color: var(--vip-white);
}

/* ... additional component styles ... */

/* Button system */
.vip-btn {
    display: inline-block;
    padding: 0.875rem 2rem;
    font-family: var(--vip-font-body);
    font-weight: 600;
    text-decoration: none;
    border-radius: 2px;
    transition: all 0.2s ease;
    cursor: pointer;
}

.vip-btn--primary {
    background-color: var(--vip-gold);
    color: var(--vip-charcoal);
}

.vip-btn--primary:hover {
    background-color: var(--vip-gold-dark);
}
```

**Layer 3: Utility classes in `/assets/css/utilities.css`:**

Minimal utilities for spacing overrides and responsive visibility. Do not duplicate what GP already provides.

**CSS loading strategy:**
```php
// In /inc/enqueue.php
add_action('wp_enqueue_scripts', 'vip_enqueue_assets');
function vip_enqueue_assets() {
    $theme_version = wp_get_theme()->get('Version');

    // Component styles (after GP styles)
    wp_enqueue_style(
        'vip-components',
        get_theme_file_uri('assets/css/components.css'),
        ['developer-starter'],  // GP parent stylesheet handle
        $theme_version
    );

    // Utility classes
    wp_enqueue_style(
        'vip-utilities',
        get_theme_file_uri('assets/css/utilities.css'),
        ['vip-components'],
        $theme_version
    );

    // HubSpot form overrides (only on pages with forms)
    if (is_page('contact') || is_front_page()) {
        wp_enqueue_style(
            'vip-hubspot',
            get_theme_file_uri('assets/css/hubspot-overrides.css'),
            ['vip-components'],
            $theme_version
        );
    }

    // Main JS (deferred)
    wp_enqueue_script(
        'vip-main',
        get_theme_file_uri('assets/js/main.js'),
        [],
        $theme_version,
        true  // In footer
    );
}
```

**Specificity management rules:**
1. Never use `!important` — if needed, the selector approach is wrong.
2. Use `.vip-` prefix for all custom classes to avoid naming collisions with GP.
3. Override GP defaults via CSS custom properties, not by overriding individual selectors.
4. Use GP's `inside-article` container class for consistent content width.
5. Load child theme styles AFTER parent (WordPress does this by default for `style.css`; manually set dependency for additional stylesheets).

---

## Data Flow

### Content Flow (CMS to Frontend)

```
+-----------------+     +-----------------+     +------------------+
|  WordPress      |     |  WP_Query /     |     |  Template        |
|  Admin Editor   | --> |  Template        | --> |  Parts           |
|  (Block Editor) |     |  Resolution     |     |  (PHP Rendering) |
+-----------------+     +-----------------+     +------------------+
       |                       |                        |
       v                       v                        v
  Content stored          WordPress selects         get_template_part()
  in wp_posts /           correct template          pulls data via
  wp_postmeta             based on URL              WP_Query, get_field(),
                                                    or $args passthrough
```

**Static content (pages):** Content team edits in block editor. Template wraps content with modular sections above/below the editor content.

**Dynamic content (services CPT):** Each service is a post in the `vip_service` CPT. The services grid section runs a `WP_Query` to fetch all published services. Single service pages use `single-vip_service.php`.

**Blog posts:** Standard WordPress posts. Archive uses `archive.php` (or GP's default). Single posts use `single.php` with customized layout via GP hooks.

### Template Resolution

WordPress resolves templates in this priority order for this site:

| URL | Template File | Fallback |
|-----|--------------|----------|
| `/` (front page) | `front-page.php` | `home.php` → `index.php` |
| `/about/` | `page-about.php` | `page.php` → `singular.php` |
| `/contact/` | `page-contact.php` | `page.php` → `singular.php` |
| `/services/` | `archive-vip_service.php` | `archive.php` → `index.php` |
| `/services/water-damage/` | `single-vip_service.php` | `single.php` → `singular.php` |
| `/blog/` | `home.php` (if front page is static) | `index.php` |
| `/blog/post-slug/` | `single-post.php` (child) or GP default | `single.php` |
| `/category/tips/` | GP default `archive.php` | `index.php` |

**Important:** When Settings > Reading is set to "A static page" for the front page, `/blog/` is served by `home.php`, NOT `front-page.php`. This is a common source of confusion.

---

## Integration Points

### HubSpot Integration Architecture

```
+-----------+     +------------------+     +------------------+
|  wp_head  | --> |  HubSpot         | --> |  Visitor         |
|  action   |     |  Tracking JS     |     |  Tracking        |
+-----------+     +------------------+     +------------------+

+-----------+     +------------------+     +------------------+
|  Template |     |  HubSpot Forms   |     |  Lead captured   |
|  Part     | --> |  JS SDK embed    | --> |  in HubSpot CRM  |
|  (div     |     |  (renders form   |     |                  |
|  container)|    |  into container) |     |                  |
+-----------+     +------------------+     +------------------+
```

**Implementation in `/inc/hubspot.php`:**

```php
<?php
/**
 * HubSpot integration.
 */

// Tracking script in header
add_action('wp_head', 'vip_hubspot_tracking', 99);
function vip_hubspot_tracking() {
    $portal_id = defined('VIP_HUBSPOT_PORTAL_ID') ? VIP_HUBSPOT_PORTAL_ID : '';
    if (empty($portal_id)) return;
    ?>
    <!-- HubSpot Tracking Code -->
    <script type="text/javascript" id="hs-script-loader" async defer
        src="//js.hs-scripts.com/<?php echo esc_attr($portal_id); ?>.js">
    </script>
    <?php
}

// Form embed helper
function vip_hubspot_form($form_id, $portal_id = null) {
    $portal_id = $portal_id ?: (defined('VIP_HUBSPOT_PORTAL_ID') ? VIP_HUBSPOT_PORTAL_ID : '');
    if (empty($form_id) || empty($portal_id)) return;
    ?>
    <div class="vip-hubspot-form" id="hubspot-form-<?php echo esc_attr($form_id); ?>"></div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof hbspt !== 'undefined') {
                hbspt.forms.create({
                    portalId: "<?php echo esc_js($portal_id); ?>",
                    formId: "<?php echo esc_js($form_id); ?>",
                    target: "#hubspot-form-<?php echo esc_attr($form_id); ?>"
                });
            }
        });
    </script>
    <?php
}
```

**Configuration:** HubSpot portal ID stored as a PHP constant in `wp-config.php` (not hardcoded in theme). This keeps credentials out of version control:

```php
// In wp-config.php (not in theme)
define('VIP_HUBSPOT_PORTAL_ID', '12345678');
```

### GeneratePress Parent / Child Theme Boundary

**What the parent provides (do not replicate):**
- Responsive grid system
- Accessible navigation (mobile menu, keyboard nav)
- Skip-to-content link
- Basic typography scale
- Sidebar layout engine
- WordPress Customizer integration
- Core template structure (header.php, footer.php, content.php)
- CSS custom property system

**What the child theme adds:**
- Design system (colors, fonts, spacing overrides)
- Custom page templates (homepage, service singles)
- Modular section components
- CPT registration
- Hook-based layout modifications
- HubSpot integration
- Schema.org markup
- Custom asset pipeline

**Boundary rules:**
1. Never copy parent templates unless you MUST modify their structure.
2. Prefer hooks over template overrides.
3. Use GP Customizer for settings that GP already supports (container width, sidebar layout, header type).
4. Use child theme code for everything GP Customizer does not support.

---

## Build Order and Dependencies

The components have clear dependencies that suggest a build order:

```
Phase 1: Foundation (no dependencies)
  |-- Child theme scaffold (style.css, functions.php, /inc/ structure)
  |-- Design system tokens (CSS custom properties)
  |-- GP Customizer settings (layout, container, sidebar = none)
  |-- Theme setup (menus, image sizes, theme supports)
  |
Phase 2: Core Components (depends on Phase 1)
  |-- Global elements via hooks (header CTA, footer, mobile CTA)
  |-- Section template parts (hero, intro, CTA banner, stats bar)
  |-- Asset enqueue pipeline
  |
Phase 3: Content Architecture (depends on Phase 1)
  |-- CPT registration (vip_service)
  |-- Single service template
  |-- Services grid section (depends on CPT)
  |
Phase 4: Page Assembly (depends on Phases 2 + 3)
  |-- Homepage (front-page.php composing sections)
  |-- Core pages (about, contact, process, FAQ, areas served)
  |-- Services overview (archive or custom page)
  |
Phase 5: Blog + Dynamic Sections (depends on Phase 2)
  |-- Blog archive styling
  |-- Blog single post styling
  |-- Latest posts section
  |-- Testimonials section (static data at launch)
  |
Phase 6: Integrations (depends on Phase 4)
  |-- HubSpot tracking script
  |-- HubSpot form embeds
  |-- Schema.org structured data
  |-- Google Analytics / Tag Manager
  |
Phase 7: Polish (depends on all above)
  |-- Performance optimization (image sizes, lazy loading, font loading)
  |-- Accessibility audit + fixes
  |-- SEO setup (Yoast/RankMath config, sitemap, robots.txt)
  |-- Cross-browser / responsive QA
```

**Key dependency insight:** The modular sections (Phase 2) and CPT (Phase 3) can be built in parallel because they only share a dependency on the Phase 1 foundation. However, the homepage (Phase 4) cannot be assembled until both are complete because it composes sections that query CPT data.

---

## Anti-Patterns

### Do NOT override parent templates unnecessarily

**Wrong:** Copy `header.php`, `footer.php`, `content.php` from GeneratePress into child theme and modify.
**Why it is wrong:** Creates maintenance burden. When GP updates these files, child copies become stale. May miss security or accessibility fixes.
**Do instead:** Use GP hooks to inject/modify content. Use GP Customizer for layout changes. Only override templates for pages that need entirely different structures (homepage, service singles).

### Do NOT use GP Elements for structural components

**Wrong:** Build the hero section, services grid, and footer columns as GP Elements in the WordPress admin.
**Why it is wrong:** Not version-controlled, not portable, fragile (database-dependent), hard to debug, no code review.
**Do instead:** Use GP Elements only for client-editable non-structural content (announcement bars, promotional banners). Build all core sections as PHP template parts in the child theme.

### Do NOT fight GP's CSS with `!important`

**Wrong:** `body .site-header { background: #2B2B2B !important; }`
**Why it is wrong:** Indicates wrong approach. Creates specificity wars that compound over time.
**Do instead:** Override GP's CSS custom properties. If a selector is hard to override, use GP Customizer (it generates inline styles with appropriate specificity).

### Do NOT put business logic in `functions.php` directly

**Wrong:** 500-line `functions.php` with CPTs, hooks, enqueues, helpers all mixed together.
**Why it is wrong:** Unmaintainable. Hard to find things. Merge conflicts in teams.
**Do instead:** Use `functions.php` as a 20-line bootstrap that requires files from `/inc/`.

### Do NOT register CPTs without `show_in_rest`

**Wrong:** `register_post_type('vip_service', ['show_in_rest' => false, ...])`.
**Why it is wrong:** Disables the block editor (Gutenberg) for this CPT. Content team gets the classic editor instead.
**Do instead:** Always set `'show_in_rest' => true` for CPTs that use the block editor.

### Do NOT hardcode content in template parts

**Wrong:** Hero headline hardcoded in `hero.php`.
**Why it is wrong:** Content becomes code-dependent. Every text change requires a developer.
**Do instead:** Pass content via `$args` in `get_template_part()`. For truly dynamic content, consider custom fields (ACF or native custom fields) or the page's block editor content.

### Do NOT use a build tool unless you need one

**Wrong:** Setting up Webpack/Vite/Gulp for a child theme that has 3 CSS files and 1 JS file.
**Why it is wrong:** Overengineering. Adds toolchain complexity, node_modules, build steps. Not warranted for this project size.
**Do instead:** Write vanilla CSS (custom properties provide variable support natively). Write vanilla JS (modern browsers support ES6+ natively). If SCSS becomes genuinely needed later, add a minimal build step then.

### Do NOT use page builder plugins alongside custom architecture

**Wrong:** Installing Elementor or WPBakery "just for one page."
**Why it is wrong:** Adds 200-500KB of frontend CSS/JS. Creates two competing layout systems. Breaks modular architecture. Vendor lock-in.
**Do instead:** Build all pages with template parts and the block editor. This is explicitly an out-of-scope constraint per PROJECT.md.

---

## JavaScript Approach

This site needs minimal JavaScript. GeneratePress handles mobile menu toggle and basic interactions.

**Custom JS needs:**

| Feature | JS Required? | Approach |
|---------|-------------|----------|
| Mobile menu | No | GP handles this |
| Sticky header | Maybe | CSS `position: sticky` first; JS only if scroll-direction-aware |
| Smooth scroll | No | CSS `scroll-behavior: smooth` |
| Testimonials carousel | Maybe | Consider CSS-only scroll-snap first; tiny library if needed |
| HubSpot forms | Yes | HubSpot's own JS SDK (external) |
| Click-to-call | No | Simple `<a href="tel:">` link |
| Stats counter animation | Optional | IntersectionObserver + CSS animation (< 30 lines) |
| Lazy loading images | No | Native `loading="lazy"` attribute |

**Total custom JS estimate:** Under 50 lines + HubSpot SDK (external).

**Loading strategy:** All custom JS loaded with `defer` in footer. No jQuery dependency (GP does not require jQuery in v3+).

---

## GP Premium Modules Relevant to This Project

GeneratePress Premium includes several modules. The relevant ones for this project (verify current module names against GP docs):

| Module | Use | Notes |
|--------|-----|-------|
| **Typography** | Set heading/body fonts via Customizer | Use for font loading; override details in CSS |
| **Colors** | Global color scheme via Customizer | Set basics here; detailed component colors in child CSS |
| **Spacing** | Container/content padding via Customizer | Use for global spacing; section-specific in child CSS |
| **Elements** | Hook-based content injection via admin UI | Use sparingly for client-editable bits only |
| **Blog** | Blog archive/single layout options | Use for blog column layout, excerpt vs full, etc. |
| **WooCommerce** | Not needed | Do not activate |
| **Backgrounds** | Not needed for this project | Use child theme CSS instead |
| **Secondary Navigation** | If a secondary nav is needed | Probably not needed |
| **Menu Plus** | Sticky menu, mobile header | Useful for sticky header behavior |
| **Sections** (legacy) | Deprecated / replaced by Elements | Do not use |

---

## Sources

### Primary (HIGH confidence)
- WordPress template hierarchy: Stable, well-documented core behavior. Template resolution order (front-page.php, page-{slug}.php, single-{post_type}.php) is established WordPress core functionality.
- WordPress `get_template_part()` with `$args`: Added in WordPress 5.5 (August 2020). Stable API.
- WordPress `register_post_type()` and `register_taxonomy()`: Core WordPress API, stable.
- Child theme mechanics (`style.css` Template header, functions.php loading order): Core WordPress behavior, stable.
- CSS custom properties: Supported in all modern browsers. GeneratePress 3.x adopted CSS custom properties.

### Secondary (MEDIUM confidence)
- GeneratePress hook names (`generate_after_header_content`, `generate_before_footer`, `generate_credits`, etc.): Based on GP 3.x knowledge. Exact hook names should be verified against current GeneratePress documentation or source code before implementation.
- GP Premium module names and capabilities: Based on GP Premium 2.x knowledge. Module list and behavior should be verified.
- GP CSS custom property names (`--contrast`, `--base`, `--accent`): Based on GP 3.x. Verify exact property names.
- GP parent theme stylesheet handle for `wp_enqueue_style` dependency: Listed as `developer-starter` but may vary. Check parent theme's `style.css` header or `functions.php`.

### Tertiary (LOW confidence)
- No tertiary sources used. WebSearch and WebFetch were unavailable.

### Verification Needed Before Implementation
1. **GP hook names:** Install GeneratePress locally, inspect source or use `do_action` reference to confirm all hook names.
2. **GP CSS custom property names:** Inspect GP's `style.css` or use browser DevTools on a fresh GP install.
3. **GP parent stylesheet handle:** Check GP's `functions.php` for the handle used in `wp_enqueue_style`.
4. **GP Premium module availability:** Confirm which modules ship with current GP Premium version.
5. **GP Elements module behavior:** Confirm how Elements stores data and renders at hooks.

---

*Architecture research for: WordPress/GeneratePress marketing website*
*Researched: 2026-02-27*
