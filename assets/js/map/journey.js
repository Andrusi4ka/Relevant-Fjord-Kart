/**
 * The boat and the line it leaves behind.
 */
( function ( ns ) {
	'use strict';

	const WAIT = 350; // The map moves first, ms.
	const TIME = 2600;
	const ease = ( t ) => ( t < 0.5 ? 2 * t * t : 1 - ( 2 - 2 * t ) ** 2 / 2 );

	ns.Journey = class {
		constructor( course, boat ) {
			this.course = course;
			this.boat = boat;
		}

		/** @param {string} route Path, '' for none. */
		start( route ) {
			this.course.setAttribute( 'd', route );
			this.boat.style.display = route ? '' : 'none';
			this.length = route ? this.course.getTotalLength() : 0;
		}

		/** @return {boolean} Whether the boat has arrived. */
		show( elapsed ) {
			const part = this.length ? ns.clamp( ( elapsed - WAIT ) / TIME, 0, 1 ) : 1;
			if ( this.length ) {
				this.draw( this.length * ease( part ), part === 1 );
			}
			return part === 1;
		}

		draw( distance, isDone ) {
			const point = this.course.getPointAtLength( distance );
			this.boat.setAttribute( 'cx', point.x );
			this.boat.setAttribute( 'cy', point.y );
			this.course.setAttribute( 'stroke-dasharray', isDone ? 'none' : `${ distance } ${ this.length }` );
		}

		scale( unit ) {
			this.course.setAttribute( 'stroke-width', 3.5 * unit );
			this.boat.setAttribute( 'r', 7 * unit );
			this.boat.setAttribute( 'stroke-width', 3 * unit );
		}
	};
}( window.relevantFjordKart ) );
