<?php
/**
 * Section: Outcome Contrast (SECT-11)
 *
 * Before/after two-column layout. The visual split signals transformation.
 * Both columns stack on mobile.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $before_headline  Heading for the "before" column.
 *     @type string $before_body      Body content for "before" (HTML via wp_kses_post).
 *     @type string $after_headline   Heading for the "after" column.
 *     @type string $after_body       Body content for "after" (HTML via wp_kses_post).
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$before_headline = isset( $args['before_headline'] ) ? $args['before_headline'] : '';
$before_body     = isset( $args['before_body'] )     ? $args['before_body']     : '';
$after_headline  = isset( $args['after_headline'] )  ? $args['after_headline']  : '';
$after_body      = isset( $args['after_body'] )      ? $args['after_body']      : '';
?>

<section class="vip-section vip-section--warm vip-section-outcome-contrast">
    <div class="vip-container">

        <div class="vip-outcome-contrast__cols">

            <div class="vip-outcome-contrast__before">
                <?php if ( $before_headline ) : ?>
                    <h3><?php echo esc_html( $before_headline ); ?></h3>
                <?php endif; ?>
                <?php if ( $before_body ) : ?>
                    <div class="vip-outcome-contrast__body">
                        <?php echo wp_kses_post( $before_body ); ?>
                    </div>
                <?php endif; ?>
            </div><!-- .vip-outcome-contrast__before -->

            <div class="vip-outcome-contrast__after">
                <?php if ( $after_headline ) : ?>
                    <h3><?php echo esc_html( $after_headline ); ?></h3>
                <?php endif; ?>
                <?php if ( $after_body ) : ?>
                    <div class="vip-outcome-contrast__body">
                        <?php echo wp_kses_post( $after_body ); ?>
                    </div>
                <?php endif; ?>
            </div><!-- .vip-outcome-contrast__after -->

        </div><!-- .vip-outcome-contrast__cols -->

    </div><!-- .vip-container -->
</section>
