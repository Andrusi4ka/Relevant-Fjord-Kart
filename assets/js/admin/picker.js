/**
 * Places a stop in its editor: a click in the map fills in the coordinates, a
 * drag moves the map, and typed coordinates move the point.
 */
( function ( ns ) {
	'use strict';

	const MAX_ZOOM = 16;
	const DRAG = 5; // px before a click counts as a drag.
	// Google Maps copies both numbers together: "59.9081, 5.0673".
	const PAIR = /^\s*(\d+\.\d+)\s*,\s*(\d+\.\d+)\s*$/;

	class Picker {
		constructor( box ) {
			this.map = new ns.PickerMap( box );
			this.lat = document.getElementById( 'fjk_lat' );
			this.lon = document.getElementById( 'fjk_lon' );
			this.route = document.getElementById( 'fjk_rute' );
			this.status = document.querySelector( '.fjka-status' );
			this.zoomButtons = [ ...box.querySelectorAll( '[data-zoom]' ) ];
			this.zoom = 1;
			this.middle = this.point() || [ ns.data.w / 2, ns.data.h / 2 ];
			this.listenToFields();
			this.listenToMap();
			new ResizeObserver( () => this.draw() ).observe( box );
		}

		/** @return {number[]|null} The stop's place, null when missing or outside. */
		point() {
			const [ lat, lon ] = [ this.lat, this.lon ].map( ( field ) => parseFloat( field.value.replace( ',', '.' ) ) );
			const point = ns.toPoint( lat, lon );
			return ns.isInside( point ) ? point : null;
		}

		draw() {
			const point = this.point();
			this.map.draw( { zoom: this.zoom, middle: this.middle, point, route: this.route.value } );
			this.status.textContent = point ? '' : ns.t( this.problem() );
			this.zoomButtons.forEach( ( button ) => {
				button.disabled = button.dataset.zoom > 0 ? this.zoom >= MAX_ZOOM : this.zoom <= 1;
			} );
		}

		problem() {
			return this.lat.value.trim() || this.lon.value.trim()
				? 'Koordinatene er ugyldige eller ligger utenfor kartet, så punktet vises ikke.'
				: 'Punktet er ikke plassert ennå.';
		}

		listenToFields() {
			const typed = () => {
				this.splitPair();
				this.middle = this.point() || this.middle;
				this.draw();
			};
			this.lat.addEventListener( 'input', typed );
			this.lon.addEventListener( 'input', typed );
			this.route.addEventListener( 'change', () => this.draw() );
			this.zoomButtons.forEach( ( button ) => button.addEventListener( 'click', () => this.zoomBy( button.dataset.zoom > 0 ? 2 : 0.5 ) ) );
		}

		splitPair() {
			const pair = this.lat.value.match( PAIR );
			if ( pair ) {
				this.lat.value = Number( pair[ 1 ] ).toFixed( 5 );
				this.lon.value = Number( pair[ 2 ] ).toFixed( 5 );
			}
		}

		zoomBy( factor ) {
			if ( this.zoom === 1 ) {
				this.middle = this.point() || this.middle;
			}
			this.zoom = ns.clamp( this.zoom * factor, 1, MAX_ZOOM );
			this.draw();
		}

		listenToMap() {
			const { svg } = this.map;
			svg.addEventListener( 'pointerdown', ( event ) => this.press( event ) );
			svg.addEventListener( 'pointermove', ( event ) => this.drag( event ) );
			svg.addEventListener( 'pointerup', ( event ) => this.release( event ) );
			svg.addEventListener( 'pointercancel', () => {
				this.held = null;
			} );
		}

		press( event ) {
			if ( event.button === 0 && this.map.view ) {
				const { x, y, w, h } = this.map.view;
				this.held = { x: event.clientX, y: event.clientY, middle: [ x + w / 2, y + h / 2 ], hasMoved: false };
				this.map.svg.setPointerCapture( event.pointerId );
			}
		}

		drag( event ) {
			if ( ! this.held ) {
				return;
			}
			const dx = event.clientX - this.held.x;
			const dy = event.clientY - this.held.y;
			this.held.hasMoved = this.held.hasMoved || Math.hypot( dx, dy ) >= DRAG;
			if ( this.held.hasMoved ) {
				this.middle = [ this.held.middle[ 0 ] - dx * this.map.unit, this.held.middle[ 1 ] - dy * this.map.unit ];
				this.draw();
			}
		}

		release( event ) {
			const isClick = this.held && ! this.held.hasMoved;
			this.held = null;
			if ( isClick ) {
				const [ lat, lon ] = ns.toDegrees( ...this.map.pointAt( event ) );
				this.lat.value = lat.toFixed( 4 );
				this.lon.value = lon.toFixed( 4 );
				this.draw();
			}
		}
	}

	const box = document.querySelector( '.fjka-map' );
	if ( box ) {
		document.documentElement.classList.add( 'fjka-on' );
		new Picker( box );
	}
}( window.relevantFjordKart ) );
