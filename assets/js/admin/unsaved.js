/**
 * Asks before the page is left or reloaded with changes not saved: the form
 * with data-unsaved under Innstillinger, and a stop's editor, where WordPress
 * itself only watches the title. The browser shows its own text.
 */
( function () {
	'use strict';

	const OWN = /^(fjk_(?!nonce)|menu_order$|_thumbnail_id$)/;

	function watch( form, isWatched ) {
		const state = () => JSON.stringify( [ ...new FormData( form ) ].filter( ( [ name ] ) => isWatched( name ) ) );
		const saved = state();
		let isSaving = false;

		form.addEventListener( 'submit', () => {
			isSaving = true;
			// If the submit was stopped, ask again.
			setTimeout( () => {
				isSaving = false;
			}, 3000 );
		} );
		window.addEventListener( 'beforeunload', ( event ) => {
			if ( ! isSaving && state() !== saved ) {
				event.preventDefault();
				event.returnValue = '';
			}
		} );
	}

	document.querySelectorAll( 'form[data-unsaved]' ).forEach( ( form ) => watch( form, () => true ) );

	const editor = document.querySelector( 'form#post' );
	if ( editor ) {
		watch( editor, ( name ) => OWN.test( name ) );
	}
}() );
