<?php
/**
 * The list of tours: its columns, order and the filter by harbour.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

use Relevant\FjordKart\Tour_Type;
use Relevant\FjordKart\Tours;

defined( 'ABSPATH' ) || exit;

class Tour_List {

	const FILTER = 'fjk_havn';

	public static function init() {
		$type = Tour_Type::TYPE;
		add_filter( 'disable_months_dropdown', array( __CLASS__, 'hide_months' ), 10, 2 );
		add_filter( "manage_{$type}_posts_columns", array( __CLASS__, 'columns' ) );
		add_action( "manage_{$type}_posts_custom_column", array( __CLASS__, 'column' ), 10, 2 );
		add_action( 'restrict_manage_posts', array( __CLASS__, 'filter' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'query' ) );
	}

	/**
	 * @param bool   $hidden Whether the filter by month is hidden.
	 * @param string $type   Post type.
	 * @return bool
	 */
	public static function hide_months( $hidden, $type ) {
		return Tour_Type::TYPE === $type ? true : $hidden;
	}

	/**
	 * @param array $columns key => name
	 * @return array
	 */
	public static function columns( $columns ) {
		unset( $columns['date'] );
		$before = array_intersect_key( $columns, array( 'cb' => true ) );
		return $before + array( 'fjk_bilde' => __( 'Bilde', 'relevant-fjord-kart' ) ) + $columns + array(
			'fjk_havn'  => __( 'Havn', 'relevant-fjord-kart' ),
			'fjk_tur'   => __( 'Stopp', 'relevant-fjord-kart' ),
			'fjk_order' => __( 'Rekkefølge', 'relevant-fjord-kart' ),
		);
	}

	/**
	 * @param string $column Key.
	 * @param int    $id     Tour.
	 */
	public static function column( $column, $id ) {
		$fields = Tours::fields( $id );
		switch ( $column ) {
			case 'fjk_bilde':
				$image = get_the_post_thumbnail( $id, 'medium', array( 'alt' => '' ) );
				echo $image ? wp_kses_post( $image ) : '<span class="fjka-noimg">' . esc_html__( 'Mangler', 'relevant-fjord-kart' ) . '</span>';
				break;
			case 'fjk_havn':
				echo esc_html( isset( Tours::HARBOURS[ $fields['havn'] ] ) ? Tours::HARBOURS[ $fields['havn'] ] : '' );
				break;
			case 'fjk_tur':
				printf( '<b>%s</b><span>%s</span>', esc_html( isset( Tours::GROUPS[ $fields['gruppe'] ] ) ? translate( Tours::GROUPS[ $fields['gruppe'] ], 'relevant-fjord-kart' ) : '' ), esc_html( implode( ' – ', Tours::stops( $fields ) ) ) );
				break;
			case 'fjk_order':
				echo (int) get_post_field( 'menu_order', $id );
		}
	}

	/** @param string $type Post type of the list. */
	public static function filter( $type ) {
		if ( Tour_Type::TYPE !== $type ) {
			return;
		}
		echo '<select name="' . esc_attr( self::FILTER ) . '" aria-label="' . esc_attr__( 'Havn', 'relevant-fjord-kart' ) . '"><option value="">' . esc_html__( 'Alle havner', 'relevant-fjord-kart' ) . '</option>';
		foreach ( Tours::HARBOURS as $key => $name ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( self::chosen(), $key, false ), esc_html( $name ) );
		}
		echo '</select>';
	}

	private static function chosen() {
		// phpcs:ignore WordPress.Security.NonceVerification -- only chooses what to show.
		$harbour = isset( $_GET[ self::FILTER ] ) && is_string( $_GET[ self::FILTER ] ) ? sanitize_key( $_GET[ self::FILTER ] ) : '';
		return array_key_exists( $harbour, Tours::HARBOURS ) ? $harbour : '';
	}

	/** @param \WP_Query $query The list's query. */
	public static function query( $query ) {
		if ( ! $query->is_main_query() || Tour_Type::TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		if ( ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', 'menu_order title' );
			$query->set( 'order', 'ASC' );
		}
		if ( self::chosen() ) {
			$query->set( 'meta_key', '_fjk_havn' );
			$query->set( 'meta_value', self::chosen() );
		}
	}
}
