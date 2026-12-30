/**
 * Innstillinger → Utseende: a height and text sizes per screen. The device buttons choose
 * the screen, in every field and in the preview at once.
 */
( function () {
	'use strict';

	const form = document.querySelector( '.fjka-design form' );
	if ( ! form ) {
		return;
	}
	const SCREENS = [ '', '_tablet', '_mobile' ];
	// How wide the preview is on each, px.
	const WIDTHS = { '': 1400, _tablet: 820, _mobile: 375 };
	// What the page has when no size is chosen.
	const UNSET = { height: '640', heading: '24', body: window.relevantFjordKart.t( 'Tema' ) };
	const preview = document.querySelector( '.fjka-preview' );
	const map = preview.querySelector( '.fjk' );
	const fields = [ ...form.querySelectorAll( '[data-size]' ) ];
	const buttons = [ ...document.querySelectorAll( '.fjka-design [data-show]' ) ];

	const input = ( field, screen ) => field.querySelector( `input[data-screen="${ screen }"]` );

	/** @return {string} The size on a screen, '' when neither it nor a larger one has one. One half typed does not count. */
	function sizeOn( field, screen ) {
		return SCREENS.slice( 0, SCREENS.indexOf( screen ) + 1 ).reduce( ( size, each ) => ( input( field, each ).validity.valid && input( field, each ).value ) || size, '' );
	}

	/** An empty field shows the larger screen's size; a dot marks a screen with its own. */
	function showInherited( field ) {
		SCREENS.forEach( ( screen, i ) => {
			const larger = i ? sizeOn( field, SCREENS[ i - 1 ] ) : '';
			input( field, screen ).placeholder = larger || UNSET[ field.dataset.size ];
			field.querySelector( `[data-show="${ screen }"]` ).classList.toggle( 'has-value', Boolean( i && input( field, screen ).value ) );
		} );
	}

	/** The preview has the chosen screen's size, whatever the window is. */
	function showInPreview( field ) {
		const name = field.dataset.size;
		const size = sizeOn( field, preview.dataset.screen );
		map?.style.setProperty( `--fjk-${ name }`, size ? `${ size }px` : '' );
		map?.classList.toggle( `fjk-has-${ name }`, Boolean( size ) );
		map?.classList.remove( `fjk-has-${ name }-tablet`, `fjk-has-${ name }-mobile` );
	}

	/** The map as wide as on the chosen screen, made smaller to fit. */
	function fit() {
		const width = WIDTHS[ preview.dataset.screen ];
		map?.style.setProperty( '--wide', `${ width }px` );
		map?.style.setProperty( '--scale', Math.min( 1, preview.clientWidth / width ) );
	}

	function update() {
		fields.forEach( showInherited );
		fields.forEach( showInPreview );
	}

	function showScreen( screen ) {
		preview.dataset.screen = screen;
		fit();
		buttons.forEach( ( button ) => button.setAttribute( 'aria-pressed', button.dataset.show === screen ) );
		form.querySelectorAll( 'input[data-screen]' ).forEach( ( each ) => {
			each.hidden = each.dataset.screen !== screen;
		} );
		update();
	}

	buttons.forEach( ( button ) => button.addEventListener( 'click', () => {
		showScreen( button.dataset.show );
		const field = button.closest( '[data-size]' );
		if ( field ) {
			input( field, button.dataset.show ).focus();
		}
	} ) );

	// A wrong size on a screen not shown would stop the form without a word.
	form.addEventListener( 'invalid', ( event ) => {
		if ( event.target.hidden && ! form.querySelector( 'input[data-screen]:not([hidden]):invalid' ) ) {
			showScreen( event.target.dataset.screen );
		}
	}, true );
	form.addEventListener( 'input', update );
	window.addEventListener( 'resize', fit );
	showScreen( '' );
}() );
