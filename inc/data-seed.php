<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'vip_seed_content', 100 );

function vip_seed_content() {
    if ( '2.0' === get_option( 'vip_content_seeded' ) ) {
        return;
    }

    $service_terms = array(
        'water-damage'      => 'Water Damage',
        'fire-damage'       => 'Fire Damage',
        'storm-wind-damage' => 'Storm & Wind Damage',
        'mold-damage'       => 'Mold Damage',
        'smoke-damage'      => 'Smoke Damage',
        'roof-damage'       => 'Roof Damage',
    );

    $service_term_ids = array();

    foreach ( $service_terms as $slug => $name ) {
        $existing_term = term_exists( $slug, 'vip_service_type' );

        if ( $existing_term ) {
            $service_term_ids[ $slug ] = (int) ( is_array( $existing_term ) ? $existing_term['term_id'] : $existing_term );
            continue;
        }

        $inserted_term = wp_insert_term(
            $name,
            'vip_service_type',
            array(
                'slug' => $slug,
            )
        );

        if ( ! is_wp_error( $inserted_term ) && isset( $inserted_term['term_id'] ) ) {
            $service_term_ids[ $slug ] = (int) $inserted_term['term_id'];
        }
    }

    $services = array(
        array(
            'slug'  => 'water-damage-claims',
            'title' => 'Water Damage Claims',
            'term'  => 'water-damage',
        ),
        array(
            'slug'  => 'fire-damage-claims',
            'title' => 'Fire Damage Claims',
            'term'  => 'fire-damage',
        ),
        array(
            'slug'  => 'storm-wind-damage-claims',
            'title' => 'Storm & Wind Damage Claims',
            'term'  => 'storm-wind-damage',
        ),
        array(
            'slug'  => 'mold-damage-claims',
            'title' => 'Mold Damage Claims',
            'term'  => 'mold-damage',
        ),
        array(
            'slug'  => 'smoke-damage-claims',
            'title' => 'Smoke Damage Claims',
            'term'  => 'smoke-damage',
        ),
        array(
            'slug'  => 'roof-damage-claims',
            'title' => 'Roof Damage Claims',
            'term'  => 'roof-damage',
        ),
    );

    foreach ( $services as $service ) {
        $existing_post = get_page_by_path( $service['slug'], OBJECT, 'vip_service' );

        if ( $existing_post ) {
            continue;
        }

        $post_id = wp_insert_post(
            array(
                'post_title'   => $service['title'],
                'post_name'    => $service['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'vip_service',
                'post_content' => 'Placeholder content - full description added in Phase 6.',
            )
        );

        if ( ! is_wp_error( $post_id ) && ! empty( $service_term_ids[ $service['term'] ] ) ) {
            wp_set_post_terms( $post_id, array( $service_term_ids[ $service['term'] ] ), 'vip_service_type' );
        }
    }

    $blog_categories = array(
        'water-damage'      => 'Water Damage',
        'fire-damage'       => 'Fire Damage',
        'storm-wind-damage' => 'Storm & Wind Damage',
        'mold-damage'       => 'Mold Damage',
        'smoke-damage'      => 'Smoke Damage',
        'roof-damage'       => 'Roof Damage',
        'general'           => 'General',
    );

    foreach ( $blog_categories as $slug => $name ) {
        if ( term_exists( $slug, 'category' ) ) {
            continue;
        }

        wp_insert_term(
            $name,
            'category',
            array(
                'slug' => $slug,
            )
        );
    }

    // ── Phase 5: Interior Pages ────────────────────────────────────────────────
    $interior_pages = array(
        array( 'slug' => 'about',        'title' => 'About' ),
        array( 'slug' => 'services',     'title' => 'Services' ),
        array( 'slug' => 'our-process',  'title' => 'Our Process' ),
        array( 'slug' => 'testimonials', 'title' => 'Testimonials' ),
        array( 'slug' => 'faq',          'title' => 'FAQ' ),
        array( 'slug' => 'areas-served', 'title' => 'Areas Served' ),
        array( 'slug' => 'contact',      'title' => 'Contact' ),
    );

    foreach ( $interior_pages as $page ) {
        if ( get_page_by_path( $page['slug'] ) ) {
            continue;
        }
        wp_insert_post(
            array(
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => 'Placeholder — content rendered by page template.',
            )
        );
    }

    $home_page = get_page_by_path( 'home' );
    if ( $home_page ) {
        $home_id = (int) $home_page->ID;
    } else {
        $home_id = wp_insert_post(
            array(
                'post_title'   => 'Home',
                'post_name'    => 'home',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => 'Homepage placeholder. Full homepage template assembled in Phase 5.',
            )
        );
    }

    $blog_page = get_page_by_path( 'blog' );
    if ( $blog_page ) {
        $blog_id = (int) $blog_page->ID;
    } else {
        $blog_id = wp_insert_post(
            array(
                'post_title'   => 'Blog',
                'post_name'    => 'blog',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => 'Blog index placeholder. Posts render via home.php.',
            )
        );
    }

    if ( ! empty( $home_id ) && ! empty( $blog_id ) && ! is_wp_error( $home_id ) && ! is_wp_error( $blog_id ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', (int) $home_id );
        update_option( 'page_for_posts', (int) $blog_id );
    }

    update_option( 'permalink_structure', '/blog/%postname%/' );
    flush_rewrite_rules( true );

    update_option( 'vip_content_seeded', '2.0' );
}
