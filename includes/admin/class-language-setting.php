<?php
/**
 * Saves the language a user chooses under Innstillinger.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Access;
use Relevant\FjordKart\Language;

defined( 'ABSPATH' ) || exit;

class Language_Setting {

	const ACTION = 'relevant_fjord_kart_language';

	public static function init() {
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'save' ) );
	}

	public static function save() {
		check_admin_referer( self::ACTION );
		if ( ! current_user_can( Access::CAPABILITY ) ) {
			wp_die( '', 403 );
		}
		$language = isset( $_POST['fjk_sprak'] ) && is_string( $_POST['fjk_sprak'] ) ? sanitize_key( $_POST['fjk_sprak'] ) : '';
		if ( isset( Language::CHOICES[ $language ] ) ) {
			update_user_meta( get_current_user_id(), Language::META, $language );
		}
		wp_safe_redirect( Screen::settings_url( 'sprak' ) );
		exit;
	}
}
