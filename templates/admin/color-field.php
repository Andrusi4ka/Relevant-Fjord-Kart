<?php
/**
 * A colour: name, label, value, default ('' is worked out from the others).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Design;

defined( 'ABSPATH' ) || exit;
?>
<div class="fjka-color">
	<button type="button" class="fjka-swatch" aria-expanded="false" aria-label="<?php echo esc_attr( $view['label'] . ': velg farge' ); ?>"><span></span></button>
	<span><?php echo esc_html( $view['label'] ); ?></span>
	<code></code>
	<input type="hidden" name="<?php echo esc_attr( Design::OPTION . '[' . $view['name'] . ']' ); ?>" value="<?php echo esc_attr( $view['value'] ); ?>" data-design="<?php echo esc_attr( $view['name'] ); ?>" data-default="<?php echo esc_attr( $view['default'] ); ?>">
</div>
