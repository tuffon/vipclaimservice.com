<?php
/**
 * Section: Fee Transparency (SECT-10)
 *
 * 3-point explainer block. Content is hardcoded because these are factual
 * statements about the business model, not marketing copy.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline  Section heading.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline = isset( $args['headline'] ) ? $args['headline'] : '';

$fee_items = array(
    array(
        'title' => 'No Upfront Cost',
        'desc'  => 'We work on contingency — you pay nothing until we secure a settlement improvement.',
    ),
    array(
        'title' => 'Contingency Fee Structure',
        'desc'  => 'Our fee is a percentage of the settlement increase above the insurer\'s initial offer.',
    ),
    array(
        'title' => 'You Only Pay If We Win For You',
        'desc'  => 'If we don\'t recover more than the insurer offered, you owe us nothing.',
    ),
);
?>

<section class="vip-section vip-section--white vip-section-fee-transparency">
    <div class="vip-container vip-container--narrow">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <div class="vip-fee-transparency__items">
            <?php foreach ( $fee_items as $item ) : ?>
                <div class="vip-fee-item">
                    <h3 class="vip-fee-item__title"><?php echo esc_html( $item['title'] ); ?></h3>
                    <p class="vip-fee-item__desc"><?php echo esc_html( $item['desc'] ); ?></p>
                </div><!-- .vip-fee-item -->
            <?php endforeach; ?>
        </div><!-- .vip-fee-transparency__items -->

    </div><!-- .vip-container -->
</section>
