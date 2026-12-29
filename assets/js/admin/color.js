/**
 * Colours as they are saved, #rrggbb or rgba(r,g,b,a), and whether text can
 * be read on a background (WCAG contrast).
 */
( function ( ns ) {
	'use strict';

	const canvas = Object.assign( document.createElement( 'canvas' ), { width: 1, height: 1 } ).getContext( '2d', { willReadFrequently: true } );

	/** @return {{rgb: number[], alpha: number}} Alpha from 0 to 1. */
	function parse( color ) {
		if ( color.startsWith( '#' ) ) {
			return { rgb: [ 1, 3, 5 ].map( ( at ) => parseInt( color.slice( at, at + 2 ), 16 ) ), alpha: 1 };
		}
		const parts = color.match( /[\d.]+/g ).map( Number );
		return { rgb: parts.slice( 0, 3 ), alpha: parts[ 3 ] ?? 1 };
	}

	/** @return {string} As it is saved. */
	function format( rgb, alpha ) {
		const share = Math.round( alpha * 100 ) / 100;
		const whole = rgb.map( Math.round );
		return share >= 1
			? '#' + whole.map( ( part ) => part.toString( 16 ).padStart( 2, '0' ) ).join( '' )
			: `rgba(${ whole.join( ',' ) },${ share })`;
	}

	/** @return {string} Any CSS colour the browser has worked out, as it is saved. */
	function read( css ) {
		canvas.clearRect( 0, 0, 1, 1 );
		canvas.fillStyle = css;
		canvas.fillRect( 0, 0, 1, 1 );
		const [ red, green, blue, alpha ] = canvas.getImageData( 0, 0, 1, 1 ).data;
		return format( [ red, green, blue ], alpha / 255 );
	}

	/** @return {string} The colour as seen on a solid background. */
	function over( color, background ) {
		const { rgb, alpha } = parse( color );
		const below = parse( background ).rgb;
		return format( rgb.map( ( part, i ) => part * alpha + below[ i ] * ( 1 - alpha ) ), 1 );
	}

	function luminance( color ) {
		const [ red, green, blue ] = parse( color ).rgb
			.map( ( part ) => part / 255 )
			.map( ( part ) => ( part <= 0.04045 ? part / 12.92 : ( ( part + 0.055 ) / 1.055 ) ** 2.4 ) );
		return 0.2126 * red + 0.7152 * green + 0.0722 * blue;
	}

	/** @return {number} From 1 (the same colour) to 21 (black on white). */
	function contrast( color, background ) {
		const [ light, dark ] = [ luminance( over( color, background ) ), luminance( background ) ].sort( ( a, b ) => b - a );
		return ( light + 0.05 ) / ( dark + 0.05 );
	}

	ns.color = { parse, format, read, over, contrast };
}( window.relevantFjordKart ) );
