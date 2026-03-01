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

	<!-- Social proof — testimonial adjacent to contact form (CONV-05) -->
	<div class="vip-contact-social-proof">
		<div class="vip-container vip-container--narrow">
			<blockquote class="vip-contact-social-proof__quote">
				<p>&ldquo;VIP Claim Service recovered three times what the insurance company initially offered. I had no idea I was leaving so much money on the table.&rdquo;</p>
				<cite>&mdash; Sarah M., Philadelphia &middot; Water Damage Claim</cite>
			</blockquote>
		</div>
	</div>

	<?php
	// SECT-09 — Contact Form (HubSpot embed container — IDs wired in Phase 7)
	get_template_part(
		'template-parts/sections/contact-form',
		null,
		array(
			'headline'           => 'Talk to a Licensed Public Adjuster Today',
			'hubspot_portal_id'  => VIP_HUBSPOT_PORTAL_ID,
			'hubspot_form_id'    => VIP_HUBSPOT_FORM_ID_CONTACT,
			'microcopy'          => 'No obligation. Confidential. No upfront cost. You remain in control.',
		)
	);
	?>

	<!-- Consultation paths: phone, form (above), calendar link (CONV-02) -->
	<section class="vip-section vip-section--white vip-contact-consult-paths">
		<div class="vip-container vip-container--narrow" style="text-align:center;">
			<p class="vip-contact-consult-paths__label">Other ways to reach us:</p>
			<div class="vip-contact-consult-paths__options">
				<a href="tel:+1<?php echo esc_attr( VIP_PHONE_RAW ); ?>" class="vip-link--gold">
					Call <?php echo esc_html( VIP_PHONE_DISPLAY ); ?>
				</a>
				<span class="vip-contact-consult-paths__sep" aria-hidden="true">&middot;</span>
				<a href="#" class="vip-link--gold vip-contact-consult-paths__calendar">
					Schedule Online
				</a>
			</div>
			<p class="vip-contact-consult-paths__hours">Available Monday&ndash;Friday, 8am&ndash;6pm</p>
		</div>
	</section>

	<?php if ( VIP_GOOGLE_MAPS_EMBED_URL ) : ?>
	<!-- Google Maps embed (TRST-06 / INTG-04) -->
	<section class="vip-section vip-section--white vip-contact-map">
		<div class="vip-container">
			<iframe
				src="<?php echo esc_url( VIP_GOOGLE_MAPS_EMBED_URL ); ?>"
				width="100%"
				height="400"
				style="border:0;"
				allowfullscreen=""
				loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"
				title="VIP Claim Service location on Google Maps"
			></iframe>
		</div>
	</section>
	<?php else : ?>
	<!-- Google Maps embed placeholder - populate VIP_GOOGLE_MAPS_EMBED_URL in inc/setup.php -->
	<section class="vip-section vip-section--white vip-contact-map vip-contact-map--placeholder">
		<div class="vip-container" style="text-align:center; padding: var(--space-12) 0;">
			<p style="color: var(--color-text-muted); font-style: italic;">Map embed - populate <code>VIP_GOOGLE_MAPS_EMBED_URL</code> in <code>inc/setup.php</code></p>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( VIP_GBP_URL ) : ?>
	<!-- Google Business Profile link (TRST-06) -->
	<section class="vip-section vip-section--white vip-contact-gbp">
		<div class="vip-container vip-container--narrow" style="text-align:center;">
			<p class="vip-contact-gbp__text">
				See our reviews on
				<a href="<?php echo esc_url( VIP_GBP_URL ); ?>" class="vip-link--gold" target="_blank" rel="noopener noreferrer">
					Google Business Profile
				</a>
			</p>
		</div>
	</section>
	<?php endif; ?>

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
			'headline'      => 'Prefer to Speak with Someone?',
			'subtext'       => 'No obligation. No upfront cost. You only pay if we increase your settlement.',
			'cta_label'     => 'Call ' . VIP_PHONE_DISPLAY,
			'cta_url'       => 'tel:+1' . VIP_PHONE_RAW,
			'response_time' => 'We respond to all inquiries within 24 hours.',
		)
	);
	?>

</div><!-- .vip-page-single -->

	</main>
</div>

<?php
get_footer();
