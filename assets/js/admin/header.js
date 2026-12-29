/**
 * The coast line in the band at the top.
 */
( function ( ns ) {
	'use strict';

	const svg = document.querySelector( '.fjka-top svg' );
	if ( svg ) {
		svg.innerHTML = ns.landPaths( 'fjka' );
	}
}( window.relevantFjordKart ) );
