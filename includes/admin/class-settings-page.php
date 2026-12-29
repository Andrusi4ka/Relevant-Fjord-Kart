<?php
/**
 * Fjord Kart → Innstillinger: the shortcode, the look, who has access, and how it works.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Access;
use Relevant\FjordKart\Design;
use Relevant\FjordKart\Stop_Type;
use Relevant\FjordKart\Stops;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

class Settings_Page {

	const PAGE  = 'fjk-innstillinger';
	const GROUP = 'relevant_fjord_kart';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function menu() {
		add_submenu_page( 'edit.php?post_type=' . Stop_Type::TYPE, 'Fjord Kart: Innstillinger', 'Innstillinger', Access::CAPABILITY, self::PAGE, array( __CLASS__, 'render' ) );
	}

	/** Saved by options.php, which checks the nonce and manage_options. */
	public static function register() {
		register_setting(
			self::GROUP,
			Access::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Access::class, 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);
	}

	public static function render() {
		if ( ! current_user_can( Access::CAPABILITY ) ) {
			return;
		}
		echo '<div class="wrap fjka-help"><h1>Innstillinger</h1>';
		settings_errors();
		View::show( 'admin/settings-shortcode', array( 'stops' => Stops::published() ) );
		View::show( 'admin/settings-design', array( 'design' => Design::get() ) );
		// Only those who manage the site decide who has access.
		if ( current_user_can( Access::MANAGE ) ) {
			View::show( 'admin/settings-roles' );
		}
		View::show( 'admin/settings-version' );
		View::show( 'admin/settings-help' );
		echo '</div>';
	}
}
