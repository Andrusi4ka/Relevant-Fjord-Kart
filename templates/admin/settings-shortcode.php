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
		<h2><?php esc_html_e( 'Lag kortkoden', 'relevant-fjord-kart' ); ?></h2>
		<p><?php esc_html_e( 'Velg hvordan kartet skal vises, og lim kortkoden inn på siden.', 'relevant-fjord-kart' ); ?></p>
		<p><label for="fjka-start"><?php esc_html_e( 'Åpne kartet på', 'relevant-fjord-kart' ); ?></label>
			<select id="fjka-start">
				<option value=""><?php esc_html_e( 'Første stoppested', 'relevant-fjord-kart' ); ?></option>
				<?php foreach ( $view['stops'] as $stop ) : ?>
					<option value="<?php echo esc_attr( $stop->post_name ); ?>"><?php echo esc_html( get_the_title( $stop ) ); ?></option>
				<?php endforeach; ?>
			</select></p>
		<p><label class="fjka-check"><input type="checkbox" id="fjka-full"> <?php esc_html_e( 'Full bredde, hvis temaet støtter det', 'relevant-fjord-kart' ); ?></label></p>
	</div>
	<div class="fjka-result" aria-live="polite"><?php View::show( 'admin/code', array( 'code' => '[fjord_kart]' ) ); ?></div>
</section>
