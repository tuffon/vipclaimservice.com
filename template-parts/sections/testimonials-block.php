<?php
/**
 * Section: Testimonials Block (SECT-05)
 *
 * Renders blockquote cards from $args['testimonials'].
 * Guards against empty array — renders nothing if no testimonials provided.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline       Section heading.
 *     @type array  $testimonials   Array of testimonials, each with:
 *                                  'quote', 'name', 'location', 'claim_type'.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline     = isset( $args['headline'] )     ? $args['headline']     : '';
$testimonials = isset( $args['testimonials'] ) && is_array( $args['testimonials'] )
    ? $args['testimonials']
    : array();

if ( empty( $testimonials ) ) {
    return;
}
?>

<section class="vip-section vip-section--warm vip-section-testimonials">
    <div class="vip-container">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <div class="vip-testimonials-grid">
            <?php foreach ( $testimonials as $testimonial ) :
                $quote      = isset( $testimonial['quote'] )      ? $testimonial['quote']      : '';
                $name       = isset( $testimonial['name'] )       ? $testimonial['name']       : '';
                $location   = isset( $testimonial['location'] )   ? $testimonial['location']   : '';
                $claim_type = isset( $testimonial['claim_type'] ) ? $testimonial['claim_type'] : '';
            ?>
                <blockquote class="vip-testimonial-card">
                    <?php if ( $quote ) : ?>
                        <p class="vip-testimonial-card__quote"><?php echo esc_html( $quote ); ?></p>
                    <?php endif; ?>
                    <cite class="vip-testimonial-card__attr">
                        <?php if ( $name ) : ?>
                            <span class="vip-testimonial-card__name"><?php echo esc_html( $name ); ?></span>
                        <?php endif; ?>
                        <?php if ( $location || $claim_type ) : ?>
                            <span class="vip-testimonial-card__meta">
                                <?php
                                $meta_parts = array_filter( array( $location, $claim_type ) );
                                echo esc_html( implode( ' &mdash; ', $meta_parts ) );
                                ?>
                            </span>
                        <?php endif; ?>
                    </cite>
                </blockquote>
            <?php endforeach; ?>
        </div><!-- .vip-testimonials-grid -->

    </div><!-- .vip-container -->
</section>
