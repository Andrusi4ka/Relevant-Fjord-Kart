<?php
/**
 * The link to Innstillinger in the plugin's row under Plugins.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

defined( 'ABSPATH' ) || exit;

class Plugin_Row {

	public static function init() {
		add_filter( 'plugin_action_links_' . plugin_basename( RELEVANT_FJORD_KART_FILE ), array( __CLASS__, 'links' ) );
	}

	/**
	 * @param array $links Links.
	 * @return array
	 */
	public static function links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( Screen::settings_url() ) . '">' . esc_html__( 'Innstillinger', 'relevant-fjord-kart' ) . '</a>' );
		return $links;
	}
}
