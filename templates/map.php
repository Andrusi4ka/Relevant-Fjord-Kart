<?php
/**
 * The map on a page: stops (posts), active (index), full (bool).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;
?>
<div class="fjk<?php echo $view['full'] ? ' alignfull' : ''; ?>">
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
				View::show( 'card', array( 'stop' => $stop, 'is_active' => $i === $view['active'] ) );
			}
			?>
		</div>
	</div>
</div>
