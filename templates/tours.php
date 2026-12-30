<?php
/**
 * The tours of a harbour: tours (posts), light (bool), design (Design::get()).
 *
 * @var array $view
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Design;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

$classes = array_merge( array( 'fjk', 'fjk-tours' ), $view['light'] ? array( 'fjk-tours--light' ) : array(), Design::classes( $view['design'] ), Design::tour_classes( $view['design'] ) );
$style   = Design::style( $view['design'] );
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
	<div class="fjk-tours-in">
		<div class="fjk-tabs" role="group" aria-label="Velg tur">
			<?php foreach ( $view['tours'] as $i => $tour ) : ?>
				<button type="button" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>"><?php echo esc_html( get_the_title( $tour ) ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="fjk-body">
			<div class="fjk-chart">
				<svg aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMid slice"></svg>
				<div class="fjk-labels"></div>
				<small>Kystlinje © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>. Skjematiske ruter, ikke for navigasjon.</small>
			</div>
			<div class="fjk-cards">
				<?php
				foreach ( $view['tours'] as $i => $tour ) {
					View::show( 'tour-card', array( 'tour' => $tour, 'is_active' => ! $i, 'design' => $view['design'] ) );
				}
				?>
			</div>
		</div>
	</div>
</div>
