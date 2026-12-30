<?php
/**
 * Runs when the plugin is deleted under Plugins (not when it is switched off
 * or updated): removes the stops and tours with their fields, the settings and what the
 * update checker and the beacon stored. The plugin has no tables of its own.
 * Pictures stay in the media library.
 *
 * @package Relevant_Fjord_Kart
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once __DIR__ . '/beacon/load.php';

( function () {
	$delete_stops = function () {
		global $wpdb;
		// Asked of the database: the post type is not registered now, and trashed stops go too.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( %s, %s )", 'fjk_stoppested', 'fjk_tur' ) );
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
	};

	$uninstall_site = function () use ( $delete_stops ) {
		$delete_stops();
		foreach ( array( 'fjk_seeded', 'fjk_tours_seeded', 'relevant_fjord_kart_roles', 'relevant_fjord_kart_design', 'relevant_fjord_kart_places', 'relevant_fjord_kart_version', 'relevant_fjord_kart_updated_from' ) as $option ) {
			delete_option( $option );
		}
		// Last: tells the centre, and removes what the beacon stored.
		Relevant_Beacon_Loader::uninstall( 'relevant-fjord-kart' );
	};

	delete_metadata( 'user', 0, 'relevant_fjord_kart_seen_version', '', true );
	delete_metadata( 'user', 0, 'relevant_fjord_kart_language', '', true );
	delete_site_option( 'external_updates-relevant-fjord-kart' );

	if ( ! is_multisite() ) {
		$uninstall_site();
		return;
	}
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $site_id ) {
		switch_to_blog( $site_id );
		$uninstall_site();
		restore_current_blog();
	}
} )();
