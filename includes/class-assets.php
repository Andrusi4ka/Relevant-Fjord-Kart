<?php
/**
 * Registers the scripts and styles of the map on the pages.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Assets {

	/** Script handle => file and what it needs. */
	const SCRIPTS = array(
		'coast'    => array( 'data/kart-kyst.js', array() ),
		'routes'   => array( 'data/kart-ruter.js', array() ),
		'north'    => array( 'data/kart-nord.js', array( 'coast', 'routes' ) ),
		'tours'    => array( 'data/kart-turer.js', array( 'routes' ) ),
		'geometry' => array( 'js/map/geometry.js', array( 'coast', 'routes' ) ),
		'labels'   => array( 'js/map/labels.js', array( 'geometry' ) ),
		'journey'  => array( 'js/map/journey.js', array( 'geometry' ) ),
		'map'      => array( 'js/map/map.js', array( 'labels', 'journey' ) ),
		'tour-map' => array( 'js/map/tour-map.js', array( 'north', 'tours', 'map' ) ),
	);

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_early' ) );
	}

	public static function register() {
		wp_register_style( self::handle( 'map' ), self::url( 'css/map.css' ), array(), RELEVANT_FJORD_KART_VERSION );
		wp_register_style( self::handle( 'tours' ), self::url( 'css/tours.css' ), array( self::handle( 'map' ) ), RELEVANT_FJORD_KART_VERSION );
		foreach ( self::SCRIPTS as $name => $script ) {
			wp_register_script( self::handle( $name ), self::url( $script[0] ), array_map( array( __CLASS__, 'handle' ), $script[1] ), RELEVANT_FJORD_KART_VERSION, true );
		}
	}

	/** The style in <head> when the shortcode is in the page's content. */
	public static function enqueue_early() {
		$post = is_singular() ? get_post() : null;
		if ( $post && has_shortcode( $post->post_content, Shortcode::TAG ) ) {
			wp_enqueue_style( self::handle( 'map' ) );
		}
		if ( $post && has_shortcode( $post->post_content, Tour_Shortcode::TAG ) ) {
			wp_enqueue_style( self::handle( 'tours' ) );
		}
	}

	public static function enqueue_map() {
		wp_enqueue_style( self::handle( 'map' ) );
		wp_enqueue_script( self::handle( 'map' ) );
	}

	public static function enqueue_tours() {
		wp_enqueue_style( self::handle( 'tours' ) );
		wp_enqueue_script( self::handle( 'tour-map' ) );
	}

	/**
	 * @param string $name Short name.
	 * @return string
	 */
	public static function handle( $name ) {
		return 'relevant-fjord-kart-' . $name;
	}

	/**
	 * @param string $path Within assets/.
	 * @return string
	 */
	public static function url( $path ) {
		return plugins_url( 'assets/' . $path, RELEVANT_FJORD_KART_FILE );
	}
}
