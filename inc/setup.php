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
