<?php
/**
 * Our Process page template — /our-process/
 * Sections: page-header → process-steps → fee-transparency → cta-banner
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
			<h1 class="vip-page-header__title">Our Claim Process</h1>
			<p class="vip-page-header__sub">A transparent, step-by-step approach to maximizing your settlement.</p>
		</div>
	</div>

	<?php
	// SECT-04 — Process Steps
	get_template_part(
		'template-parts/sections/process-steps',
		null,
		array(
			'headline' => 'What Happens When You Work With Us',
			'steps'    => array(
				array(
					'title'       => 'Free Claim Review',
					'description' => 'We evaluate your damage and your existing settlement offer at no cost. We tell you honestly whether we can get you more — no sales pressure, no obligation.',
				),
				array(
					'title'       => 'Full Documentation',
					'description' => 'Our team photographs every detail of the damage, reviews your policy for applicable coverages, and gathers contractor estimates to establish the true cost of repair.',
				),
				array(
					'title'       => 'Direct Insurer Negotiation',
					'description' => 'We handle all communication with your insurance company. We present the documented evidence, reference your policy language, and push for the maximum settlement you\'re owed.',
				),
				array(
					'title'       => 'Settlement Paid Directly to You',
					'description' => 'Once the insurer agrees to a fair amount, the settlement check goes directly to you. Our contingency fee is deducted only from the recovered amount — never charged upfront.',
				),
			),
		)
	);

	// SECT-10 — Fee Transparency
	get_template_part(
		'template-parts/sections/fee-transparency',
		null,
		array(
			'headline' => 'Our Fee Structure',
		)
	);

	// SECT-07 — CTA Banner
	get_template_part(
		'template-parts/sections/cta-banner',
		null,
		array(
			'headline'      => 'Start With a Free Claim Review',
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
