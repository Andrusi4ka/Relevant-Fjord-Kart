<?php
/**
 * Updates from GitHub releases (Plugin Update Checker): a release tagged
 * "vX.Y.Z" with relevant-fjord-kart.zip and update.json shows up under
 * Plugins like any other. It also adds "View details" and "Check for
 * updates" to the plugin's row.
 * 
 * Not for a git working copy (".git" in the plugin folder): an update
 * replaces the whole folder and would wipe the work in it.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Updates {

	const SLUG = 'relevant-fjord-kart';

	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'start' ) );
	}

	public static function start() {
		$library = RELEVANT_FJORD_KART_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
		// Only where WordPress looks for updates: the admin and its cron.
		if ( ( ! is_admin() && ! wp_doing_cron() ) || self::is_working_copy() ) {
			return;
		}
		require_once $library;

		$checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( RELEVANT_FJORD_KART_REPOSITORY . 'releases/latest/download/update.json', RELEVANT_FJORD_KART_FILE, self::SLUG );
		// A file takes no questions: nothing about the site goes with the request.
		$checker->addQueryArgFilter( '__return_empty_array' );
		$checker->addResultFilter( array( __CLASS__, 'only_own_releases' ) );
	}

	/**
	 * Code may come from the plugin's own releases only, whatever update.json says.
	 *
	 * @param object|null $info What update.json says.
	 * @return object|null
	 */
	public static function only_own_releases( $info ) {
		$own = RELEVANT_FJORD_KART_REPOSITORY . 'releases/download/';
		if ( ! $info || empty( $info->download_url ) || 0 !== strpos( $info->download_url, $own ) ) {
			return null;
		}
		return $info;
	}

	/** @return bool */
	public static function is_working_copy() {
		/**
		 * Filters whether the plugin folder counts as a git working copy.
		 *
		 * @param bool $working_copy True when the folder holds ".git".
		 */
		return (bool) apply_filters( 'relevant_fjord_kart_is_working_copy', file_exists( RELEVANT_FJORD_KART_DIR . '.git' ) );
	}
}
