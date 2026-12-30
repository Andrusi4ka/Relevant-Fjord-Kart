<?php
/**
 * Saves the fields of a tour from its editor.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Places;
use Relevant\FjordKart\Tour_Route;
use Relevant\FjordKart\Tour_Type;
use Relevant\FjordKart\Tours;

defined( 'ABSPATH' ) || exit;

class Tour_Saver {

	public static function init() {
		add_action( 'save_post_' . Tour_Type::TYPE, array( __CLASS__, 'save' ) );
	}

	/**
	 * @param int $id Tour.
	 * @return string The nonce's action.
	 */
	public static function action( $id ) {
		return 'fjk_save_tour_' . $id;
	}

	/** @param int $id Tour. */
	public static function save( $id ) {
		$nonce = isset( $_POST[ Stop_Editor::NONCE ] ) && is_string( $_POST[ Stop_Editor::NONCE ] ) ? sanitize_key( $_POST[ Stop_Editor::NONCE ] ) : '';
		if ( ! wp_verify_nonce( $nonce, self::action( $id ) ) || wp_is_post_autosave( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$points = Tour_Route::clean_points( self::posted( 'punkter' ) );
		Tours::save(
			$id,
			array(
				'havn'    => self::choice( 'havn', Tours::HARBOURS ),
				'gruppe'  => self::choice( 'gruppe', Tours::GROUPS ),
				'tekst'   => sanitize_textarea_field( self::posted( 'tekst' ) ),
				'stopp'   => sanitize_textarea_field( self::posted( 'stopp' ) ),
				'ekstra'  => sanitize_textarea_field( self::posted( 'ekstra' ) ),
				'rute'    => self::choice( 'rute', array( '' => '' ) + Map_Area::tour_routes() ),
				'knapp'   => sanitize_text_field( self::posted( 'knapp' ) ),
				'lenke'   => esc_url_raw( trim( self::posted( 'lenke' ) ) ),
				'fane'    => '1' === self::posted( 'fane' ) ? '1' : '',
				'punkter' => $points ? wp_json_encode( $points, JSON_UNESCAPED_UNICODE ) : '',
				'linje'   => Tour_Route::clean_line( self::posted( 'linje' ) ),
			)
		);
		Places::remember( $points );
	}

	private static function posted( $name ) {
		// phpcs:ignore WordPress.Security -- save() checked the nonce, and cleans each its own way.
		$value = isset( $_POST[ 'fjk_' . $name ] ) ? wp_unslash( $_POST[ 'fjk_' . $name ] ) : '';
		return is_string( $value ) ? $value : '';
	}

	/** @return string The one posted, or the first when it is not a choice. */
	private static function choice( $name, $choices ) {
		$value = self::posted( $name );
		return array_key_exists( $value, $choices ) ? $value : (string) key( $choices );
	}
}
