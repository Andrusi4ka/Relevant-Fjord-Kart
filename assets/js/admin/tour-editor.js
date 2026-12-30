/**
 * The editor of a tour: keeps the stops, the map and the hidden fields in step,
 * and shows which steps are done.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const field = ( name ) => document.querySelector( `[name="fjk_${ name }"]` );
	const toList = ( text ) => text.split( /\r?\n/ ).map( ( name ) => name.trim() ).filter( Boolean );
	const toSaved = ( point ) => ns.toDegrees( ...point ).map( ( number ) => Number( number.toFixed( 5 ) ) );

	class TourEditor {
		constructor( root ) {
			this.names = field( 'stopp' );
			this.saved = field( 'punkter' );
			this.line = field( 'linje' );
			this.route = field( 'rute' );
			this.status = root.querySelector( '.fjka-route-status' );
			this.clear = root.querySelector( '[data-no-line]' );
			this.finder = new ns.RouteFinder();
			this.asked = 0;
			this.places = new Map( JSON.parse( root.dataset.places ).map( ( place ) => [ place.n.toLowerCase(), place ] ) );
			const stops = this.readStops();
			this.map = new ns.TourEditorMap( root.querySelector( '.fjka-map' ), {
				lead: ( pressed, dropped ) => this.lead( pressed, dropped ),
				move: ( index, dropped ) => this.setThrough( index, [ toSaved( dropped ) ] ),
				remove: ( index ) => this.setThrough( index, [] ),
			} );
			this.stops = new ns.TourStops( root, this.places, stops, {
				change: ( list ) => this.change( list ),
				place: ( name, then ) => this.askPlace( name, then ),
				look: ( stop ) => this.look( stop ),
			} );
			this.remember();
			root.querySelector( '[data-redraw]' ).addEventListener( 'click', () => {
				this.stops.stops.forEach( ( stop ) => {
					stop.v = [];
				} );
				this.redraw();
			} );
			this.clear.addEventListener( 'click', () => this.removeLine() );
			this.showStops();
			this.showLine();
			this.map.fit();
		}

		/** The list of names decides; the points on the way come along when they fit it. */
		readStops() {
			const names = toList( this.names.value );
			let saved = [];
			try {
				saved = JSON.parse( this.saved.value || '[]' );
			} catch {
				// Then only the names.
			}
			const isSame = saved.length === names.length && saved.every( ( stop, index ) => stop.n === names[ index ] );
			// A place this site no longer knows: as it was in this tour.
			saved.filter( ( stop ) => stop.a && ! this.places.has( stop.n.toLowerCase() ) ).forEach( ( stop ) => this.addPlace( stop.n, [ stop.a, stop.o ] ) );
			return isSame ? saved.map( ( stop ) => ( { n: stop.n, v: stop.v || [] } ) ) : names.map( ( name ) => ( { n: name, v: [] } ) );
		}

		addPlace( name, [ lat, lon ] ) {
			const key = name.toLowerCase();
			this.places.set( key, { n: name, b: false, ...this.places.get( key ), a: lat, o: lon, e: true, ny: 1 } );
		}

		pointOf( stop ) {
			const place = this.places.get( stop.n.toLowerCase() );
			const point = place && ns.toPoint( place.a, place.o );
			return point && ns.isInside( point ) ? point : null;
		}

		/** Into the fields that are saved. */
		remember() {
			const { stops } = this.stops;
			this.names.value = stops.map( ( stop ) => stop.n ).join( '\n' );
			this.saved.value = stops.length ? JSON.stringify( stops.map( ( stop ) => {
				const place = this.places.get( stop.n.toLowerCase() );
				return {
					n: stop.n,
					...( place ? { a: place.a, o: place.o } : {} ),
					...( place?.ny ? { ny: 1 } : {} ),
					...( stop.v.length ? { v: stop.v } : {} ),
				};
			} ) ) : '';
			ns.showSteps?.();
		}

		change( stops ) {
			// The points on the way belong between two stops: gone when those are parted.
			stops.forEach( ( stop, index ) => {
				const next = stops[ index + 1 ];
				if ( stop.next !== undefined && stop.next !== next ) {
					stop.v = [];
				}
			} );
			this.showStops();
			this.redraw();
		}

		showStops() {
			const { stops } = this.stops;
			stops.forEach( ( stop, index ) => {
				stop.next = stops[ index + 1 ] || null;
			} );
			this.map.setStops( stops.map( ( stop ) => [ stop.n, this.pointOf( stop ) ] ).filter( ( [ , point ] ) => point ) );
			this.map.setThrough( stops.flatMap( ( stop ) => stop.v.map( ( [ lat, lon ] ) => ns.toPoint( lat, lon ) ) ) );
		}

		showLine() {
			const path = this.line.value || data.routes[ this.route.value ] || '';
			this.map.setLine( path );
			this.map.show();
			this.clear.hidden = ! path;
			this.status.textContent = ns.t( this.message( path ) );
			ns.showSteps?.();
		}

		message( path ) {
			if ( path ) {
				return 'Ruten er tegnet.';
			}
			return this.stops.stops.length < 2 ? 'Legg til minst to stopp, så tegnes ruten.' : 'Ingen rute. Kartet viser bare punktene.';
		}

		/** @return {Object[]} Every point the line goes through: point, stop, at (its place among those after the stop). */
		chain() {
			return this.stops.stops.flatMap( ( stop ) => {
				const point = this.pointOf( stop );
				const through = stop.v.map( ( [ lat, lon ], index ) => ( { point: ns.toPoint( lat, lon ), stop, at: index + 1 } ) );
				return point ? [ { point, stop, at: 0 }, ...through ] : through;
			} );
		}

		async redraw( hasToFit = true ) {
			const asked = ++this.asked;
			this.remember();
			this.showStops();
			this.map.show();
			this.status.textContent = ns.t( 'Tegner ruten …' );
			const path = await this.finder.route( this.chain().map( ( { point } ) => point ), () => asked !== this.asked );
			if ( path === null ) {
				return;
			}
			this.line.value = path;
			this.route.value = '';
			this.showLine();
			if ( hasToFit ) {
				this.map.fit();
			}
		}

		removeLine() {
			this.asked++;
			this.line.value = '';
			this.route.value = '';
			this.stops.stops.forEach( ( stop ) => {
				stop.v = [];
			} );
			this.remember();
			this.showStops();
			this.showLine();
		}

		/** A new point, between the two of the chain whose leg was dragged. */
		lead( pressed, dropped ) {
			const chain = this.chain();
			let nearest = null;
			let least = Infinity;
			for ( let i = 1; i < chain.length; i++ ) {
				const [ a, b ] = [ chain[ i - 1 ].point, chain[ i ].point ].map( ( point ) => this.finder.nearSea( point ) );
				const leg = this.finder.legPoints( a, b );
				const distance = leg.reduce( ( min, end, j ) => ( j ? Math.min( min, ns.distanceTo( pressed, leg[ j - 1 ], end ) ) : min ), Infinity );
				if ( distance < least ) {
					least = distance;
					nearest = chain[ i - 1 ];
				}
			}
			nearest?.stop.v.splice( nearest.at, 0, toSaved( dropped ) );
			this.redraw( false );
		}

		/** @param {number} index Among all the points on the way. */
		setThrough( index, points ) {
			let before = index;
			const stop = this.stops.stops.find( ( { v } ) => {
				if ( before < v.length ) {
					return true;
				}
				before -= v.length;
				return false;
			} );
			stop?.v.splice( before, 1, ...points );
			this.redraw( false );
		}

		askPlace( name, then ) {
			this.map.ask( `${ ns.t( 'Klikk i kartet der stedet ligger' ) }: ${ name }`, ( point ) => {
				this.addPlace( name, toSaved( point ) );
				if ( then ) {
					then();
				} else {
					this.stops.change( this.stops.stops );
				}
			} );
		}

		look( stop ) {
			const point = this.pointOf( stop );
			if ( point ) {
				this.map.look( point );
			}
		}
	}

	/** Beside each heading: done, or what is missing. */
	function watchSteps() {
		const title = document.getElementById( 'title' );
		const marks = Object.fromEntries( [ ...document.querySelectorAll( '.fjka-step' ) ].map( ( step ) => {
			const mark = document.createElement( 'span' );
			step.querySelector( 'h3' ).append( mark );
			return [ step.dataset.step, mark ];
		} ) );
		const missing = {
			text: () => ( ! title.value.trim() && 'Mangler navn' ) || ( ! field( 'tekst' ).value.trim() && 'Mangler beskrivelse' ),
			route: () => ( toList( field( 'stopp' ).value ).length < 2 && 'Mangler stopp' ) || ( ! field( 'linje' ).value && ! field( 'rute' ).value && 'Mangler rute' ),
			image: () => ! ( Number( document.getElementById( '_thumbnail_id' )?.value ) > 0 ) && 'Mangler bilde',
			button: () => ! field( 'lenke' ).value.trim() && 'Uten lenke',
		};
		ns.showSteps = () => Object.entries( marks ).forEach( ( [ step, mark ] ) => {
			const problem = missing[ step ]();
			mark.textContent = ns.t( problem || 'Ferdig' );
			mark.className = problem ? 'fjka-missing' : 'fjka-ready';
		} );
		document.getElementById( 'post' ).addEventListener( 'input', ns.showSteps );
		new MutationObserver( ns.showSteps ).observe( document.getElementById( 'postimagediv' ), { childList: true, subtree: true } );
		ns.showSteps();
	}

	const root = document.querySelector( '.fjka-route' );
	if ( root ) {
		document.documentElement.classList.add( 'fjka-on' );
		new TourEditor( root );
		watchSteps();
	}
}( window.relevantFjordKart ) );
