/**
 * Smart Task Manager - light/dark theme toggle.
 *
 * Stamps data-stm-theme on <html> so the CSS token overrides apply. Runs from
 * the document head so the saved theme is set before the page paints (no flash).
 * Preference persists in localStorage; first visit follows the OS setting.
 */
( function () {
	'use strict';

	var KEY  = 'stmTheme';
	var root = document.documentElement;

	/**
	 * Applies a theme by stamping the root attribute.
	 *
	 * @param {string} theme 'dark' or 'light'.
	 */
	function apply( theme ) {
		root.setAttribute( 'data-stm-theme', 'dark' === theme ? 'dark' : 'light' );
	}

	function stored() {
		try {
			return window.localStorage.getItem( KEY );
		} catch ( e ) {
			return null;
		}
	}

	function save( theme ) {
		try {
			window.localStorage.setItem( KEY, theme );
		} catch ( e ) {}
	}

	function current() {
		return 'dark' === root.getAttribute( 'data-stm-theme' ) ? 'dark' : 'light';
	}

	// Resolve the initial theme as early as possible.
	var saved = stored();

	if ( 'dark' === saved || 'light' === saved ) {
		apply( saved );
	} else {
		var prefersDark = window.matchMedia && window.matchMedia( '(prefers-color-scheme: dark)' ).matches;
		apply( prefersDark ? 'dark' : 'light' );
	}

	/**
	 * Binds the toggle button once the DOM is ready.
	 */
	function wire() {
		var btn = document.getElementById( 'stm-theme-toggle' );

		if ( ! btn ) {
			return;
		}

		btn.addEventListener( 'click', function () {
			var next = 'dark' === current() ? 'light' : 'dark';
			apply( next );
			save( next );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', wire );
	} else {
		wire();
	}
} )();
