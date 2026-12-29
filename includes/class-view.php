<?php
/**
 * Shows a template from templates/. The template reads its values from $view.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class View {

	/**
	 * @param string $name Template, as written in the code: never from a request.
	 * @param array  $view Values for the template.
	 */
	public static function show( $name, $view = array() ) {
		require RELEVANT_FJORD_KART_DIR . 'templates/' . $name . '.php';
	}

	/**
	 * @param string $name Template.
	 * @param array  $view Values for the template.
	 * @return string
	 */
	public static function get( $name, $view = array() ) {
		ob_start();
		self::show( $name, $view );
		return (string) ob_get_clean();
	}
}
