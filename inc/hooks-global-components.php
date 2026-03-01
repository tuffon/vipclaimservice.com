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
