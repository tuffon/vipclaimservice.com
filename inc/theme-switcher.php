<?php
/**
 * Dev Theme Switcher — Phase 10
 *
 * Outputs a floating palette switcher UI and enqueues its script.
 * VISIBLE ONLY to logged-in users with manage_options capability.
 * Hidden in production for all site visitors.
 *
 * THEME-10: dev-only via admin capability gate.
 * THEME-11: positioned bottom-right to avoid overlapping primary CTAs.
 * THEME-12: hidden below 768px via inline CSS.
 *
 * @package vipclaimservice
 * @since   10.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue the theme switcher script for admins only.
 * Hooked to wp_enqueue_scripts (same hook as main styles).
 */
function vip_enqueue_theme_switcher() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    wp_enqueue_script(
        'vip-theme-switcher',
        get_stylesheet_directory_uri() . '/assets/js/theme-switcher.js',
        [],
        wp_get_theme()->get( 'Version' ),
        true  // Load in footer.
    );
}
add_action( 'wp_enqueue_scripts', 'vip_enqueue_theme_switcher' );

/**
 * Output the theme switcher HTML in the footer.
 * Admin-only; invisible to site visitors.
 */
function vip_render_theme_switcher() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div id="vip-theme-switcher" style="
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 9000;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 0.75rem 1rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
        font-family: system-ui, sans-serif;
        font-size: 0.75rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        min-width: 160px;
        /* THEME-12: hidden below 768px */
        display: none;
    ">
        <span style="font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #555; font-size: 0.65rem;">
            🎨 Dev: Palette
        </span>
        <button data-vip-theme="charcoal-bold" style="
            display: flex; align-items: center; gap: 0.5rem;
            border: 1px solid #ddd; border-radius: 3px;
            padding: 0.35rem 0.5rem; cursor: pointer;
            background: #fff; text-align: left; font-size: 0.75rem;
        ">
            <span style="display:inline-block;width:14px;height:14px;background:#1a1a1a;border-radius:2px;flex-shrink:0;"></span>
            Charcoal Bold
        </button>
        <button data-vip-theme="oxide-red" style="
            display: flex; align-items: center; gap: 0.5rem;
            border: 1px solid #ddd; border-radius: 3px;
            padding: 0.35rem 0.5rem; cursor: pointer;
            background: #fff; text-align: left; font-size: 0.75rem;
        ">
            <span style="display:inline-block;width:14px;height:14px;background:#7B2D2D;border-radius:2px;flex-shrink:0;"></span>
            Oxide Red
        </button>
        <button data-vip-theme="deep-navy" style="
            display: flex; align-items: center; gap: 0.5rem;
            border: 1px solid #ddd; border-radius: 3px;
            padding: 0.35rem 0.5rem; cursor: pointer;
            background: #fff; text-align: left; font-size: 0.75rem;
        ">
            <span style="display:inline-block;width:14px;height:14px;background:#1a2744;border-radius:2px;flex-shrink:0;"></span>
            Deep Navy
        </button>
        <button id="vip-theme-clear" style="
            border: 1px solid #ddd; border-radius: 3px;
            padding: 0.35rem 0.5rem; cursor: pointer;
            background: #f5f5f5; font-size: 0.7rem; color: #777;
        ">
            ✕ Reset default
        </button>
    </div>
    <style>
        /* THEME-12: show only at ≥ 768px */
        @media (min-width: 768px) {
            #vip-theme-switcher { display: flex !important; }
        }
        /* Active state indicator */
        #vip-theme-switcher button.is-active {
            border-color: #C9A84C;
            background: #fdf8ef;
            font-weight: 600;
        }
    </style>
    <?php
}
add_action( 'wp_footer', 'vip_render_theme_switcher' );
