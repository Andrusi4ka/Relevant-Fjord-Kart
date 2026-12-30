<?php
/**
 * The post type of the tours (turer).
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Tour_Type {

	const TYPE = 'fjk_tur';

	public static function init() {
		// After the stops: their menu holds the tours.
		add_action( 'init', array( __CLASS__, 'register' ), 11 );
		add_filter( 'wp_insert_post_data', array( __CLASS__, 'put_last' ) );
	}

	/**
	 * A new tour goes last. The number is in its editor, and can be changed there.
	 *
	 * @param array $data The post.
	 * @return array
	 */
	public static function put_last( $data ) {
		if ( self::TYPE === $data['post_type'] && 'auto-draft' === $data['post_status'] && ! $data['menu_order'] ) {
			$data['menu_order'] = Tours::next_order();
		}
		return $data;
	}

	public static function register() {
		add_theme_support( 'post-thumbnails', array( Stop_Type::TYPE, self::TYPE ) );
		register_post_type(
			self::TYPE,
			array(
				'labels'       => self::labels(),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'edit.php?post_type=' . Stop_Type::TYPE,
				'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
				'map_meta_cap' => true,
				'capabilities' => array(
					'edit_post'   => 'edit_fjk_tur',
					'read_post'   => 'read_fjk_tur',
					'delete_post' => 'delete_fjk_tur',
				) + Stop_Type::capabilities(),
			)
		);
	}

	private static function labels() {
		return array(
			'name'                  => __( 'Turer', 'relevant-fjord-kart' ),
			'singular_name'         => __( 'Tur', 'relevant-fjord-kart' ),
			'all_items'             => __( 'Turer', 'relevant-fjord-kart' ),
			'add_new'               => __( 'Legg til ny', 'relevant-fjord-kart' ),
			'add_new_item'          => __( 'Legg til tur', 'relevant-fjord-kart' ),
			'new_item'              => __( 'Ny tur', 'relevant-fjord-kart' ),
			'edit_item'             => __( 'Rediger tur', 'relevant-fjord-kart' ),
			'search_items'          => __( 'Søk i turer', 'relevant-fjord-kart' ),
			'not_found'             => __( 'Ingen turer ennå.', 'relevant-fjord-kart' ),
			'featured_image'        => __( 'Bilde', 'relevant-fjord-kart' ),
			'set_featured_image'    => __( 'Velg bilde', 'relevant-fjord-kart' ),
			'remove_featured_image' => __( 'Fjern bilde', 'relevant-fjord-kart' ),
			'use_featured_image'    => __( 'Bruk som bilde', 'relevant-fjord-kart' ),
			'attributes'            => __( 'Rekkefølge', 'relevant-fjord-kart' ),
		);
	}
}
