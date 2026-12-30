<?php
/**
 * The shortcode [fjord_turer havn="leirvik" gruppe="turer" farge="lys"].
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Tour_Shortcode {

	const TAG = 'fjord_turer';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		add_shortcode( self::TAG, array( __CLASS__, 'render' ) );
	}

	/**
	 * @param array|string $atts Attributes.
	 * @return string
	 */
	public static function render( $atts ) {
		$atts  = shortcode_atts(
			array(
				'havn'   => '',
				'gruppe' => '',
				'farge'  => '',
			),
			$atts,
			self::TAG
		);
		$group = array_key_exists( $atts['gruppe'], Tours::GROUPS ) ? $atts['gruppe'] : '';
		$tours = array_key_exists( $atts['havn'], Tours::HARBOURS ) ? Tours::published( $atts['havn'], $group ) : array();
		if ( ! $tours ) {
			return current_user_can( Access::CAPABILITY ) ? '<p>Fjord Kart: Fant ingen turer. Sjekk «havn» og «gruppe» i kortkoden.</p>' : '';
		}
		Assets::enqueue_tours();
		$html = View::get(
			'tours',
			array(
				'tours'  => $tours,
				'light'  => 'lys' === $atts['farge'],
				'design' => Design::get(),
			)
		);
		// Without line breaks, or wpautop in the theme adds paragraphs.
		return trim( preg_replace( '/\s*[\r\n]+\s*/', ' ', $html ) );
	}
}
