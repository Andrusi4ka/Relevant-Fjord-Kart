<?php
/**
 * Makes the shortcode under Innstillinger: stops (posts).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;
?>
<section class="fjka-builder">
	<div>
		<h2>Lag kortkoden</h2>
		<p>Velg hvordan kartet skal vises, og lim kortkoden inn på siden.</p>
		<p><label for="fjka-start">Åpne kartet på</label>
			<select id="fjka-start">
				<option value="">Første stoppested</option>
				<?php foreach ( $view['stops'] as $stop ) : ?>
					<option value="<?php echo esc_attr( $stop->post_name ); ?>"><?php echo esc_html( get_the_title( $stop ) ); ?></option>
				<?php endforeach; ?>
			</select></p>
		<p><label class="fjka-check"><input type="checkbox" id="fjka-full"> Full bredde, hvis temaet støtter det</label></p>
	</div>
	<div class="fjka-result" aria-live="polite"><?php View::show( 'admin/code', array( 'code' => '[fjord_kart]' ) ); ?></div>
</section>
