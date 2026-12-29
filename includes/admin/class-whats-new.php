<?php
/**
 * "Hva er nytt" after an update: the changes since the version a user last
 * saw, in a window on the plugin's screens. Closing it remembers that.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Access;
use Relevant\FjordKart\Assets;
use Relevant\FjordKart\Changelog;
use Relevant\FjordKart\Version;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

class Whats_New {

	const META = 'relevant_fjord_kart_seen_version';
	const AJAX = 'relevant_fjord_kart_seen';

	public static function init() {
		add_action( 'admin_init', array( Version::class, 'track' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_footer', array( __CLASS__, 'render' ) );
		add_action( 'wp_ajax_' . self::AJAX, array( __CLASS__, 'remember' ) );
	}

	/** @return array version => items the user has not seen. */
	private static function unseen() {
		$seen = (string) get_user_meta( get_current_user_id(), self::META, true );
		return Changelog::after( Changelog::all(), '' !== $seen ? $seen : Version::updated_from() );
	}

	public static function enqueue() {
		if ( ! Screen::current() ) {
			return;
		}
		Admin_Assets::style( 'whats-new' );
		Admin_Assets::script( 'whats-new' );
		$settings = array(
			'url'    => admin_url( 'admin-ajax.php' ),
			'action' => self::AJAX,
			'nonce'  => wp_create_nonce( self::AJAX ),
			'open'   => (bool) self::unseen(),
		);
		wp_add_inline_script( Assets::handle( 'admin-whats-new' ), 'window.relevantFjordKartNews = ' . wp_json_encode( $settings ) . ';', 'before' );
	}

	/** Nothing new: the whole log, for the button under Innstillinger. */
	public static function render() {
		if ( Screen::current() ) {
			$unseen = self::unseen();
			View::show( 'admin/whats-new', array( 'versions' => $unseen ? $unseen : Changelog::all() ) );
		}
	}

	public static function remember() {
		check_ajax_referer( self::AJAX );
		if ( ! current_user_can( Access::CAPABILITY ) ) {
			wp_send_json_error( null, 403 );
		}
		update_user_meta( get_current_user_id(), self::META, RELEVANT_FJORD_KART_VERSION );
		wp_send_json_success();
	}
}
