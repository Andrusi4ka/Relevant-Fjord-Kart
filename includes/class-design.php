<?php
/**
 * The colours and the text of the map, as chosen under Innstillinger. What is
 * left as it was is not written to the page, so the theme can still set it.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Design {

	const OPTION = 'relevant_fjord_kart_design';

	/** The CSS variables --fjk-sea and so on, as in assets/css/map.css. */
	const COLORS = array(
		'sea'    => '#a9d0e1',
		'land'   => '#ffffff',
		'deep'   => '#0a2c42',
		'accent' => '#0ebac5',
		'text'   => '#29495b',
	);

	/** Background of the tabs; '' follows the sea and the land (the shade "shallow"). */
	const TABS = 'tabs';

	/** Shades that follow the chosen colours. The preview uses the same ones. */
	const SHADES = array(
		'shore'   => 'color-mix(in srgb, var(--fjk-sea) 66%, var(--fjk-land))',
		'shallow' => 'color-mix(in srgb, var(--fjk-sea) 41%, var(--fjk-land))',
		'fjord'   => 'color-mix(in srgb, var(--fjk-deep) 75%, var(--fjk-sea))',
		'isle'    => 'color-mix(in srgb, var(--fjk-deep) 70%, var(--fjk-land))',
	);

	/** Screens a size can be chosen for: ending of the setting's name => name. */
	const SCREENS = array(
		''        => 'Datamaskin',
		'_tablet' => 'Nettbrett',
		'_mobile' => 'Mobil',
	);

	/** Sizes in px, the map's height and the texts: smallest and largest. 0 is "not chosen". */
	const SIZES = array(
		'height'  => array( 250, 1200 ),
		'heading' => array( 16, 48 ),
		'body'    => array( 13, 24 ),
	);

	/** Letters of the heading; '' leaves them to the theme. */
	const CASES = array( '', 'normal', 'upper' );

	/** How the list of tours is shown on smaller screens: setting => screen. */
	const TOUR_TABS = array(
		'tour_tabs_tablet' => 'tablet',
		'tour_tabs_mobile' => 'mobile',
	);

	/** Buttons on as many lines as needed (the default), or one line to scroll. */
	const TOUR_TABS_CHOICES = array( 'inline', 'scroll' );

	/** @return array Every colour setting => its default. */
	public static function color_settings() {
		return self::COLORS + array( self::TABS => '' ) + Button::COLORS;
	}

	/** @return array Every size setting (heading, heading_tablet...) => its limits. */
	public static function size_settings() {
		$settings = array();
		foreach ( self::SIZES as $name => $limits ) {
			foreach ( array_keys( self::SCREENS ) as $screen ) {
				$settings[ $name . $screen ] = $limits;
			}
		}
		return $settings;
	}

	/** @return array The colours, the sizes, case and the look of the button. */
	public static function get() {
		return self::sanitize( get_option( self::OPTION, array() ) );
	}

	/**
	 * @param mixed $value Posted or saved.
	 * @return array Every setting, the default for what is missing or wrong.
	 */
	public static function sanitize( $value ) {
		$value = array_filter( (array) $value, 'is_scalar' );
		$clean = array();
		foreach ( self::color_settings() as $name => $default ) {
			$color          = isset( $value[ $name ] ) ? Color::sanitize( $value[ $name ] ) : '';
			$clean[ $name ] = $color ? $color : $default;
		}
		foreach ( self::size_settings() as $name => $limits ) {
			$size           = isset( $value[ $name ] ) ? (int) $value[ $name ] : 0;
			$clean[ $name ] = $size > 0 ? min( $limits[1], max( $limits[0], $size ) ) : 0;
		}
		$case          = isset( $value['case'] ) ? (string) $value['case'] : '';
		$clean['case'] = in_array( $case, self::CASES, true ) ? $case : '';
		foreach ( array_keys( self::TOUR_TABS ) as $name ) {
			$choice         = isset( $value[ $name ] ) ? (string) $value[ $name ] : '';
			$clean[ $name ] = in_array( $choice, self::TOUR_TABS_CHOICES, true ) ? $choice : self::TOUR_TABS_CHOICES[0];
		}
		return $clean + Button::sanitize( $value );
	}

	/**
	 * @param array $design See get().
	 * @return string For the map's style attribute, '' when nothing is chosen.
	 */
	public static function style( $design ) {
		$values = array();
		$colors = array_intersect_key( $design, self::COLORS );
		if ( self::COLORS !== $colors ) {
			$values = $colors + self::SHADES;
		}
		if ( $design[ self::TABS ] ) {
			$values[ self::TABS ] = $design[ self::TABS ];
			$values              += Color::is_dark( $design[ self::TABS ] ) ? array( 'tabs-text' => '#ffffff' ) : array();
		}
		foreach ( self::chosen_sizes( $design ) as $name => $size ) {
			$values[ $name ] = $size . 'px';
		}
		$values += Button::css_colors( $design );
		$style   = '';
		foreach ( $values as $name => $value ) {
			$style .= '--fjk-' . $name . ':' . $value . ';';
		}
		return $style;
	}

	/**
	 * @param array $design See get().
	 * @return string[] Classes of the map.
	 */
	public static function classes( $design ) {
		$classes = $design['case'] ? array( 'fjk-case-' . $design['case'] ) : array();
		foreach ( array_keys( self::chosen_sizes( $design ) ) as $name ) {
			$classes[] = 'fjk-has-' . $name;
		}
		return $classes;
	}

	/**
	 * @param array $design See get().
	 * @return string[] Classes of the tours: fjk-tablet-scroll, fjk-mobile-scroll.
	 */
	public static function tour_classes( $design ) {
		$classes = array();
		foreach ( self::TOUR_TABS as $name => $screen ) {
			if ( 'scroll' === $design[ $name ] ) {
				$classes[] = 'fjk-' . $screen . '-scroll';
			}
		}
		return $classes;
	}

	/**
	 * @param array $design See get().
	 * @return array Name in CSS (heading-tablet) => px, of the sizes chosen.
	 */
	private static function chosen_sizes( $design ) {
		$sizes = array();
		foreach ( array_filter( array_intersect_key( $design, self::size_settings() ) ) as $name => $size ) {
			$sizes[ str_replace( '_', '-', $name ) ] = $size;
		}
		return $sizes;
	}
}
