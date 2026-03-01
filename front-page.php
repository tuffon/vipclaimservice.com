<?php
/**
 * Homepage template — composes Phase 4 section library
 * Auto-applied by WordPress when this file exists and Reading Settings → Front page is set to a static page.
 * Sections: hero → stats-bar → value-prop → services-grid → process-steps → testimonials-block → cta-banner → blog-posts
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>

		<?php
		// SECT-01 — Hero
get_template_part(
	'template-parts/sections/hero',
	null,
	array(
		'headline'    => 'Your Insurance Company Has a Team. Now You Do Too.',
		'subheadline' => 'VIP Claim Service fights for fair property damage settlements — no upfront cost, no obligation.',
		'cta_label'   => 'Get Your Free Claim Review',
		'cta_url'     => '/contact/',
	)
);

// SECT-06 — Stats Bar
get_template_part(
	'template-parts/sections/stats-bar',
	null,
	array(
		'stats' => array(
			array( '500+', 'Claims Handled' ),
			array( '$2M+', 'Recovered for Clients' ),
			array( '15+', 'Years of Experience' ),
		),
	)
);

// SECT-02 — Value Prop
get_template_part(
	'template-parts/sections/value-prop',
	null,
	array(
		'headline' => 'The Insurance Company Has Adjusters. You Should Too.',
		'body'     => '<p>When you file a property damage claim, the insurance company sends their own adjuster — someone paid to protect their bottom line, not yours. VIP Claim Service puts a licensed public adjuster in your corner.</p>',
	)
);

?>

<!-- Home Claims Layout: left narrative + right 2x2 image-link cards -->
<section class="vip-section vip-section--white vip-home-claims">
	<div class="vip-container">
		<div class="vip-home-claims__layout">
			<div class="vip-home-claims__intro">
				<h2 class="vip-section-heading">What We Fight For in Every Claim</h2>
				<p>When your property is damaged, you need an advocate who knows how to document loss, challenge low offers, and push for the full settlement your policy allows. Our team handles the strategy, paperwork, and negotiation while you focus on recovery.</p>
				<p>Explore the claim types we handle most often:</p>
			</div>

			<div class="vip-home-claims__grid">
				<a class="vip-home-claims__card vip-home-claims__card--water" href="/services/water-damage-claims/">
					<span>Water Damage Claims</span>
				</a>
				<a class="vip-home-claims__card vip-home-claims__card--fire" href="/services/fire-damage-claims/">
					<span>Fire Damage Claims</span>
				</a>
				<a class="vip-home-claims__card vip-home-claims__card--storm" href="/services/storm-wind-damage-claims/">
					<span>Storm & Wind Claims</span>
				</a>
				<a class="vip-home-claims__card vip-home-claims__card--mold" href="/services/mold-damage-claims/">
					<span>Mold Damage Claims</span>
				</a>
			</div>
		</div>
	</div>
</section>

<?php

// SECT-04 — Process Steps
get_template_part(
	'template-parts/sections/process-steps',
	null,
	array(
		'headline' => 'How We Get You More',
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

// SECT-05 — Testimonials Block
get_template_part(
	'template-parts/sections/testimonials-block',
	null,
	array(
		'headline'     => 'Real Results for Real Homeowners',
		'testimonials' => array(
			array(
				'quote'      => 'VIP Claim Service recovered three times what the insurance company initially offered. I had no idea I was leaving so much money on the table.',
				'name'       => 'Sarah M.',
				'location'   => 'Philadelphia',
				'claim_type' => 'Water Damage Claim',
			),
			array(
				'quote'      => 'After the fire, I was overwhelmed. They handled everything with the insurer so I could focus on my family. Outstanding service.',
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

// SECT-08 — Blog Posts
get_template_part(
	'template-parts/sections/blog-posts',
	null,
	array(
		'headline' => 'Claim Tips & Insights',
		'count'    => 3,
	)
);
?>

	</main>
</div>

<?php
get_footer();
