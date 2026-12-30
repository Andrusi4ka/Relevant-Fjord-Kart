<?php
/**
 * The fields of a tour in its editor.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Places;
use Relevant\FjordKart\Tour_Type;
use Relevant\FjordKart\Tours;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

class Tour_Editor {

	public static function init() {
		add_action( 'add_meta_boxes_' . Tour_Type::TYPE, array( __CLASS__, 'add_box' ) );
		add_filter( 'enter_title_here', array( __CLASS__, 'title_hint' ), 10, 2 );
	}

	/**
	 * @param string   $hint In the empty title.
	 * @param \WP_Post $post The post.
	 * @return string
	 */
	public static function title_hint( $hint, $post ) {
		return Tour_Type::TYPE === $post->post_type ? __( 'Navn på turen', 'relevant-fjord-kart' ) : $hint;
	}

	public static function add_box() {
		// The picture is one of the steps in the box below.
		remove_meta_box( 'postimagediv', Tour_Type::TYPE, 'side' );
		add_meta_box( 'fjk-tur', __( 'Turen steg for steg', 'relevant-fjord-kart' ), array( __CLASS__, 'render' ), Tour_Type::TYPE, 'normal', 'high' );
	}

	/** @param \WP_Post $post The tour. */
	public static function render( $post ) {
		wp_nonce_field( Tour_Saver::action( $post->ID ), Stop_Editor::NONCE );
		$fields = Tours::fields( $post->ID );
		if ( 'auto-draft' === $post->post_status ) {
			$fields['knapp'] = Tours::BUTTON;
		}
		View::show(
			'admin/tour',
			$fields + array(
				'post'   => $post,
				'places' => Places::all(),
				'page'   => 'publish' === $post->post_status ? Tours::page( $fields['havn'] ) : '',
			)
		);
	}
}
