<?php
/**
 * One tour beside the map: tour (post), is_active (bool), design (Design::get()).
 *
 * @var array $view
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Button;
use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Places;
use Relevant\FjordKart\Tour_Route;
use Relevant\FjordKart\Tours;

defined( 'ABSPATH' ) || exit;

$fields = Tours::fields( $view['tour']->ID );
$name   = get_the_title( $view['tour'] );
$stops  = array_map( array( Places::class, 'find' ), Tours::stops( $fields ) );
$route  = array_key_exists( $fields['rute'], Map_Area::tour_routes() ) ? $fields['rute'] : '';
$design = $view['design'];
// As the other buttons on these pages, unless an icon is chosen.
$design['button_icon'] = 'none' === $design['button_icon'] ? 'arrow' : $design['button_icon'];
?>
<div class="fjk-card<?php echo $view['is_active'] ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $view['tour']->post_name ); ?>" data-route="<?php echo esc_attr( $route ); ?>" data-line="<?php echo esc_attr( Tour_Route::clean_line( $fields['linje'] ) ); ?>">
	<figure>
		<?php echo get_the_post_thumbnail( $view['tour'], 'large', array( 'loading' => 'lazy', 'alt' => $name, 'sizes' => '(max-width: 820px) 100vw, 560px' ) ); ?>
		<figcaption hidden></figcaption>
	</figure>
	<div class="fjk-text">
		<h3><?php echo esc_html( $name ); ?></h3>
		<?php echo wp_kses_post( wpautop( esc_html( $fields['tekst'] ) ) ); ?>
		<?php if ( $stops ) : ?>
			<ol class="fjk-stops<?php echo count( $stops ) > 7 ? ' is-long' : ''; ?>">
				<?php foreach ( $stops as $stop ) : ?>
					<li><button type="button" aria-pressed="false" data-lat="<?php echo esc_attr( $stop['lat'] ); ?>" data-lon="<?php echo esc_attr( $stop['lon'] ); ?>" data-image="<?php echo esc_url( $stop['bilde'] ); ?>"><?php echo esc_html( $stop['navn'] ); ?></button></li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
		<?php echo $fields['ekstra'] ? '<div class="fjk-extra">' . wp_kses_post( wpautop( esc_html( $fields['ekstra'] ) ) ) . '</div>' : ''; ?>
		<?php echo Button::render( $fields, $design ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in its template. ?>
	</div>
</div>
