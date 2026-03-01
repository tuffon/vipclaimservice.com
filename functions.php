<?php
/**
 * VIP Claim Service Child Theme - functions.php
 *
 * Enqueues parent and child stylesheets.
 * Additional enqueues added in Plan 01-02 (design system + typography).
 * Additional functionality added in Phase 2+ (header, footer, CPT, etc.)
 *
 * Namespace: all functions prefixed vip_
 * Architecture: no page builders, no jQuery, modular PHP template parts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// -- Phase 2+ Module Includes ------------------------------------------------
require_once get_stylesheet_directory() . '/inc/setup.php';
require_once get_stylesheet_directory() . '/inc/hooks-global-components.php';
require_once get_stylesheet_directory() . '/inc/admin-settings.php';

// -- Phase 3+ Module Includes ------------------------------------------------
require_once get_stylesheet_directory() . '/inc/cpt-services.php';
require_once get_stylesheet_directory() . '/inc/data-seed.php';
require_once get_stylesheet_directory() . '/inc/meta-service.php';

// -- Phase 6+ Module Includes ------------------------------------------------
require_once get_stylesheet_directory() . '/inc/cpt-case-studies.php';
require_once get_stylesheet_directory() . '/inc/meta-case-study.php';

// -- Phase 7+ Module Includes ------------------------------------------------
require_once get_stylesheet_directory() . '/inc/schema.php';

// -- Phase 8: Security hardening -----------------------------------------------
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'the_generator', '__return_empty_string' );

// -- Phase 8: Sitemap + Robots.txt (TECH-03) -----------------------------------

// Ensure WordPress sitemap is enabled (default: true in WP 5.5+)
add_filter( 'wp_sitemaps_enabled', '__return_true' );

// Remove user sitemap - marketing site has no public author pages
add_filter( 'wp_sitemaps_add_provider', 'vip_configure_sitemap_providers', 10, 2 );

function vip_configure_sitemap_providers( $provider, $name ) {
    // Remove user/author sitemap - no public author pages on this site
    if ( 'users' === $name ) {
        return false;
    }
    return $provider;
}

// Add Sitemap: directive to robots.txt (critical for Google Search Console)
add_filter( 'robots_txt', 'vip_add_sitemap_to_robots', 10, 2 );

function vip_add_sitemap_to_robots( $output, $public ) {
    if ( '1' !== $public ) {
        return $output;
    }
    $sitemap_url = home_url( '/wp-sitemap.xml' );
    $output     .= "\nSitemap: " . esc_url( $sitemap_url ) . "\n";
    return $output;
}

// -- Phase 10+ Module Includes -----------------------------------------------
require_once get_stylesheet_directory() . '/inc/theme-switcher.php';

// -- Phase 9: Structural layout lock -------------------------------------------
// The v1.1 design system uses a single centered content column with no sidebar.
add_filter( 'generate_sidebar_layout', 'vip_force_no_sidebar_layout' );

function vip_force_no_sidebar_layout( $layout ) {
    if ( is_admin() ) {
        return $layout;
    }

    return 'no-sidebar';
}

// Force primary navigation structure for v1.1 header requirements.
add_filter( 'wp_nav_menu_items', 'vip_force_primary_nav_items', 20, 2 );
add_action( 'init', 'vip_ensure_primary_menu_assignment', 20 );

function vip_force_primary_nav_items( $items, $args ) {
    if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
        return $items;
    }

    $types_of_claims_children = array(
        array(
            'label' => 'Water Damage Claims',
            'url'   => home_url( '/services/water-damage-claims/' ),
        ),
        array(
            'label' => 'Fire Damage Claims',
            'url'   => home_url( '/services/fire-damage-claims/' ),
        ),
        array(
            'label' => 'Storm & Wind Claims',
            'url'   => home_url( '/services/storm-wind-damage-claims/' ),
        ),
        array(
            'label' => 'Mold Damage Claims',
            'url'   => home_url( '/services/mold-damage-claims/' ),
        ),
        array(
            'label' => 'Smoke Damage Claims',
            'url'   => home_url( '/services/smoke-damage-claims/' ),
        ),
        array(
            'label' => 'Roof Damage Claims',
            'url'   => home_url( '/services/roof-damage-claims/' ),
        ),
    );

    $nav_items = array(
        array(
            'label' => 'Home',
            'url'   => home_url( '/' ),
        ),
        array(
            'label' => 'About',
            'url'   => home_url( '/about/' ),
        ),
        array(
            'label' => 'Residential Claims',
            'url'   => home_url( '/residential-claims/' ),
        ),
        array(
            'label' => 'Commercial Claims',
            'url'   => home_url( '/commercial-claims/' ),
        ),
        array(
            'label' => 'Professional Partners',
            'url'   => home_url( '/professional-partners/' ),
        ),
        array(
            'label'    => 'Types of Claims',
            'url'      => home_url( '/services/' ),
            'children' => $types_of_claims_children,
        ),
        array(
            'label' => 'Contact',
            'url'   => home_url( '/contact/' ),
        ),
    );

    $output = '';
    foreach ( $nav_items as $item ) {
        $has_children = isset( $item['children'] ) && is_array( $item['children'] ) && ! empty( $item['children'] );
        $classes      = 'menu-item vip-nav-item';
        if ( $has_children ) {
            $classes .= ' menu-item-has-children';
        }

        $output .= '<li class="' . esc_attr( $classes ) . '">';
        $output .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';

        if ( $has_children ) {
            $output .= '<ul class="sub-menu">';
            foreach ( $item['children'] as $child ) {
                $output .= '<li class="menu-item vip-nav-child">';
                $output .= '<a href="' . esc_url( $child['url'] ) . '">' . esc_html( $child['label'] ) . '</a>';
                $output .= '</li>';
            }
            $output .= '</ul>';
        }

        $output .= '</li>';
    }

    return $output;
}

function vip_ensure_primary_menu_assignment() {
    if ( has_nav_menu( 'primary' ) ) {
        return;
    }

    $menu_name = 'VIP Primary Navigation';
    $menu_obj  = wp_get_nav_menu_object( $menu_name );
    $menu_id   = $menu_obj ? (int) $menu_obj->term_id : wp_create_nav_menu( $menu_name );

    if ( ! $menu_id || is_wp_error( $menu_id ) ) {
        return;
    }

    $locations            = get_theme_mod( 'nav_menu_locations', array() );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Enqueue parent and child stylesheets.
 * Design system CSS and typography CSS added in Plan 01-02.
 */
// Load child theme styles late so token/typography overrides win final cascade order.
add_action( 'wp_enqueue_scripts', 'vip_enqueue_styles', 100 );

function vip_enqueue_styles() {
    $parent_version = wp_get_theme( get_template() )->get( 'Version' );
    $child_version  = wp_get_theme()->get( 'Version' );

    // 1. GeneratePress parent stylesheet
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        [],
        $parent_version
    );

    // 2. Google Fonts - Playfair Display (heading serif) + DM Sans (body sans-serif)
    //    display=swap prevents invisible text during load (FOIT)
    //    null version prevents ?ver= appended to Google Fonts URL
    wp_enqueue_style(
        'vip-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap',
        [],
        null
    );

    // 3. Design system - color tokens, spacing, layout utilities
    wp_enqueue_style(
        'vip-design-system',
        get_stylesheet_directory_uri() . '/assets/css/design-system.css',
        [ 'parent-style' ],
        $child_version
    );

    // 4. Typography - font pairing, type scale (requires design tokens + fonts)
    wp_enqueue_style(
        'vip-typography',
        get_stylesheet_directory_uri() . '/assets/css/typography.css',
        [ 'vip-design-system', 'vip-google-fonts' ],
        $child_version
    );

    // 5. Global components - alert bar, trust bar, nav CTA, footer (requires design tokens + typography)
    wp_enqueue_style(
        'vip-global-components',
        get_stylesheet_directory_uri() . '/assets/css/global-components.css',
        [ 'vip-typography' ],
        $child_version
    );

    // Global components JS - alert bar dismiss (vanilla JS, no jQuery)
    wp_enqueue_script(
        'vip-global-components-js',
        get_stylesheet_directory_uri() . '/assets/js/global-components.js',
        [],
        $child_version,
        true
    );

    // HubSpot Form SDK initialisation (INTG-02) - lazy loads SDK only when form containers are present.
    wp_enqueue_script(
        'vip-hubspot-forms',
        get_stylesheet_directory_uri() . '/assets/js/hubspot-forms.js',
        [],
        $child_version,
        true
    );

    // 6. Section library - reusable section template part styles (requires global components)
    wp_enqueue_style(
        'vip-sections',
        get_stylesheet_directory_uri() . '/assets/css/sections.css',
        [ 'vip-global-components' ],
        $child_version
    );

    // 7. Child theme stylesheet (last in chain - wins cascade)
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        [ 'vip-sections' ],
        $child_version
    );
}
