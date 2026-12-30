<?php
/**
 * The fields of a stop in its editor.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Places;
use Relevant\FjordKart\Stop_Type;
use Relevant\FjordKart\Stops;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

class Stop_Editor {

	const NONCE = 'fjk_nonce';

	public static function init() {
		add_action( 'add_meta_boxes_' . Stop_Type::TYPE, array( __CLASS__, 'add_box' ) );
	}

	public static function add_box() {
		add_meta_box( 'fjk', __( 'Om stoppestedet', 'relevant-fjord-kart' ), array( __CLASS__, 'render' ), Stop_Type::TYPE, 'normal', 'high' );
	}

	/** @param \WP_Post $post The stop. */
	public static function render( $post ) {
		wp_nonce_field( Stop_Saver::action( $post->ID ), self::NONCE );
		$fields = Stops::fields( $post->ID );
		// From the editor of a tour: a picture for one of its places.
		// phpcs:ignore WordPress.Security.NonceVerification -- only fills in the form.
		if ( 'auto-draft' === $post->post_status && isset( $_GET['fjk_skjult'] ) ) {
			$place            = Places::find( $post->post_title );
			$fields['skjult'] = '1';
			if ( Map_Area::contains( $place['lat'], $place['lon'] ) ) {
				$fields['lat'] = (string) $place['lat'];
				$fields['lon'] = (string) $place['lon'];
			}
		}
		View::show( 'admin/stop-text', $fields );
		View::show( 'admin/stop-place', $fields + array( 'others' => self::others( $post->ID ) ) );
	}

	/**
	 * @param int $id The stop being edited.
	 * @return array[] name, latitude and longitude of the other stops in the map.
	 */
	private static function others( $id ) {
		$others = array();
		foreach ( Stops::published() as $stop ) {
			$fields = Stops::fields( $stop->ID );
			if ( $stop->ID !== $id && Stops::is_placed( $fields ) ) {
				$others[] = array( get_the_title( $stop ), (float) $fields['lat'], (float) $fields['lon'] );
			}
		}
		return $others;
	}
}
