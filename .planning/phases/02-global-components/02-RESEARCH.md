# Phase 2: Global Components - Research

**Researched:** 2026-02-28
**Domain:** GeneratePress 3.x + GP Premium global components
**Confidence:** HIGH

## Summary

This update is a targeted deep-dive answering four previously open implementation questions for Phase 2. Findings are based on official GeneratePress docs plus GeneratePress 3.6.1 theme source inspection from WordPress.org SVN.

**Primary recommendation:** For Phase 2, use GP-native hooks and footer widget controls, and implement the alert/banner as a GP Hook Element (admin-toggle via publish/display rules), with a Settings API toggle only if you need stricter one-click operational UX.

## Targeted Findings (Q1-Q4)

### Q1: Exact CSS custom properties used by GeneratePress 3.x

#### Status of requested URL
- `https://docs.generatepress.com/article/css-variables/` returns 404 (verified 2026-02-28).

#### Definitive variable names used in GP 3.x

GeneratePress 3.x global color system is driven by Global Colors slugs, which become CSS variables at `:root` in dynamic CSS output.

Core default slugs (and therefore variable names) are:
- `--contrast`
- `--contrast-2`
- `--contrast-3`
- `--base`
- `--base-2`
- `--base-3`
- `--accent`

GeneratePress also supports custom global colors; each additional color slug becomes:
- `--{slug}`

Additional GP-defined variables found in core:
- `--gp-search-modal-bg-color`
- `--gp-search-modal-text-color`
- `--gp-search-modal-overlay-bg-color`

Editor-only variable found:
- `--content-width` (block editor context)

#### By your requested categories

- Background colors: `--base`, `--base-2`, `--base-3`, `--gp-search-modal-bg-color`, `--gp-search-modal-overlay-bg-color`, plus any custom `--{slug}` used as a background token.
- Text colors: `--contrast`, `--contrast-2`, `--contrast-3`, `--gp-search-modal-text-color`, plus any custom `--{slug}` used as a text token.
- Link colors: `--accent` (default link token), plus any custom `--{slug}` assigned to link settings.
- Font sizes: no GP frontend CSS custom properties for typography sizing in 3.6.1; GP outputs direct `font-size` values in generated CSS.
- Font families: no GP frontend CSS custom properties for typography families in 3.6.1; GP outputs direct `font-family` values in generated CSS.

### Q2: GP internal priorities on `generate_before_header` and `generate_after_header`

The hooks are called in `header.php`:
- `do_action( 'generate_before_header' );`
- `do_action( 'generate_after_header' );`

Core callbacks attached in GP 3.6.1:

`generate_before_header`
- `generate_do_skip_to_content_link` at priority `2`
- `generate_top_bar` at priority `5` (when top bar widget area active)
- `generate_add_navigation_before_header` at priority `5` (when nav location is `nav-above-header`)

`generate_after_header`
- `generate_add_navigation_after_header` at priority `5` (when nav location is `nav-below-header`)
- `generate_featured_page_header` at priority `10` (when page header conditions match)

Execution ordering rule (WordPress): lower priority runs earlier; same priority runs in registration order.

Practical placement guidance for your CTA/trust bar:
- Above GP nav injected on `generate_after_header`: use priority `<5`
- Between GP nav (`5`) and featured page header (`10`): use `6-9`
- Below both: use `>10`
- For `generate_before_header`, avoid competing with accessibility skip link (`2`); use `10+` unless you intentionally need to precede top bar/nav.

### Q3: Native multi-column footer in GP/GP Premium

Yes. GeneratePress provides native footer widget columns via Customizer:
- **Customize > Layout > Footer > Footer Widgets**
- Selectable count is `0` to `5`.

This is implemented in core theme Customizer settings (`generate_settings[footer_widget_setting]` choices 0-5).

For your target structure:
- Column 1: contact info/address/phone
- Column 2: nav links
- Column 3: license/legal text

Recommended Phase 2 path: use native 3 footer widget areas first (no custom code). It satisfies GLOB-03 with strongest admin-editability.

When to prefer a custom hook-rendered footer template part instead:
- If legal/license content needs strict structured markup with locked fields
- If content must be centrally controlled from a dedicated options schema
- If per-template conditional rendering logic becomes complex beyond widget/layout controls

### Q4: Current Elements workflow for site-wide Hook injection + no-deploy toggle

Confirmed workflow:
- Go to **Appearance > Elements**
- Click **Add New**
- Choose **Hook** element type
- Set Hook target, optional Execute Shortcodes/PHP, optional Priority
- Configure **Display Rules** (Location required; optional Exclude/Users)

No-deploy activation/deactivation is supported from WP admin by:
- Publishing/unpublishing (Draft/Publish) the Hook Element
- Adjusting Display Rules / Exclude rules

For GLOB-05 alert/banner:
- Recommended default: **Hook Element** (best content + placement control for non-dev admins, no deploy needed).
- Use **Settings API toggle** only if you need a simpler binary switch UX, stricter capability controls, or tightly governed operations workflow.

## Updated Architecture Recommendations

1. **Token strategy:** Override GP color tokens at `:root` using GP’s real variables (`--base*`, `--contrast*`, `--accent`) and optionally your own `--{slug}` global colors.
2. **Typography strategy:** Do not design around non-existent GP typography CSS variables; set typography in your child CSS/customizer output directly.
3. **Header injection strategy:** For `generate_after_header`, place trust bar/CTA at priority `6-9` by default to sit between nav (`5`) and featured page header (`10`).
4. **Footer strategy:** Start with native 3 footer widget areas (core path), not custom footer template code.
5. **Banner strategy:** Implement banner as GP Hook Element with Display Rules and publish state control; add Settings API toggle only if operations demands a hard binary control.

## Standard Stack

### Core
| Component | Version/Scope | Purpose |
|-----------|----------------|---------|
| GeneratePress theme | 3.x (validated against 3.6.1 source) | Hook locations, global colors, footer widget layout |
| GP Premium Elements | Current installed version | Site-wide Hook Elements with display rules |
| WordPress Hooks API | Core | Priority ordering and callback placement |

### Supporting
| Component | Purpose |
|-----------|---------|
| WP Customizer (Layout > Footer) | Native footer widget column count (0-5) |
| WordPress Settings API | Optional custom on/off toggle UX for banner |

## Architecture Patterns

### Pattern 1: GP token-aligned root overrides
Use GP’s real color variable names (`--contrast*`, `--base*`, `--accent`) for reliable child-theme overrides.

### Pattern 2: Hook placement by known internal priorities
Choose priorities relative to known GP callbacks (5 and 10) instead of arbitrary 10/20/30.

### Pattern 3: Content-admin toggles via Hook Elements
Use Hook Element publish/display rules for no-deploy alert activation.

## Don't Hand-Roll

| Problem | Avoid | Use |
|---------|-------|-----|
| Footer columns | Custom column framework for basic 3-column footer | Native footer widgets (0-5) |
| Banner on/off control | Deploy-time hardcoded conditionals | Hook Element publish/display rules |
| Header placement guessing | Trial-and-error priorities | Source-verified priorities vs GP callbacks |

## Common Pitfalls

1. Assuming docs page `css-variables` still exists; it is now 404, causing teams to guess token names.
2. Assuming GP has frontend typography CSS variables; in 3.6.1 it does not.
3. Placing `generate_after_header` callbacks at 10 without accounting for featured page header also at 10.
4. Building custom footer markup before validating whether native footer widgets already meet requirements.

## Code Examples

```php
// Place trust bar after nav (5) but before featured page header (10).
add_action( 'generate_after_header', 'vip_render_trust_bar', 7 );
```

```php
// Place CTA below featured page header.
add_action( 'generate_after_header', 'vip_render_header_cta', 20 );
```

```php
// Footer columns are native: set to 3 in Customizer (Layout > Footer).
// Programmatic fallback:
add_filter( 'generate_footer_widgets', function( $widgets ) {
    return '3';
} );
```

## Open Questions (Require Installed Environment Inspection)

1. **Installed GP + GP Premium exact versions/modules**
   - Need WP admin/plugin snapshot in the real environment to confirm no module-level variation.
2. **Any existing Hook Elements from prior setup**
   - Need to inspect `Appearance > Elements` to avoid duplicate injections.
3. **Theme/plugin conflicts altering hook callbacks**
   - Need runtime inspection (`has_action`) after Phase 1 environment is active.

## Sources

### Primary (HIGH confidence)
- https://docs.generatepress.com/article/global-colors-overview/
- https://docs.generatepress.com/article/define-default-global-colors/
- https://docs.generatepress.com/article/hooks-visual-guide/
- https://docs.generatepress.com/article/generate_before_header/
- https://docs.generatepress.com/article/generate_after_header/
- https://docs.generatepress.com/article/footer-widgets/
- https://docs.generatepress.com/article/hooks-element-overview/
- https://docs.generatepress.com/article/elements-overview/
- https://docs.generatepress.com/article/block-element-hook/
- https://themes.svn.wordpress.org/generatepress/3.6.1/inc/defaults.php
- https://themes.svn.wordpress.org/generatepress/3.6.1/inc/css-output.php
- https://themes.svn.wordpress.org/generatepress/3.6.1/inc/customizer.php
- https://themes.svn.wordpress.org/generatepress/3.6.1/inc/structure/header.php
- https://themes.svn.wordpress.org/generatepress/3.6.1/inc/structure/navigation.php
- https://themes.svn.wordpress.org/generatepress/3.6.1/inc/structure/featured-images.php
- https://developer.wordpress.org/reference/functions/add_action/

### Notes
- The requested URL `https://docs.generatepress.com/article/css-variables/` returned 404 on 2026-02-28.
- The requested URL `https://docs.generatepress.com/article/using-hook-element/` returned 404 on 2026-02-28; authoritative replacement used: `hooks-element-overview`.

## Metadata

**Confidence breakdown:**
- Q1 CSS variables: HIGH (docs + GP source)
- Q2 hook priorities: HIGH (GP source + WP hook priority semantics)
- Q3 footer columns: HIGH (docs + GP Customizer source)
- Q4 Elements workflow: HIGH (official Elements/Hook docs)

**Research date:** 2026-02-28
**Valid until:** 2026-04-01 (or next GP major/minor update)

## Completion Addendum (Full Closure)

This addendum closes the remaining ambiguity by listing the exact names and callback registrations found in source.

### A) Full Q1 variable inventory (GP 3.x, validated in 3.6.1 source)

#### Global color variables (default set)
- `--contrast`
- `--contrast-2`
- `--contrast-3`
- `--base`
- `--base-2`
- `--base-3`
- `--accent`

#### Global color variables (user-defined)
- `--{custom-slug}` for each Global Color slug configured in `generate_settings[global_colors]`.

#### GP-prefixed runtime variables
- `--gp-search-modal-bg-color`
- `--gp-search-modal-text-color`
- `--gp-search-modal-overlay-bg-color`

#### Editor-scoped variable
- `--content-width`

#### Explicit answer for typography variable names
- GP 3.6.1 does **not** define frontend typography CSS custom properties for font families/sizes (no `--font-*` token system in frontend output).
- Typography is emitted as direct CSS declarations (`font-family`, `font-size`) in generated CSS.

### B) Q1 category mapping (exact property names you should override)

#### Background colors
- `--base`
- `--base-2`
- `--base-3`
- `--gp-search-modal-bg-color`
- `--gp-search-modal-overlay-bg-color`
- Any custom `--{slug}` used as background token

#### Text colors
- `--contrast`
- `--contrast-2`
- `--contrast-3`
- `--gp-search-modal-text-color`
- Any custom `--{slug}` used as text token

#### Link colors
- `--accent` (default)
- Any custom `--{slug}` mapped to link color settings

#### Font sizes
- No frontend GP variable names in 3.6.1

#### Font families
- No frontend GP variable names in 3.6.1

### C) Full Q2 callback registration matrix

#### `generate_before_header`
- Priority `2`: `generate_do_skip_to_content_link` (always registered)
- Priority `5`: `generate_top_bar` (renders only when top bar sidebar is active)
- Priority `5`: `generate_add_navigation_before_header` (renders only when nav location is `nav-above-header`)

#### `generate_after_header`
- Priority `5`: `generate_add_navigation_after_header` (renders only when nav location is `nav-below-header`)
- Priority `10`: `generate_featured_page_header` (conditional page-header rendering path)

#### Practical conflict-safe target bands
- Priority `1-4`: before GP nav/top bar callbacks on those hooks
- Priority `6-9`: after nav-at-5 but before featured-page-header-at-10
- Priority `11+`: below both nav and featured-page-header paths

### D) Q3 implementation decision (final)

Use native footer widgets for Phase 2:
- Set footer widgets to `3` in **Customize > Layout > Footer**.
- Populate via widget areas for contact, nav, and legal/license content.

Escalate to custom hook/template-part footer only if:
- You need strict schema-like field control for legal/license blocks
- You need rendering logic beyond widget/layout controls

### E) Q4 implementation decision (final)

Use GP Premium Hook Element for alert/banner (`GLOB-05`) as default:
- Create in **Appearance > Elements > Add New > Hook**
- Assign hook location and priority
- Use Display Rules for site-wide inclusion/exclusion
- Keep Draft at launch, Publish to activate without deploy

Use Settings API toggle only when:
- Operations requires one binary setting in a dedicated admin screen
- You need stricter per-capability workflow than content editing/publish flow

### F) Additional source checks performed in this pass

- Verified requested `css-variables` URL is still 404.
- Verified requested `using-hook-element` URL is still 404.
- Verified current docs still route Hook workflow via `hooks-element-overview`.
- Verified current docs expose Gutenberg equivalent via `block-element-hook`.
