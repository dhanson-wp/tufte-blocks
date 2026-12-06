/**
 * Light Dark Toggle: the theme's own click handling.
 *
 * The block (wpcomsp/light-dark-toggle) switches modes on its own, but it
 * changes the colors before a View Transition could capture the old page, and
 * its label names the current mode instead of the next one. So the theme takes
 * the click first and does the same job: it keeps the block's localStorage key
 * and <html> class, wraps the change in a View Transition (the ink wash in
 * light-dark-toggle.css), and labels the button with the mode it switches to.
 * With reduced motion, or without View Transitions, the switch is instant.
 *
 * @since 2.1.0
 */
( function () {
	var KEY = 'wpcomsp_light_dark_mode';
	var ACTIVE = 'wpcomsp-light-dark-active'; // Present while the page is light.
	var SELECTOR = '.wp-block-wpcomsp-light-dark-toggle';
	var root = document.documentElement;
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	function currentMode() {
		return root.classList.contains( ACTIVE ) ? 'light' : 'dark';
	}

	function updateLabels() {
		var next = currentMode() === 'light' ? 'dark' : 'light';
		document.querySelectorAll( SELECTOR ).forEach( function ( toggle ) {
			toggle.setAttribute( 'aria-label', 'Switch to ' + next + ' mode' );
		} );
	}

	function apply( mode ) {
		try {
			window.localStorage.setItem( KEY, mode );
		} catch ( e ) {}
		root.classList.toggle( ACTIVE, mode === 'light' );
		updateLabels();
	}

	function toggle() {
		var next = currentMode() === 'light' ? 'dark' : 'light';

		if ( ! document.startViewTransition || reduceMotion.matches ) {
			apply( next );
			return;
		}

		document.startViewTransition( function () {
			apply( next );
		} );
	}

	// Capture on the document so the block's own listeners never see the
	// gesture. It starts its slide handling on pointerdown and toggles on
	// pointerup or keyboard clicks; a mouse, touch, or keyboard click all
	// arrive here as one click.
	document.addEventListener(
		'pointerdown',
		function ( event ) {
			if ( event.target.closest && event.target.closest( SELECTOR ) ) {
				event.stopPropagation();
			}
		},
		true
	);

	document.addEventListener(
		'click',
		function ( event ) {
			if ( event.target.closest && event.target.closest( SELECTOR ) ) {
				event.stopPropagation();
				toggle();
			}
		},
		true
	);

	// Another tab changed the mode: follow it without a transition.
	window.addEventListener( 'storage', function ( event ) {
		if ( event.key === KEY && ( event.newValue === 'light' || event.newValue === 'dark' ) ) {
			root.classList.toggle( ACTIVE, event.newValue === 'light' );
			updateLabels();
		}
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', updateLabels );
	} else {
		updateLabels();
	}
} )();
