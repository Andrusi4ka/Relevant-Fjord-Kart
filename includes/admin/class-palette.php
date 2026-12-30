<?php
/**
 * The ready colours in the colour picker: the theme's, then black, greys and
 * white. The same ones as in Relevant Slider.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Color;

defined( 'ABSPATH' ) || exit;

class Palette {

	const BASIC = array(
		'#000000' => 'Svart',
		'#444444' => 'Mørk grå',
		'#888888' => 'Grå',
		'#cccccc' => 'Lys grå',
		'#ffffff' => 'Hvit',
	);

	/** Colours in WoodMart's own settings, when it is the theme. */
	const WOODMART = array(
		'primary-color'   => 'Hovedfarge',
		'secondary-color' => 'Sekundærfarge',
		'link-color'      => 'Lenkefarge',
	);

	/** @return array #rrggbb => name. */
	public static function colors() {
		$colors = self::woodmart() + self::theme() + array_map(
			function ( $name ) {
				return translate( $name, 'relevant-fjord-kart' );
			},
			self::BASIC
		);
		unset( $colors[''] );
		return $colors;
	}

	/** @return array #rrggbb => name, of theme.json or the editor's palette. */
	private static function theme() {
		$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );
		$colors  = array();
		foreach ( is_array( $palette ) ? $palette : array() as $entry ) {
			$entry            = (array) $entry + array( 'color' => '', 'name' => '' );
			$color            = Color::sanitize( $entry['color'] );
			$colors[ $color ] = $entry['name'] ? sanitize_text_field( $entry['name'] ) : $color;
		}
		return $colors;
	}

	/** @return array #rrggbb => name. */
	private static function woodmart() {
		$options = 'woodmart' === get_template() ? (array) get_option( 'xts-woodmart-options' ) : array();
		$colors  = array();
		foreach ( array_intersect_key( self::WOODMART, $options ) as $key => $name ) {
			$value = is_array( $options[ $key ] ) ? $options[ $key ] + array( 'idle' => '' ) : array( 'idle' => $options[ $key ] );

			$colors[ Color::sanitize( $value['idle'] ) ] = translate( $name, 'relevant-fjord-kart' );
		}
		return $colors;
	}
}
