<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'admin_menu', 'vip_add_settings_page' );

function vip_add_settings_page() {
    add_options_page(
        __( 'VIP Site Settings', 'vip-child' ),
        __( 'VIP Settings', 'vip-child' ),
        'manage_options',
        'vip-settings',
        'vip_render_settings_page'
    );
}

add_action( 'admin_init', 'vip_register_settings' );

function vip_register_settings() {
    register_setting(
        'vip_settings_group',
        'vip_alert_enabled',
        array(
            'type'              => 'boolean',
            'default'           => false,
            'sanitize_callback' => 'rest_sanitize_boolean',
        )
    );

    register_setting(
        'vip_settings_group',
        'vip_alert_message',
        array(
            'type'              => 'string',
            'default'           => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    add_settings_section(
        'vip_alert_section',
        __( 'Alert / Banner', 'vip-child' ),
        null,
        'vip-settings'
    );

    add_settings_field(
        'vip_alert_enabled',
        __( 'Enable Alert Bar', 'vip-child' ),
        'vip_field_alert_enabled',
        'vip-settings',
        'vip_alert_section'
    );

    add_settings_field(
        'vip_alert_message',
        __( 'Alert Message', 'vip-child' ),
        'vip_field_alert_message',
        'vip-settings',
        'vip_alert_section'
    );
}

function vip_field_alert_enabled() {
    $enabled = (bool) get_option( 'vip_alert_enabled', false );
    ?>
    <label>
        <input type="checkbox" name="vip_alert_enabled" value="1" <?php checked( $enabled ); ?> />
        <?php esc_html_e( 'Show the alert bar site-wide above the header.', 'vip-child' ); ?>
    </label>
    <?php
}

function vip_field_alert_message() {
    $message = (string) get_option( 'vip_alert_message', '' );
    ?>
    <textarea name="vip_alert_message" rows="4" class="large-text"><?php echo esc_textarea( $message ); ?></textarea>
    <p class="description"><?php esc_html_e( 'HTML allowed: links, bold, italic.', 'vip-child' ); ?></p>
    <?php
}

function vip_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'VIP Site Settings', 'vip-child' ); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'vip_settings_group' ); ?>
            <?php do_settings_sections( 'vip-settings' ); ?>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
