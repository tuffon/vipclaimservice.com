<?php
/**
 * Section: Recognition (SECT-12)
 *
 * CRITICAL: Returns immediately (no orphan container) when $args['items'] is empty.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline  Section heading.
 *     @type array  $items     Array of recognition items, each with:
 *                             'type', 'title', 'org', 'year'.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();

// Guard: render nothing when no items — no orphan container.
if ( empty( $items ) ) {
    return;
}

$headline = isset( $args['headline'] ) ? $args['headline'] : '';
?>

<section class="vip-section vip-section--white vip-section-recognition">
    <div class="vip-container">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <div class="vip-recognition-grid">
            <?php foreach ( $items as $item ) :
                $type  = isset( $item['type'] )  ? $item['type']  : '';
                $title = isset( $item['title'] ) ? $item['title'] : '';
                $org   = isset( $item['org'] )   ? $item['org']   : '';
                $year  = isset( $item['year'] )  ? $item['year']  : '';
            ?>
                <div class="vip-recognition-item">
                    <?php if ( $type ) : ?>
                        <span class="vip-recognition-item__type"><?php echo esc_html( $type ); ?></span>
                    <?php endif; ?>
                    <?php if ( $title ) : ?>
                        <p class="vip-recognition-item__title"><?php echo esc_html( $title ); ?></p>
                    <?php endif; ?>
                    <?php if ( $org ) : ?>
                        <span class="vip-recognition-item__org"><?php echo esc_html( $org ); ?></span>
                    <?php endif; ?>
                    <?php if ( $year ) : ?>
                        <span class="vip-recognition-item__year"><?php echo esc_html( $year ); ?></span>
                    <?php endif; ?>
                </div><!-- .vip-recognition-item -->
            <?php endforeach; ?>
        </div><!-- .vip-recognition-grid -->

    </div><!-- .vip-container -->
</section>
