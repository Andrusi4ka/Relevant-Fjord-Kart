<?php
/**
 * The button of a stop. Its text and link belong to the stop; its look is one
 * for all of them, chosen under Innstillinger. The choices are the same as in
 * Relevant Slider.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Button {

	/** Setting => its choices; icons are assets/images/button-icon/{choice}.svg. */
	const CHOICES = array(
		'button_style' => array( 'flat', 'bordered', 'link' ),
		'button_shape' => array( 'rectangle', 'round', 'rounded' ),
		'button_size'  => array( 'extra-small', 'small', 'default', 'large', 'extra-large' ),
		'button_icon'  => array( 'none', 'arrow', 'chevron', 'external', 'plus', 'info', 'play', 'download', 'phone', 'mail', 'cart', 'calendar', 'pin' ),
		'button_side'  => array( 'left', 'right' ),
	);

	const DEFAULTS = array(
		'button_style' => 'flat',
		'button_shape' => 'rectangle',
		'button_size'  => 'default',
		'button_icon'  => 'none',
		'button_side'  => 'right',
	);

	/** The CSS variables --fjk-button-color and so on, as in assets/css/map.css. */
	const COLORS = array(
		'button_color'       => '#0a2c42',
		'button_color_hover' => '#1b5f86',
		'button_text'        => '#ffffff',
		'button_text_hover'  => '#ffffff',
	);

	/** Text colours, and on hover, that can be read with each style. */
	const TEXT_COLORS = array(
		'flat'     => array( '#ffffff', '#ffffff' ),
		'bordered' => array( '#0a2c42', '#ffffff' ),
		'link'     => array( '#0a2c42', '#1b5f86' ),
	);

	/**
	 * @param array $value Posted or saved, scalars only.
	 * @return array Every choice, the default for what is missing or wrong.
	 */
	public static function sanitize( $value ) {
		$clean = array();
		foreach ( self::CHOICES as $name => $choices ) {
			$choice         = isset( $value[ $name ] ) ? (string) $value[ $name ] : '';
			$clean[ $name ] = in_array( $choice, $choices, true ) ? $choice : self::DEFAULTS[ $name ];
		}
		return $clean;
	}

	/**
	 * @param array $design See Design::get().
	 * @return array Name in CSS (button-color) => colour; empty when none is changed.
	 */
	public static function css_colors( $design ) {
		$values = array();
		foreach ( array_diff_assoc( array_intersect_key( $design, self::COLORS ), self::COLORS ) as $name => $color ) {
			$values[ str_replace( '_', '-', $name ) ] = $color;
		}
		return $values;
	}

	/**
	 * @param array $design See Design::get().
	 * @return string[]
	 */
	public static function classes( $design ) {
		$classes = array( 'fjk-button', 'fjk-button--' . $design['button_style'] );
		// The link style has no box to shape.
		if ( 'link' !== $design['button_style'] ) {
			$classes[] = 'fjk-button--' . $design['button_shape'];
		}
		$classes[] = 'fjk-button--' . $design['button_size'];
		return $classes;
	}

	/**
	 * @param array $fields See Stops::fields().
	 * @param array $design See Design::get().
	 * @return string HTML, '' without a text. The link can come later: until then the button leads nowhere.
	 */
	public static function render( $fields, $design ) {
		if ( '' === $fields['knapp'] ) {
			return '';
		}
		return View::get(
			'button',
			array(
				'text'    => $fields['knapp'],
				'link'    => $fields['lenke'],
				'new_tab' => '1' === $fields['fane'],
				'classes' => self::classes( $design ),
				'icon'    => 'none' === $design['button_icon'] ? '' : self::icon( $design['button_icon'] ),
				'side'    => $design['button_side'],
			)
		);
	}

	/**
	 * @param string $name One of the choices of button_icon.
	 * @return string The plugin's own SVG, drawn in the colour of the text.
	 */
	public static function icon( $name ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- the plugin's own file.
		$svg = (string) file_get_contents( RELEVANT_FJORD_KART_DIR . 'assets/images/button-icon/' . $name . '.svg' );
		return str_replace( '<svg ', '<svg class="fjk-button-icon" aria-hidden="true" focusable="false" ', trim( $svg ) );
	}

	/** @return array name => SVG, for the choices and the preview in the admin. */
	public static function icons() {
		$names = self::CHOICES['button_icon'];
		return array_combine( $names, array_map( array( __CLASS__, 'icon' ), $names ) );
	}
}
