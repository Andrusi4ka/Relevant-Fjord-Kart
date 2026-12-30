<?php
/**
 * Scripts and styles of the plugin's admin screens, each where it is used.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Assets;

defined( 'ABSPATH' ) || exit;

class Admin_Assets {

	/** Screen => its styles and scripts, besides those of every screen. */
	const PARTS = array(
		Screen::LIST_VIEW => array( array( 'list' ), array() ),
		Screen::EDITOR    => array( array( 'editor' ), array( 'picker-map', 'picker', 'unsaved' ) ),
		Screen::SETTINGS  => array( array( 'settings', 'design-fields' ), array( 'shortcode-builder', 'color', 'design', 'button', 'sizes', 'parts', 'color-picker', 'unsaved' ) ),
	);

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		$screen = Screen::current();
		if ( ! $screen ) {
			return;
		}
		list( $styles, $scripts ) = self::PARTS[ $screen ];
		array_map( array( __CLASS__, 'style' ), array_merge( array( 'header' ), $styles ) );
		array_map( array( __CLASS__, 'script' ), array_merge( array( 'header', 'copy' ), $scripts ) );
	}

	/** @param string $name File in assets/css/admin. */
	public static function style( $name ) {
		wp_enqueue_style( Assets::handle( 'admin-' . $name ), Assets::url( 'css/admin/' . $name . '.css' ), array(), RELEVANT_FJORD_KART_VERSION );
	}

	/** @param string $name File in assets/js/admin. */
	public static function script( $name ) {
		wp_enqueue_script( Assets::handle( 'admin-' . $name ), Assets::url( 'js/admin/' . $name . '.js' ), array( Assets::handle( 'geometry' ) ), RELEVANT_FJORD_KART_VERSION, true );
	}
}
