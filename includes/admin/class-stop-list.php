<?php
/**
 * The list of stops: its columns and order.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Stop_Type;
use Relevant\FjordKart\Stops;

defined( 'ABSPATH' ) || exit;

class Stop_List {

	public static function init() {
		$type = Stop_Type::TYPE;
		add_filter( 'disable_months_dropdown', array( __CLASS__, 'hide_months' ), 10, 2 );
		add_filter( "manage_{$type}_posts_columns", array( __CLASS__, 'columns' ) );
		add_action( "manage_{$type}_posts_custom_column", array( __CLASS__, 'column' ), 10, 2 );
		add_action( 'pre_get_posts', array( __CLASS__, 'order' ) );
	}

	/**
	 * @param bool   $hidden Whether the filter by month is hidden.
	 * @param string $type   Post type.
	 * @return bool
	 */
	public static function hide_months( $hidden, $type ) {
		return Stop_Type::TYPE === $type ? true : $hidden;
	}

	/**
	 * @param array $columns key => name
	 * @return array
	 */
	public static function columns( $columns ) {
		unset( $columns['date'] );
		$before = array_intersect_key( $columns, array( 'cb' => true ) );
		return $before + array( 'fjk_bilde' => 'Bilde' ) + $columns + array(
			'fjk_tur'   => 'Tur',
			'fjk_kart'  => 'I kartet',
			'fjk_order' => 'Rekkefølge',
		);
	}

	/**
	 * @param string $column Key.
	 * @param int    $id     Stop.
	 */
	public static function column( $column, $id ) {
		$cells = array(
			'fjk_bilde' => 'image',
			'fjk_tur'   => 'tour',
			'fjk_kart'  => 'state',
			'fjk_order' => 'place',
		);
		if ( isset( $cells[ $column ] ) ) {
			call_user_func( array( __CLASS__, $cells[ $column ] ), $id );
		}
	}

	private static function image( $id ) {
		$image = get_the_post_thumbnail( $id, 'medium', array( 'alt' => '' ) );
		echo $image ? wp_kses_post( $image ) : '<span class="fjka-noimg">Mangler</span>';
	}

	private static function tour( $id ) {
		$fields = Stops::fields( $id );
		printf( '<b>%s</b><span>%s</span>', esc_html( $fields['tur'] ), esc_html( $fields['via'] ) );
	}

	private static function state( $id ) {
		$fields = Stops::fields( $id );
		if ( ! Stops::is_placed( $fields ) ) {
			echo '<span class="fjka-state is-missing">Mangler plassering</span>';
			return;
		}
		echo Map_Area::known_route( $fields['rute'] )
			? '<span class="fjka-state is-route">Punkt og rutelinje</span>'
			: '<span class="fjka-state is-point">Bare punkt</span>';
	}

	private static function place( $id ) {
		echo (int) get_post_field( 'menu_order', $id );
	}

	/** @param \WP_Query $query The list's query. */
	public static function order( $query ) {
		if ( $query->is_main_query() && Stop_Type::TYPE === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', 'menu_order title' );
			$query->set( 'order', 'ASC' );
		}
	}
}
