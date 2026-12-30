<?php
/**
 * The language of the plugin in the admin, chosen by each user for themselves.
 * The texts in the code are Norwegian; languages/uk.php has them in Ukrainian.
 * The pages of the site are always in Norwegian.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Language {

	const META = 'relevant_fjord_kart_language';

	const CHOICES = array(
		'nb' => 'Norsk',
		'uk' => 'Українська',
	);

	/** @var array|null Norwegian => Ukrainian */
	private static $texts = null;

	public static function init() {
		if ( is_admin() ) {
			add_filter( 'gettext_relevant-fjord-kart', array( __CLASS__, 'translate' ), 10, 2 );
		}
	}

	/** @return string One of CHOICES. Until one is chosen: that of the user's WordPress. */
	public static function current() {
		$chosen = (string) get_user_meta( get_current_user_id(), self::META, true );
		if ( isset( self::CHOICES[ $chosen ] ) ) {
			return $chosen;
		}
		return 0 === strpos( get_user_locale(), 'uk' ) ? 'uk' : 'nb';
	}

	/**
	 * @param string $translation What WordPress has.
	 * @param string $text        Norwegian.
	 * @return string
	 */
	public static function translate( $translation, $text ) {
		$texts = self::texts();
		return isset( $texts[ $text ] ) ? $texts[ $text ] : $translation;
	}

	/** @return array Norwegian => the user's language; empty for Norwegian. */
	public static function texts() {
		if ( 'uk' !== self::current() ) {
			return array();
		}
		if ( null === self::$texts ) {
			self::$texts = require RELEVANT_FJORD_KART_DIR . 'languages/uk.php';
		}
		return self::$texts;
	}
}
