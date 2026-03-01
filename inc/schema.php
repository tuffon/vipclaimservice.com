<?php
/**
 * Schema.org JSON-LD markup - VIP Claim Service
 *
 * LocalBusiness: output on every page via wp_head (fully eligible for rich results).
 * FAQPage:       output only on the /faq/ page (structured data for crawlers;
 *                note: FAQPage no longer earns rich result accordions on standard
 *                business sites as of Google's 2023 policy update - implement for
 *                content understanding, not SERP snippets).
 *
 * Review schema: intentionally omitted - first-party business reviews are not
 * eligible for rich results per Google's 2023 policy change.
 *
 * Keep FAQPage $faqs array in sync with the /faq/ page block editor content.
 *
 * @package vipclaimservice
 * @since   7.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', 'vip_render_schema_localbusiness' );

function vip_render_schema_localbusiness() {
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LocalBusiness',
		'name'        => 'VIP Claim Service',
		'description' => 'Licensed public adjusters representing property owners in insurance damage claims across Pennsylvania. No upfront cost - you only pay if we increase your settlement.',
		'url'         => home_url( '/' ),
		'telephone'   => VIP_PHONE_DISPLAY,
		'priceRange'  => 'Contingency fee - no upfront cost',
		'address'     => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Philadelphia',
			'addressRegion'   => 'PA',
			'addressCountry'  => 'US',
		),
		'areaServed'  => array(
			'@type' => 'State',
			'name'  => 'Pennsylvania',
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
				'opens'     => '08:00',
				'closes'    => '18:00',
			),
		),
	);

	// Add sameAs only when GBP URL is provided.
	if ( VIP_GBP_URL ) {
		$schema['sameAs'] = array( VIP_GBP_URL );
	}

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
	echo "\n</script>\n";
}

add_action( 'wp_head', 'vip_render_schema_faqpage' );

function vip_render_schema_faqpage() {
	// Output only on the FAQ page.
	if ( ! is_page( 'faq' ) ) {
		return;
	}

	// Keep in sync with /faq/ page block editor content.
	// FAQPage schema aids structured content crawling even without rich result eligibility.
	$faqs = array(
		array(
			'q' => 'What is a public adjuster?',
			'a' => 'A public adjuster is a licensed professional who represents property owners in insurance claims. Unlike the insurance company\'s adjuster - who works to protect the insurer\'s bottom line - a public adjuster works exclusively for you to maximize your settlement.',
		),
		array(
			'q' => 'How much does hiring VIP Claim Service cost?',
			'a' => 'VIP Claim Service works on a contingency basis. You pay nothing upfront. We earn a percentage of the final settlement amount only if we increase your payout - if we don\'t recover more for you, you owe us nothing.',
		),
		array(
			'q' => 'What types of property damage claims do you handle?',
			'a' => 'We handle all types of residential and commercial property damage claims including water damage, fire damage, storm and wind damage, mold damage, smoke damage, and roof damage.',
		),
		array(
			'q' => 'How long does the insurance claims process take?',
			'a' => 'Every claim is different. Straightforward claims may be resolved in a few weeks; complex or disputed claims involving significant damage can take several months. We keep you informed at every step.',
		),
		array(
			'q' => 'Can I hire a public adjuster after I\'ve already filed my claim?',
			'a' => 'Yes. You can engage a public adjuster at any stage - whether you are just starting your claim, have received a low initial offer, or are disputing a settlement. It is never too late to get professional representation.',
		),
		array(
			'q' => 'Is VIP Claim Service licensed in Pennsylvania?',
			'a' => 'Yes. VIP Claim Service holds a Pennsylvania public adjuster license. We are also members of NAPIA (National Association of Public Insurance Adjusters) and accredited with the Better Business Bureau.',
		),
	);

	$entities = array();
	foreach ( $faqs as $faq ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		);
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
	echo "\n</script>\n";
}
