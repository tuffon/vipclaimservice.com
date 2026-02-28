# Stack Research

**Domain:** WordPress marketing website (professional services / public adjusting)
**Researched:** 2026-02-27
**Confidence:** MEDIUM (WebSearch and WebFetch unavailable; versions based on training data through May 2025 plus reasonable projection. Verify all version numbers before implementation.)

## Summary

The stack centers on WordPress with GeneratePress as a lightweight parent theme and a custom child theme providing modular, component-based sections. No page builders. Custom post types registered via the child theme's `functions.php` (or a site plugin). HubSpot integration via their official WordPress plugin for tracking plus JS embed codes for forms. Local development on LocalWP, version-controlled with Git, deployed to WP Engine or SiteGround managed hosting.

This is a well-trodden path. GeneratePress is one of the most performance-oriented WordPress themes available, and the child theme + hooks approach is its intended customization model. The primary risk is not technology choice but implementation discipline: keeping the child theme lean, avoiding plugin bloat, and ensuring the modular section architecture stays maintainable.

**Primary recommendation:** GeneratePress Premium (GP Premium) + custom child theme + ACF Pro for structured content + HubSpot official plugin + minimal supporting plugins. No page builders, no heavy multipurpose themes, no CSS frameworks beyond what GP provides.

## Recommended Stack

### Core Technologies

| Technology | Version | Purpose | Why Recommended | Confidence |
|-----------|---------|---------|----------------|------------|
| WordPress | 6.7.x (verify: may be 6.8.x by now) | CMS platform | Industry standard, client can manage content, massive ecosystem | MEDIUM - verify current stable version at wordpress.org before starting |
| PHP | 8.2+ (target 8.2 or 8.3) | Server runtime | WordPress 6.5+ requires PHP 7.4 minimum; 8.2+ gives performance gains and is well-supported on WP Engine/SiteGround. Avoid 8.4 initially until plugin ecosystem catches up. | MEDIUM |
| MySQL | 8.0+ (or MariaDB 10.6+) | Database | WordPress standard. Managed hosts handle this. | HIGH |
| GeneratePress | 3.5.x+ (verify exact latest at generatepress.com) | Parent theme | Lightest viable parent theme (~30KB), excellent hook system, no jQuery dependency, strong Core Web Vitals scores out of the box | MEDIUM - version approximate |
| GeneratePress Premium (GP Premium) | 2.5.x+ (verify) | Theme modules | Adds Colors, Typography, Sections, Elements, Site Library modules. Elements module is critical for hook-based modular architecture. | MEDIUM - version approximate |
| Advanced Custom Fields PRO (ACF Pro) | 6.3.x+ (verify) | Custom fields for CPTs and modular sections | Industry standard for structured content in WordPress. Powers flexible section content (hero text, CTA copy, service details) without Gutenberg reliance. Licensed, but essential. | MEDIUM - version approximate |

### Supporting Plugins

| Plugin | Purpose | When to Use | Confidence |
|--------|---------|-------------|------------|
| HubSpot Official WordPress Plugin | Tracking code injection + form management | Install at launch. Handles HubSpot tracking script and provides form shortcode/block embedding. | HIGH |
| Yoast SEO (or Rank Math) | SEO metadata, XML sitemap, schema markup | Install from Phase 1. Yoast is the safer default for client handoff; Rank Math is more feature-rich free tier. Pick one. Recommendation: **Yoast SEO** for stability and client familiarity. | HIGH |
| WP Rocket (or host-provided caching) | Page caching, minification, lazy loading | Install before launch. WP Engine provides built-in caching (EverCache) so WP Rocket may conflict; SiteGround has SG Optimizer. Use host-provided caching if on WP Engine; WP Rocket if on SiteGround. | HIGH |
| ShortPixel (or Imagify) | Image optimization, WebP conversion | Install from Phase 1. Auto-compresses uploads, generates WebP. ShortPixel has generous free tier. | HIGH |
| Redirection | 301 redirect management | Install at launch or when migrating from any old site. Lightweight, no bloat. | HIGH |
| WPS Hide Login | Security: change wp-login URL | Install at launch. Simple, single-purpose. | HIGH |
| Safe SVG | Allow SVG uploads safely | Install when adding custom icons/graphics. Sanitizes SVGs on upload. | HIGH |
| Query Monitor | Developer debugging | Development only. Shows queries, hooks, conditionals. Remove before production or restrict to admins. | HIGH |

### Development Tools

| Tool | Purpose | Notes |
|------|---------|-------|
| LocalWP (by WP Engine) | Local WordPress development | Free, GUI-based, creates isolated WP environments. Supports live links for sharing. Best-in-class for WordPress local dev. |
| Git | Version control | Track child theme, custom plugin code, and configuration. Do NOT track wp-core or plugins in Git (use .gitignore). |
| Node.js 20 LTS + npm | Asset pipeline (if needed) | Only if you set up a build step for SCSS compilation or JS bundling. Optional for this project scope. |
| VS Code | Editor | With PHP Intelephense, WordPress Snippets, and EditorConfig extensions. |
| WP-CLI | WordPress command line | Comes bundled with LocalWP. Use for scaffolding CPTs, managing options, database operations. |

## Installation / Setup

### Initial Local Environment

```bash
# 1. Install LocalWP from https://localwp.com (GUI installer)
# 2. Create new site in LocalWP:
#    - Site name: vipclaimservice
#    - PHP: 8.2+
#    - Web server: nginx (matches production)
#    - MySQL: 8.0
#    - WordPress: latest stable

# 3. Initialize Git in the project directory
cd /path/to/local-sites/vipclaimservice/app/public/wp-content/themes/
mkdir vipclaimservice-theme
cd vipclaimservice-theme
git init
```

### Child Theme Minimum Viable Files

```
vipclaimservice-theme/
├── style.css              # Theme header (child of GeneratePress)
├── functions.php           # Theme setup, enqueues, hooks
├── screenshot.png          # Theme thumbnail
├── assets/
│   ├── css/
│   │   └── custom.css      # Custom styles (enqueued, not in style.css)
│   ├── js/
│   │   └── custom.js       # Custom scripts (minimal)
│   └── images/             # Theme images (logo, icons)
├── template-parts/
│   ├── sections/
│   │   ├── hero.php
│   │   ├── services-grid.php
│   │   ├── testimonials.php
│   │   ├── process-steps.php
│   │   ├── stats-bar.php
│   │   ├── cta-banner.php
│   │   ├── blog-posts.php
│   │   ├── trust-signals.php
│   │   ├── contact-form.php
│   │   └── intro-block.php
│   └── content/
│       └── content-service.php
├── inc/
│   ├── cpt-services.php    # Service/claim type CPT registration
│   ├── acf-fields.php      # ACF field group registration (if using PHP, not GUI)
│   ├── enqueue.php         # Script and style enqueuing
│   ├── hooks.php           # GeneratePress hook customizations
│   ├── schema.php          # Schema.org structured data output
│   └── helpers.php         # Utility functions
├── templates/
│   ├── front-page.php      # Custom homepage template
│   ├── page-contact.php    # Contact page template
│   ├── page-about.php      # About page template (if needed)
│   └── single-service.php  # Single service CPT template
└── .gitignore
```

### style.css Header

```css
/*
 Theme Name:   VIP Claim Service
 Theme URI:    https://vipclaimservice.com
 Description:  Custom child theme for VIP Claim Service. Requires GeneratePress.
 Author:       [Developer]
 Author URI:   [URL]
 Template:     generatepress
 Version:      1.0.0
 License:      Private
 Text Domain:  vipclaimservice
*/

/* Do not add styles here. Enqueue custom.css via functions.php instead. */
```

### Core Plugin Installation via WP-CLI

```bash
# Install and activate GeneratePress parent theme
wp theme install generatepress --activate

# Activate child theme (after placing in themes directory)
wp theme activate vipclaimservice-theme

# GP Premium is installed via license key download from generatepress.com
# Upload the ZIP manually or via WP-CLI:
# wp plugin install /path/to/gp-premium.zip --activate

# Install core plugins
wp plugin install wordpress-seo --activate          # Yoast SEO
wp plugin install redirection --activate
wp plugin install safe-svg --activate
wp plugin install query-monitor --activate

# HubSpot plugin
wp plugin install leadin --activate                  # HubSpot's official WP plugin slug

# ACF Pro is installed via license key download from advancedcustomfields.com
# wp plugin install /path/to/advanced-custom-fields-pro.zip --activate

# Image optimization
wp plugin install shortpixel-image-optimiser --activate
```

## Alternatives Considered

| Recommended | Alternative | When to Use Alternative |
|-------------|-------------|------------------------|
| GeneratePress + GP Premium | Astra + Astra Pro | Never for this project. Astra is comparable but GP has cleaner codebase and better hook system for developer-driven builds. Astra leans more toward page builder integration. |
| ACF Pro | Meta Box, Pods, Carbon Fields | Meta Box if budget prohibits ACF Pro license. Carbon Fields if you want no admin dependency. For this project ACF Pro is the right call: best UI for client content entry, widest community support. |
| Yoast SEO | Rank Math, SEOPress | Rank Math if you want more features free (schema, redirects built-in). Rank Math is viable but has more aggressive upselling. Yoast is safer for client handoff. |
| Child theme sections (PHP templates) | ACF Flexible Content for page building | If the client needs to reorder/compose sections per-page without developer help, use ACF Flexible Content layouts. For this project, hardcoded section composition per template is simpler and more performant. Revisit if client requests self-service page composition. |
| LocalWP | DDEV, Lando, wp-env | DDEV if you prefer Docker-based and need multi-site or complex configs. For single-site WordPress development, LocalWP has less friction. |
| WP Rocket | LiteSpeed Cache, host caching | Use host-native caching on WP Engine (EverCache). WP Rocket on SiteGround or other hosts. Do not stack multiple caching plugins. |
| ShortPixel | Imagify, EWWW, Smush | All are viable. ShortPixel has the best free tier (100 images/month) and WebP support. |
| HubSpot official plugin | Manual script injection | Manual script in `wp_head` hook if you want zero plugin dependency for tracking. But the official plugin simplifies form embedding and future HubSpot feature adoption. Use the plugin. |

## What NOT to Use

| Avoid | Why | Use Instead |
|-------|-----|-------------|
| Elementor / Divi / WPBakery / Beaver Builder | Adds 300KB-1MB+ of CSS/JS, creates shortcode lock-in, conflicts with custom modular architecture, destroys Core Web Vitals scores | Custom child theme sections with GeneratePress hooks |
| jQuery (custom scripts) | WordPress is moving away from jQuery. GeneratePress does not require it. Adding jQuery dependency hurts performance. | Vanilla JavaScript for any custom interactivity |
| Bootstrap / Tailwind in the child theme | GeneratePress already provides a responsive grid and utility system. Adding a CSS framework creates bloat and specificity conflicts. | GP's built-in flexbox grid + custom CSS custom properties |
| Custom Fields Suite / Toolset | Abandoned or bloated alternatives to ACF | ACF Pro |
| All-in-One SEO Pack | Less actively developed than Yoast/Rank Math, UI is dated | Yoast SEO |
| Wordfence / Sucuri (at managed host level) | WP Engine and SiteGround provide server-level security. Plugin-level firewalls add overhead and can conflict with host firewalls. | Host-provided security + WPS Hide Login + strong passwords + 2FA via host |
| Contact Form 7 / WPForms for lead capture | Duplicates HubSpot form functionality, creates two systems to maintain, leads don't flow into HubSpot CRM automatically | HubSpot embedded forms |
| W3 Total Cache | Complex configuration, frequent conflicts, not needed with managed hosting | Host-native caching or WP Rocket |
| Google Site Kit plugin | Bloated for what it does. Injects multiple scripts. | Add GA4/GTM via manual snippet in `wp_head` hook or via Yoast/GP Elements |
| Classic Editor plugin | Blocks (Gutenberg) are the future of WordPress content editing. The blog needs blocks. Avoiding Gutenberg creates technical debt. | Use Gutenberg for blog posts. Use ACF for structured CPT content. |
| Heavy slider plugins (Revolution Slider, Slider Revolution) | Performance killers, unnecessary for a hero section | CSS-only hero or lightweight vanilla JS if animation needed |

## GeneratePress-Specific Configuration

### GP Premium Modules to Enable

| Module | Enable? | Purpose |
|--------|---------|---------|
| Colors | YES | Global color palette: charcoal base, gold accents, neutral backgrounds |
| Typography | YES | Font pairing: serif headings + sans-serif body |
| Backgrounds | NO | Not needed; handle via custom CSS |
| Blog | YES | Blog archive/single layout customization |
| Elements | YES | CRITICAL. Hook-based content injection. Powers modular sections without template overrides. |
| Sections | NO | Legacy module; use Elements instead |
| Disable Elements | YES | Remove unused GP default elements for performance |
| Menu Plus | MAYBE | Only if sticky nav or off-canvas mobile menu needed beyond GP defaults |
| WooCommerce | NO | No e-commerce |
| Spacing | YES | Granular padding/margin control for layout sections |
| Secondary Nav | NO | Single navigation is sufficient |
| Copyright | YES | Custom footer copyright |

### GP Elements Module Usage

GP Elements is the core mechanism for injecting modular sections. Each Element is a hook-based content block:

- **Type: Hook** -- Inject PHP template parts at specific theme locations
- **Display Rules** -- Control which pages/templates show each section
- **Hook locations** -- `generate_after_header`, `generate_before_content`, `generate_after_entry_content`, `generate_before_footer`, etc.

For the homepage, rather than using GP Elements for section injection, use a custom `front-page.php` template that calls `get_template_part()` for each section. GP Elements is better for site-wide injections (trust signals bar, CTA banners on interior pages).

### GP Customizer Settings

```
Layout > Container: Full width (sections handle their own max-width)
Layout > Content: Separate containers (gives per-section width control)
Layout > Sidebars: No sidebars on pages (content-only layout for marketing pages)
Layout > Blog: Right sidebar on blog archive (optional, can also go full-width)

Typography > Body: Inter or similar clean sans-serif, 16-18px base
Typography > Headings: Playfair Display, DM Serif, or similar refined serif
Typography > Site Title: Handled by logo image, not text

Colors > Background: #FFFFFF or warm off-white (#FAFAF8)
Colors > Text: #2B2B2B (deep charcoal)
Colors > Links: #2B2B2B with gold hover (#C9A84C range)
Colors > Header Background: #2B2B2B (charcoal)
Colors > Header Text/Links: #FFFFFF
```

### Child Theme functions.php Setup Pattern

```php
<?php
/**
 * VIP Claim Service child theme functions.
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit;

// Constants
define( 'VCS_THEME_VERSION', '1.0.0' );
define( 'VCS_THEME_DIR', get_stylesheet_directory() );
define( 'VCS_THEME_URI', get_stylesheet_directory_uri() );

// Include modular files
require_once VCS_THEME_DIR . '/inc/enqueue.php';
require_once VCS_THEME_DIR . '/inc/hooks.php';
require_once VCS_THEME_DIR . '/inc/cpt-services.php';
require_once VCS_THEME_DIR . '/inc/schema.php';
require_once VCS_THEME_DIR . '/inc/helpers.php';

// Theme setup
add_action( 'after_setup_theme', function() {
    // Add theme supports
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );

    // Custom image sizes for sections
    add_image_size( 'hero-bg', 1920, 800, true );
    add_image_size( 'service-thumb', 600, 400, true );
    add_image_size( 'blog-card', 400, 267, true );

    // Register navigation (GP registers primary; add footer if needed)
    register_nav_menus( array(
        'footer' => __( 'Footer Navigation', 'vipclaimservice' ),
    ) );
});
```

## HubSpot Integration Approach

### Recommended: Official Plugin + JS Embed for Forms

**Method:** Install the HubSpot official WordPress plugin (`leadin` slug) for tracking code injection. Use HubSpot's JavaScript embed code for individual forms rather than the plugin's form shortcode, because the JS embed gives you more styling control and does not depend on the plugin for rendering.

**Why this approach:**
1. The plugin handles the HubSpot tracking code automatically (injects in `<head>`)
2. The plugin sets up the HubSpot connection (API key, portal ID) once
3. JS embed forms render client-side and can be styled with custom CSS
4. Forms submit directly to HubSpot CRM -- no WordPress database involvement
5. If you later add HubSpot chat, CTAs, or other features, the plugin supports them

### Tracking Code

The HubSpot plugin automatically injects the tracking script. No manual code needed. The tracking script:
- Tracks page views
- Identifies known contacts
- Enables HubSpot analytics
- Supports future features (chat, popups, CTAs)

### Form Embedding Pattern

```php
<!-- In template-parts/sections/contact-form.php -->
<section class="vcs-section vcs-section--contact" id="contact">
    <div class="vcs-container">
        <h2 class="vcs-section__title"><?php echo esc_html( get_field('contact_heading') ); ?></h2>
        <p class="vcs-section__subtitle"><?php echo esc_html( get_field('contact_subheading') ); ?></p>

        <div class="vcs-hubspot-form" id="hubspot-contact-form"></div>
    </div>
</section>

<script>
    // HubSpot form embed - renders after HS tracking script loads
    window.addEventListener('load', function() {
        if (typeof hbspt !== 'undefined') {
            hbspt.forms.create({
                region: "na1",
                portalId: "YOUR_PORTAL_ID",
                formId: "YOUR_FORM_ID",
                target: "#hubspot-contact-form",
                css: "",  // Disable HubSpot default CSS to use custom styles
                onFormReady: function($form) {
                    // Custom styling hooks
                },
                onFormSubmit: function($form) {
                    // Optional: fire GA4 event
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'form_submit', {
                            event_category: 'lead',
                            event_label: 'contact_form'
                        });
                    }
                }
            });
        }
    });
</script>
```

### Form Styling

Set `css: ""` in the `hbspt.forms.create()` call to disable HubSpot's default styles, then style with your own CSS targeting `.hs-form` selectors. This ensures forms match the charcoal/gold design system.

### Forms Needed at Launch

| Form | Location | HubSpot Form Name |
|------|----------|-------------------|
| Primary Contact | Contact page, inline CTA sections | "Website - Contact Form" |
| Quick Quote / Callback | Hero CTA, floating CTA banner | "Website - Quick Quote" (name, phone, claim type) |

### GA4 / Google Tag Manager

Add GTM container via a GeneratePress Element (Hook type, `wp_head` location) or via the child theme's `wp_head` action. Do NOT use a plugin for this -- it's a single script tag.

```php
// In inc/hooks.php
add_action( 'wp_head', function() {
    if ( ! is_user_logged_in() ) : // Don't track admin sessions
    ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-XXXXXXX');</script>
    <!-- End Google Tag Manager -->
    <?php
    endif;
}, 1 );
```

## Local Development Environment

### Recommended: LocalWP

| Setting | Value |
|---------|-------|
| Tool | LocalWP (free, from localwp.com) |
| PHP version | 8.2 |
| Web server | nginx |
| Database | MySQL 8.0 |
| Site domain | vipclaimservice.local |

### Git Strategy

Track only the child theme (and optionally a custom mu-plugin if used). Do NOT track WordPress core, plugins, or uploads.

**.gitignore (at repo root, which is the child theme directory):**

```gitignore
# OS files
.DS_Store
Thumbs.db

# Editor
.vscode/
*.swp

# WordPress (if repo root is wp-content or higher)
# Not needed if repo root is the child theme directory

# Build artifacts (if using SCSS/JS build step)
node_modules/
```

### Optional: Asset Build Pipeline

For this project scope, a build pipeline is optional. Plain CSS with custom properties (CSS variables) is sufficient for the design system. If you want SCSS for nested selectors and partials:

```json
{
  "name": "vipclaimservice-theme",
  "private": true,
  "scripts": {
    "build:css": "sass assets/scss/custom.scss assets/css/custom.css --style=compressed --no-source-map",
    "watch:css": "sass assets/scss/custom.scss assets/css/custom.css --watch --style=expanded"
  },
  "devDependencies": {
    "sass": "^1.77.0"
  }
}
```

**Recommendation:** Start with plain CSS and custom properties. Only introduce SCSS if the stylesheet grows beyond ~500 lines and you need organizational partials. WordPress does not need a JS bundler for this project -- there should be minimal custom JavaScript.

## Version Compatibility

| Component | Minimum | Recommended | Notes |
|-----------|---------|-------------|-------|
| WordPress | 6.5 | 6.7+ (verify latest stable) | Keep updated. GP tracks WP releases closely. |
| PHP | 7.4 | 8.2 | WP Engine supports 8.2/8.3. SiteGround supports 8.2+. |
| MySQL | 5.7 | 8.0 | Both hosts provide 8.0. |
| GeneratePress | 3.4 | 3.5+ (verify latest) | Requires WP 5.5+ minimum. |
| GP Premium | 2.4 | 2.5+ (verify latest) | Must match GP parent version compatibility. |
| ACF Pro | 6.0 | 6.3+ (verify latest) | Requires PHP 7.4+, WP 5.8+. |
| HubSpot Plugin | - | Latest stable | Auto-updates compatible with WP. |

**Critical compatibility note:** WP Engine and SiteGround both support PHP 8.2 and the latest WordPress. No special compatibility concerns for this stack on either host. WP Engine disables some PHP functions (like `mail()`) in favor of their own transactional email -- this does not affect this project since HubSpot handles form submissions.

## Open Questions

1. **WordPress exact current version:** Training data extends to May 2025. WordPress 6.7 was the latest at that point. 6.8 may be current by February 2026. **Action: verify at wordpress.org/download before starting.**

2. **GeneratePress exact current version:** Last known was 3.5.x range. **Action: verify at generatepress.com/changelog before purchasing/installing.**

3. **ACF Pro current version and pricing:** ACF Pro was acquired by WP Engine in 2023. Licensing may have changed. **Action: verify current pricing and licensing model at advancedcustomfields.com.**

4. **WP Engine vs SiteGround hosting decision:** Not a stack research question but affects caching plugin choice. If WP Engine: use their built-in caching, no WP Rocket. If SiteGround: use SG Optimizer or WP Rocket.

5. **HubSpot plugin slug verification:** The official plugin slug was `leadin` as of mid-2025. This may have changed to `hubspot` or similar. **Action: verify at wordpress.org/plugins before installing.**

## Sources

### PRIMARY (HIGH confidence -- architectural patterns)
- GeneratePress hook system and child theme architecture: well-established pattern, stable across versions. GeneratePress documentation at docs.developer.generatepress.com.
- WordPress child theme standards: codex.wordpress.org/Child_Themes (stable, canonical).
- ACF Pro field group architecture: standard WordPress development pattern.
- HubSpot JS embed API: documented at developers.hubspot.com/docs/cms/building-blocks/forms.

### SECONDARY (MEDIUM confidence -- version numbers and plugin specifics)
- WordPress version: training data as of May 2025 says 6.7.x. Likely 6.7.x or 6.8.x by now. **Verify.**
- GeneratePress version: training data says 3.5.x range. **Verify.**
- ACF Pro version: training data says 6.x range. **Verify.**
- GP Premium module list: stable across recent versions, HIGH confidence on module names, MEDIUM on exact version.
- Plugin slugs: stable identifiers but subject to rename. **Verify `leadin` slug for HubSpot.**

### TERTIARY (LOW confidence -- requires verification)
- PHP 8.4 compatibility with WordPress ecosystem: assumed conservative, not verified.
- Exact current pricing for ACF Pro and GP Premium licenses.
- SiteGround's current PHP version support.

---
*Stack research for: WordPress marketing website (public adjusting)*
*Researched: 2026-02-27*
*Confidence caveat: WebSearch and WebFetch tools were unavailable during this research session. All version numbers are projected from May 2025 training data and MUST be verified against official sources before implementation begins. Architectural patterns and tool recommendations are HIGH confidence as they reflect stable, well-established WordPress development practices.*
