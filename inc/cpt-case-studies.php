<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'vip_register_case_study_cpt' );

function vip_register_case_study_cpt() {
    $labels = array(
        'name'               => __( 'Case Studies', 'vip-child' ),
        'singular_name'      => __( 'Case Study', 'vip-child' ),
        'menu_name'          => __( 'Case Studies', 'vip-child' ),
        'name_admin_bar'     => __( 'Case Study', 'vip-child' ),
        'add_new'            => __( 'Add New', 'vip-child' ),
        'add_new_item'       => __( 'Add New Case Study', 'vip-child' ),
        'new_item'           => __( 'New Case Study', 'vip-child' ),
        'edit_item'          => __( 'Edit Case Study', 'vip-child' ),
        'view_item'          => __( 'View Case Study', 'vip-child' ),
        'all_items'          => __( 'All Case Studies', 'vip-child' ),
        'search_items'       => __( 'Search Case Studies', 'vip-child' ),
        'not_found'          => __( 'No case studies found.', 'vip-child' ),
        'not_found_in_trash' => __( 'No case studies found in Trash.', 'vip-child' ),
    );

    register_post_type(
        'vip_case_study',
        array(
            'labels'          => $labels,
            'description'     => __( 'VIP Claim Service case study narratives', 'vip-child' ),
            'public'          => true,
            'show_ui'         => true,
            'show_in_rest'    => true,
            'supports'        => array( 'title', 'editor', 'thumbnail', 'revisions' ),
            'has_archive'     => false,
            'rewrite'         => array(
                'slug'       => 'case-studies',
                'with_front' => false,
            ),
            'menu_icon'       => 'dashicons-media-document',
            'menu_position'   => 6,
            'capability_type' => 'post',
            'hierarchical'    => false,
        )
    );
}

add_action(
    'init',
    function () {
        if ( '1.0' !== get_option( 'vip_case_study_rewrite_version' ) ) {
            flush_rewrite_rules( true );
            update_option( 'vip_case_study_rewrite_version', '1.0' );
        }
    },
    999
);
