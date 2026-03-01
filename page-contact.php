<?php
/**
 * Contact page template — /contact/
 * Sections: page-header → contact-form → click-to-call → fee-transparency → cta-banner
 * HubSpot portal/form IDs are empty placeholders — wired in Phase 7.
 * Phone number constants come from inc/setup.php (VIP_PHONE_RAW / VIP_PHONE_DISPLAY).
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
			<h1 class="vip-page-header__title">Get Your Free Claim Review</h1>
			<p class="vip-page-header__sub">No obligation. Confidential. No upfront cost. You remain in control.</p>
		</div>
	</div>

	<?php
	// SECT-09 — Contact Form (HubSpot embed container — IDs wired in Phase 7)
	get_template_part(
		'template-parts/sections/contact-form',
		null,
		array(
			'headline'           => 'Talk to a Licensed Public Adjuster Today',
			'hubspot_portal_id'  => '',
			'hubspot_form_id'    => '',
			'microcopy'          => 'No obligation. Confidential. No upfront cost. You remain in control.',
		)
	);
	?>

	<!-- Click-to-call — direct phone link for mobile visitors -->
	<section class="vip-section vip-section--white">
		<div class="vip-container vip-container--narrow" style="text-align:center;">
			<p>Prefer to call? <a href="tel:+1<?php echo esc_attr( VIP_PHONE_RAW ); ?>" class="vip-link--gold">Call us directly</a></p>
		</div>
	</section>

	<?php
	// SECT-10 — Fee Transparency
	get_template_part(
		'template-parts/sections/fee-transparency',
		null,
		array(
			'headline' => 'Our Fees — Transparent by Design',
		)
	);

	// SECT-07 — CTA Banner
	get_template_part(
		'template-parts/sections/cta-banner',
		null,
		array(
			'headline'  => 'Prefer to Speak with Someone?',
			'cta_label' => 'Call Now',
			'cta_url'   => 'tel:+1' . VIP_PHONE_RAW,
			'subtext'   => VIP_PHONE_DISPLAY . ' — Available Monday–Friday, 8am–6pm',
		)
	);
	?>

</div><!-- .vip-page-single -->

	</main>
</div>

<?php
get_footer();
