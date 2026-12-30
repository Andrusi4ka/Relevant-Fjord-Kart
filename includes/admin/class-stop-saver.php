<?php
/**
 * Saves the fields of a stop from its editor.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Stop_Type;
use Relevant\FjordKart\Stops;

defined( 'ABSPATH' ) || exit;

class Stop_Saver {

	public static function init() {
		add_action( 'save_post_' . Stop_Type::TYPE, array( __CLASS__, 'save' ) );
	}

	/**
	 * @param int $id Stop.
	 * @return string The nonce's action.
	 */
	public static function action( $id ) {
		return 'fjk_save_' . $id;
	}

	/** @param int $id Stop. */
	public static function save( $id ) {
		if ( ! self::is_allowed( $id ) ) {
			return;
		}
		Stops::save(
			$id,
			array(
				'tekst' => sanitize_textarea_field( self::posted( 'tekst' ) ),
				'tur'   => sanitize_text_field( self::posted( 'tur' ) ),
				'via'   => sanitize_text_field( self::posted( 'via' ) ),
				'rute'  => Map_Area::known_route( sanitize_key( self::posted( 'rute' ) ) ),
				'lat'   => self::coordinate( self::posted( 'lat' ) ),
				'lon'   => self::coordinate( self::posted( 'lon' ) ),
				'knapp' => sanitize_text_field( self::posted( 'knapp' ) ),
				'lenke' => esc_url_raw( trim( self::posted( 'lenke' ) ) ),
				'fane'  => '1' === self::posted( 'fane' ) ? '1' : '',
				'skjult' => '1' === self::posted( 'skjult' ) ? '1' : '',
			)
		);
	}

	private static function is_allowed( $id ) {
		$nonce = isset( $_POST[ Stop_Editor::NONCE ] ) && is_string( $_POST[ Stop_Editor::NONCE ] ) ? sanitize_key( $_POST[ Stop_Editor::NONCE ] ) : '';
		return wp_verify_nonce( $nonce, self::action( $id ) )
			&& ! wp_is_post_autosave( $id )
			&& current_user_can( 'edit_post', $id );
	}

	/**
	 * @param string $name Field.
	 * @return string As sent, not yet clean: save() cleans each its own way.
	 */
	private static function posted( $name ) {
		// phpcs:ignore WordPress.Security -- is_allowed() checked the nonce.
		$value = isset( $_POST[ 'fjk_' . $name ] ) ? wp_unslash( $_POST[ 'fjk_' . $name ] ) : '';
		return is_string( $value ) ? $value : '';
	}

	/**
	 * @param string $value With a point or a comma.
	 * @return string A number, or ''.
	 */
	private static function coordinate( $value ) {
		$number = str_replace( ',', '.', trim( $value ) );
		return is_numeric( $number ) ? (string) (float) $number : '';
	}
}
