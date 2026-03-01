<?php
/**
 * Section: CTA Banner (SECT-07)
 *
 * Dark band, centered, composable between any page sections.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline   Section heading.
 *     @type string $subtext    Optional supporting paragraph.
 *     @type string $cta_label  Button label.
 *     @type string $cta_url    Button URL.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline  = isset( $args['headline'] )  ? $args['headline']  : 'Ready to Get What You Deserve?';
$subtext   = isset( $args['subtext'] )   ? $args['subtext']   : '';
$cta_label = isset( $args['cta_label'] ) ? $args['cta_label'] : 'Get Your Free Claim Review';
$cta_url   = isset( $args['cta_url'] )   ? $args['cta_url']   : '/contact/';
$response_time = isset( $args['response_time'] ) ? $args['response_time'] : '';
?>

<section class="vip-section--dark vip-section-cta-banner">
    <div class="vip-container vip-container--narrow">
        <div class="vip-section-cta-banner__inner">

            <h2 class="vip-section-cta-banner__headline"><?php echo esc_html( $headline ); ?></h2>

            <?php if ( $subtext ) : ?>
                <p class="vip-section-cta-banner__subtext"><?php echo esc_html( $subtext ); ?></p>
            <?php endif; ?>

            <a href="<?php echo esc_url( $cta_url ); ?>" class="vip-btn vip-btn--gold">
                <?php echo esc_html( $cta_label ); ?>
            </a>

            <?php if ( $response_time ) : ?>
                <p class="vip-section-cta-banner__response-time"><?php echo esc_html( $response_time ); ?></p>
            <?php endif; ?>

        </div><!-- .vip-section-cta-banner__inner -->
    </div><!-- .vip-container -->
</section>
