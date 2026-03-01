<?php
/**
 * Section: Stats Bar (SECT-06)
 *
 * Dark band with large numeric values and labels.
 * Guards against empty stats array.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type array $stats  Array of stats, each with 'value' and 'label' keys.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$stats = isset( $args['stats'] ) && is_array( $args['stats'] ) ? $args['stats'] : array();

if ( empty( $stats ) ) {
    return;
}
?>

<section class="vip-section--dark vip-section-stats-bar">
    <div class="vip-container">
        <ul class="vip-stats-bar">
            <?php foreach ( $stats as $stat ) :
                $value = isset( $stat['value'] ) ? $stat['value'] : '';
                $label = isset( $stat['label'] ) ? $stat['label'] : '';
            ?>
                <li class="vip-stats-bar__item">
                    <?php if ( $value ) : ?>
                        <span class="vip-stats-bar__value"><?php echo esc_html( $value ); ?></span>
                    <?php endif; ?>
                    <?php if ( $label ) : ?>
                        <span class="vip-stats-bar__label"><?php echo esc_html( $label ); ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul><!-- .vip-stats-bar -->
    </div><!-- .vip-container -->
</section>
