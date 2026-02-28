<?php
/**
 * Archive template: category, tag, taxonomy, date, author archives.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<div class="vip-archive">
    <div class="vip-container vip-section">

        <header class="vip-archive__header">
            <?php the_archive_title( '<h1 class="vip-archive__title">', '</h1>' ); ?>
            <?php the_archive_description( '<p class="vip-archive__description">', '</p>' ); ?>
        </header>

        <?php if ( have_posts() ) : ?>

            <div class="vip-archive__posts">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'vip-post-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="vip-post-card__thumbnail" tabindex="-1" aria-hidden="true">
                                <?php the_post_thumbnail( 'medium', array( 'alt' => '' ) ); ?>
                            </a>
                        <?php endif; ?>
                        <div class="vip-post-card__body">
                            <h2 class="vip-post-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div class="vip-post-card__meta">
                                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                    <?php echo esc_html( get_the_date() ); ?>
                                </time>
                            </div>
                            <div class="vip-post-card__excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="vip-post-card__read-more">
                                <?php esc_html_e( 'Read More', 'vip-claim-service' ); ?>
                                <span class="vip-sr-only"> <?php printf( esc_html__( 'about %s', 'vip-claim-service' ), get_the_title() ); ?></span>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="vip-archive__pagination">
                <?php
                the_posts_pagination(
                    array(
                        'mid_size'  => 2,
                        'prev_text' => '&larr; ' . __( 'Previous', 'vip-claim-service' ),
                        'next_text' => __( 'Next', 'vip-claim-service' ) . ' &rarr;',
                    )
                );
                ?>
            </div>

        <?php else : ?>
            <p class="vip-archive__empty"><?php esc_html_e( 'No posts found.', 'vip-claim-service' ); ?></p>
        <?php endif; ?>

    </div>
</div>

<?php
get_sidebar();
get_footer();
