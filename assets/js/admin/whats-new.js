/**
 * The window with the changes: opens by itself after an update, and from the
 * button under Innstillinger. Closing it remembers that this user has seen it.
 */
( function ( settings ) {
	'use strict';

	const dialog = document.querySelector( '.fjka-news' );
	if ( ! dialog || ! settings ) {
		return;
	}

	function remember() {
		if ( settings.open ) {
			settings.open = false;
			fetch( settings.url, {
				method: 'POST',
				credentials: 'same-origin',
				body: new URLSearchParams( { action: settings.action, _ajax_nonce: settings.nonce } ),
			} );
		}
	}

	dialog.addEventListener( 'close', remember );
	dialog.addEventListener( 'click', ( event ) => {
		// The dialog itself is only hit outside its content: the backdrop.
		if ( event.target === dialog || event.target.closest( '[data-news-close]' ) ) {
			dialog.close();
		}
	} );
	document.querySelectorAll( '[data-news-open]' ).forEach( ( button ) => {
		button.addEventListener( 'click', () => dialog.showModal() );
	} );

	if ( settings.open ) {
		dialog.showModal();
	}
}( window.relevantFjordKartNews ) );
