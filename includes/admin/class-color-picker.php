<?php
/**
 * The colour picker under Innstillinger: Pickr 1.9.1 (MIT), kept in the plugin.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Assets;

defined( 'ABSPATH' ) || exit;

class Color_Picker {

	const VERSION = '1.9.1';

	/** Its texts; the names are Pickr's. */
	const TEXTS = array(
		'ui:dialog'       => 'Fargevelger',
		'btn:swatch'      => 'Farge',
		'btn:cancel'      => 'Avbryt',
		'aria:btn:cancel' => 'Tilbake til fargen da velgeren ble åpnet',
		'aria:input'      => 'Fargeverdi',
		'aria:palette'    => 'Farge og lysstyrke',
		'aria:hue'        => 'Fargetone',
		'aria:opacity'    => 'Gjennomsiktighet',
	);

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		if ( Screen::SETTINGS !== Screen::current() ) {
			return;
		}
		wp_enqueue_style( Assets::handle( 'pickr' ), Assets::url( 'vendor/pickr/classic.min.css' ), array(), self::VERSION );
		wp_enqueue_script( Assets::handle( 'pickr' ), Assets::url( 'vendor/pickr/pickr.min.js' ), array(), self::VERSION, true );
	}

	private static function translated( $text ) {
		return translate( $text, 'relevant-fjord-kart' );
	}

	/** @return array For assets/js/admin/color-picker.js. */
	public static function config() {
		return array(
			'colors' => Palette::colors(),
			'texts'  => array_map( array( __CLASS__, 'translated' ), self::TEXTS ),
		);
	}
}
