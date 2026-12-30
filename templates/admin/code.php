<?php
/**
 * A shortcode with a copy button: code.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

defined( 'ABSPATH' ) || exit;
?>
<span class="fjka-code"><code><?php echo esc_html( $view['code'] ); ?></code><button type="button" data-copy="<?php echo esc_attr( $view['code'] ); ?>" aria-label="<?php echo esc_attr( __( 'Kopier', 'relevant-fjord-kart' ) . ' ' . $view['code'] ); ?>"><?php esc_html_e( 'Kopier', 'relevant-fjord-kart' ); ?></button></span>
