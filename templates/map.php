<?php
/**
 * The map on a page: stops (posts), active (index), full (bool),
 * design (Design::get()).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Design;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

$classes = array_merge( array( 'fjk' ), $view['full'] ? array( 'alignfull' ) : array(), Design::classes( $view['design'] ) );
$style   = Design::style( $view['design'] );
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
	<div class="fjk-tabs" role="group" aria-label="Velg stoppested">
		<?php foreach ( $view['stops'] as $i => $stop ) : ?>
			<button type="button" aria-pressed="<?php echo $i === $view['active'] ? 'true' : 'false'; ?>"><?php echo esc_html( get_the_title( $stop ) ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="fjk-body">
		<div class="fjk-chart">
			<svg aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMid slice"></svg>
			<div class="fjk-labels"></div>
			<small>Kystlinje © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>. Skjematiske ruter, ikke for navigasjon.</small>
		</div>
		<div class="fjk-cards" aria-live="polite">
			<?php
			foreach ( $view['stops'] as $i => $stop ) {
				View::show( 'card', array( 'stop' => $stop, 'is_active' => $i === $view['active'], 'design' => $view['design'] ) );
			}
			?>
		</div>
	</div>
</div>
