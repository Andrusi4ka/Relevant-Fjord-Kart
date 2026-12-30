/**
 * Positions in the map: from degrees to the map's own units, and views of it.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const clamp = ( value, min, max ) => Math.max( min, Math.min( max, value ) );

	ns.clamp = clamp;

	ns.toPoint = ( lat, lon ) => [
		( lon - data.b.w ) * data.w / ( data.b.e - data.b.w ),
		( data.b.n - lat ) * data.h / ( data.b.n - data.b.s ),
	];

	ns.toDegrees = ( x, y ) => [
		data.b.n - y * ( data.b.n - data.b.s ) / data.h,
		data.b.w + x * ( data.b.e - data.b.w ) / data.w,
	];

	/** The upper edge: 0, or above it when the coast to the north is loaded. */
	const top = () => data.top || 0;

	ns.isInside = ( [ x, y ] ) => x >= 0 && y >= top() && x <= data.w && y <= data.h;

	/** The widest view with these proportions that has only map in it. */
	ns.fullWidth = ( size ) => Math.min( data.w, ( data.h - top() ) * size.w / size.h );

	/** A view of this width around a point, moved so that it stays on the map. */
	ns.viewAround = ( [ x, y ], width, size ) => {
		const height = width * size.h / size.w;
		return {
			x: clamp( x - width / 2, 0, data.w - width ),
			y: clamp( y - height / 2, top(), data.h - height ),
			w: width,
			h: height,
		};
	};

	/** Coast and land, the same in every map of the plugin. */
	ns.landPaths = ( prefix ) => `<path class="${ prefix }-shore" d="${ data.land }"/><path class="${ prefix }-land" d="${ data.land }"/>`;
}( window.relevantFjordKart ) );
