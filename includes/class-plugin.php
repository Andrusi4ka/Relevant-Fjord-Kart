<?php
/**
 * Starts the parts of the plugin.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Plugin {

	public static function init() {
		Access::init();
		Stop_Type::init();
		Assets::init();
		Shortcode::init();
		Updates::init();
		if ( is_admin() ) {
			Admin\Admin::init();
		}
		register_activation_hook( RELEVANT_FJORD_KART_FILE, array( __CLASS__, 'activate' ) );
	}

	public static function activate() {
		Version::remember_first();
		Seeder::run();
	}
}
