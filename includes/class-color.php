<?php
/**
 * A colour as it is saved: #rrggbb, or rgba(r,g,b,a) when it can be seen through.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Color {

	const HEX  = '/\A#[0-9a-f]{6}\z/';
	const RGBA = '/\Argba\((\d{1,3}),(\d{1,3}),(\d{1,3}),(0|1|0?\.\d{1,2})\)\z/';

	/**
	 * @param mixed $value Posted or saved.
	 * @return string '' for anything that is not such a colour.
	 */
	public static function sanitize( $value ) {
		$value = strtolower( str_replace( ' ', '', (string) $value ) );
		if ( preg_match( self::HEX, $value ) ) {
			return $value;
		}
		$is_rgba = preg_match( self::RGBA, $value, $parts ) && max( $parts[1], $parts[2], $parts[3] ) <= 255;
		return $is_rgba ? $value : '';
	}

	/**
	 * @param string $color See sanitize().
	 * @return bool Whether white text is easier to read on it than black, on a white page.
	 */
	public static function is_dark( $color ) {
		list( $red, $green, $blue, $alpha ) = self::parts( $color );

		$light = array();
		foreach ( array( $red, $green, $blue ) as $part ) {
			$seen    = ( $part * $alpha + 255 * ( 1 - $alpha ) ) / 255;
			$light[] = $seen <= 0.04045 ? $seen / 12.92 : pow( ( $seen + 0.055 ) / 1.055, 2.4 );
		}
		return 0.2126 * $light[0] + 0.7152 * $light[1] + 0.0722 * $light[2] < 0.179;
	}

	/**
	 * @param string $color See sanitize().
	 * @return float[] Red, green and blue to 255, and alpha to 1.
	 */
	private static function parts( $color ) {
		if ( preg_match( self::RGBA, $color, $parts ) ) {
			return array_map( 'floatval', array_slice( $parts, 1 ) );
		}
		return array_merge( array_map( 'hexdec', str_split( substr( $color, 1 ), 2 ) ), array( 1 ) );
	}
}
