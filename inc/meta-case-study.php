<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'add_meta_boxes', 'vip_add_case_study_meta_box' );

function vip_add_case_study_meta_box() {
    add_meta_box(
        'vip_case_study_outcomes',
        __( 'Case Study Outcome Data', 'vip-child' ),
        'vip_render_case_study_meta_box',
        'vip_case_study',
        'normal',
        'high'
    );
}

function vip_render_case_study_meta_box( $post ) {
    wp_nonce_field( 'vip_case_study_meta', 'vip_case_study_nonce' );

    $claim_type = get_post_meta( $post->ID, 'vip_case_claim_type', true );
    $initial    = get_post_meta( $post->ID, 'vip_case_initial_offer', true );
    $settlement = get_post_meta( $post->ID, 'vip_case_final_settlement', true );
    $delta      = get_post_meta( $post->ID, 'vip_case_delta', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="vip_case_claim_type"><?php esc_html_e( 'Claim Type', 'vip-child' ); ?></label></th>
            <td><input type="text" id="vip_case_claim_type" name="vip_case_claim_type" value="<?php echo esc_attr( $claim_type ); ?>" class="regular-text" placeholder="e.g. Water Damage" /></td>
        </tr>
        <tr>
            <th><label for="vip_case_initial_offer"><?php esc_html_e( 'Insurer\'s Initial Offer', 'vip-child' ); ?></label></th>
            <td><input type="text" id="vip_case_initial_offer" name="vip_case_initial_offer" value="<?php echo esc_attr( $initial ); ?>" class="regular-text" placeholder="e.g. $8,000" /></td>
        </tr>
        <tr>
            <th><label for="vip_case_final_settlement"><?php esc_html_e( 'VIP Final Settlement', 'vip-child' ); ?></label></th>
            <td><input type="text" id="vip_case_final_settlement" name="vip_case_final_settlement" value="<?php echo esc_attr( $settlement ); ?>" class="regular-text" placeholder="e.g. $24,000" /></td>
        </tr>
        <tr>
            <th><label for="vip_case_delta"><?php esc_html_e( 'Settlement Increase', 'vip-child' ); ?></label></th>
            <td><input type="text" id="vip_case_delta" name="vip_case_delta" value="<?php echo esc_attr( $delta ); ?>" class="regular-text" placeholder="e.g. +$16,000" /></td>
        </tr>
    </table>
    <?php
}

add_action( 'save_post_vip_case_study', 'vip_save_case_study_meta' );

function vip_save_case_study_meta( $post_id ) {
    if ( ! isset( $_POST['vip_case_study_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vip_case_study_nonce'] ) ), 'vip_case_study_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array( 'vip_case_claim_type', 'vip_case_initial_offer', 'vip_case_final_settlement', 'vip_case_delta' );

    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }
}
