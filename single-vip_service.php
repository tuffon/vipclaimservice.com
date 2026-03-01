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

        <!-- 3. Process Steps (SECT-04) --------------------------------- -->
        <?php
        get_template_part(
            'template-parts/sections/process-steps',
            null,
            array(
                'headline' => 'How We Handle Your Claim',
                'steps'    => array(
                    array(
                        'title'       => 'Free Claim Review',
                        'description' => 'We evaluate your existing settlement offer at no cost to you. No obligation.',
                    ),
                    array(
                        'title'       => 'Documentation & Analysis',
                        'description' => 'Our team gathers all evidence — photos, reports, contractor estimates — to build your case.',
                    ),
                    array(
                        'title'       => 'Negotiation with Your Insurer',
                        'description' => 'We negotiate directly with the insurance company on your behalf using your documentation.',
                    ),
                    array(
                        'title'       => 'Improved Settlement Paid to You',
                        'description' => 'Once the insurer agrees to a higher settlement, funds are paid directly to you.',
                    ),
                ),
            )
        );
        ?>

        <!-- 4. Outcome Contrast (SECT-11) ------------------------------- -->
        <?php
        get_template_part(
            'template-parts/sections/outcome-contrast',
            null,
            array(
                'before_headline' => 'Without VIP Claim Service',
                'before_body'     => '<p>Many policyholders accept the insurer\'s first offer, unaware they may be entitled to significantly more. You handle the paperwork, negotiation, and back-and-forth alone — often while managing repairs and daily disruptions.</p>',
                'after_headline'  => 'With VIP Claim Service',
                'after_body'      => '<p>Our licensed public adjusters manage every detail of your claim. We document the full scope of damage, negotiate aggressively, and keep you informed — so you can focus on getting your life back to normal.</p>',
            )
        );
        ?>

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
        <?php
        get_template_part(
            'template-parts/sections/cta-banner',
            null,
            array(
                'headline'      => 'Get Your Free Claim Review',
                'subtext'       => 'Not sure if you\'re getting a fair settlement? No obligation. No upfront cost. You only pay if we increase your settlement.',
                'cta_label'     => 'Get Your Free Claim Review',
                'cta_url'       => '/contact/',
                'response_time' => 'We respond to all inquiries within 24 hours.',
            )
        );
        ?>

    </div><!-- .vip-service-single -->

    <?php
endwhile;

get_sidebar();
get_footer();
