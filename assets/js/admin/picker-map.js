/**
 * Draws the map in a stop's editor: the stop, its route and the other stops.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const SVG = 'http://www.w3.org/2000/svg';
	const overlaps = ( a, b ) => a[ 0 ] < b[ 2 ] && a[ 2 ] > b[ 0 ] && a[ 1 ] < b[ 3 ] && a[ 3 ] > b[ 1 ];

	function create( tag, attributes ) {
		const el = document.createElementNS( SVG, tag );
		Object.entries( attributes ).forEach( ( [ name, value ] ) => el.setAttribute( name, value ) );
		return el;
	}

	ns.PickerMap = class {
		constructor( box ) {
			this.box = box;
			this.svg = box.querySelector( 'svg' );
			this.svg.innerHTML = ns.landPaths( 'fjka' ) + '<path class="fjka-course"/><g></g><circle class="fjka-pin"/>';
			[ this.shore, , this.course, this.marks, this.pin ] = this.svg.children;
			// The stops first: their names win over those of the islands.
			this.names = [
				...JSON.parse( box.dataset.others ).map( ( [ name, lat, lon ] ) => this.addName( name, ns.toPoint( lat, lon ), true ) ),
				...data.lands.map( ( [ name, ...point ] ) => this.addName( name, point, false ) ),
			];
		}

		addName( name, point, hasDot ) {
			const text = create( 'text', { class: hasDot ? 'fjka-other' : 'fjka-isle' } );
			const dot = hasDot ? create( 'circle', { cx: point[ 0 ], cy: point[ 1 ] } ) : null;
			text.textContent = name;
			this.marks.append( ...( dot ? [ dot, text ] : [ text ] ) );
			return { text, dot, point };
		}

		size() {
			return { w: this.box.clientWidth, h: this.box.clientHeight };
		}

		/**
		 * @param {Object} state zoom, middle, point (null for none), route.
		 */
		draw( { zoom, middle, point, route } ) {
			const size = this.size();
			if ( ! size.w || ! size.h ) {
				return;
			}
			this.view = ns.viewAround( middle, ns.fullWidth( size ) / zoom, size );
			this.unit = this.view.w / size.w;
			this.svg.setAttribute( 'viewBox', `${ this.view.x } ${ this.view.y } ${ this.view.w } ${ this.view.h }` );
			this.shore.setAttribute( 'stroke-width', 8 * this.unit );
			this.course.setAttribute( 'stroke-width', 3 * this.unit );
			this.course.setAttribute( 'd', data.routes[ route ] || '' );
			this.drawPin( point );
			this.drawNames( point );
		}

		drawPin( point ) {
			this.pin.style.display = point ? '' : 'none';
			if ( point ) {
				this.pin.setAttribute( 'cx', point[ 0 ] );
				this.pin.setAttribute( 'cy', point[ 1 ] );
				this.pin.setAttribute( 'r', 8 * this.unit );
				this.pin.setAttribute( 'stroke-width', 4 * this.unit );
			}
		}

		drawNames( point ) {
			const reach = 12 * this.unit;
			const taken = point ? [ [ point[ 0 ] - reach, point[ 1 ] - reach, point[ 0 ] + reach, point[ 1 ] + reach ] ] : [];
			this.names.forEach( ( name ) => {
				const box = this.drawName( name );
				const isHidden = box[ 0 ] < this.view.x || box[ 2 ] > this.view.x + this.view.w || taken.some( ( other ) => overlaps( box, other ) );
				name.text.style.display = isHidden ? 'none' : '';
				if ( ! isHidden ) {
					taken.push( box );
				}
			} );
		}

		/** @return {number[]} The box its text takes. */
		drawName( { text, dot, point } ) {
			const { unit } = this;
			text.style.display = '';
			text.setAttribute( 'font-size', 13 * unit );
			text.setAttribute( 'stroke-width', 3 * unit );
			if ( dot ) {
				dot.setAttribute( 'r', 4.5 * unit );
				dot.setAttribute( 'stroke-width', 2 * unit );
			}
			const length = text.getComputedTextLength();
			const left = dot ? this.besideDot( point[ 0 ], length ) : point[ 0 ] - length / 2;
			text.setAttribute( 'x', left );
			text.setAttribute( 'y', point[ 1 ] + 4.5 * unit );
			return [ left, point[ 1 ] - 9 * unit, left + length, point[ 1 ] + 9 * unit ];
		}

		besideDot( x, length ) {
			const gap = 9 * this.unit;
			const hasRoom = x + gap + length < this.view.x + this.view.w;
			return hasRoom ? x + gap : x - gap - length;
		}

		/** @return {number[]} Where in the map a pointer is. */
		pointAt( event ) {
			const box = this.svg.getBoundingClientRect();
			return [ this.view.x + ( event.clientX - box.left ) * this.unit, this.view.y + ( event.clientY - box.top ) * this.unit ];
		}
	};
}( window.relevantFjordKart ) );
