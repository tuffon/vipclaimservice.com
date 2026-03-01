<?php
/**
 * Testimonials page template — /testimonials/
 * Sections: page-header → testimonials-block → cta-banner
 * Note: Static placeholder testimonials — real content populated in Phase 6.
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
			<h1 class="vip-page-header__title">Client Testimonials</h1>
			<p class="vip-page-header__sub">Real results from real policyholders across Pennsylvania.</p>
		</div>
	</div>

	<?php
	// SECT-05 — Testimonials Block
	// Keys: 'quote', 'name', 'location', 'claim_type' — matches testimonials-block.php template.
	get_template_part(
		'template-parts/sections/testimonials-block',
		null,
		array(
			'headline'     => 'What Our Clients Say',
			'testimonials' => array(
				array(
					'quote'      => 'VIP Claim Service recovered three times what the insurance company initially offered. I had no idea I was leaving so much money on the table.',
					'name'       => 'Sarah M.',
					'location'   => 'Philadelphia',
					'claim_type' => 'Water Damage Claim',
				),
				array(
					'quote'      => 'After the fire, I was overwhelmed. They handled everything with the insurer so I could focus on my family. I can\'t recommend them enough.',
					'name'       => 'James R.',
					'location'   => 'Pittsburgh',
					'claim_type' => 'Fire Damage Claim',
				),
				array(
					'quote'      => 'I thought the insurance company\'s offer was final. VIP Claim Service showed me it wasn\'t — and got us a significantly higher settlement.',
					'name'       => 'Linda K.',
					'location'   => 'Allentown',
					'claim_type' => 'Storm Damage Claim',
				),
				array(
					'quote'      => 'The mold damage was far more extensive than the insurer acknowledged. VIP documented everything and fought for us. We got our home back.',
					'name'       => 'Robert T.',
					'location'   => 'Harrisburg',
					'claim_type' => 'Mold Damage Claim',
				),
				array(
					'quote'      => 'From first call to final settlement, VIP Claim Service was professional and responsive. We felt supported every step of the way.',
					'name'       => 'Maria S.',
					'location'   => 'Scranton',
					'claim_type' => 'Smoke Damage Claim',
				),
				array(
					'quote'      => 'Our roof was destroyed in the storm and the insurer lowballed us badly. VIP\'s negotiation got us enough to do the job right.',
					'name'       => 'David H.',
					'location'   => 'Lancaster',
					'claim_type' => 'Roof Damage Claim',
				),
			),
		)
	);

	// SECT-07 — CTA Banner
	get_template_part(
		'template-parts/sections/cta-banner',
		null,
		array(
			'headline'      => 'Join Our Satisfied Clients',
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
