<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'add_meta_boxes', 'vip_add_service_meta_boxes' );

function vip_add_service_meta_boxes() {
    add_meta_box(
        'vip_service_testimonial',
        __( 'Inline Testimonial', 'vip-child' ),
        'vip_render_testimonial_meta_box',
        'vip_service',
        'normal',
        'default'
    );
}

function vip_render_testimonial_meta_box( $post ) {
    wp_nonce_field( 'vip_service_meta_save', 'vip_service_meta_nonce' );

    $quote = get_post_meta( $post->ID, 'vip_testimonial_quote', true );
    $attr  = get_post_meta( $post->ID, 'vip_testimonial_attribution', true );
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="vip_testimonial_quote"><?php esc_html_e( 'Testimonial Quote', 'vip-child' ); ?></label>
            </th>
            <td>
                <textarea id="vip_testimonial_quote" name="vip_testimonial_quote" rows="3" class="large-text"><?php echo esc_textarea( $quote ); ?></textarea>
                <p class="description"><?php esc_html_e( 'Quote text shown on service page. Leave blank to hide the testimonial section.', 'vip-child' ); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="vip_testimonial_attribution"><?php esc_html_e( 'Attribution', 'vip-child' ); ?></label>
            </th>
            <td>
                <input id="vip_testimonial_attribution" type="text" name="vip_testimonial_attribution" value="<?php echo esc_attr( $attr ); ?>" class="large-text" />
                <p class="description"><?php esc_html_e( 'e.g., "John D., Philadelphia, Water Damage Claim"', 'vip-child' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

add_action( 'save_post_vip_service', 'vip_save_service_meta' );

function vip_save_service_meta( $post_id ) {
    if ( ! isset( $_POST['vip_service_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vip_service_meta_nonce'] ) ), 'vip_service_meta_save' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $quote = isset( $_POST['vip_testimonial_quote'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vip_testimonial_quote'] ) ) : '';
    $attr  = isset( $_POST['vip_testimonial_attribution'] ) ? sanitize_text_field( wp_unslash( $_POST['vip_testimonial_attribution'] ) ) : '';

    update_post_meta( $post_id, 'vip_testimonial_quote', $quote );
    update_post_meta( $post_id, 'vip_testimonial_attribution', $attr );
}
