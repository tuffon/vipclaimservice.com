<?php
/**
 * Areas Served page template — /areas-served/
 * Sections: page-header → editor content (the_content) → cta-banner
 * Geographic content managed via WordPress block editor.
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
				<h1 class="vip-page-header__title">Areas We Serve</h1>
				<p class="vip-page-header__sub">Serving homeowners and property owners across Pennsylvania and surrounding states.</p>
			</div>
		</div>

		<section class="vip-section vip-section--white">
			<div class="vip-container">
				<?php the_content(); ?>
			</div>
		</section>

		<?php
		// SECT-07 — CTA Banner
		get_template_part(
			'template-parts/sections/cta-banner',
			null,
			array(
				'headline'      => 'Serving Policyholders Across Pennsylvania',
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
