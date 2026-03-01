<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'VIP_PHONE_RAW' ) ) {
    define( 'VIP_PHONE_RAW', '2155550100' );
}

if ( ! defined( 'VIP_PHONE_DISPLAY' ) ) {
    define( 'VIP_PHONE_DISPLAY', '(215) 555-0100' );
}

if ( ! defined( 'VIP_PA_LICENSE' ) ) {
    define( 'VIP_PA_LICENSE', 'PA License #XXXXXX' );
}

// -- Phase 7: Integration IDs (fill in when client provides) -----------------

if ( ! defined( 'VIP_HUBSPOT_PORTAL_ID' ) ) {
    define( 'VIP_HUBSPOT_PORTAL_ID', '' );         // e.g. '12345678'
}

if ( ! defined( 'VIP_HUBSPOT_FORM_ID_CONTACT' ) ) {
    define( 'VIP_HUBSPOT_FORM_ID_CONTACT', '' );   // e.g. 'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx'
}

if ( ! defined( 'VIP_GTM_CONTAINER_ID' ) ) {
    define( 'VIP_GTM_CONTAINER_ID', '' );           // e.g. 'GTM-XXXXXXX'
}

if ( ! defined( 'VIP_GOOGLE_MAPS_EMBED_URL' ) ) {
    define( 'VIP_GOOGLE_MAPS_EMBED_URL', '' );      // iframe src from Google Maps embed share URL
}

if ( ! defined( 'VIP_GBP_URL' ) ) {
    define( 'VIP_GBP_URL', '' );                    // Google Business Profile listing URL
}

add_action( 'after_setup_theme', 'vip_setup' );

function vip_setup() {
    register_nav_menus(
        array(
            'primary' => __( 'Primary Navigation', 'vip-child' ),
            'footer'  => __( 'Footer Navigation', 'vip-child' ),
        )
    );

    add_theme_support( 'custom-logo' );
}
