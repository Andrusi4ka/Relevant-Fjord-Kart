<?php
/**
 * The post type of the stops (stoppesteder).
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Stop_Type {

	const TYPE = 'fjk_stoppested';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		add_theme_support( 'post-thumbnails', array( self::TYPE ) );
		register_post_type(
			self::TYPE,
			array(
				'labels'        => self::labels(),
				'public'        => false,
				'show_ui'       => true,
				'menu_icon'     => self::menu_icon(),
				'menu_position' => 21,
				'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
				'map_meta_cap'  => true,
				'capabilities'  => self::capabilities(),
			)
		);
	}

	/** One color: WordPress paints it in the admin's scheme. */
	private static function menu_icon() {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- the plugin's own file.
		$svg = is_admin() ? (string) file_get_contents( RELEVANT_FJORD_KART_DIR . 'assets/menu-icon.svg' ) : '';
		return 'data:image/svg+xml;base64,' . base64_encode( $svg );
	}

	/** Every action on a stop needs the plugin's own capability. */
	public static function capabilities() {
		$actions = array(
			'edit_posts',
			'edit_others_posts',
			'edit_private_posts',
			'edit_published_posts',
			'publish_posts',
			'create_posts',
			'read_private_posts',
			'delete_posts',
			'delete_others_posts',
			'delete_private_posts',
			'delete_published_posts',
		);
		return array_fill_keys( $actions, Access::CAPABILITY ) + array(
			'edit_post'   => 'edit_fjk_stoppested',
			'read_post'   => 'read_fjk_stoppested',
			'delete_post' => 'delete_fjk_stoppested',
		);
	}

	private static function labels() {
		return array(
			'name'                  => __( 'Stoppesteder', 'relevant-fjord-kart' ),
			'singular_name'         => __( 'Stoppested', 'relevant-fjord-kart' ),
			'menu_name'             => 'Fjord Kart',
			'add_new'               => __( 'Legg til nytt', 'relevant-fjord-kart' ),
			'add_new_item'          => __( 'Legg til stoppested', 'relevant-fjord-kart' ),
			'new_item'              => __( 'Nytt stoppested', 'relevant-fjord-kart' ),
			'edit_item'             => __( 'Rediger stoppested', 'relevant-fjord-kart' ),
			'all_items'             => __( 'Stoppesteder', 'relevant-fjord-kart' ),
			'search_items'          => __( 'Søk i stoppesteder', 'relevant-fjord-kart' ),
			'not_found'             => __( 'Ingen stoppesteder ennå.', 'relevant-fjord-kart' ),
			'featured_image'        => __( 'Bilde', 'relevant-fjord-kart' ),
			'set_featured_image'    => __( 'Velg bilde', 'relevant-fjord-kart' ),
			'remove_featured_image' => __( 'Fjern bilde', 'relevant-fjord-kart' ),
			'use_featured_image'    => __( 'Bruk som bilde', 'relevant-fjord-kart' ),
			'attributes'            => __( 'Rekkefølge', 'relevant-fjord-kart' ),
		);
	}
}
