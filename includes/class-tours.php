<?php
/**
 * Reads and writes the tours and their fields.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Tours {

	/** The fields of a tour; each is stored as "_fjk_" and its name. "stopp" has one place on each line. */
	const FIELDS = array( 'havn', 'gruppe', 'tekst', 'stopp', 'ekstra', 'rute', 'knapp', 'lenke', 'fane', 'punkter', 'linje' );

	const HARBOURS = array(
		'leirvik'          => 'Leirvik',
		'skanevik'         => 'Skånevik',
		'bekkjarvik'       => 'Bekkjarvik',
		'port-steingard'   => 'Port Steingard',
		'kulleseidkanalen' => 'Kulleseidkanalen',
	);

	const GROUPS = array(
		'turer' => 'RIB-turer',
		'stopp' => 'Opplevelsesturer med stopp',
	);

	const BUTTON = 'Book tur';

	/**
	 * @param string $harbour One of HARBOURS.
	 * @param string $group   One of GROUPS, '' for all.
	 * @return \WP_Post[] Published tours in their order.
	 */
	public static function published( $harbour, $group = '' ) {
		$where = array( array( 'key' => '_fjk_havn', 'value' => $harbour ) );
		if ( $group ) {
			$where[] = array( 'key' => '_fjk_gruppe', 'value' => $group );
		}
		return get_posts(
			array(
				'post_type'   => Tour_Type::TYPE,
				'post_status' => 'publish',
				'numberposts' => 50,
				'meta_query'  => $where, // phpcs:ignore WordPress.DB.SlowDBQuery -- a few dozen tours.
				'orderby'     => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			)
		);
	}

	/**
	 * @param int $id Tour.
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
	 * @param int   $id     Tour.
	 * @param array $fields Clean values, not slashed.
	 */
	public static function save( $id, $fields ) {
		foreach ( array_intersect_key( $fields, array_flip( self::FIELDS ) ) as $name => $value ) {
			update_post_meta( $id, '_fjk_' . $name, wp_slash( $value ) );
		}
	}

	/** @return int The place after the last tour. */
	public static function next_order() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- only when a tour is made.
		return 10 + (int) $wpdb->get_var( $wpdb->prepare( "SELECT MAX( menu_order ) FROM {$wpdb->posts} WHERE post_type = %s AND post_status NOT IN ( 'auto-draft', 'trash' )", Tour_Type::TYPE ) );
	}

	/**
	 * @param string $harbour One of HARBOURS.
	 * @return string The address of the page with its tours, '' when there is none.
	 */
	public static function page( $harbour ) {
		global $wpdb;
		$like = '%[' . $wpdb->esc_like( Tour_Shortcode::TAG . ' havn="' . $harbour . '"' ) . '%';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- only in the editor.
		$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type = 'page' AND post_content LIKE %s LIMIT 1", $like ) );
		return $id ? (string) get_permalink( $id ) : '';
	}

	/** @return string[] The names of the places in every tour, also those not published. */
	public static function used_places() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- only when a tour is saved.
		$lists = $wpdb->get_col( $wpdb->prepare( "SELECT m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_fjk_stopp' AND p.post_type = %s", Tour_Type::TYPE ) );
		$names = array();
		foreach ( $lists as $list ) {
			$names = array_merge( $names, self::stops( array( 'stopp' => $list ) ) );
		}
		return array_unique( $names );
	}

	/**
	 * @param array $fields See fields().
	 * @return string[] The names of its places, in order.
	 */
	public static function stops( $fields ) {
		return array_values( array_filter( array_map( 'trim', explode( "\n", $fields['stopp'] ) ), 'strlen' ) );
	}
}
