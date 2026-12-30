<?php
/**
 * A choice shown as a list: name, label, value, default, choices (key => name).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Design;

defined( 'ABSPATH' ) || exit;
?>
<label class="fjka-case" data-choice="<?php echo esc_attr( $view['name'] ); ?>"><span><?php echo esc_html( translate( $view['label'], 'relevant-fjord-kart' ) ); ?></span>
	<select name="<?php echo esc_attr( Design::OPTION . '[' . $view['name'] . ']' ); ?>" data-design="<?php echo esc_attr( $view['name'] ); ?>" data-default="<?php echo esc_attr( $view['default'] ); ?>">
		<?php foreach ( $view['choices'] as $key => $label ) : ?>
			<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $view['value'], $key ); ?>><?php echo esc_html( translate( $label, 'relevant-fjord-kart' ) ); ?></option>
		<?php endforeach; ?>
	</select></label>
