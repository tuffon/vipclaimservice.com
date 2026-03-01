<?php
/**
 * Template for single vip_case_study posts
 * URL: /case-studies/{slug}/
 * Structured narrative: damage type → initial offer → VIP outcome → delta → full story.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();

    $claim_type = get_post_meta( get_the_ID(), 'vip_case_claim_type', true );
    $initial    = get_post_meta( get_the_ID(), 'vip_case_initial_offer', true );
    $settlement = get_post_meta( get_the_ID(), 'vip_case_final_settlement', true );
    $delta      = get_post_meta( get_the_ID(), 'vip_case_delta', true );
    ?>

    <div <?php generate_do_attr( 'content' ); ?>>
        <main <?php generate_do_attr( 'main' ); ?>>

            <div class="vip-case-study-single">

                <!-- 1. Header -------------------------------------------------- -->
                <div class="vip-page-header">
                    <div class="vip-container">
                        <?php the_title( '<h1 class="vip-page-header__title">', '</h1>' ); ?>
                        <?php if ( $claim_type ) : ?>
                            <p class="vip-page-header__sub"><?php echo esc_html( $claim_type ); ?> — <?php esc_html_e( 'Claim Advocacy', 'vip-child' ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ( $initial || $settlement || $delta ) : ?>
                    <!-- 2. Outcome Stats Bar ---------------------------------------- -->
                    <div class="vip-case-outcome-bar">
                        <div class="vip-container">
                            <ul class="vip-case-outcome-bar__list">
                                <?php if ( $initial ) : ?>
                                    <li class="vip-case-outcome-bar__item vip-case-outcome-bar__item--before">
                                        <span class="vip-case-outcome-bar__label"><?php esc_html_e( "Insurer's Offer", 'vip-child' ); ?></span>
                                        <span class="vip-case-outcome-bar__value"><?php echo esc_html( $initial ); ?></span>
                                    </li>
                                <?php endif; ?>
                                <?php if ( $settlement ) : ?>
                                    <li class="vip-case-outcome-bar__item vip-case-outcome-bar__item--after">
                                        <span class="vip-case-outcome-bar__label"><?php esc_html_e( 'VIP Settlement', 'vip-child' ); ?></span>
                                        <span class="vip-case-outcome-bar__value"><?php echo esc_html( $settlement ); ?></span>
                                    </li>
                                <?php endif; ?>
                                <?php if ( $delta ) : ?>
                                    <li class="vip-case-outcome-bar__item vip-case-outcome-bar__item--delta">
                                        <span class="vip-case-outcome-bar__label"><?php esc_html_e( 'Recovered', 'vip-child' ); ?></span>
                                        <span class="vip-case-outcome-bar__value vip-case-outcome-bar__value--gold"><?php echo esc_html( $delta ); ?></span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 3. Narrative Content --------------------------------------- -->
                <section class="vip-section vip-section--white vip-case-study-narrative">
                    <div class="vip-container">
                        <div class="vip-prose">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </section>

                <!-- 4. CTA ----------------------------------------------------- -->
                <?php
                get_template_part(
                    'template-parts/sections/cta-banner',
                    null,
                    array(
                        'headline'      => 'Get Your Free Claim Review',
                        'subtext'       => 'No obligation. Confidential. No upfront cost. You only pay if we increase your settlement.',
                        'cta_label'     => 'Get Your Free Claim Review',
                        'cta_url'       => '/contact/',
                        'response_time' => 'We respond within 24 hours.',
                    )
                );
                ?>

            </div><!-- .vip-case-study-single -->

        </main>
    </div>

    <?php
endwhile;

get_footer();
