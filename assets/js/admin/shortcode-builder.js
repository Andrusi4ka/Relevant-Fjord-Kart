/**
 * Innstillinger: makes the shortcode from the choices.
 */
( function () {
	'use strict';

	const start = document.getElementById( 'fjka-start' );
	const full = document.getElementById( 'fjka-full' );
	const result = document.querySelector( '.fjka-result' );
	if ( ! start || ! full || ! result ) {
		return;
	}

	function shortcode() {
		const place = start.value ? ` start="${ start.value }"` : '';
		const width = full.checked ? ' bredde="full"' : '';
		return `[fjord_kart${ place }${ width }]`;
	}

	function update() {
		const code = shortcode();
		const button = result.querySelector( '[data-copy]' );
		result.querySelector( 'code' ).textContent = code;
		button.dataset.copy = code;
		button.setAttribute( 'aria-label', `${ window.relevantFjordKart.t( 'Kopier' ) } ${ code }` );
	}

	start.addEventListener( 'change', update );
	full.addEventListener( 'change', update );
	update();
}() );
