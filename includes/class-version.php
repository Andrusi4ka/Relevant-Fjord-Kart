<?php
/**
 * Which version the site ran last. An update shows when it changes.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Version {

	const OPTION_CURRENT = 'relevant_fjord_kart_version';
	const OPTION_FROM    = 'relevant_fjord_kart_updated_from';

	/** A first install has no older version, so nothing is new. */
	public static function remember_first() {
		add_option( self::OPTION_CURRENT, RELEVANT_FJORD_KART_VERSION );
	}

	public static function track() {
		$stored = (string) get_option( self::OPTION_CURRENT, RELEVANT_FJORD_KART_VERSION );
		if ( RELEVANT_FJORD_KART_VERSION === $stored ) {
			return;
		}
		update_option( self::OPTION_FROM, $stored );
		update_option( self::OPTION_CURRENT, RELEVANT_FJORD_KART_VERSION );
	}

	/** @return string The version updated from, or the current one. */
	public static function updated_from() {
		return (string) get_option( self::OPTION_FROM, RELEVANT_FJORD_KART_VERSION );
	}
}
