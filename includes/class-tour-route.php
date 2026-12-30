<?php
/**
 * The route of a tour as drawn in its editor: the stops with the points the line
 * is led through, and the line itself.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Tour_Route {

	/** The line is an SVG path of numbers only: "M1 2l3 4 ...". */
	const LINE       = '/^M-?[\d.]+ -?[\d.]+l[-\d. ]+$/D';
	const MOST_BYTES = 100000;

	/**
	 * @param string $line Posted or saved.
	 * @return string The line, '' when it is not one.
	 */
	public static function clean_line( $line ) {
		return strlen( $line ) <= self::MOST_BYTES && preg_match( self::LINE, $line ) ? $line : '';
	}

	/**
	 * @param string $json From the editor: a list of { n: name, a: latitude, o: longitude, ny: a new place, v: points on the way to the next }.
	 * @return array[] Only what is right.
	 */
	public static function clean_points( $json ) {
		$list  = json_decode( $json, true );
		$clean = array();
		foreach ( array_slice( is_array( $list ) ? $list : array(), 0, 60 ) as $item ) {
			$name = is_array( $item ) && isset( $item['n'] ) && is_string( $item['n'] ) ? sanitize_text_field( $item['n'] ) : '';
			if ( '' === $name ) {
				continue;
			}
			$stop  = array( 'n' => $name );
			$point = self::point( array( isset( $item['a'] ) ? $item['a'] : null, isset( $item['o'] ) ? $item['o'] : null ) );
			if ( $point ) {
				$stop['a'] = $point[0];
				$stop['o'] = $point[1];
				$stop     += empty( $item['ny'] ) ? array() : array( 'ny' => 1 );
			}
			$through = isset( $item['v'] ) && is_array( $item['v'] ) ? array_filter( array_map( array( __CLASS__, 'point' ), array_slice( $item['v'], 0, 30 ) ) ) : array();
			if ( $through ) {
				$stop['v'] = array_values( $through );
			}
			$clean[] = $stop;
		}
		return $clean;
	}

	/** @return float[]|null Latitude and longitude within the map of the tours. */
	private static function point( $value ) {
		if ( ! is_array( $value ) || ! isset( $value[0], $value[1] ) || ! is_numeric( $value[0] ) || ! is_numeric( $value[1] ) ) {
			return null;
		}
		$is_inside = $value[0] >= Map_Area::SOUTH && $value[0] <= Map_Area::TOURS_NORTH && $value[1] >= Map_Area::WEST && $value[1] <= Map_Area::EAST;
		return $is_inside ? array( round( (float) $value[0], 5 ), round( (float) $value[1], 5 ) ) : null;
	}
}
