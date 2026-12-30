<?php
/**
 * Reads and writes the stops and their fields.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Stops {

	/** The fields of a stop; each is stored as "_fjk_" and its name. */
	const FIELDS = array( 'tekst', 'tur', 'via', 'rute', 'lat', 'lon', 'knapp', 'lenke', 'fane', 'skjult' );

	/**
	 * @param bool $all Also those only shown in the maps of the tours.
	 * @return \WP_Post[] Published stops in their order.
	 */
	public static function published( $all = false ) {
		$stops = get_posts(
			array(
				'post_type'   => Stop_Type::TYPE,
				'post_status' => 'publish',
				'numberposts' => 50,
				'orderby'     => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			)
		);
		if ( $all ) {
			return $stops;
		}
		return array_values(
			array_filter(
				$stops,
				function ( $stop ) {
					return '1' !== get_post_meta( $stop->ID, '_fjk_skjult', true );
				}
			)
		);
	}

	/**
	 * @param int $id Stop.
	 * @return array field => text
	 */
	public static function fields( $id ) {
		$fields = array();
		foreach ( self::FIELDS as $name ) {
			$fields[ $name ] = (string) get_post_meta( $id, '_fjk_' . $name, true );
		}
		return $fields;
	}

	/**
	 * @param int   $id     Stop.
	 * @param array $fields Clean values, not slashed.
	 */
	public static function save( $id, $fields ) {
		foreach ( array_intersect_key( $fields, array_flip( self::FIELDS ) ) as $name => $value ) {
			update_post_meta( $id, '_fjk_' . $name, wp_slash( $value ) );
		}
	}

	/**
	 * @param array $fields See fields().
	 * @return bool Whether its point shows in the map.
	 */
	public static function is_placed( $fields ) {
		return Map_Area::contains( $fields['lat'], $fields['lon'] );
	}
}
