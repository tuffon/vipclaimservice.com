<?php
/**
 * About page template — /about/
 * Sections: page-header → value-prop → outcome-contrast → fee-transparency → recognition → cta-banner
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
			<h1 class="vip-page-header__title">About VIP Claim Service</h1>
			<p class="vip-page-header__sub">Licensed public adjusters fighting for fair property damage settlements across Pennsylvania.</p>
		</div>
	</div>

	<?php
	// SECT-02 — Value Prop
	get_template_part(
		'template-parts/sections/value-prop',
		null,
		array(
			'headline' => 'We Fight For Policyholders, Not Insurers',
			'body'     => '<p>VIP Claim Service is a licensed public adjusting firm. We represent homeowners and property owners — never insurance companies. Our entire business model is built on getting you the settlement you actually deserve.</p>',
		)
	);

	// SECT-11 — Outcome Contrast
	get_template_part(
		'template-parts/sections/outcome-contrast',
		null,
		array(
			'before_headline' => 'Without an Advocate',
			'before_body'     => '<p>Without representation, most policyholders accept the insurer\'s first offer. Navigating policy language, damage documentation, and adjuster negotiations alone is overwhelming — especially during an already stressful time.</p>',
			'after_headline'  => 'With VIP Claim Service',
			'after_body'      => '<p>Our licensed public adjusters handle every aspect of your claim. We document damage thoroughly, interpret your policy accurately, and negotiate aggressively on your behalf — so you focus on what matters.</p>',
		)
	);

	// SECT-10 — Fee Transparency
	get_template_part(
		'template-parts/sections/fee-transparency',
		null,
		array(
			'headline' => 'How Our Fees Work',
		)
	);

	// SECT-12 — Recognition (empty — renders nothing gracefully)
	get_template_part(
		'template-parts/sections/recognition',
		null,
		array(
			'headline' => 'Recognition & Memberships',
			'items'    => array(),
		)
	);

	// SECT-07 — CTA Banner
	get_template_part(
		'template-parts/sections/cta-banner',
		null,
		array()
	);
	?>

</div><!-- .vip-page-single -->

	</main>
</div>

<?php
get_footer();
