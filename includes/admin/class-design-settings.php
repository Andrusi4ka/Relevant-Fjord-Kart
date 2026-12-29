<?php
/**
 * Saves the colours and the text of the map. Everyone with access to the
 * plugin may change them, not only site managers.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Access;
use Relevant\FjordKart\Design;

defined( 'ABSPATH' ) || exit;

class Design_Settings {

	const GROUP = 'relevant_fjord_kart_design';

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'option_page_capability_' . self::GROUP, array( __CLASS__, 'capability' ) );
	}

	/** Saved by options.php, which checks the nonce and the capability below. */
	public static function register() {
		register_setting(
			self::GROUP,
			Design::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Design::class, 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);
	}

	/** @return string */
	public static function capability() {
		return Access::CAPABILITY;
	}
}
