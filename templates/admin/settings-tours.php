<?php
/**
 * How the list of tours is shown on smaller screens, part of the form under
 * Innstillinger → Utseende: design (Design::get()).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Design;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;

$labels = array(
	'tour_tabs_tablet' => 'Nettbrett',
	'tour_tabs_mobile' => 'Mobil',
);
?>
<fieldset>
	<legend><?php esc_html_e( 'Knappene for turene', 'relevant-fjord-kart' ); ?></legend>
	<p class="description"><?php esc_html_e( 'Gjelder', 'relevant-fjord-kart' ); ?> <code>[fjord_turer]</code><?php esc_html_e( '. På brede skjermer står turene alltid i en liste ved siden av kartet.', 'relevant-fjord-kart' ); ?></p>
	<?php
	foreach ( $labels as $name => $label ) {
		View::show(
			'admin/choice-tiles',
			array( 'name' => $name, 'label' => $label, 'value' => $view['design'][ $name ], 'default' => Design::TOUR_TABS_CHOICES[0], 'choices' => array( 'inline' => 'Flere linjer', 'scroll' => 'Én linje med rulling' ) )
		);
	}
	?>
	<p class="description"><?php esc_html_e( '«Flere linjer» viser alle turene samtidig. Forhåndsvisningen viser kartet med stoppesteder, ikke turene.', 'relevant-fjord-kart' ); ?></p>
</fieldset>
