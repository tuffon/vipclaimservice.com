<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'vip_register_cpt_and_taxonomy' );

function vip_register_cpt_and_taxonomy() {
    $labels = array(
        'name'               => __( 'Services', 'vip-child' ),
        'singular_name'      => __( 'Service', 'vip-child' ),
        'menu_name'          => __( 'Services', 'vip-child' ),
        'name_admin_bar'     => __( 'Service', 'vip-child' ),
        'add_new'            => __( 'Add New', 'vip-child' ),
        'add_new_item'       => __( 'Add New Service', 'vip-child' ),
        'new_item'           => __( 'New Service', 'vip-child' ),
        'edit_item'          => __( 'Edit Service', 'vip-child' ),
        'view_item'          => __( 'View Service', 'vip-child' ),
        'all_items'          => __( 'All Services', 'vip-child' ),
        'search_items'       => __( 'Search Services', 'vip-child' ),
        'parent_item_colon'  => __( 'Parent Services:', 'vip-child' ),
        'not_found'          => __( 'No services found.', 'vip-child' ),
        'not_found_in_trash' => __( 'No services found in Trash.', 'vip-child' ),
    );

    register_post_type(
        'vip_service',
        array(
            'labels'          => $labels,
            'description'     => __( 'VIP Claim Service service landing pages', 'vip-child' ),
            'public'          => true,
            'show_ui'         => true,
            'show_in_rest'    => true,
            'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
            'has_archive'     => false,
            'rewrite'         => array(
                'slug'       => 'services',
                'with_front' => false,
            ),
            'menu_icon'       => 'dashicons-clipboard',
            'menu_position'   => 5,
            'capability_type' => 'post',
            'hierarchical'    => false,
        )
    );

    $taxonomy_labels = array(
        'name'              => __( 'Service Types', 'vip-child' ),
        'singular_name'     => __( 'Service Type', 'vip-child' ),
        'search_items'      => __( 'Search Service Types', 'vip-child' ),
        'all_items'         => __( 'All Service Types', 'vip-child' ),
        'parent_item'       => __( 'Parent Service Type', 'vip-child' ),
        'parent_item_colon' => __( 'Parent Service Type:', 'vip-child' ),
        'edit_item'         => __( 'Edit Service Type', 'vip-child' ),
        'update_item'       => __( 'Update Service Type', 'vip-child' ),
        'add_new_item'      => __( 'Add New Service Type', 'vip-child' ),
        'new_item_name'     => __( 'New Service Type Name', 'vip-child' ),
        'menu_name'         => __( 'Service Types', 'vip-child' ),
    );

    register_taxonomy(
        'vip_service_type',
        array( 'vip_service', 'post' ),
        array(
            'labels'            => $taxonomy_labels,
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => array(
                'slug'       => 'service-type',
                'with_front' => false,
            ),
        )
    );
}

add_action(
    'init',
    function () {
        if ( '1.0' !== get_option( 'vip_rewrite_version' ) ) {
            flush_rewrite_rules( true );
            update_option( 'vip_rewrite_version', '1.0' );
        }
    },
    999
);
