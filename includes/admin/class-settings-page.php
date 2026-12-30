<?php
/**
 * Fjord Kart → Innstillinger, in tabs: the look, the shortcode, who has access, and how it works.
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

	/** In the address: which tab is open. options.php comes back to the same one. */
	const TAB = 'fane';

	const TABS = array(
		'utseende' => 'Utseende',
		'kortkode' => 'Kortkode',
		'tilgang'  => 'Tilgang',
		'hjelp'    => 'Hjelp',
		'sprak'    => 'Språk / Мова',
	);

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function menu() {
		add_submenu_page( 'edit.php?post_type=' . Stop_Type::TYPE, 'Fjord Kart: ' . __( 'Innstillinger', 'relevant-fjord-kart' ), __( 'Innstillinger', 'relevant-fjord-kart' ), Access::CAPABILITY, self::PAGE, array( __CLASS__, 'render' ) );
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
		echo '<div class="wrap fjka-help"><h1>' . esc_html__( 'Innstillinger', 'relevant-fjord-kart' ) . '</h1>';
		settings_errors();
		$tab = self::current_tab();
		View::show( 'admin/settings-tabs', array( 'tabs' => self::tabs(), 'current' => $tab ) );
		self::render_tab( $tab );
		echo '</div>';
	}

	/** @param string $tab One of tabs(). */
	private static function render_tab( $tab ) {
		switch ( $tab ) {
			case 'kortkode':
				View::show( 'admin/settings-shortcode', array( 'stops' => Stops::published() ) );
				break;
			case 'tilgang':
				View::show( 'admin/settings-roles' );
				break;
			case 'sprak':
				View::show( 'admin/settings-language' );
				break;
			case 'hjelp':
				View::show( 'admin/settings-help' );
				View::show( 'admin/settings-version' );
				break;
			default:
				View::show( 'admin/settings-design', array( 'design' => Design::get() ) );
		}
	}

	/** @return array key => name. Only those who manage the site decide who has access. */
	private static function tabs() {
		return current_user_can( Access::MANAGE ) ? self::TABS : array_diff_key( self::TABS, array( 'tilgang' => true ) );
	}

	/** @return string The one in the address, or the first. */
	private static function current_tab() {
		// phpcs:ignore WordPress.Security.NonceVerification -- only chooses what to show.
		$tab = isset( $_GET[ self::TAB ] ) && is_string( $_GET[ self::TAB ] ) ? sanitize_key( $_GET[ self::TAB ] ) : '';
		return array_key_exists( $tab, self::tabs() ) ? $tab : 'utseende';
	}
}
