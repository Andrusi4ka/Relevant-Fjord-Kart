/**
 * Innstillinger → Utseende: shows the colours and the letters in the preview,
 * warns when something becomes hard to read, and puts the defaults back.
 */
( function ( ns ) {
	'use strict';

	const form = document.querySelector( '.fjka-design form' );
	if ( ! form ) {
		return;
	}
	const WHITE = '#ffffff';
	const BLACK = '#000000';
	const { contrast, over, read } = ns.color;
	const shades = JSON.parse( form.dataset.shades );
	const fields = [ ...form.querySelectorAll( '[data-design]' ) ];
	const colors = [ ...form.querySelectorAll( '.fjka-color input' ) ];
	const letters = form.querySelector( '[data-design="case"]' );
	const map = document.querySelector( '.fjka-preview .fjk' );
	const warnings = form.querySelector( '.fjka-warnings' );

	function showInMap() {
		colors.forEach( ( input ) => map?.style.setProperty( `--fjk-${ input.dataset.design }`, input.value ) );
		const isDefault = colors.every( ( input ) => ! input.dataset.default || input.value === input.dataset.default );
		Object.entries( shades ).forEach( ( [ name, shade ] ) => map?.style.setProperty( `--fjk-${ name }`, isDefault ? '' : shade ) );
	}

	/** @return {string} The tabs' background follows the sea until it is chosen. */
	function followed() {
		return map ? read( getComputedStyle( map.querySelector( '.fjk-tabs' ) ).backgroundColor ) : WHITE;
	}

	/** @return {string} White on a dark background chosen for the tabs, as Color::is_dark(). */
	function tabsText( { tabs, deep } ) {
		const isChosen = Boolean( form.querySelector( '[data-design="tabs"]' ).value );
		const seen = over( tabs, WHITE );
		return isChosen && contrast( WHITE, seen ) > contrast( BLACK, seen ) ? WHITE : deep;
	}

	function showInFields() {
		colors.forEach( ( input ) => {
			const field = input.closest( '.fjka-color' );
			input.dataset.shown = input.value || followed();
			field.querySelector( '.fjka-swatch span' ).style.setProperty( '--chosen', input.dataset.shown );
			field.querySelector( 'code' ).textContent = input.value || 'Følger sjøen';
		} );
	}

	function showLetters() {
		map?.classList.toggle( 'fjk-case-normal', letters.value === 'normal' );
		map?.classList.toggle( 'fjk-case-upper', letters.value === 'upper' );
	}

	/** Colours that can be seen through are judged on a white page. */
	function problems( shown ) {
		const { sea, land, deep, text, tabs } = shown;
		const [ seaSeen, landSeen, tabsSeen ] = [ sea, land, tabs ].map( ( color ) => over( color, WHITE ) );
		return [
			[ contrast( text, WHITE ) < 4.5, 'Teksten er vanskelig å lese på hvit bakgrunn. Velg en mørkere farge.' ],
			[ contrast( deep, WHITE ) < 4.5, 'Overskriftene er vanskelige å lese på hvit bakgrunn. Velg en mørkere farge for rute, navn og overskrifter.' ],
			[ contrast( tabsText( shown ), tabsSeen ) < 4.5, 'Navnene i fanene er vanskelige å lese. Velg en annen bakgrunn for fanene.' ],
			[ contrast( deep, landSeen ) < 4.5, 'Navnene er vanskelige å lese på land. Velg farger som er mer ulike.' ],
			[ contrast( deep, seaSeen ) < 3, 'Ruten er vanskelig å se på sjøen. Velg farger som er mer ulike.' ],
			[ contrast( seaSeen, landSeen ) < 1.2, 'Sjø og land er nesten like. Velg farger som er mer ulike.' ],
		].filter( ( [ isProblem ] ) => isProblem ).map( ( [ , message ] ) => message );
	}

	function warn( shown ) {
		warnings.replaceChildren( ...problems( shown ).map( ( message ) => {
			const item = document.createElement( 'li' );
			item.textContent = message;
			return item;
		} ) );
	}

	function update() {
		showInMap();
		showInFields();
		showLetters();
		const shown = Object.fromEntries( colors.map( ( input ) => [ input.dataset.design, input.dataset.shown ] ) );
		map?.style.setProperty( '--fjk-tabs-text', tabsText( shown ) === WHITE ? WHITE : '' );
		warn( shown );
	}

	form.addEventListener( 'input', update );
	form.querySelector( '[data-design-reset]' ).addEventListener( 'click', () => {
		fields.forEach( ( field ) => {
			field.value = field.dataset.default;
		} );
		form.dispatchEvent( new Event( 'input' ) );
	} );
	update();
}( window.relevantFjordKart ) );
