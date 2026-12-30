<?php
/**
 * One stop beside the map: stop (post), is_active (bool), design (Design::get()).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Button;
use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Stops;

defined( 'ABSPATH' ) || exit;

$fields = Stops::fields( $view['stop']->ID );
$name   = get_the_title( $view['stop'] );
?>
<div class="fjk-card<?php echo $view['is_active'] ? ' is-active' : ''; ?>"
	data-name="<?php echo esc_attr( $name ); ?>"
	data-lat="<?php echo esc_attr( $fields['lat'] ); ?>"
	data-lon="<?php echo esc_attr( $fields['lon'] ); ?>"
	data-route="<?php echo esc_attr( Map_Area::known_route( $fields['rute'] ) ); ?>">
	<?php echo get_the_post_thumbnail( $view['stop'], 'large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 900px) 100vw, 460px' ) ); ?>
	<div class="fjk-text">
		<h3><?php echo esc_html( $name ); ?></h3>
		<?php echo wp_kses_post( wpautop( esc_html( $fields['tekst'] ) ) ); ?>
		<?php if ( $fields['tur'] || $fields['via'] ) : ?>
			<p class="fjk-route">
				<?php if ( $fields['tur'] ) : ?><b>Turen heter <?php echo esc_html( $fields['tur'] ); ?></b><?php endif; ?>
				<?php echo esc_html( $fields['via'] ); ?>
			</p>
		<?php endif; ?>
		<?php echo Button::render( $fields, $view['design'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in its template. ?>
	</div>
</div>
