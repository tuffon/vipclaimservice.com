<?php
/**
 * FAQ page template — /faq/
 * Sections: page-header → editor content (the_content) → cta-banner
 * FAQ Q&A is managed via the WordPress block editor — no hardcoded content here.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>

		<?php while ( have_posts() ) : the_post(); ?>

	<div class="vip-page-single">

		<div class="vip-page-header">
			<div class="vip-container">
				<h1 class="vip-page-header__title">Frequently Asked Questions</h1>
				<p class="vip-page-header__sub">Answers about the claims process, our fees, and what to expect when you work with us.</p>
			</div>
		</div>

		<section class="vip-section vip-section--white">
			<div class="vip-container vip-container--narrow">
				<div class="vip-faq-content">
					<?php the_content(); ?>
				</div>
			</div>
		</section>

		<?php
		// SECT-07 — CTA Banner
		get_template_part(
			'template-parts/sections/cta-banner',
			null,
			array(
				'headline'      => 'Still Have Questions? Let\'s Talk.',
				'subtext'       => 'No obligation. No upfront cost. You only pay if we increase your settlement.',
				'cta_label'     => 'Get Your Free Claim Review',
				'cta_url'       => '/contact/',
				'response_time' => 'We respond to all inquiries within 24 hours.',
			)
		);
		?>

	</div><!-- .vip-page-single -->

		<?php
		endwhile;
		?>

	</main>
</div>

<?php
get_footer();
