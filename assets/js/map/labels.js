/**
 * The names in the map: puts each beside its point and hides those that would
 * cover a more important one. A pin without room for its name keeps its dot.
 */
( function ( ns ) {
	'use strict';

	const PIN = 12; // From a pin's edge to the middle of its dot, px.
	const NOTE = 30; // Kept free at the bottom for the map's note, px.

	const overlaps = ( a, b ) => a[ 0 ] < b[ 2 ] && a[ 2 ] > b[ 0 ] && a[ 1 ] < b[ 3 ] && a[ 3 ] > b[ 1 ];

	ns.Labels = class {
		constructor( layer ) {
			this.layer = layer;
			this.items = [];
		}

		/** @param {Object} label tag, className, text, point, rank (lower goes first), pin. */
		add( label ) {
			const el = document.createElement( label.tag || 'span' );
			el.className = label.className;
			el.textContent = label.text;
			this.layer.append( el );
			this.items.push( { ...label, el } );
			return el;
		}

		measure() {
			this.items.forEach( ( item ) => {
				item.el.classList.remove( 'fjk-mute' );
				item.w = item.el.offsetWidth;
				item.h = item.el.offsetHeight;
			} );
		}

		/** @param {Element|null} first The chosen stop's label: always shown. */
		place( view, size, first ) {
			const taken = [];
			const rank = ( item ) => ( item.el === first ? 0 : item.rank );
			[ ...this.items ].sort( ( a, b ) => rank( a ) - rank( b ) ).forEach( ( item ) => {
				const spot = this.spot( item, view, size );
				const isHit = rank( item ) > 0 && this.isHit( item, spot.box, size, taken );
				this.show( item, spot, isHit );
				if ( ! spot.isOut && ( ! isHit || item.pin ) ) {
					taken.push( isHit ? this.dotBox( item, spot ) : spot.box );
				}
			} );
		}

		spot( item, view, size ) {
			const scale = view.w / size.w;
			const x = ( item.point[ 0 ] - view.x ) / scale;
			const y = ( item.point[ 1 ] - view.y ) / scale;
			const isFlipped = item.pin && x + item.w - PIN > size.w;
			const pinSide = isFlipped ? item.w - PIN : PIN;
			const left = x - ( item.pin ? pinSide : item.w / 2 );
			const top = y - item.h / 2;
			return {
				x,
				isFlipped,
				box: [ left, top, left + item.w, top + item.h ],
				isOut: x < 8 || y < 8 || x > size.w - 4 || y > size.h - 8,
			};
		}

		isHit( item, box, size, taken ) {
			return taken.some( ( other ) => overlaps( box, other ) )
				|| ( ! item.pin && box[ 0 ] < 0 )
				|| box[ 2 ] > size.w
				|| box[ 3 ] > size.h - NOTE;
		}

		dotBox( item, spot ) {
			return [ spot.x - PIN, spot.box[ 1 ], spot.x + PIN, spot.box[ 3 ] ];
		}

		show( item, spot, isHit ) {
			const left = item.pin && isHit ? spot.x - PIN : spot.box[ 0 ];
			item.el.style.transform = `translate(${ left }px, ${ spot.box[ 1 ] }px)`;
			item.el.style.visibility = spot.isOut || ( ! item.pin && isHit ) ? 'hidden' : '';
			if ( item.pin ) {
				item.el.classList.toggle( 'fjk-mute', isHit );
				item.el.classList.toggle( 'fjk-flip', spot.isFlipped && ! isHit );
			}
		}
	};
}( window.relevantFjordKart ) );
