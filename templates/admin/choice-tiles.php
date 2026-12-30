<?php
/**
 * A choice shown as tiles: name, label, value, default, choices (key => name),
 * icons (key => SVG, for tiles with a picture).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Design;

defined( 'ABSPATH' ) || exit;

$icons = isset( $view['icons'] ) ? $view['icons'] : array();
?>
<div class="fjka-choice" data-choice="<?php echo esc_attr( $view['name'] ); ?>" role="radiogroup" aria-label="<?php echo esc_attr( translate( $view['label'], 'relevant-fjord-kart' ) ); ?>">
	<span><?php echo esc_html( translate( $view['label'], 'relevant-fjord-kart' ) ); ?></span>
	<div class="fjka-tiles<?php echo $icons ? ' has-icons' : ''; ?>">
		<?php foreach ( $view['choices'] as $key => $label ) : ?>
			<?php $label = translate( $label, 'relevant-fjord-kart' ); ?>
			<label title="<?php echo esc_attr( $label ); ?>">
				<input type="radio" name="<?php echo esc_attr( Design::OPTION . '[' . $view['name'] . ']' ); ?>" value="<?php echo esc_attr( $key ); ?>" data-design="<?php echo esc_attr( $view['name'] ); ?>" data-default="<?php echo esc_attr( $view['default'] ); ?>" <?php checked( $view['value'], $key ); ?>>
				<span class="is-<?php echo esc_attr( $key ); ?>"><?php echo $icons ? $icons[ $key ] . '<span class="screen-reader-text">' . esc_html( $label ) . '</span>' : esc_html( $label ); // phpcs:ignore WordPress.Security.EscapeOutput -- the icon is the plugin's own file. ?></span>
			</label>
		<?php endforeach; ?>
	</div>
</div>
