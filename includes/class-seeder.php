<?php
/**
 * Adds the first stops, once, when the plugin is activated.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Seeder {

	const OPTION = 'fjk_seeded';

	public static function run() {
		if ( get_option( self::OPTION ) ) {
			return;
		}
		update_option( self::OPTION, 1, false );
		Stop_Type::register();
		foreach ( require RELEVANT_FJORD_KART_DIR . 'data/start-content.php' as $index => $stop ) {
			self::add( $stop, ( $index + 1 ) * 10 );
		}
	}

	/**
	 * @param array $stop  navn and the fields.
	 * @param int   $order Place in the list.
	 */
	private static function add( $stop, $order ) {
		$id = wp_insert_post(
			array(
				'post_type'   => Stop_Type::TYPE,
				'post_status' => 'publish',
				'post_title'  => $stop['navn'],
				'menu_order'  => $order,
			)
		);
		if ( $id ) {
			Stops::save( $id, $stop );
		}
	}
}
