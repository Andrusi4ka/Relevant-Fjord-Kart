/**
 * The list of stops in the editor of a tour: search, order, remove.
 */
( function ( ns ) {
	'use strict';

	const MOST_FOUND = 8;
	const plain = ( text ) => text.toLowerCase().replace( /ø/g, 'o' ).replace( /æ/g, 'ae' ).normalize( 'NFD' ).replace( /[\u0300-\u036f]/g, '' ).trim();

	function el( tag, properties = {}, ...children ) {
		const node = Object.assign( document.createElement( tag ), properties );
		node.append( ...children );
		return node;
	}

	function button( text, label, action, className = '' ) {
		const node = el( 'button', { type: 'button', className, textContent: text, title: label } );
		node.setAttribute( 'aria-label', label );
		node.addEventListener( 'click', action );
		return node;
	}

	/**
	 * Calls back: change( stops ) when the list is another, place( name ) to
	 * have a place pointed out in the map, look( stop ) to show one.
	 */
	ns.TourStops = class {
		constructor( root, places, stops, on ) {
			Object.assign( this, { places, stops, on } );
			this.pictureUrl = root.dataset.picture;
			this.list = root.querySelector( '.fjka-stop-list' );
			this.input = root.querySelector( '#fjka-search' );
			this.found = root.querySelector( '#fjka-found' );
			this.back = root.querySelector( '.fjka-return' );
			this.back.addEventListener( 'click', () => this.add( this.stops[ 0 ].n ) );
			this.listenToSearch();
			this.listenToDrag();
			this.draw();
		}

		place( name ) {
			return this.places.get( name.toLowerCase() );
		}

		change( stops ) {
			this.stops = stops;
			this.draw();
			this.on.change( stops );
		}

		add( name ) {
			this.change( [ ...this.stops, { n: name, v: [] } ] );
			this.list.lastElementChild.scrollIntoView( { block: 'nearest' } );
		}

		draw() {
			this.list.replaceChildren( ...this.stops.map( ( stop, index ) => this.item( stop, index ) ) );
			const [ first ] = this.stops;
			const isAway = this.stops.length > 1 && first.n !== this.stops[ this.stops.length - 1 ].n;
			this.back.hidden = ! isAway;
			this.back.textContent = isAway ? `↩ ${ ns.t( 'Tilbake til' ) } ${ first.n }` : '';
		}

		item( stop, index ) {
			const place = this.place( stop.n );
			const name = button( stop.n, ns.t( 'Vis i kartet' ), () => this.on.look( stop ), 'fjka-stop-name' );
			name.removeAttribute( 'aria-label' );
			const move = ( to ) => {
				const stops = [ ...this.stops ];
				stops.splice( to, 0, ...stops.splice( index, 1 ) );
				this.change( stops );
				this.list.children[ to ].querySelector( to < index ? '.fjka-up' : '.fjka-down' ).focus();
			};
			const up = button( '↑', `${ ns.t( 'Flytt opp' ) }: ${ stop.n }`, () => move( index - 1 ), 'fjka-up' );
			const down = button( '↓', `${ ns.t( 'Flytt ned' ) }: ${ stop.n }`, () => move( index + 1 ), 'fjka-down' );
			up.disabled = index === 0;
			down.disabled = index === this.stops.length - 1;
			const remove = button( '×', `${ ns.t( 'Fjern' ) }: ${ stop.n }`, () => {
				this.change( this.stops.filter( ( other ) => other !== stop ) );
				this.input.focus();
			}, 'fjka-remove' );
			const grip = el( 'span', { className: 'fjka-grip', textContent: '⠿', title: ns.t( 'Dra for å endre rekkefølgen' ) } );
			grip.setAttribute( 'aria-hidden', 'true' );
			const node = el( 'li', { className: place ? '' : 'is-missing' }, grip, el( 'div', {}, name, this.more( stop, place ) ), up, down, remove );
			node.stop = stop;
			return node;
		}

		/** Under the name: what is missing, and the way to put it right. */
		more( stop, place ) {
			const more = el( 'small' );
			if ( ! place ) {
				more.append( `${ ns.t( 'Uten punkt i kartet.' ) } `, button( ns.t( 'Plasser' ), `${ ns.t( 'Plasser' ) }: ${ stop.n }`, () => this.on.place( stop.n ), 'button-link' ) );
				return more;
			}
			if ( place.b ) {
				more.append( ns.t( 'Har bilde' ) );
			} else {
				const href = place.k || `${ this.pictureUrl }&post_title=${ encodeURIComponent( stop.n ) }`;
				more.append( el( 'a', { href, target: '_blank', rel: 'noopener', textContent: ns.t( 'Legg til bilde' ) } ) );
			}
			if ( place.e ) {
				more.append( ' · ', button( ns.t( 'Flytt punktet' ), `${ ns.t( 'Flytt punktet' ) }: ${ stop.n }`, () => this.on.place( stop.n ), 'button-link' ) );
			}
			return more;
		}

		listenToSearch() {
			const { input, found } = this;
			input.addEventListener( 'input', () => this.search() );
			input.addEventListener( 'focus', () => this.search() );
			input.addEventListener( 'blur', () => this.close() );
			// Keeps the focus in the field, so that the list is still there for the click.
			found.addEventListener( 'pointerdown', ( event ) => event.preventDefault() );
			found.addEventListener( 'mousedown', ( event ) => event.preventDefault() );
			input.addEventListener( 'keydown', ( event ) => {
				const step = { ArrowDown: 1, ArrowUp: -1 }[ event.key ];
				if ( step ) {
					event.preventDefault();
					this.mark( ( this.marked + step + found.children.length ) % found.children.length );
				} else if ( event.key === 'Escape' ) {
					this.close();
				} else if ( event.key === 'Enter' ) {
					// Never saves the tour.
					event.preventDefault();
					found.children[ this.marked ]?.click();
				}
			} );
		}

		search() {
			const typed = this.input.value.trim().replace( /\s+/g, ' ' );
			const wanted = plain( typed );
			if ( ! wanted ) {
				this.close();
				return;
			}
			const names = [ ...this.places.values() ].map( ( place ) => place.n );
			const starts = names.filter( ( name ) => plain( name ).startsWith( wanted ) );
			const others = names.filter( ( name ) => ! starts.includes( name ) && plain( name ).includes( wanted ) );
			const options = [ ...starts, ...others ].slice( 0, MOST_FOUND ).map( ( name ) => this.option( name, () => this.add( name ) ) );
			if ( ! this.place( typed ) ) {
				const isNew = this.option( `+ ${ ns.t( 'Nytt sted' ) }: «${ typed }»`, () => this.on.place( typed, () => this.add( typed ) ) );
				isNew.className = 'is-new';
				options.push( isNew );
			}
			this.found.replaceChildren( ...options );
			this.found.hidden = false;
			this.input.setAttribute( 'aria-expanded', 'true' );
			this.mark( 0 );
		}

		option( text, action ) {
			const node = el( 'li', { textContent: text } );
			node.setAttribute( 'role', 'option' );
			node.addEventListener( 'click', () => {
				this.input.value = '';
				this.close();
				action();
			} );
			return node;
		}

		mark( index ) {
			this.marked = index;
			[ ...this.found.children ].forEach( ( node, i ) => {
				node.id = `fjka-found-${ i }`;
				node.setAttribute( 'aria-selected', i === index );
			} );
			this.input.setAttribute( 'aria-activedescendant', `fjka-found-${ index }` );
			this.found.children[ index ]?.scrollIntoView( { block: 'nearest' } );
		}

		close() {
			this.found.hidden = true;
			this.found.replaceChildren();
			this.input.setAttribute( 'aria-expanded', 'false' );
			this.input.removeAttribute( 'aria-activedescendant' );
		}

		listenToDrag() {
			const { list } = this;
			let held = null;
			list.addEventListener( 'pointerdown', ( event ) => {
				if ( event.button === 0 && event.target.closest( '.fjka-grip' ) ) {
					held = event.target.closest( 'li' );
					held.classList.add( 'is-held' );
					list.setPointerCapture( event.pointerId );
					event.preventDefault();
				}
			} );
			list.addEventListener( 'pointermove', ( event ) => {
				if ( ! held ) {
					return;
				}
				const after = [ ...list.children ].find( ( node ) => {
					const box = node.getBoundingClientRect();
					return node !== held && event.clientY < box.top + box.height / 2;
				} );
				if ( ( after || null ) !== held.nextElementSibling ) {
					list.insertBefore( held, after || null );
				}
			} );
			const drop = () => {
				if ( held ) {
					held = null;
					const stops = [ ...list.children ].map( ( node ) => node.stop );
					if ( stops.some( ( stop, index ) => stop !== this.stops[ index ] ) ) {
						this.change( stops );
					} else {
						this.draw();
					}
				}
			};
			list.addEventListener( 'pointerup', drop );
			list.addEventListener( 'pointercancel', drop );
		}
	};
}( window.relevantFjordKart ) );
