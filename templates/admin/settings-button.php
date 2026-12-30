<?php
/**
 * The look of the stops' buttons, part of the form under Innstillinger →
 * Utseende: design (Design::get()).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Button;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

$design  = $view['design'];
$icons   = Button::icons();
$choices = array(
	'button_style' => array( 'choice-tiles', 'Stil', array( 'flat' => 'Fylt', 'bordered' => 'Ramme', 'link' => 'Lenke' ) ),
	'button_shape' => array( 'choice-tiles', 'Form', array( 'rectangle' => 'Rett', 'rounded' => 'Avrundet', 'round' => 'Rund' ) ),
	'button_size'  => array( 'choice-select', 'Størrelse', array( 'extra-small' => 'Ekstra liten', 'small' => 'Liten', 'default' => 'Vanlig', 'large' => 'Stor', 'extra-large' => 'Ekstra stor' ) ),
	'button_icon'  => array(
		'choice-tiles',
		'Ikon',
		array(
			'none'     => 'Ingen',
			'arrow'    => 'Pil',
			'chevron'  => 'Vinkel',
			'external' => 'Pil opp til høyre',
			'plus'     => 'Pluss',
			'info'     => 'Info',
			'play'     => 'Spill av',
			'download' => 'Last ned',
			'phone'    => 'Telefon',
			'mail'     => 'E-post',
			'cart'     => 'Handlekurv',
			'calendar' => 'Kalender',
			'pin'      => 'Kartnål',
		),
	),
	'button_side'  => array( 'choice-select', 'Ikonets plass', array( 'left' => 'Til venstre for teksten', 'right' => 'Til høyre for teksten' ) ),
);
$colors  = array(
	'button_color'       => 'Farge',
	'button_color_hover' => 'Farge når pekeren er over',
	'button_text'        => 'Tekstfarge',
	'button_text_hover'  => 'Tekstfarge når pekeren er over',
);
?>
<fieldset class="fjka-button" data-icons="<?php echo esc_attr( wp_json_encode( $icons ) ); ?>" data-text-colors="<?php echo esc_attr( wp_json_encode( Button::TEXT_COLORS ) ); ?>">
	<legend><?php esc_html_e( 'Knapp', 'relevant-fjord-kart' ); ?></legend>
	<p class="description"><?php esc_html_e( 'Felles for alle stoppesteder. Tekst og lenke fyller du ut på hvert stoppested.', 'relevant-fjord-kart' ); ?></p>
	<?php
	foreach ( $choices as $name => $choice ) {
		list( $template, $label, $names ) = $choice;
		View::show(
			'admin/' . $template,
			array( 'name' => $name, 'label' => $label, 'value' => $design[ $name ], 'default' => Button::DEFAULTS[ $name ], 'choices' => $names, 'icons' => 'button_icon' === $name ? $icons : array() )
		);
	}
	foreach ( Button::COLORS as $name => $default ) {
		View::show( 'admin/color-field', array( 'name' => $name, 'label' => $colors[ $name ], 'value' => $design[ $name ], 'default' => $default ) );
	}
	?>
	<p class="description"><?php esc_html_e( 'Stor og Ekstra stor gjelder datamaskin. På nettbrett og mobil er knappen vanlig stor.', 'relevant-fjord-kart' ); ?></p>
</fieldset>
