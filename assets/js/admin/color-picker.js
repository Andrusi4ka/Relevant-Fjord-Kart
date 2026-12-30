/**
 * Innstillinger → Utseende: a colour's swatch opens Pickr, with opacity, the
 * theme's colours, an eyedropper and Standard. The same as in Relevant Slider.
 */
( function ( ns ) {
	'use strict';

	const form = document.querySelector( '.fjka-design form' );
	if ( ! form ) {
		return;
	}
	const { colors, texts } = JSON.parse( form.dataset.picker );
	const PIPETTE = '<svg viewBox="314 314 380 380" aria-hidden="true" focusable="false" fill="currentColor">' +
		'<rect x="480.78" y="406.64" width="177.31" height="63.87" rx="31.93" ry="31.93" transform="translate(476.9 -274.19) rotate(45)"/>' +
		'<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="20" d="M621.5,373.23c7.35-7.35,19.25-7.35,26.6,0"/>' +
		'<path d="M653.93,354.08c13.82,13.82,13.82,36.32,0,50.15l-194.31,194.31c-8.98,8.98-22.19,12.47-34.48,9.11l-11.21-3.06-57.7,57.7c-2.72,2.72-7.13,2.72-9.84,0-3.08-3.08-3.08-8.1,0-11.17l57.04-57.04-3.06-11.21c-3.37-12.29.13-25.5,9.11-34.48l194.31-194.31c13.82-13.82,36.32-13.82,50.15,0M668.07,339.94h0c-21.66-21.66-56.77-21.66-78.43,0l-194.31,194.31c-14.6,14.6-19.35,35.31-14.26,53.9l-48.82,48.82c-10.9,10.9-10.9,28.56,0,39.46h0c10.53,10.53,27.6,10.53,38.13,0l49.48-49.48c18.59,5.08,39.3.34,53.9-14.26l194.31-194.31c21.66-21.66,21.66-56.77,0-78.43h0Z"/></svg>';

	/** A field: its input keeps the colour, data-shown is what the swatch shows. */
	function choose( field, value ) {
		if ( field.input.value !== value ) {
			field.input.value = value;
			field.input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
		}
	}

	/** Puts the field's colour in the picker, in the format the picker is in. */
	function sync( field ) {
		const format = field.pickr.getColorRepresentation() || 'HEXA';
		field.isSyncing = true;
		field.pickr.setColor( field.input.dataset.shown, true );
		field.pickr.setColorRepresentation( format );
		field.isSyncing = false;
	}

	/** Pickr says "change" for its format buttons too: only a new colour counts. */
	function picked( field, color ) {
		if ( ! color || field.isSyncing ) {
			return;
		}
		const [ red, green, blue, alpha ] = color.toRGBA();
		const value = ns.color.format( [ red, green, blue ], alpha );
		if ( value !== field.input.dataset.shown ) {
			choose( field, value );
		}
	}

	function nameSwatches( app ) {
		const names = Object.values( colors );
		app.querySelectorAll( '.pcr-swatches > button' ).forEach( ( button, i ) => {
			button.title = names[ i ];
			button.setAttribute( 'aria-label', names[ i ] );
		} );
	}

	function addDefault( field, app ) {
		const button = Object.assign( document.createElement( 'input' ), { type: 'button', className: 'pcr-clear', value: ns.t( 'Standard' ) } );
		button.setAttribute( 'aria-label', ns.t( 'Tilbake til standardfargen' ) );
		button.addEventListener( 'click', () => {
			choose( field, field.input.dataset.default );
			sync( field );
		} );
		app.querySelector( '.pcr-interaction' ).append( button );
	}

	/** Takes a colour from the screen and keeps the opacity. Escape changes nothing. */
	async function pickFromScreen( field ) {
		try {
			const { sRGBHex } = await new window.EyeDropper().open();
			const { alpha } = ns.color.parse( field.input.dataset.shown );
			choose( field, ns.color.format( ns.color.parse( sRGBHex ).rgb, alpha ) );
			sync( field );
		} catch ( cancelled ) {
			// Nothing was picked.
		}
	}

	/** Only where the browser has one: Chrome, Edge and Opera. */
	function addPipette( field, app ) {
		if ( ! window.EyeDropper ) {
			return;
		}
		const button = Object.assign( document.createElement( 'button' ), { type: 'button', className: 'fjka-pipette', title: ns.t( 'Hent farge fra skjermen' ), innerHTML: PIPETTE } );
		button.setAttribute( 'aria-label', button.title );
		button.addEventListener( 'click', () => pickFromScreen( field ) );
		const lineBreak = Object.assign( document.createElement( 'span' ), { className: 'fjka-break' } );
		app.querySelector( '.pcr-result' ).after( button, lineBreak );
	}

	function create( field ) {
		return window.Pickr.create( {
			el: field.swatch,
			useAsButton: true,
			theme: 'classic',
			appClass: 'fjka-picker',
			position: 'bottom-start',
			default: field.input.dataset.shown,
			defaultRepresentation: 'HEXA',
			swatches: Object.keys( colors ),
			i18n: { ...texts, 'btn:toggle': field.swatch.getAttribute( 'aria-label' ) },
			components: {
				preview: false,
				opacity: true,
				hue: true,
				interaction: { hex: true, rgba: true, hsla: true, input: true, cancel: true },
			},
		} );
	}

	function start( field ) {
		field.pickr = create( field );
		field.pickr.on( 'init', ( pickr ) => {
			const { app } = pickr.getRoot();
			nameSwatches( app );
			addDefault( field, app );
			addPipette( field, app );
			pickr.show();
		} ).on( 'show', () => {
			field.before = field.input.value;
			sync( field );
			field.swatch.setAttribute( 'aria-expanded', 'true' );
		} ).on( 'hide', () => field.swatch.setAttribute( 'aria-expanded', 'false' )
		).on( 'change', ( color ) => picked( field, color )
		).on( 'cancel', ( pickr ) => {
			choose( field, field.before );
			pickr.hide();
		} );
	}

	// Pickr (loaded after this file) is made on the first click; after that it opens and closes itself.
	form.querySelectorAll( '.fjka-color' ).forEach( ( element ) => {
		const field = { swatch: element.querySelector( '.fjka-swatch' ), input: element.querySelector( 'input' ) };
		field.swatch.addEventListener( 'click', () => start( field ), { once: true } );
	} );
}( window.relevantFjordKart ) );
