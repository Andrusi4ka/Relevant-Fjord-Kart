<?php
/**
 * The colours and the text of the map, under Innstillinger, with a preview:
 * design (Design::get()).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Color_Picker;
use Relevant\FjordKart\Admin\Design_Settings;
use Relevant\FjordKart\Design;
use Relevant\FjordKart\Shortcode;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

$design = $view['design'];
$colors = array(
	'sea'    => 'Sjø',
	'land'   => 'Land',
	'deep'   => 'Rute, navn og overskrifter',
	'accent' => 'Båt',
	'text'   => 'Tekst',
	'tabs'   => 'Bakgrunn i fanene',
);
$sizes  = array(
	'heading' => 'Overskrift',
	'body'    => 'Tekst',
);
$parts  = array(
	'kart'  => 'Kart',
	'tekst' => 'Tekst',
	'knapp' => 'Knapp',
	'turer' => 'Turer',
);
$cases  = array(
	''       => 'Som i temaet',
	'normal' => 'Vanlige bokstaver',
	'upper'  => 'STORE BOKSTAVER',
);
?>
<section class="fjka-design">
	<form method="post" action="options.php" data-unsaved data-shades="<?php echo esc_attr( wp_json_encode( Design::SHADES ) ); ?>" data-picker="<?php echo esc_attr( wp_json_encode( Color_Picker::config() ) ); ?>">
		<?php settings_fields( Design_Settings::GROUP ); ?>
		<h2 class="screen-reader-text"><?php esc_html_e( 'Utseende', 'relevant-fjord-kart' ); ?></h2>
		<div class="fjka-parts" role="tablist" aria-label="<?php esc_attr_e( 'Utseende', 'relevant-fjord-kart' ); ?>" hidden>
			<?php foreach ( $parts as $key => $label ) : ?>
				<button type="button" role="tab" id="fjka-tab-<?php echo esc_attr( $key ); ?>" aria-controls="fjka-part-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( translate( $label, 'relevant-fjord-kart' ) ); ?></button>
			<?php endforeach; ?>
		</div>
		<div id="fjka-part-kart" role="tabpanel" aria-labelledby="fjka-tab-kart">
			<fieldset>
				<legend><?php esc_html_e( 'Farger', 'relevant-fjord-kart' ); ?></legend>
				<?php
				foreach ( array_intersect_key( Design::color_settings(), $colors ) as $name => $default ) {
					View::show( 'admin/color-field', array( 'name' => $name, 'label' => $colors[ $name ], 'value' => $design[ $name ], 'default' => $default ) );
				}
				?>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( 'Høyde', 'relevant-fjord-kart' ); ?></legend>
				<?php View::show( 'admin/size-field', array( 'name' => 'height', 'label' => 'Høyde på kartet', 'design' => $design ) ); ?>
				<p class="description"><?php esc_html_e( 'Tomt felt følger den større skjermen. Kartet blir aldri høyere enn at hele ruten vises: på mobil omtrent like høyt som skjermen er bred.', 'relevant-fjord-kart' ); ?></p>
			</fieldset>
		</div>
		<div id="fjka-part-tekst" role="tabpanel" aria-labelledby="fjka-tab-tekst">
			<fieldset>
				<legend><?php esc_html_e( 'Tekst', 'relevant-fjord-kart' ); ?></legend>
				<?php
				foreach ( $sizes as $name => $label ) {
					View::show( 'admin/size-field', array( 'name' => $name, 'label' => $label, 'design' => $design ) );
				}
				?>
				<p class="description"><?php esc_html_e( 'Tomt felt følger den større skjermen.', 'relevant-fjord-kart' ); ?></p>
				<label class="fjka-case"><span><?php esc_html_e( 'Bokstaver i overskrift', 'relevant-fjord-kart' ); ?></span>
					<select name="<?php echo esc_attr( Design::OPTION ); ?>[case]" data-design="case" data-default="">
						<?php foreach ( $cases as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $design['case'], $key ); ?>><?php echo esc_html( translate( $label, 'relevant-fjord-kart' ) ); ?></option>
						<?php endforeach; ?>
					</select></label>
			</fieldset>
		</div>
		<div id="fjka-part-knapp" role="tabpanel" aria-labelledby="fjka-tab-knapp">
			<?php View::show( 'admin/settings-button', array( 'design' => $design ) ); ?>
		</div>
		<div id="fjka-part-turer" role="tabpanel" aria-labelledby="fjka-tab-turer">
			<?php View::show( 'admin/settings-tours', array( 'design' => $design ) ); ?>
		</div>
		<ul class="fjka-warnings" role="status"></ul>
		<p class="fjka-actions"><?php submit_button( __( 'Lagre utseende', 'relevant-fjord-kart' ), 'primary', 'submit-design', false ); ?> <button type="button" class="button-link" data-design-reset><?php esc_html_e( 'Tilbakestill alt', 'relevant-fjord-kart' ); ?></button></p>
	</form>
	<div class="fjka-preview">
		<?php View::show( 'admin/device-buttons' ); ?>
		<?php echo Shortcode::render( array() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in its templates. ?>
		<p><?php esc_html_e( 'Nettstedet endres først når du lagrer. Skriften i admin er en annen enn på nettstedet, der kartet bruker skriften fra temaet.', 'relevant-fjord-kart' ); ?></p>
	</div>
</section>
