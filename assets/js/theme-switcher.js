/**
 * VIP Claim Service — Dev Theme Switcher
 * Toggles data-theme on <html> for palette evaluation.
 * Dev-only: only rendered for admins (see inc/theme-switcher.php).
 *
 * @package vipclaimservice
 * @since   10.0.0
 */
( function() {
    'use strict';

    var STORAGE_KEY = 'vipTheme';
    var ATTR        = 'data-theme';

    /**
     * Apply a theme (or clear if null).
     */
    function applyTheme( theme ) {
        if ( theme ) {
            document.documentElement.setAttribute( ATTR, theme );
        } else {
            document.documentElement.removeAttribute( ATTR );
        }
    }

    /**
     * Persist theme choice to localStorage.
     */
    function saveTheme( theme ) {
        if ( theme ) {
            localStorage.setItem( STORAGE_KEY, theme );
        } else {
            localStorage.removeItem( STORAGE_KEY );
        }
    }

    /**
     * Update active state on switcher buttons.
     */
    function updateActive( buttons, selected ) {
        buttons.forEach( function( btn ) {
            var isActive = ( btn.getAttribute( 'data-vip-theme' ) === selected );
            btn.classList.toggle( 'is-active', isActive );
        } );
    }

    /**
     * Initialise switcher.
     * Silently exits if the switcher element is not in the DOM (non-admin users).
     */
    function init() {
        var switcher = document.getElementById( 'vip-theme-switcher' );
        if ( ! switcher ) {
            return;
        }

        var buttons  = Array.prototype.slice.call( switcher.querySelectorAll( '[data-vip-theme]' ) );
        var clearBtn = document.getElementById( 'vip-theme-clear' );

        // Restore persisted theme.
        var saved = localStorage.getItem( STORAGE_KEY );
        if ( saved ) {
            applyTheme( saved );
        }
        updateActive( buttons, saved || '' );

        // Wire theme buttons.
        buttons.forEach( function( btn ) {
            btn.addEventListener( 'click', function() {
                var theme = btn.getAttribute( 'data-vip-theme' );
                applyTheme( theme );
                saveTheme( theme );
                updateActive( buttons, theme );
            } );
        } );

        // Wire clear button.
        if ( clearBtn ) {
            clearBtn.addEventListener( 'click', function() {
                applyTheme( null );
                saveTheme( null );
                updateActive( buttons, '' );
            } );
        }
    }

    // Run on DOM ready.
    if ( document.readyState === 'loading' ) {
        document.addEventListener( 'DOMContentLoaded', init );
    } else {
        init();
    }

}() );
