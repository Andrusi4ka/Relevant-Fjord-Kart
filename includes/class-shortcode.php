<?php
/**
 * The shortcode [fjord_kart start="slug" bredde="full"].
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Shortcode {

	const TAG = 'fjord_kart';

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
				'start'  => '',
				'bredde' => '',
			),
			$atts,
			self::TAG
		);
		$stops = Stops::published();
		if ( ! $stops ) {
			return self::empty_message();
		}
		Assets::enqueue_map();
		$html = View::get(
			'map',
			array(
				'stops'  => $stops,
				'active' => self::active_index( $stops, sanitize_title( $atts['start'] ) ),
				'full'   => 'full' === $atts['bredde'],
				'design' => Design::get(),
			)
		);
		// Without line breaks, or wpautop in the theme adds paragraphs.
		return trim( preg_replace( '/\s*[\r\n]+\s*/', ' ', $html ) );
	}

	private static function empty_message() {
		return current_user_can( Access::CAPABILITY ) ? '<p>Fjord Kart: Legg til minst ett stoppested for å vise kartet.</p>' : '';
	}

	/**
	 * @param \WP_Post[] $stops Stops.
	 * @param string     $slug  The one to open on.
	 * @return int The first one when there is no such stop.
	 */
	private static function active_index( $stops, $slug ) {
		$found = array_search( $slug, wp_list_pluck( $stops, 'post_name' ), true );
		return false === $found ? 0 : (int) $found;
	}
}
