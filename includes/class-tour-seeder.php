<?php
/**
 * Adds the first tours, once, when the plugin is activated. The pictures are
 * found by their file names in the media library.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Tour_Seeder {

	const OPTION = 'fjk_tours_seeded';

	/** Harbours with a picture, shown only in the maps of the tours. */
	const HARBOURS = array(
		'Leirvik'    => 'p-leirvik-hero.webp',
		'Bekkjarvik' => 'bekkjarvik-havn-speiling.webp',
		'Skånevik'   => 'skanevik-rib-fjord.webp',
	);

	public static function run() {
		if ( get_option( self::OPTION ) ) {
			return;
		}
		update_option( self::OPTION, 1, false );
		Stop_Type::register();
		Tour_Type::register();
		foreach ( require RELEVANT_FJORD_KART_DIR . 'data/turer.php' as $index => $tour ) {
			self::add_tour( $tour, ( $index + 1 ) * 10 );
		}
		foreach ( self::HARBOURS as $name => $file ) {
			self::add_harbour( $name, $file );
		}
	}

	private static function add_tour( $tour, $order ) {
		$id = self::insert( Tour_Type::TYPE, $tour['navn'], $tour['bilde'], $order, $tour['slug'] );
		if ( $id ) {
			$tour['stopp'] = str_replace( '|', "\n", $tour['stopp'] );
			Tours::save( $id, $tour + array( 'knapp' => Tours::BUTTON ) );
		}
	}

	private static function add_harbour( $name, $file ) {
		$places = require RELEVANT_FJORD_KART_DIR . 'data/steder.php';
		$image  = self::image( $file );
		// Only for its picture.
		$id = $image ? self::insert( Stop_Type::TYPE, $name, $file, 900 ) : 0;
		if ( $id ) {
			Stops::save( $id, array( 'skjult' => '1', 'lat' => (string) $places[ $name ][0], 'lon' => (string) $places[ $name ][1] ) );
		}
	}

	private static function insert( $type, $title, $file, $order, $slug = '' ) {
		$id    = wp_insert_post(
			array(
				'post_type'   => $type,
				'post_status' => 'publish',
				'post_title'  => wp_slash( $title ),
				'post_name'   => $slug,
				'menu_order'  => $order,
			)
		);
		$image = $id ? self::image( $file ) : 0;
		if ( $image ) {
			set_post_thumbnail( $id, $image );
		}
		return $id;
	}

	/**
	 * @param string $file File name.
	 * @return int The attachment, 0 when there is none.
	 */
	private static function image( $file ) {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- once, on activation.
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND ( meta_value = %s OR meta_value LIKE %s ) ORDER BY post_id DESC LIMIT 1", $file, '%/' . $wpdb->esc_like( $file ) ) );
	}
}
