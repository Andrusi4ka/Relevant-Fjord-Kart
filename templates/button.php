<?php
/**
 * The button of a stop or a tour: text, link ('' for none yet), new_tab (bool), classes, icon (SVG or ''),
 * side (left or right).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput -- the icon is the plugin's own file.
?>
<div class="fjk-button-row"><a class="<?php echo esc_attr( implode( ' ', $view['classes'] ) ); ?>"<?php echo esc_url( $view['link'] ) ? ' href="' . esc_url( $view['link'] ) . '"' : ''; ?><?php echo $view['new_tab'] && esc_url( $view['link'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo 'left' === $view['side'] ? $view['icon'] : ''; ?><span><?php echo esc_html( $view['text'] ); ?></span><?php echo 'right' === $view['side'] ? $view['icon'] : ''; ?></a></div>
