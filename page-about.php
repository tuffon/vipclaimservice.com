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
			<p class="vip-page-header__sub">When you file a property damage claim, the insurance company sends their own adjuster. You deserve one too.</p>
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
	// Team Bios (TRST-04) — placeholder content, replaced with real headshots/bios when firm provides.
	?>

	<section class="vip-section vip-section--white vip-section-team">
		<div class="vip-container">
			<h2 class="vip-section-heading">Meet Your Advocates</h2>
			<div class="vip-team-bios">

				<div class="vip-team-bio">
					<div class="vip-team-bio__photo vip-team-bio__photo--placeholder" aria-hidden="true"></div>
					<div class="vip-team-bio__content">
						<h3 class="vip-team-bio__name">Michael V.</h3>
						<p class="vip-team-bio__title">Licensed Public Adjuster — PA License #XXXXXX</p>
						<p class="vip-team-bio__bio">With over 15 years handling property damage claims across Pennsylvania, Michael founded VIP Claim Service to give policyholders the same professional representation that insurance companies use. He has recovered millions in settlements for residential and commercial clients.</p>
					</div>
				</div>

				<div class="vip-team-bio">
					<div class="vip-team-bio__photo vip-team-bio__photo--placeholder" aria-hidden="true"></div>
					<div class="vip-team-bio__content">
						<h3 class="vip-team-bio__name">Jessica R.</h3>
						<p class="vip-team-bio__title">Senior Claims Specialist</p>
						<p class="vip-team-bio__bio">Jessica brings deep expertise in damage documentation and policy interpretation. She works directly with clients throughout the claims process — from initial inspection through final settlement — ensuring every detail is captured and every entitlement is pursued.</p>
					</div>
				</div>

			</div><!-- .vip-team-bios -->
		</div><!-- .vip-container -->
	</section>

	<?php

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
			'items'    => array(
				array(
					'type'  => 'License',
					'title' => 'Licensed Public Adjuster',
					'org'   => 'Commonwealth of Pennsylvania',
					'year'  => '',
				),
				array(
					'type'  => 'Membership',
					'title' => 'Member',
					'org'   => 'National Association of Public Insurance Adjusters (NAPIA)',
					'year'  => '',
				),
				array(
					'type'  => 'Accreditation',
					'title' => 'Accredited Business',
					'org'   => 'Better Business Bureau (BBB)',
					'year'  => '',
				),
			),
		)
	);

	// SECT-07 — CTA Banner
	get_template_part(
		'template-parts/sections/cta-banner',
		null,
		array(
			'headline'      => 'Ready to Get What You Deserve?',
			'subtext'       => 'No obligation. Confidential. No upfront cost. You only pay if we increase your settlement.',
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
