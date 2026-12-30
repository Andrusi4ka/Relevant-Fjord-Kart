<?php
/**
 * The places along the tours: where they are, and their pictures. A stop
 * (stoppested) with the same name comes first, then those added in the editor of
 * a tour; the rest are in data/steder.php.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Places {

	/** Other names of the stops: name => title of the stop. */
	const SAME = array(
		'Slåtterøy'       => 'Slåtterøy fyr',
		'Kulleseid'       => 'Kulleseidkanalen',
		'Kuleseidkanalen' => 'Kulleseidkanalen',
	);

	/** Places added in the editor of a tour: name => latitude, longitude. */
	const OPTION = 'relevant_fjord_kart_places';

	/** @var array|null name in small letters => stop */
	private static $stops = null;

	/**
	 * @param string $name Place.
	 * @return array navn, lat and lon (null when unknown), bilde (address or '')
	 */
	public static function find( $name ) {
		$stop  = self::stop( $name );
		$point = $stop && Stops::is_placed( Stops::fields( $stop->ID ) ) ? self::point_of( $stop ) : self::registered( $name );
		return array(
			'navn'  => $name,
			'lat'   => $point ? $point[0] : null,
			'lon'   => $point ? $point[1] : null,
			'bilde' => $stop ? (string) get_the_post_thumbnail_url( $stop, 'large' ) : '',
		);
	}

	/** @return array[] Every place the map knows, for the editor of a tour: n, a, o, b (has a picture), e (can be moved there), k (where to add a picture, '' for a new stop). */
	public static function all() {
		$names  = array_merge( array_keys( self::register() ), array_keys( self::added() ), wp_list_pluck( Stops::published( true ), 'post_title' ), Tours::used_places() );
		$places = array();
		foreach ( array_unique( $names ) as $name ) {
			$place = self::find( (string) $name );
			if ( null === $place['lat'] ) {
				continue;
			}
			$stop     = self::stop( (string) $name );
			$places[] = array(
				'n' => (string) $name,
				'a' => $place['lat'],
				'o' => $place['lon'],
				'b' => '' !== $place['bilde'],
				'e' => isset( self::added()[ $name ] ),
				'k' => $stop ? (string) get_edit_post_link( $stop, 'raw' ) : '',
			);
		}
		return $places;
	}

	/**
	 * Keeps the new places of a tour, and drops those no tour has any more.
	 *
	 * @param array[] $points See Tour_Route::clean_points().
	 */
	public static function remember( $points ) {
		$added = self::added();
		foreach ( $points as $point ) {
			if ( ! empty( $point['ny'] ) ) {
				$added[ $point['n'] ] = array( $point['a'], $point['o'] );
			}
		}
		update_option( self::OPTION, array_intersect_key( $added, array_flip( Tours::used_places() ) ), false );
	}

	/** @return array name => latitude, longitude */
	private static function added() {
		return array_filter( (array) get_option( self::OPTION, array() ), 'is_array' );
	}

	private static function point_of( $stop ) {
		$fields = Stops::fields( $stop->ID );
		return array( (float) $fields['lat'], (float) $fields['lon'] );
	}

	private static function stop( $name ) {
		if ( null === self::$stops ) {
			self::$stops = array();
			foreach ( Stops::published( true ) as $stop ) {
				self::$stops[ self::key( $stop->post_title ) ] = $stop;
			}
		}
		$key = self::key( isset( self::SAME[ $name ] ) ? self::SAME[ $name ] : $name );
		return isset( self::$stops[ $key ] ) ? self::$stops[ $key ] : null;
	}

	private static function registered( $name ) {
		$key = self::key( $name );
		foreach ( self::added() + self::register() as $known => $point ) {
			if ( self::key( (string) $known ) === $key ) {
				return $point;
			}
		}
		return null;
	}

	private static function register() {
		static $places = null;
		if ( null === $places ) {
			$places = require RELEVANT_FJORD_KART_DIR . 'data/steder.php';
		}
		return $places;
	}

	private static function key( $name ) {
		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $name, 'UTF-8' ) : strtolower( $name );
	}
}
