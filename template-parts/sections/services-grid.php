<?php
/**
 * Section: Services Grid (SECT-03)
 *
 * Auto-queries the vip_service CPT — no hardcoded service names.
 * Calls wp_reset_postdata() after the loop.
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

$services_query = new WP_Query( array(
    'post_type'      => 'vip_service',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'title',
    'order'          => 'ASC',
) );
?>

<section class="vip-section vip-section--white vip-section-services-grid">
    <div class="vip-container">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <?php if ( $services_query->have_posts() ) : ?>
            <div class="vip-services-grid__grid">
                <?php while ( $services_query->have_posts() ) : $services_query->the_post(); ?>
                    <article class="vip-service-card">
                        <h3 class="vip-service-card__title"><?php the_title(); ?></h3>
                        <div class="vip-service-card__excerpt">
                            <?php echo wp_kses_post( get_the_excerpt() ); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="vip-service-card__link">
                            <?php esc_html_e( 'Learn More', 'vipclaimservice' ); ?>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div><!-- .vip-services-grid__grid -->
        <?php endif; ?>

    </div><!-- .vip-container -->
</section>

<?php wp_reset_postdata(); ?>
