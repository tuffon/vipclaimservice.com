<?php
/**
 * Section: Hero (SECT-01)
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline     Main heading text.
 *     @type string $subheadline  Supporting paragraph text.
 *     @type string $cta_label    Button label.
 *     @type string $cta_url      Button URL.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline    = isset( $args['headline'] )    ? $args['headline']    : '';
$subheadline = isset( $args['subheadline'] ) ? $args['subheadline'] : '';
$cta_label   = isset( $args['cta_label'] )   ? $args['cta_label']   : '';
$cta_url     = isset( $args['cta_url'] )     ? $args['cta_url']     : '';
?>

<section class="vip-section--dark vip-section-hero">
    <div class="vip-container">
        <div class="vip-section-hero__inner">

            <?php if ( $headline ) : ?>
                <h1 class="vip-section-hero__headline"><?php echo esc_html( $headline ); ?></h1>
            <?php endif; ?>

            <?php if ( $subheadline ) : ?>
                <p class="vip-section-hero__sub"><?php echo esc_html( $subheadline ); ?></p>
            <?php endif; ?>

            <?php if ( $cta_label && $cta_url ) : ?>
                <a href="<?php echo esc_url( $cta_url ); ?>" class="vip-btn vip-btn--gold vip-section-hero__cta">
                    <?php echo esc_html( $cta_label ); ?>
                </a>
            <?php endif; ?>

        </div><!-- .vip-section-hero__inner -->
    </div><!-- .vip-container -->
</section>
