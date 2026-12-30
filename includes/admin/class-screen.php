<?php
/**
 * Which of the plugin's admin screens is open.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Stop_Type;
use Relevant\FjordKart\Tour_Type;

defined( 'ABSPATH' ) || exit;

class Screen {

	const LIST_VIEW = 'list';
	const EDITOR    = 'edit';
	const SETTINGS  = 'settings';
	const TOURS     = 'tours';
	const TOUR      = 'tour';

	/** @return string One of the above, or '' on any other screen. */
	public static function current() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return '';
		}
		if ( false !== strpos( $screen->id, Settings_Page::PAGE ) ) {
			return self::SETTINGS;
		}
		$views = array(
			Stop_Type::TYPE => array(
				'edit' => self::LIST_VIEW,
				'post' => self::EDITOR,
			),
			Tour_Type::TYPE => array(
				'edit' => self::TOURS,
				'post' => self::TOUR,
			),
		);
		return isset( $views[ $screen->post_type ][ $screen->base ] ) ? $views[ $screen->post_type ][ $screen->base ] : '';
	}

	/** @return string */
	public static function list_url() {
		return admin_url( 'edit.php?post_type=' . Stop_Type::TYPE );
	}

	/** @return string */
	public static function tours_url() {
		return admin_url( 'edit.php?post_type=' . Tour_Type::TYPE );
	}

	/** @return string */
	public static function new_url() {
		return admin_url( 'post-new.php?post_type=' . Stop_Type::TYPE );
	}

	/**
	 * @param string $tab One of Settings_Page::TABS, '' for the first.
	 * @return string
	 */
	public static function settings_url( $tab = '' ) {
		$url = add_query_arg( 'page', Settings_Page::PAGE, self::list_url() );
		return $tab ? add_query_arg( Settings_Page::TAB, $tab, $url ) : $url;
	}
}
