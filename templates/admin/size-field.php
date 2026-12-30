<?php
/**
 * A text size with a value per screen: name (Design::SIZES), label, design.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Design;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

list( $min, $max ) = Design::SIZES[ $view['name'] ];
?>
<div class="fjka-size" data-size="<?php echo esc_attr( $view['name'] ); ?>">
	<div class="fjka-size-head"><span><?php echo esc_html( translate( $view['label'], 'relevant-fjord-kart' ) ); ?> <?php esc_html_e( '(px)', 'relevant-fjord-kart' ); ?></span><?php View::show( 'admin/device-buttons' ); ?></div>
	<?php foreach ( Design::SCREENS as $ending => $screen ) : ?>
		<?php $name = $view['name'] . $ending; ?>
		<input type="number" name="<?php echo esc_attr( Design::OPTION . '[' . $name . ']' ); ?>" value="<?php echo $view['design'][ $name ] ? (int) $view['design'][ $name ] : ''; ?>" min="<?php echo (int) $min; ?>" max="<?php echo (int) $max; ?>" aria-label="<?php echo esc_attr( translate( $view['label'], 'relevant-fjord-kart' ) . ', ' . translate( $screen, 'relevant-fjord-kart' ) . ', px' ); ?>" data-design="<?php echo esc_attr( $name ); ?>" data-screen="<?php echo esc_attr( $ending ); ?>" data-default=""<?php echo '' === $ending ? '' : ' hidden'; ?>>
	<?php endforeach; ?>
</div>
