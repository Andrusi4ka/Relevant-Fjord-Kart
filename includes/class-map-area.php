<?php
/**
 * The area and the route lines drawn in assets/data.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Map_Area {

	const SOUTH = 59.545;
	const NORTH = 60.05;
	const WEST  = 4.92;
	const EAST  = 6.40;

	/** @return array key => name */
	public static function routes() {
		return array(
			'slatteroy'     => 'Slåtterøy',
			'espevaer'      => 'Espevær Ekspressen',
			'kulleseid'     => 'Kulleseid Ekspressen',
			'langfoss'      => 'Langfoss Ekspressen',
			'portsteingard' => 'Port Steingard',
			'engesund'      => 'Engesund Visningssenter',
		);
	}

	/**
	 * @param string $route Key.
	 * @return string The key, or '' when there is no such line.
	 */
	public static function known_route( $route ) {
		return array_key_exists( $route, self::routes() ) ? $route : '';
	}

	/**
	 * @param mixed $lat Latitude.
	 * @param mixed $lon Longitude.
	 * @return bool
	 */
	public static function contains( $lat, $lon ) {
		return is_numeric( $lat ) && is_numeric( $lon )
			&& $lat >= self::SOUTH && $lat <= self::NORTH
			&& $lon >= self::WEST && $lon <= self::EAST;
	}
}
