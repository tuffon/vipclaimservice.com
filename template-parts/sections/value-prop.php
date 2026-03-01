<?php
/**
 * Section: Value Proposition (SECT-02)
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline  Section heading.
 *     @type string $body      Body content (HTML allowed via wp_kses_post).
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline = isset( $args['headline'] ) ? $args['headline'] : '';
$body     = isset( $args['body'] )     ? $args['body']     : '';
?>

<section class="vip-section vip-section--warm vip-section-value-prop">
    <div class="vip-container vip-container--narrow">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <?php if ( $body ) : ?>
            <div class="vip-section-value-prop__body">
                <?php echo wp_kses_post( $body ); ?>
            </div>
        <?php endif; ?>

    </div><!-- .vip-container -->
</section>
