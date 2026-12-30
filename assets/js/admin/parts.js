/**
 * Innstillinger → Utseende: shows one part of the form at a time (Kart, Tekst,
 * Knapp, Turer). All of them are saved together. Without this file they all show.
 */
( function () {
	'use strict';

	const list = document.querySelector( '.fjka-parts' );
	if ( ! list ) {
		return;
	}
	const STORED = 'relevantFjordKartPart';
	const form = list.closest( 'form' );
	const preview = document.querySelector( '.fjka-preview' );
	const tabs = [ ...list.querySelectorAll( '[role="tab"]' ) ];
	const panel = ( tab ) => document.getElementById( tab.getAttribute( 'aria-controls' ) );

	/** The part opens again after saving. The browser may not allow storage. */
	function stored( value ) {
		try {
			return value ? sessionStorage.setItem( STORED, value ) : sessionStorage.getItem( STORED );
		} catch ( refused ) {
			return null;
		}
	}

	/** Brings the button into the preview, where that scrolls by itself. */
	function showSubject( tab ) {
		const button = preview.querySelector( '.fjk-card.is-active .fjk-button' );
		const isButton = tab.id === 'fjka-tab-knapp';
		preview.scrollTop = isButton && button ? button.getBoundingClientRect().bottom - preview.getBoundingClientRect().bottom + preview.scrollTop + 40 : 0;
	}

	function show( tab ) {
		tabs.forEach( ( each ) => {
			const isShown = each === tab;
			each.setAttribute( 'aria-selected', isShown );
			each.tabIndex = isShown ? 0 : -1;
			panel( each ).hidden = ! isShown;
		} );
		stored( tab.id );
		showSubject( tab );
	}

	tabs.forEach( ( tab ) => tab.addEventListener( 'click', () => show( tab ) ) );
	list.addEventListener( 'keydown', ( event ) => {
		const step = { ArrowRight: 1, ArrowLeft: -1 }[ event.key ];
		if ( step ) {
			const shown = tabs.findIndex( ( tab ) => tab.tabIndex === 0 );
			const next = tabs[ ( shown + step + tabs.length ) % tabs.length ];
			show( next );
			next.focus();
		}
	} );

	// A wrong value in a part not shown would stop the form without a word.
	form.addEventListener( 'invalid', ( event ) => {
		if ( ! form.querySelector( '[role="tabpanel"]:not([hidden]) :invalid' ) ) {
			show( tabs.find( ( tab ) => panel( tab ).contains( event.target ) ) );
		}
	}, true );

	list.hidden = false;
	show( tabs.find( ( tab ) => tab.id === stored() ) || tabs[ 0 ] );
}() );
