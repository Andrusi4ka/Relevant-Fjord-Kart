/**
 * The copy buttons: data-copy holds the text.
 */
( function () {
	'use strict';

	// Without https there is no navigator.clipboard.
	function copyOldWay( text ) {
		const field = document.createElement( 'textarea' );
		field.value = text;
		field.style.cssText = 'position:fixed;opacity:0';
		document.body.append( field );
		field.select();
		const isCopied = document.execCommand( 'copy' );
		field.remove();
		return isCopied;
	}

	function copy( text ) {
		if ( ! navigator.clipboard ) {
			return Promise.resolve( copyOldWay( text ) );
		}
		return navigator.clipboard.writeText( text ).then( () => true, () => copyOldWay( text ) );
	}

	function tell( button, isCopied ) {
		button.textContent = window.relevantFjordKart.t( isCopied ? 'Kopiert' : 'Marker og kopier' );
		setTimeout( () => {
			button.textContent = window.relevantFjordKart.t( 'Kopier' );
		}, 2000 );
	}

	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( '[data-copy]' );
		if ( button ) {
			copy( button.dataset.copy ).then( ( isCopied ) => {
				button.focus();
				tell( button, isCopied );
			} );
		}
	} );
}() );
