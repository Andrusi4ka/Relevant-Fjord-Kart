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
$cases  = array(
	''       => 'Som i temaet',
	'normal' => 'Vanlige bokstaver',
	'upper'  => 'STORE BOKSTAVER',
);
?>
<section class="fjka-design">
	<form method="post" action="options.php" data-unsaved data-shades="<?php echo esc_attr( wp_json_encode( Design::SHADES ) ); ?>" data-picker="<?php echo esc_attr( wp_json_encode( Color_Picker::config() ) ); ?>">
		<?php settings_fields( Design_Settings::GROUP ); ?>
		<h2>Utseende</h2>
		<p>Forhåndsvisningen endrer seg med en gang. Nettstedet endres når du lagrer.</p>
		<fieldset>
			<legend>Farger</legend>
			<?php
			foreach ( Design::color_settings() as $name => $default ) {
				View::show( 'admin/color-field', array( 'name' => $name, 'label' => $colors[ $name ], 'value' => $design[ $name ], 'default' => $default ) );
			}
			?>
			<ul class="fjka-warnings" role="status"></ul>
		</fieldset>
		<fieldset>
			<legend>Tekst</legend>
			<?php
			foreach ( $sizes as $name => $label ) {
				View::show( 'admin/size-field', array( 'name' => $name, 'label' => $label, 'design' => $design ) );
			}
			?>
			<p class="description">Tomt felt følger den større skjermen.</p>
			<label class="fjka-case"><span>Bokstaver i overskrift</span>
				<select name="<?php echo esc_attr( Design::OPTION ); ?>[case]" data-design="case" data-default="">
					<?php foreach ( $cases as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $design['case'], $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select></label>
		</fieldset>
		<p class="fjka-actions"><?php submit_button( 'Lagre utseende', 'primary', 'submit-design', false ); ?> <button type="button" class="button-link" data-design-reset>Tilbakestill</button></p>
	</form>
	<div class="fjka-preview">
		<?php View::show( 'admin/device-buttons' ); ?>
		<?php echo Shortcode::render( array() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in its templates. ?>
		<p>Skriften i admin er en annen enn på nettstedet, der kartet bruker skriften fra temaet.</p>
	</div>
</section>
