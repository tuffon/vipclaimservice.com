/**
 * VIP Claim Service - HubSpot Form Initialisation (INTG-02)
 *
 * Lazy-loads the HubSpot Form SDK v2 and initialises all
 * .hs-embed-container elements found on the page.
 *
 * Reads portal ID and form ID from data-portal and data-form
 * attributes set by template-parts/sections/contact-form.php.
 *
 * If no containers exist on the page, the SDK is never loaded.
 * If data-portal or data-form are empty, that container is skipped.
 */
( function () {
	'use strict';

	function vipInitHubSpotForms() {
		var containers = document.querySelectorAll( '.hs-embed-container' );
		if ( ! containers.length ) {
			return;
		}

		var script    = document.createElement( 'script' );
		script.src    = '//js.hsforms.net/forms/embed/v2.js';
		script.defer  = true;
		script.onload = function () {
			containers.forEach( function ( container ) {
				var portalId = container.getAttribute( 'data-portal' );
				var formId   = container.getAttribute( 'data-form' );
				if ( ! portalId || ! formId ) {
					return;
				}
				hbspt.forms.create( {
					region:   'na1',
					portalId: portalId,
					formId:   formId,
					target:   container,
				} );
			} );
		};
		document.head.appendChild( script );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', vipInitHubSpotForms );
	} else {
		vipInitHubSpotForms();
	}
} )();
