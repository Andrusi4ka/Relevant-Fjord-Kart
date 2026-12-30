/**
 * Innstillinger → Utseende → Knapp: shows the look of the button in the
 * preview, on every stop, also those without a button of their own. Its
 * colours are shown by design.js.
 */
( function () {
	'use strict';

	const box = document.querySelector( '.fjka-button' );
	if ( ! box ) {
		return;
	}
	const form = box.closest( 'form' );
	const icons = JSON.parse( box.dataset.icons );
	const textColors = JSON.parse( box.dataset.textColors );
	const preview = document.querySelector( '.fjka-preview' );
	const field = ( name ) => box.querySelector( `[data-design="${ name }"]:checked, select[data-design="${ name }"], .fjka-color [data-design="${ name }"]` );
	const chosen = ( name ) => field( name ).value;
	let style = chosen( 'button_style' );

	function addSamples() {
		preview.querySelectorAll( '.fjk-text' ).forEach( ( text ) => {
			if ( ! text.querySelector( '.fjk-button' ) ) {
				text.insertAdjacentHTML( 'beforeend', '<div class="fjk-button-row"><a href="#"><span></span></a></div>' );
				text.lastElementChild.querySelector( 'span' ).textContent = window.relevantFjordKart.t( 'Eksempel på knapp' );
			}
		} );
		// The buttons are for looking at here: a click must not leave the page.
		preview.addEventListener( 'click', ( event ) => {
			if ( event.target.closest( '.fjk-button' ) ) {
				event.preventDefault();
			}
		} );
	}

	/** As Button::classes(). */
	function classes() {
		const shape = style === 'link' ? [] : [ chosen( 'button_shape' ) ];
		return [ 'fjk-button', ...[ style, ...shape, chosen( 'button_size' ) ].map( ( each ) => `fjk-button--${ each }` ) ].join( ' ' );
	}

	function showInPreview() {
		const icon = chosen( 'button_icon' );
		preview.querySelectorAll( '.fjk-button-row a' ).forEach( ( button ) => {
			button.className = classes();
			button.querySelector( '.fjk-button-icon' )?.remove();
			if ( icon !== 'none' ) {
				button.insertAdjacentHTML( chosen( 'button_side' ) === 'left' ? 'afterbegin' : 'beforeend', icons[ icon ] );
			}
		} );
	}

	/** A new style gets text colours that can be read with it, unless they were changed. */
	function followStyle() {
		const before = textColors[ style ];
		style = chosen( 'button_style' );
		[ 'button_text', 'button_text_hover' ].forEach( ( name, i ) => {
			if ( field( name ).value === before[ i ] ) {
				field( name ).value = textColors[ style ][ i ];
			}
		} );
		form.dispatchEvent( new Event( 'input' ) );
	}

	function update() {
		if ( chosen( 'button_style' ) !== style ) {
			followStyle();
			return;
		}
		box.querySelector( '[data-choice="button_shape"]' ).hidden = style === 'link';
		box.querySelector( '[data-choice="button_side"]' ).hidden = chosen( 'button_icon' ) === 'none';
		showInPreview();
	}

	addSamples();
	form.addEventListener( 'input', update );
	update();
}() );
