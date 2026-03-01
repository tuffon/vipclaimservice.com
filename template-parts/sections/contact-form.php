<?php
/**
 * Section: Contact Form (SECT-09)
 *
 * Renders a HubSpot embed container div with data attributes.
 * HubSpot JS SDK populates the container (Phase 7).
 *
 * @package vipclaimservice
 * @since   4.0.0
 *
 * @param array $args {
 *     @type string $headline           Section heading.
 *     @type string $hubspot_portal_id  HubSpot portal ID (data attribute).
 *     @type string $hubspot_form_id    HubSpot form ID (data attribute).
 *     @type string $microcopy          Reassurance text below the form.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$headline          = isset( $args['headline'] )           ? $args['headline']           : '';
$hubspot_portal_id = isset( $args['hubspot_portal_id'] )  ? $args['hubspot_portal_id']  : '';
$hubspot_form_id   = isset( $args['hubspot_form_id'] )    ? $args['hubspot_form_id']    : '';
$microcopy         = isset( $args['microcopy'] )           ? $args['microcopy']           :
    'No obligation. Confidential. No upfront cost. You remain in control.';
?>

<section class="vip-section vip-section--warm vip-section-contact-form">
    <div class="vip-container vip-container--narrow">

        <?php if ( $headline ) : ?>
            <h2 class="vip-section-heading"><?php echo esc_html( $headline ); ?></h2>
        <?php endif; ?>

        <div
            class="hs-embed-container"
            data-portal="<?php echo esc_attr( $hubspot_portal_id ); ?>"
            data-form="<?php echo esc_attr( $hubspot_form_id ); ?>"
        ></div>

        <?php if ( $microcopy ) : ?>
            <p class="vip-form-microcopy"><?php echo esc_html( $microcopy ); ?></p>
        <?php endif; ?>

    </div><!-- .vip-container -->
</section>
