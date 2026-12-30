/**
 * Finds the way by water between places in the map, and draws it as a line.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const CELLS = 4; // Cells per unit of the map.
	const FAR = 5; // From here on (in cells) the shore is far enough away.
	const COST = [ 60, 2.6, 1.9, 1.4, 1.15, 1 ]; // Per cell, by the distance to the shore.
	const REACH = 160; // How far from a place on land the water is looked for.
	const DIAGONAL = Math.SQRT2;
	const STEPS = [ [ 1, 0, 1 ], [ -1, 0, 1 ], [ 0, 1, 1 ], [ 0, -1, 1 ], [ 1, 1, DIAGONAL ], [ 1, -1, DIAGONAL ], [ -1, 1, DIAGONAL ], [ -1, -1, DIAGONAL ] ];

	const round = ( number ) => Math.round( number * 10 ) / 10;

	/** @return {Array[]} The points of every part of a path "M x y l dx dy ...". */
	ns.parsePath = ( path ) => path.split( 'M' ).slice( 1 ).map( ( part ) => {
		const numbers = ( part.match( /-?\d*\.?\d+/g ) || [] ).map( Number );
		let [ x, y ] = numbers;
		const points = [ [ x, y ] ];
		for ( let i = 2; i + 1 < numbers.length; i += 2 ) {
			x += numbers[ i ];
			y += numbers[ i + 1 ];
			points.push( [ x, y ] );
		}
		return points;
	} );

	/** The other way round. */
	function toPath( points ) {
		let [ x, y ] = points[ 0 ].map( round );
		const steps = [];
		points.slice( 1 ).forEach( ( point ) => {
			const dx = round( point[ 0 ] - x );
			const dy = round( point[ 1 ] - y );
			if ( dx || dy ) {
				steps.push( `${ dx } ${ dy }` );
				x = round( x + dx );
				y = round( y + dy );
			}
		} );
		return steps.length ? `M${ round( points[ 0 ][ 0 ] ) } ${ round( points[ 0 ][ 1 ] ) }l${ steps.join( ' ' ) }` : '';
	}

	/** Rounds the corners. */
	function soften( points ) {
		const soft = [ points[ 0 ] ];
		for ( let i = 1; i < points.length; i++ ) {
			const [ [ ax, ay ], [ bx, by ] ] = [ points[ i - 1 ], points[ i ] ];
			const cut = Math.min( 0.25, 11 / ( Math.hypot( bx - ax, by - ay ) || 1 ) );
			soft.push( [ ax + ( bx - ax ) * cut, ay + ( by - ay ) * cut ], [ bx - ( bx - ax ) * cut, by - ( by - ay ) * cut ] );
		}
		soft.push( points[ points.length - 1 ] );
		return soft;
	}

	/** Cells to look at next, the cheapest first. */
	class Queue {
		constructor() {
			this.keys = [];
			this.cells = [];
		}

		push( key, cell ) {
			let i = this.keys.length;
			while ( i ) {
				const parent = ( i - 1 ) >> 1;
				if ( this.keys[ parent ] <= key ) {
					break;
				}
				this.keys[ i ] = this.keys[ parent ];
				this.cells[ i ] = this.cells[ parent ];
				i = parent;
			}
			this.keys[ i ] = key;
			this.cells[ i ] = cell;
		}

		pop() {
			const first = this.cells[ 0 ];
			const key = this.keys.pop();
			const cell = this.cells.pop();
			const count = this.keys.length;
			let i = 0;
			while ( count ) {
				let child = 2 * i + 1;
				if ( child + 1 < count && this.keys[ child + 1 ] < this.keys[ child ] ) {
					child++;
				}
				if ( child >= count || this.keys[ child ] >= key ) {
					this.keys[ i ] = key;
					this.cells[ i ] = cell;
					break;
				}
				this.keys[ i ] = this.keys[ child ];
				this.cells[ i ] = this.cells[ child ];
				i = child;
			}
			return first;
		}
	}

	ns.RouteFinder = class {
		constructor() {
			this.top = data.top || 0;
			this.w = data.w * CELLS;
			this.h = Math.floor( ( data.h - this.top ) * CELLS );
			this.legs = new Map();
		}

		/** Reads the map, the first time a route is asked for. */
		prepare() {
			if ( this.shore ) {
				return;
			}
			const land = new Uint8Array( this.w * this.h );
			this.fillLand( land );
			this.openRoutes( land );
			this.measureShore( land );
			this.findSea( land );
			this.cost = new Float32Array( land.length ).fill( Infinity );
			this.from = new Uint8Array( land.length );
			this.isDone = new Uint8Array( land.length );
		}

		fillLand( land ) {
			ns.parsePath( data.land ).forEach( ( points ) => {
				const rows = new Map();
				points.forEach( ( [ x1, y1 ], i ) => {
					const [ x2, y2 ] = points[ ( i + 1 ) % points.length ];
					const [ ax, ay, bx, by ] = [ x1 * CELLS, ( y1 - this.top ) * CELLS, x2 * CELLS, ( y2 - this.top ) * CELLS ];
					const last = Math.min( this.h - 1, Math.ceil( Math.max( ay, by ) - 0.5 ) - 1 );
					for ( let y = Math.max( 0, Math.ceil( Math.min( ay, by ) - 0.5 ) ); y <= last; y++ ) {
						const crossing = ax + ( y + 0.5 - ay ) * ( bx - ax ) / ( by - ay );
						rows.set( y, [ ...( rows.get( y ) || [] ), crossing ] );
					}
				} );
				rows.forEach( ( crossings, y ) => {
					crossings.sort( ( a, b ) => a - b );
					for ( let i = 0; i + 1 < crossings.length; i += 2 ) {
						const start = Math.max( 0, Math.ceil( crossings[ i ] - 0.5 ) );
						const end = Math.min( this.w - 1, Math.floor( crossings[ i + 1 ] - 0.5 ) );
						if ( end >= start ) {
							land.fill( 1, y * this.w + start, y * this.w + end + 1 );
						}
					}
				} );
			} );
		}

		/** Where a route already goes there is water, also in canals too narrow for the map. */
		openRoutes( land ) {
			Object.values( data.routes ).forEach( ( route ) => ns.parsePath( route ).forEach( ( points ) => {
				for ( let i = 1; i < points.length; i++ ) {
					const [ a, b ] = [ this.cellAt( points[ i - 1 ] ), this.cellAt( points[ i ] ) ];
					this.along( a, b, ( x, y ) => {
						for ( let row = Math.max( 0, y - 1 ); row <= Math.min( this.h - 1, y + 1 ); row++ ) {
							land.fill( 0, row * this.w + Math.max( 0, x - 1 ), row * this.w + Math.min( this.w, x + 2 ) );
						}
					} );
				}
			} ) );
		}

		/** The distance from every cell to the shore, up to FAR. */
		measureShore( land ) {
			const { w, h } = this;
			const shore = land.map( ( isLand ) => ( isLand ? 0 : FAR ) );
			for ( let y = 1; y < h; y++ ) {
				for ( let i = y * w + 1; i < ( y + 1 ) * w - 1; i++ ) {
					shore[ i ] = Math.min( shore[ i ], shore[ i - 1 ] + 1, shore[ i - w ] + 1, shore[ i - w - 1 ] + 1, shore[ i - w + 1 ] + 1 );
				}
			}
			for ( let y = h - 2; y >= 0; y-- ) {
				for ( let i = ( y + 1 ) * w - 2; i > y * w; i-- ) {
					shore[ i ] = Math.min( shore[ i ], shore[ i + 1 ] + 1, shore[ i + w ] + 1, shore[ i + w - 1 ] + 1, shore[ i + w + 1 ] + 1 );
				}
			}
			this.shore = shore;
		}

		/** All water that hangs together with the ocean in the west: not the lakes. */
		findSea( land ) {
			const { w, h } = this;
			const sea = new Uint8Array( land.length );
			const next = [];
			const visit = ( cell ) => {
				if ( ! land[ cell ] && ! sea[ cell ] ) {
					sea[ cell ] = 1;
					next.push( cell );
				}
			};
			for ( let y = 0; y < h; y++ ) {
				visit( y * w );
			}
			while ( next.length ) {
				const cell = next.pop();
				const x = cell % w;
				if ( x > 0 ) {
					visit( cell - 1 );
				}
				if ( x < w - 1 ) {
					visit( cell + 1 );
				}
				if ( cell >= w ) {
					visit( cell - w );
				}
				if ( cell < land.length - w ) {
					visit( cell + w );
				}
			}
			this.sea = sea;
		}

		cellAt( [ x, y ] ) {
			return [ ns.clamp( Math.floor( x * CELLS ), 0, this.w - 1 ), ns.clamp( Math.floor( ( y - this.top ) * CELLS ), 0, this.h - 1 ) ];
		}

		pointOf( [ x, y ] ) {
			return [ ( x + 0.5 ) / CELLS, ( y + 0.5 ) / CELLS + this.top ];
		}

		along( [ ax, ay ], [ bx, by ], visit ) {
			const count = Math.ceil( Math.hypot( bx - ax, by - ay ) * 2 ) || 1;
			for ( let i = 0; i <= count; i++ ) {
				visit( Math.round( ax + ( bx - ax ) * i / count ), Math.round( ay + ( by - ay ) * i / count ) );
			}
		}

		/** @return {number[]|null} The cell in the sea nearest to a point, a little out from the shore. */
		seaAt( point ) {
			const [ x, y ] = this.cellAt( point );
			let best = null;
			let least = Infinity;
			for ( let r = 0; r <= REACH && r * r <= least + 12; r++ ) {
				for ( let dy = -r; dy <= r; dy++ ) {
					// Only the edge of the square: the inside has been looked at.
					const step = Math.abs( dy ) === r ? 1 : 2 * r;
					for ( let dx = -r; dx <= r; dx += step ) {
						const [ sx, sy ] = [ x + dx, y + dy ];
						const cell = sy * this.w + sx;
						if ( sx >= 0 && sy >= 0 && sx < this.w && sy < this.h && this.sea[ cell ] ) {
							const distance = dx * dx + dy * dy - Math.min( 3, this.shore[ cell ] ) * 4;
							if ( distance < least ) {
								least = distance;
								best = [ sx, sy ];
							}
						}
					}
				}
			}
			return best;
		}

		/** A*: the cheapest way, where water near the shore costs more. */
		search( [ ax, ay ], [ bx, by ] ) {
			const { w, h, cost, from, isDone } = this;
			const [ start, end ] = [ ay * w + ax, by * w + bx ];
			const queue = new Queue();
			const touched = [ start ];
			const left = ( x, y ) => {
				const [ dx, dy ] = [ Math.abs( x - bx ), Math.abs( y - by ) ];
				return Math.max( dx, dy ) + ( DIAGONAL - 1 ) * Math.min( dx, dy );
			};
			cost[ start ] = 0;
			queue.push( left( ax, ay ), start );
			while ( queue.keys.length && ! isDone[ end ] ) {
				const cell = queue.pop();
				if ( isDone[ cell ] ) {
					continue;
				}
				isDone[ cell ] = 1;
				const x = cell % w;
				const y = ( cell - x ) / w;
				for ( let i = 0; i < STEPS.length; i++ ) {
					const nx = x + STEPS[ i ][ 0 ];
					const ny = y + STEPS[ i ][ 1 ];
					if ( nx < 0 || ny < 0 || nx >= w || ny >= h ) {
						continue;
					}
					const next = ny * w + nx;
					const price = cost[ cell ] + STEPS[ i ][ 2 ] * COST[ this.shore[ next ] ];
					// Compared as stored, in 32 bits.
					if ( ! isDone[ next ] && Math.fround( price ) < cost[ next ] ) {
						if ( cost[ next ] === Infinity ) {
							touched.push( next );
						}
						cost[ next ] = price;
						from[ next ] = i;
						queue.push( price + left( nx, ny ), next );
					}
				}
			}
			const way = [ [ bx, by ] ];
			for ( let [ x, y ] = [ bx, by ]; x !== ax || y !== ay; ) {
				const [ dx, dy ] = STEPS[ from[ y * w + x ] ];
				x -= dx;
				y -= dy;
				way.push( [ x, y ] );
			}
			touched.forEach( ( cell ) => {
				cost[ cell ] = Infinity;
				isDone[ cell ] = 0;
			} );
			return way.reverse();
		}

		/** Straight lines instead of steps, but no nearer to the shore than the way itself. */
		straighten( way ) {
			const shoreAt = ( [ x, y ] ) => this.shore[ y * this.w + x ];
			const straight = [ way[ 0 ] ];
			let i = 0;
			while ( i < way.length - 1 ) {
				let reached = i + 1;
				let least = shoreAt( way[ i ] );
				for ( let j = i + 1; j < Math.min( way.length, i + 400 ); j++ ) {
					least = Math.min( least, shoreAt( way[ j ] ) );
					let nearest = FAR;
					this.along( way[ i ], way[ j ], ( x, y ) => {
						nearest = Math.min( nearest, shoreAt( [ x, y ] ) );
					} );
					if ( nearest >= ns.clamp( least, 1, 3 ) ) {
						reached = j;
					}
				}
				straight.push( way[ reached ] );
				i = reached;
			}
			return straight;
		}

		leg( a, b ) {
			const key = `${ a }>${ b }`;
			const back = this.legs.get( `${ b }>${ a }` );
			if ( back ) {
				return [ ...back ].reverse();
			}
			if ( ! this.legs.has( key ) ) {
				this.legs.set( key, this.straighten( this.search( a, b ) ) );
			}
			return this.legs.get( key );
		}

		/** @return {number[]} The cell the line goes through for a point. */
		nearSea( point ) {
			this.prepare();
			return this.seaAt( point );
		}

		/** @return {Array[]} The way between two cells, in the map's units. */
		legPoints( a, b ) {
			return a && b && `${ a }` !== `${ b }` ? this.leg( a, b ).map( ( cell ) => this.pointOf( cell ) ) : [];
		}

		/**
		 * @param {Array[]}  points  To go through, in the map's units.
		 * @param {Function} isStale Whether another route has been asked for since.
		 * @return {Promise<string|null>} The path, '' when there is none, null when stale.
		 */
		async route( points, isStale ) {
			// The page gets to draw in between.
			const pause = () => new Promise( ( resolve ) => setTimeout( resolve, 15 ) );
			await pause();
			if ( isStale() ) {
				return null;
			}
			this.prepare();
			const cells = points.map( ( point ) => this.seaAt( point ) ).filter( Boolean );
			let way = [];
			for ( let i = 1; i < cells.length; i++ ) {
				if ( `${ cells[ i ] }` === `${ cells[ i - 1 ] }` ) {
					continue;
				}
				const leg = this.leg( cells[ i - 1 ], cells[ i ] );
				way.push( ...( way.length ? leg.slice( 1 ) : leg ) );
				await pause();
				if ( isStale() ) {
					return null;
				}
			}
			if ( way.length < 2 ) {
				return '';
			}
			for ( let i = 0; i < 3; i++ ) {
				way = soften( way );
			}
			return toPath( way.map( ( cell ) => this.pointOf( cell ) ) );
		}
	};
}( window.relevantFjordKart ) );
