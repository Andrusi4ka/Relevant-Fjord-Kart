/**
 * The tours of a harbour: choosing a tour shows its route and stops, choosing
 * a stop marks it in the map and shows its picture.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const SMALLEST = 70; // The least of the map shown for a short tour, in its own units.

	class TourMap extends ns.FjordMap {
		addLabels() {
			this.labels = new ns.Labels( this.root.querySelector( '.fjk-labels' ) );
			this.stops = this.cards.map( ( card, index ) => this.addTour( card, index ) );
			const linked = this.cards.findIndex( ( card ) => card.id && `#${ card.id }` === window.location.hash );
			this.active = linked < 0 ? this.active : linked;
			window.addEventListener( 'hashchange', () => {
				const index = this.cards.findIndex( ( card ) => `#${ card.id }` === window.location.hash );
				if ( index >= 0 ) {
					this.select( index );
				}
			} );
		}

		addTour( card, index ) {
			const image = card.querySelector( 'figure img' );
			const tour = {
				route: card.dataset.line || data.routes[ card.dataset.route ] || '',
				el: null, // The label of the chosen stop.
				point: null,
				chosen: '',
				image,
				own: image && { src: image.getAttribute( 'src' ), srcset: image.getAttribute( 'srcset' ) || '', alt: image.alt },
				caption: card.querySelector( 'figcaption' ),
				buttons: [ ...card.querySelectorAll( '.fjk-stops button' ) ],
				places: new Map(),
			};
			tour.buttons.forEach( ( button ) => {
				const name = button.textContent;
				const { lat, lon } = button.dataset;
				const point = lat && lon ? ns.toPoint( Number( lat ), Number( lon ) ) : null;
				if ( ! tour.places.has( name ) ) {
					tour.places.set( name, { point: point && ns.isInside( point ) ? point : null, src: button.dataset.image } );
				}
				button.classList.toggle( 'has-image', Boolean( button.dataset.image ) );
				button.addEventListener( 'click', () => this.choose( name ) );
			} );
			this.buttons[ index ].addEventListener( 'click', () => this.select( index ) );
			return tour;
		}

		select( index, isFirst = false ) {
			this.active = index;
			this.showStop( '' );
			this.nameTour();
			super.select( index, isFirst );
		}

		/** Only the stops of the chosen tour are in the map. */
		nameTour() {
			const { places } = this.stops[ this.active ];
			this.labels.layer.replaceChildren();
			this.labels.items = [];
			this.pins = new Map();
			let rank = 1;
			places.forEach( ( { point }, name ) => {
				if ( point ) {
					const el = this.labels.add( { tag: 'button', className: 'fjk-pin', text: name, point, rank, pin: true } );
					el.type = 'button';
					el.title = name;
					el.addEventListener( 'click', () => this.choose( name ) );
					this.pins.set( name, el );
					rank = 2;
				}
			} );
			const isFree = ( [ text ] ) => ! places.has( text );
			ns.PORTS.filter( isFree ).forEach( ( [ text, point, portRank ] ) => this.labels.add( { className: 'fjk-pin fjk-port', text, point, rank: portRank + 2, pin: true } ) );
			data.seas.filter( isFree ).forEach( ( [ text, ...point ] ) => this.labels.add( { className: 'fjk-sea', text, point, rank: 6 } ) );
			data.lands.filter( isFree ).forEach( ( [ text, ...point ] ) => this.labels.add( { className: 'fjk-isle', text, point, rank: 7 } ) );
		}

		/** The same stop once more: back to the tour. */
		choose( name ) {
			this.showStop( this.stops[ this.active ].chosen === name ? '' : name );
			this.labels.measure();
			this.draw();
		}

		showStop( name ) {
			const tour = this.stops[ this.active ];
			const place = tour.places.get( name );
			tour.chosen = name;
			tour.el = ( name && this.pins.get( name ) ) || null;
			tour.buttons.forEach( ( button ) => button.setAttribute( 'aria-pressed', button.textContent === name ) );
			( this.pins || [] ).forEach( ( el, each ) => el.classList.toggle( 'fjk-on', each === name ) );
			this.showImage( tour, name, place ? place.src : '' );
		}

		showImage( { image, own, caption }, name, src ) {
			if ( ! image ) {
				return;
			}
			const shown = src ? { src, srcset: '', alt: name } : own;
			if ( image.getAttribute( 'src' ) !== shown.src ) {
				image.srcset = shown.srcset;
				image.src = shown.src;
				image.alt = shown.alt;
			}
			caption.hidden = ! src;
			caption.textContent = src ? name : '';
		}

		/** The route and every stop. */
		area() {
			const points = [ ...this.stops[ this.active ].places.values() ].map( ( { point } ) => point ).filter( Boolean );
			if ( this.stops[ this.active ].route ) {
				const { x, y, width, height } = this.course.getBBox();
				points.push( [ x, y ], [ x + width, y + height ] );
			}
			if ( ! points.length ) {
				return { x: 0, y: data.top || 0, width: data.w, height: data.h - ( data.top || 0 ) };
			}
			const [ left, upper ] = [ 0, 1 ].map( ( i ) => Math.min( ...points.map( ( point ) => point[ i ] ) ) );
			const [ right, lower ] = [ 0, 1 ].map( ( i ) => Math.max( ...points.map( ( point ) => point[ i ] ) ) );
			const width = Math.max( SMALLEST, right - left );
			const height = lower - upper;
			return { x: ( left + right - width ) / 2, y: upper, width, height };
		}
	}

	function startAll() {
		document.querySelectorAll( '.fjk-tours:not(.fjk-ready)' ).forEach( ( root ) => new TourMap( root ) );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', startAll );
	} else {
		startAll();
	}
}( window.relevantFjordKart ) );
