/**
 * The map in the editor of a tour: the stops, the line and the points it is
 * led through. Dragging the line leads it through a new point.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const MAX_ZOOM = 16;
	const DRAG = 5; // px before a click counts as a drag.
	const NEAR = 12; // px from the line or a point that still hit it.
	const MARGIN = 1.25;
	const SMALLEST = 70; // The least of the map shown, in its own units.
	const SVG = 'http://www.w3.org/2000/svg';

	/** @return {number} The distance from p to the line from a to b. */
	ns.distanceTo = ( p, a, b ) => {
		const [ dx, dy ] = [ b[ 0 ] - a[ 0 ], b[ 1 ] - a[ 1 ] ];
		const along = ns.clamp( ( ( p[ 0 ] - a[ 0 ] ) * dx + ( p[ 1 ] - a[ 1 ] ) * dy ) / ( dx * dx + dy * dy || 1 ), 0, 1 );
		return Math.hypot( p[ 0 ] - a[ 0 ] - along * dx, p[ 1 ] - a[ 1 ] - along * dy );
	};

	/**
	 * Calls back: lead( pressed, dropped ) a new point on the line,
	 * move( index, dropped ) and remove( index ) for one that was there.
	 */
	ns.TourEditorMap = class extends ns.PickerMap {
		constructor( box, on ) {
			super( box );
			this.on = on;
			this.isles = this.names;
			this.line = [];
			this.through = [];
			this.points = [];
			this.zoom = 1;
			this.middle = [ data.w / 2, data.h / 2 ];
			this.task = box.querySelector( '.fjka-task' );
			this.task.querySelector( 'button' ).addEventListener( 'click', () => this.ask( '' ) );
			this.handles = document.createElementNS( SVG, 'g' );
			this.handles.setAttribute( 'class', 'fjka-through' );
			this.svg.append( this.handles );
			this.buttons = [ ...box.querySelectorAll( '[data-zoom]' ) ];
			this.buttons.forEach( ( button ) => button.addEventListener( 'click', () => this.zoomBy( Number( button.dataset.zoom ) ) ) );
			this.listen();
			new ResizeObserver( () => ( this.isFitted ? this.fit() : this.show() ) ).observe( box );
		}

		/** @param {Array[]} stops name, point */
		setStops( stops ) {
			this.names.filter( ( { dot } ) => dot ).forEach( ( { text, dot } ) => {
				text.remove();
				dot.remove();
			} );
			this.points = [ ...new Map( stops ).values() ];
			this.names = [ ...[ ...new Map( stops ) ].map( ( [ name, point ] ) => this.addName( name, point, true ) ), ...this.isles ];
		}

		setLine( path ) {
			this.path = path;
			this.line = ns.parsePath( path )[ 0 ] || [];
		}

		setThrough( points ) {
			this.through = points;
			this.handles.replaceChildren( ...points.map( () => document.createElementNS( SVG, 'circle' ) ) );
		}

		show() {
			this.draw( { zoom: this.zoom, middle: this.middle, point: null, route: '' } );
			if ( ! this.view ) {
				return;
			}
			const { x, y, w, h } = this.view;
			this.middle = [ x + w / 2, y + h / 2 ];
			this.course.setAttribute( 'd', this.path || '' );
			this.through.forEach( ( [ px, py ], index ) => {
				Object.entries( { cx: px, cy: py, r: 6 * this.unit, 'stroke-width': 3 * this.unit } ).forEach( ( [ name, value ] ) => this.handles.children[ index ].setAttribute( name, value ) );
			} );
			this.buttons.forEach( ( button ) => {
				const step = Number( button.dataset.zoom );
				button.disabled = ( step > 0 && this.zoom >= MAX_ZOOM ) || ( step < 0 && this.zoom <= 1 );
			} );
		}

		/** The whole route in view. */
		fit() {
			const points = [ ...this.points, ...this.line ];
			const size = this.size();
			if ( points.length && size.w && size.h ) {
				const [ left, upper ] = [ 0, 1 ].map( ( i ) => points.reduce( ( least, point ) => Math.min( least, point[ i ] ), Infinity ) );
				const [ right, lower ] = [ 0, 1 ].map( ( i ) => points.reduce( ( most, point ) => Math.max( most, point[ i ] ), -Infinity ) );
				const width = Math.max( SMALLEST, right - left, ( lower - upper ) * size.w / size.h ) * MARGIN;
				this.zoom = ns.clamp( ns.fullWidth( size ) / width, 1, MAX_ZOOM );
				this.middle = [ ( left + right ) / 2, ( upper + lower ) / 2 ];
			}
			this.isFitted = true;
			this.show();
		}

		look( point ) {
			this.isFitted = false;
			this.zoom = Math.max( this.zoom, 6 );
			this.middle = point;
			this.show();
		}

		zoomBy( step ) {
			if ( ! step ) {
				this.fit();
				return;
			}
			this.isFitted = false;
			this.zoom = ns.clamp( this.zoom * 2 ** step, 1, MAX_ZOOM );
			this.show();
		}

		/** The next click in the map is the answer. '' to stop asking. */
		ask( text, answer = null ) {
			this.answer = answer;
			this.task.hidden = ! text;
			this.task.firstElementChild.textContent = text;
			this.box.classList.toggle( 'is-asking', Boolean( text ) );
			if ( text ) {
				this.box.scrollIntoView( { block: 'nearest' } );
			}
		}

		listen() {
			const { svg } = this;
			svg.addEventListener( 'pointerdown', ( event ) => this.press( event ) );
			svg.addEventListener( 'pointermove', ( event ) => ( this.held ? this.drag( event ) : this.hover( event ) ) );
			svg.addEventListener( 'pointerup', ( event ) => this.release( event ) );
			svg.addEventListener( 'pointercancel', () => {
				this.held = null;
				this.setThrough( this.through.filter( ( point ) => ! point.isNew ) );
				this.show();
			} );
		}

		/** @return {Object} What a pointer is on: a point, the line or the sea. */
		target( event ) {
			const point = this.pointAt( event );
			const near = NEAR * this.unit;
			const index = this.answer ? -1 : this.through.findIndex( ( [ x, y ] ) => Math.hypot( x - point[ 0 ], y - point[ 1 ] ) < near );
			if ( index >= 0 ) {
				return { kind: 'point', index, point };
			}
			const isOnLine = ! this.answer && this.line.some( ( end, i ) => i > 0 && ns.distanceTo( point, this.line[ i - 1 ], end ) < near );
			return { kind: isOnLine ? 'line' : 'sea', point };
		}

		hover( event ) {
			if ( this.view ) {
				this.svg.dataset.on = this.target( event ).kind;
			}
		}

		press( event ) {
			if ( event.button === 0 && this.view ) {
				this.held = { ...this.target( event ), x: event.clientX, y: event.clientY, middle: this.middle, hasMoved: false };
				this.svg.setPointerCapture( event.pointerId );
			}
		}

		drag( event ) {
			const { held } = this;
			const dx = event.clientX - held.x;
			const dy = event.clientY - held.y;
			if ( ! held.hasMoved && Math.hypot( dx, dy ) < DRAG ) {
				return;
			}
			if ( held.kind === 'sea' ) {
				this.isFitted = false;
				this.middle = [ held.middle[ 0 ] - dx * this.unit, held.middle[ 1 ] - dy * this.unit ];
			} else {
				if ( held.kind === 'line' && ! held.hasMoved ) {
					held.index = this.through.length;
					this.setThrough( [ ...this.through, held.point ] );
				}
				const point = this.pointAt( event );
				point.isNew = held.kind === 'line';
				this.through[ held.index ] = point;
			}
			held.hasMoved = true;
			this.show();
		}

		release( event ) {
			const { held } = this;
			this.held = null;
			if ( ! held ) {
				return;
			}
			const point = this.pointAt( event );
			if ( ! held.hasMoved && this.answer ) {
				const { answer } = this;
				this.ask( '' );
				answer( point );
			} else if ( held.kind === 'point' ) {
				if ( held.hasMoved ) {
					this.on.move( held.index, point );
				} else {
					this.on.remove( held.index );
				}
			} else if ( held.kind === 'line' && held.hasMoved ) {
				this.on.lead( held.point, point );
			}
		}
	};
}( window.relevantFjordKart ) );
