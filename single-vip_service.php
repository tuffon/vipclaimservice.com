<?php
/**
 * Template for single vip_service posts
 * URL: /services/{slug}/
 * Zones for Phase 4 section parts are marked with comments.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    ?>

    <div class="vip-service-single">

        <!-- 1. Hero / Header ----------------------------------------- -->
        <header class="vip-service-single__hero vip-section--dark">
            <div class="vip-container">
                <?php the_title( '<h1 class="vip-service-single__title">', '</h1>' ); ?>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="vip-service-single__hero-image">
                        <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </header>

        <!-- 2. Description -------------------------------------------- -->
        <!-- Content managed in Gutenberg editor: description, common scenarios -->
        <section class="vip-service-single__description vip-section vip-section--white">
            <div class="vip-container">
                <?php the_content(); ?>
            </div>
        </section>

        <!-- 3. Process Steps (Phase 4: SECT-04) ------------------------ -->
        <!-- TODO Phase 4: get_template_part('template-parts/sections/process-steps', null, $args) -->

        <!-- 4. Outcome Contrast (Phase 4: SECT-11) ---------------------- -->
        <!-- TODO Phase 4: get_template_part('template-parts/sections/outcome-contrast', null, $args) -->

        <!-- 5. Inline Testimonial -------------------------------------- -->
        <?php
        $testimonial_quote = get_post_meta( get_the_ID(), 'vip_testimonial_quote', true );
        $testimonial_attr  = get_post_meta( get_the_ID(), 'vip_testimonial_attribution', true );

        if ( ! empty( $testimonial_quote ) ) :
            ?>
            <section class="vip-service-single__testimonial vip-section--dark">
                <div class="vip-container">
                    <blockquote class="vip-service-testimonial">
                        <p class="vip-service-testimonial__quote">&ldquo;<?php echo esc_html( $testimonial_quote ); ?>&rdquo;</p>
                        <?php if ( ! empty( $testimonial_attr ) ) : ?>
                            <cite class="vip-service-testimonial__attr">&mdash; <?php echo esc_html( $testimonial_attr ); ?></cite>
                        <?php endif; ?>
                    </blockquote>
                </div>
            </section>
        <?php endif; ?>

        <!-- 6. CTA ----------------------------------------------------- -->
        <section class="vip-service-single__cta vip-section">
            <div class="vip-container vip-container--narrow" style="text-align:center;">
                <p class="vip-service-single__cta-lead">Not sure if you&rsquo;re getting a fair settlement?</p>
                <h2 class="vip-service-single__cta-headline">Get Your Free Claim Review</h2>
                <p class="vip-service-single__cta-reassurance">No obligation. Confidential. No upfront cost. You remain in control.</p>
                <a href="/contact/" class="vip-btn vip-btn--gold">Schedule Your Free Consultation</a>
            </div>
        </section>

    </div><!-- .vip-service-single -->

    <?php
endwhile;

get_sidebar();
get_footer();
