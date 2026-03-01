<?php
/**
 * Section: Process Steps (SECT-04)
 *
 * Renders a numbered ordered list from $args['steps'].
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline  Section heading.
 *     @type array  $steps     Array of steps, each with 'title' and 'description' keys.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline = isset( $args['headline'] ) ? $args['headline'] : '';
$steps    = isset( $args['steps'] ) && is_array( $args['steps'] ) ? $args['steps'] : array();

if ( empty( $steps ) ) {
    return;
}
?>

<section class="vip-section vip-section--warm vip-section-process">
    <div class="vip-container">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <ol class="vip-process-steps">
            <?php foreach ( $steps as $index => $step ) :
                $title       = isset( $step['title'] )       ? $step['title']       : '';
                $description = isset( $step['description'] ) ? $step['description'] : '';
            ?>
                <li class="vip-process-steps__step">
                    <span class="vip-process-steps__num" aria-hidden="true"><?php echo absint( $index + 1 ); ?></span>
                    <div class="vip-process-steps__content">
                        <?php if ( $title ) : ?>
                            <h3><?php echo esc_html( $title ); ?></h3>
                        <?php endif; ?>
                        <?php if ( $description ) : ?>
                            <p><?php echo esc_html( $description ); ?></p>
                        <?php endif; ?>
                    </div><!-- .vip-process-steps__content -->
                </li>
            <?php endforeach; ?>
        </ol><!-- .vip-process-steps -->

    </div><!-- .vip-container -->
</section>
