<?php
/**
 * Reads the Changelog of readme.txt.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Changelog {

	/** @return array version => items, newest first. */
	public static function all() {
		$file = RELEVANT_FJORD_KART_DIR . 'readme.txt';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- the plugin's own file.
		return is_readable( $file ) ? self::parse( (string) file_get_contents( $file ) ) : array();
	}

	/**
	 * @param string $readme The readme's text.
	 * @return array version => items
	 */
	public static function parse( $readme ) {
		$parts    = explode( '== Changelog ==', str_replace( "\r\n", "\n", $readme ), 2 );
		$versions = array();
		$current  = '';
		foreach ( explode( "\n", isset( $parts[1] ) ? $parts[1] : '' ) as $line ) {
			if ( preg_match( '/^= (\d+(?:\.\d+)*) =$/', trim( $line ), $match ) ) {
				$current = $match[1];
			} elseif ( '' !== $current && preg_match( '/^\* (.+)$/', $line, $match ) ) {
				$versions[ $current ][] = trim( $match[1] );
			}
		}
		return $versions;
	}

	/**
	 * @param array  $versions See parse().
	 * @param string $seen     A version.
	 * @return array Only the versions after it.
	 */
	public static function after( $versions, $seen ) {
		return array_filter(
			$versions,
			function ( $version ) use ( $seen ) {
				return version_compare( (string) $version, $seen, '>' );
			},
			ARRAY_FILTER_USE_KEY
		);
	}
}
