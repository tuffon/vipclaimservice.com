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

/**
 * Enqueue parent and child stylesheets.
 * Design system CSS and typography CSS added in Plan 01-02.
 */
add_action( 'wp_enqueue_scripts', 'vip_enqueue_styles' );

function vip_enqueue_styles() {
    // GeneratePress parent stylesheet - must load first
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme( get_template() )->get( 'Version' )
    );

    // Child theme stylesheet - depends on parent
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        [ 'parent-style' ],
        wp_get_theme()->get( 'Version' )
    );
}
