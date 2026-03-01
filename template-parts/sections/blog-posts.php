<?php
/**
 * Section: Blog Posts Module (SECT-08)
 *
 * Auto-queries the latest posts. Calls wp_reset_postdata() after loop.
 * Renders nothing if no posts are found.
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline  Section heading.
 *     @type int    $count     Number of posts to display. Default 3.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline = isset( $args['headline'] ) ? $args['headline'] : '';
$count    = isset( $args['count'] )    ? absint( $args['count'] ) : 3;

$blog_query = new WP_Query( array(
    'post_type'      => 'post',
    'posts_per_page' => $count,
    'post_status'    => 'publish',
) );

if ( ! $blog_query->have_posts() ) {
    wp_reset_postdata();
    return;
}
?>

<section class="vip-section vip-section--white vip-section-blog-posts">
    <div class="vip-container">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <div class="vip-blog-grid">
            <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
                <article class="vip-post-card">

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="vip-post-card__thumbnail" aria-hidden="true">
                            <a href="<?php the_permalink(); ?>" tabindex="-1">
                                <?php the_post_thumbnail( 'medium', array( 'alt' => '' ) ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="vip-post-card__body">
                        <h3 class="vip-post-card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="vip-post-card__date">
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                <?php echo esc_html( get_the_date() ); ?>
                            </time>
                        </p>
                        <p class="vip-post-card__excerpt"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="vip-post-card__link">
                            <?php esc_html_e( 'Read More', 'vipclaimservice' ); ?>
                        </a>
                    </div><!-- .vip-post-card__body -->

                </article><!-- .vip-post-card -->
            <?php endwhile; ?>
        </div><!-- .vip-blog-grid -->

    </div><!-- .vip-container -->
</section>

<?php wp_reset_postdata(); ?>
