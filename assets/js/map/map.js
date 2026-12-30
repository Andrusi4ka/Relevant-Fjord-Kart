/**
 * The map on a page: choosing a stop moves the map to its route.
 */
( function ( ns ) {
	'use strict';

	const { data } = ns;
	const MOVE = 700; // ms.
	const AROUND = { width: 260, height: 180 }; // Shown around a stop without a route.
	const PORTS = [
		[ 'Leirvik', data.pins.leirvik, 1 ],
		[ 'Bekkjarvik', data.pins.bekkjarvik, 3 ],
		[ 'Skånevik', data.pins.skanevik, 3 ],
	];
	const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const blend = ( from, to, part ) => from + ( to - from ) * part;

	class FjordMap {
		constructor( root ) {
			this.root = root;
			this.box = root.querySelector( '.fjk-chart' );
			this.svg = this.box.querySelector( 'svg' );
			this.tabs = root.querySelector( '.fjk-tabs' );
			this.buttons = [ ...this.tabs.children ];
			this.cards = [ ...root.querySelectorAll( '.fjk-card' ) ];
			this.active = Math.max( 0, this.cards.findIndex( ( card ) => card.classList.contains( 'is-active' ) ) );
			this.run = 0;
			this.view = null;
			this.drawBase();
			this.addLabels();
			root.classList.add( 'fjk-ready' );
			this.select( this.active, true );
			this.watchSize();
		}

		drawBase() {
			this.svg.innerHTML = ns.landPaths( 'fjk' ) + '<path class="fjk-course"/><circle class="fjk-boat"/>';
			const [ shore, , course, boat ] = this.svg.children;
			this.shore = shore;
			this.course = course;
			this.journey = new ns.Journey( course, boat );
		}

		addLabels() {
			this.labels = new ns.Labels( this.root.querySelector( '.fjk-labels' ) );
			this.stops = this.cards.map( ( card, index ) => this.addStop( card, index ) );
			PORTS.forEach( ( [ text, point, rank ] ) => this.labels.add( { className: 'fjk-pin fjk-port', text, point, rank, pin: true } ) );
			data.seas.forEach( ( [ text, ...point ] ) => this.labels.add( { className: 'fjk-sea', text, point, rank: 4 } ) );
			data.lands.forEach( ( [ text, ...point ] ) => this.labels.add( { className: 'fjk-isle', text, point, rank: 5 } ) );
		}

		addStop( card, index ) {
			const { name, lat, lon, route } = card.dataset;
			const choose = () => this.select( index );
			const stop = { point: null, el: null, route: data.routes[ route ] || '' };
			const point = lat && lon ? ns.toPoint( Number( lat ), Number( lon ) ) : null;
			this.buttons[ index ].addEventListener( 'click', choose );
			if ( point && ns.isInside( point ) ) {
				stop.point = point;
				stop.el = this.labels.add( { tag: 'button', className: 'fjk-pin', text: name, point, rank: 2, pin: true } );
				stop.el.type = 'button';
				stop.el.addEventListener( 'click', choose );
			}
			return stop;
		}

		size() {
			return { w: this.box.clientWidth || 1, h: this.box.clientHeight || 1 };
		}

		draw() {
			const size = this.size();
			const unit = this.view.w / size.w;
			this.svg.setAttribute( 'viewBox', `${ this.view.x } ${ this.view.y } ${ this.view.w } ${ unit * size.h }` );
			this.shore.setAttribute( 'stroke-width', 9 * unit );
			this.journey.scale( unit );
			this.labels.place( this.view, size, this.stops[ this.active ].el );
		}

		/** What the chosen stop needs shown: its route, itself, or all of the map. */
		area() {
			const { route, point } = this.stops[ this.active ];
			if ( route ) {
				return this.course.getBBox();
			}
			if ( point ) {
				return { x: point[ 0 ] - AROUND.width / 2, y: point[ 1 ] - AROUND.height / 2, ...AROUND };
			}
			return { x: 0, y: 0, width: data.w, height: data.h };
		}

		target() {
			const size = this.size();
			const area = this.area();
			const margin = Math.min( 90, size.w * 0.13 );
			const byWidth = area.width * size.w / ( size.w - 2 * margin );
			const byHeight = area.height * size.w / Math.max( 1, size.h - 2 * margin );
			const width = Math.min( Math.max( byWidth, byHeight ), ns.fullWidth( size ) );
			return ns.viewAround( [ area.x + area.width / 2, area.y + area.height / 2 ], width, size );
		}

		select( index, isFirst = false ) {
			this.active = index;
			this.mark( isFirst );
			this.journey.start( this.stops[ index ].route );
			this.labels.measure();
			this.animate( isFirst || isStill );
		}

		mark( isFirst ) {
			const isActive = ( index ) => index === this.active;
			this.buttons.forEach( ( button, i ) => button.setAttribute( 'aria-pressed', isActive( i ) ) );
			this.cards.forEach( ( card, i ) => card.classList.toggle( 'is-active', isActive( i ) ) );
			this.stops.forEach( ( stop, i ) => stop.el && stop.el.classList.toggle( 'fjk-on', isActive( i ) ) );
			if ( ! isFirst ) {
				this.tabs.scrollTo( { left: this.buttons[ this.active ].offsetLeft - 24, behavior: isStill ? 'auto' : 'smooth' } );
			}
		}

		animate( isInstant ) {
			const run = ++this.run;
			const to = this.target();
			const from = this.view || to;
			const began = performance.now();
			let hasMoved = false;
			const frame = ( now ) => {
				if ( run !== this.run ) {
					return;
				}
				const elapsed = isInstant ? Infinity : Math.max( 0, now - began );
				hasMoved = hasMoved || this.move( from, to, elapsed );
				const hasArrived = this.journey.show( elapsed );
				if ( ! hasMoved || ! hasArrived ) {
					requestAnimationFrame( frame );
				}
			};
			frame( began );
		}

		/** @return {boolean} Whether the map is where it should be. */
		move( from, to, elapsed ) {
			const part = Math.min( 1, elapsed / MOVE );
			const eased = 1 - ( 1 - part ) ** 3;
			this.view = {
				x: blend( from.x, to.x, eased ),
				y: blend( from.y, to.y, eased ),
				w: blend( from.w, to.w, eased ),
			};
			this.draw();
			return part === 1;
		}

		refit() {
			this.fitted = this.size();
			this.labels.measure();
			this.view = this.target();
			this.draw();
		}

		/** The height changes a little with each text: fit again only for a new size. */
		watchSize() {
			new ResizeObserver( () => {
				const { w, h } = this.size();
				if ( ! this.fitted || w !== this.fitted.w || h !== this.fitted.h ) {
					this.refit();
				}
			} ).observe( this.box );
			if ( document.fonts ) {
				document.fonts.ready.then( () => this.refit() );
			}
		}
	}

	ns.FjordMap = FjordMap;
	ns.PORTS = PORTS;
	ns.isStill = isStill;

	function startAll( scope ) {
		scope.querySelectorAll( '.fjk:not(.fjk-ready):not(.fjk-tours)' ).forEach( ( root ) => new FjordMap( root ) );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', () => startAll( document ) );
	} else {
		startAll( document );
	}
	// The preview in Elementor.
	window.addEventListener( 'elementor/frontend/init', () => {
		if ( window.elementorFrontend ) {
			window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', ( element ) => startAll( element[ 0 ] ) );
		}
	} );
}( window.relevantFjordKart ) );
