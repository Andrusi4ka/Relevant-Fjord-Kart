<?php
/**
 * The band with the coast line at the top of the plugin's screens.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

class Header {

	public static function init() {
		add_action( 'in_admin_header', array( __CLASS__, 'render' ) );
	}

	public static function render() {
		$screen = Screen::current();
		if ( $screen ) {
			View::show( 'admin/header', array( 'on_settings' => Screen::SETTINGS === $screen ) );
		}
	}
}
