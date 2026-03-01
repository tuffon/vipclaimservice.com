<?php
/**
 * Services overview page template — /services/
 * Sections: page-header → services-grid (auto-queries vip_service CPT) → fee-transparency → cta-banner
 * Note: services-grid renders 6 cards automatically — headline is intentionally empty (cards are self-explanatory).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>

<div class="vip-page-single">

	<div class="vip-page-header">
		<div class="vip-container">
			<h1 class="vip-page-header__title">Our Services</h1>
			<p class="vip-page-header__sub">Whether your home suffered water, fire, storm, or mold damage — you shouldn&rsquo;t have to face the insurance company alone.</p>
		</div>
	</div>

	<?php
	// SECT-03 — Services Grid (auto-queries vip_service CPT)
	get_template_part(
		'template-parts/sections/services-grid',
		null,
		array(
			'headline' => '',
		)
	);

	// SECT-10 — Fee Transparency
	get_template_part(
		'template-parts/sections/fee-transparency',
		null,
		array(
			'headline' => 'No Upfront Cost — Ever',
		)
	);

	// SECT-07 — CTA Banner
	get_template_part(
		'template-parts/sections/cta-banner',
		null,
		array(
			'headline'      => 'Not Sure Which Claim Type Applies?',
			'subtext'       => 'No obligation. No upfront cost. You only pay if we increase your settlement.',
			'cta_label'     => 'Get Your Free Claim Review',
			'cta_url'       => '/contact/',
			'response_time' => 'We respond to all inquiries within 24 hours.',
		)
	);
	?>

</div><!-- .vip-page-single -->

	</main>
</div>

<?php
get_footer();
