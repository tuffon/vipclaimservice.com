<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'generate_before_header', 'vip_render_alert_bar', 10 );

function vip_render_alert_bar() {
    if ( ! get_option( 'vip_alert_enabled' ) ) {
        return;
    }

    $message = get_option( 'vip_alert_message', '' );

    if ( '' === trim( (string) $message ) ) {
        return;
    }
    ?>
    <div class="vip-alert" role="alert">
        <div class="vip-alert__inner vip-container">
            <div class="vip-alert__message"><?php echo wp_kses_post( $message ); ?></div>
            <button class="vip-alert__close" aria-label="<?php echo esc_attr__( 'Dismiss alert', 'vip-child' ); ?>">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    <?php
}

add_action( 'generate_after_header', 'vip_render_trust_bar', 7 );

function vip_render_trust_bar() {
    ?>
    <div class="vip-trust-bar">
        <div class="vip-trust-bar__inner vip-container">
            <span class="vip-trust-bar__item"><?php echo esc_html( VIP_PA_LICENSE ); ?></span>
            <span class="vip-trust-bar__item vip-trust-bar__sep" aria-hidden="true"></span>
            <span class="vip-trust-bar__item"><?php echo esc_html__( 'Licensed Public Adjuster', 'vip-child' ); ?></span>
            <span class="vip-trust-bar__item vip-trust-bar__sep" aria-hidden="true"></span>
            <span class="vip-trust-bar__item"><?php echo esc_html__( 'NAPIA Member', 'vip-child' ); ?></span>
            <span class="vip-trust-bar__item vip-trust-bar__sep" aria-hidden="true"></span>
            <span class="vip-trust-bar__item"><?php echo esc_html__( 'BBB Accredited', 'vip-child' ); ?></span>
        </div>
    </div>
    <?php
}

add_action( 'wp_head', 'vip_render_hubspot_tracking', 5 );

function vip_render_hubspot_tracking() {
    if ( ! VIP_HUBSPOT_PORTAL_ID ) {
        return;
    }
    ?>
    <!-- HubSpot Tracking Code (INTG-01) -->
    <script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/<?php echo esc_attr( VIP_HUBSPOT_PORTAL_ID ); ?>.js"></script>
    <?php
}

add_action( 'wp_head', 'vip_render_gtm_head', 1 );

function vip_render_gtm_head() {
    if ( ! VIP_GTM_CONTAINER_ID ) {
        return;
    }
    ?>
    <!-- Google Tag Manager (INTG-04) -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?php echo esc_js( VIP_GTM_CONTAINER_ID ); ?>');</script>
    <!-- End Google Tag Manager -->
    <?php
}

add_action( 'wp_body_open', 'vip_render_gtm_body', 1 );

function vip_render_gtm_body() {
    if ( ! VIP_GTM_CONTAINER_ID ) {
        return;
    }
    ?>
    <!-- Google Tag Manager (noscript) (INTG-04) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( VIP_GTM_CONTAINER_ID ); ?>"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php
}

add_action( 'wp_head', 'vip_render_performance_hints', 1 );

function vip_render_performance_hints() {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php
}

add_action( 'after_setup_theme', 'vip_cleanup_wp_head' );

function vip_cleanup_wp_head() {
    // Remove WordPress version meta tag - reduces fingerprinting.
    remove_action( 'wp_head', 'wp_generator' );

    // Remove legacy link tags - not used by modern browsers.
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'rsd_link' );

    // Remove shortlink - duplicate of canonical URL.
    remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );

    // Remove adjacent posts link prefetch - not beneficial for marketing site.
    remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );

    // Remove emoji scripts and styles - no emoji in site content.
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}

add_action( 'generate_before_header', 'vip_render_skip_nav', 1 );

function vip_render_skip_nav() {
    ?>
    <a class="vip-skip-nav" href="#main">
        <?php esc_html_e( 'Skip to main content', 'vip-child' ); ?>
    </a>
    <?php
}
