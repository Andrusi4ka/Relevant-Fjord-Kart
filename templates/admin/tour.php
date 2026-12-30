<?php
/**
 * The editor of a tour, step by step: see Tours::FIELDS; post, places
 * (Places::all()) and page (address, '' for none).
 *
 * @var array $view
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Admin\Screen;
use Relevant\FjordKart\Tours;

defined( 'ABSPATH' ) || exit;

$choices = array(
	'havn'   => array( __( 'Hvor starter turen?', 'relevant-fjord-kart' ), Tours::HARBOURS, __( 'Turen vises på siden til denne havnen.', 'relevant-fjord-kart' ) ),
	'gruppe' => array( __( 'Type tur', 'relevant-fjord-kart' ), Tours::GROUPS, __( 'Bestemmer hvilken liste på siden turen kommer i.', 'relevant-fjord-kart' ) ),
);
?>
<?php if ( $view['page'] ) : ?>
	<p class="fjka-seen"><a href="<?php echo esc_url( $view['page'] . '#' . $view['post']->post_name ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Se turen på nettstedet', 'relevant-fjord-kart' ); ?> ↗</a></p>
<?php endif; ?>

<section class="fjka-step" data-step="text">
	<h3><?php esc_html_e( 'Om turen', 'relevant-fjord-kart' ); ?></h3>
	<p class="fjka-lead"><?php esc_html_e( 'Skriv navnet på turen i feltet øverst. Fyll så ut dette.', 'relevant-fjord-kart' ); ?></p>
	<div class="fjka-form">
		<?php foreach ( $choices as $name => $choice ) : ?>
			<p><label for="fjk_<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $choice[0] ); ?></label>
				<select id="fjk_<?php echo esc_attr( $name ); ?>" name="fjk_<?php echo esc_attr( $name ); ?>">
					<?php foreach ( $choice[1] as $key => $text ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $view[ $name ], $key ); ?>><?php echo esc_html( 'gruppe' === $name ? translate( $text, 'relevant-fjord-kart' ) : $text ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="description"><?php echo esc_html( $choice[2] ); ?></span></p>
		<?php endforeach; ?>
		<p><label for="fjk_tekst"><?php esc_html_e( 'Kort beskrivelse', 'relevant-fjord-kart' ); ?></label>
			<textarea id="fjk_tekst" name="fjk_tekst" rows="4"><?php echo esc_textarea( $view['tekst'] ); ?></textarea>
			<span class="description"><?php esc_html_e( 'Én eller to setninger. Skriv på norsk, for dette vises på nettstedet.', 'relevant-fjord-kart' ); ?></span></p>
		<p><label for="fjk_ekstra"><?php esc_html_e( 'Inkludert eller tillegg (valgfritt)', 'relevant-fjord-kart' ); ?></label>
			<textarea id="fjk_ekstra" name="fjk_ekstra" rows="4" placeholder="Inkludert: Ølsmaking (verdi kr. 450 per person)"><?php echo esc_textarea( $view['ekstra'] ); ?></textarea>
			<span class="description"><?php esc_html_e( 'Vises under stoppene.', 'relevant-fjord-kart' ); ?></span></p>
	</div>
</section>

<section class="fjka-step" data-step="route">
	<h3><?php esc_html_e( 'Stopp og rute', 'relevant-fjord-kart' ); ?></h3>
	<p class="fjka-lead"><?php esc_html_e( 'Legg til stedene i den rekkefølgen båten kjører, også havnen til slutt. Ruten tegnes av seg selv.', 'relevant-fjord-kart' ); ?></p>
	<div class="fjka-route" data-places="<?php echo esc_attr( wp_json_encode( $view['places'] ) ); ?>" data-picture="<?php echo esc_url( add_query_arg( 'fjk_skjult', '1', Screen::new_url() ) ); ?>">
		<div class="fjka-stops">
			<div class="fjka-nojs"><label for="fjk_stopp"><?php esc_html_e( 'Stopp, ett på hver linje', 'relevant-fjord-kart' ); ?></label>
				<textarea id="fjk_stopp" name="fjk_stopp" rows="10"><?php echo esc_textarea( $view['stopp'] ); ?></textarea></div>
			<input type="hidden" name="fjk_punkter" value="<?php echo esc_attr( $view['punkter'] ); ?>">
			<input type="hidden" name="fjk_linje" value="<?php echo esc_attr( $view['linje'] ); ?>">
			<input type="hidden" name="fjk_rute" value="<?php echo esc_attr( $view['rute'] ); ?>">
			<div class="fjka-js">
				<ol class="fjka-stop-list"></ol>
				<div class="fjka-search">
					<label for="fjka-search"><?php esc_html_e( 'Legg til stopp', 'relevant-fjord-kart' ); ?></label>
					<input type="text" id="fjka-search" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="fjka-found" aria-autocomplete="list" placeholder="<?php esc_attr_e( 'Søk, for eksempel Espevær', 'relevant-fjord-kart' ); ?>">
					<ul id="fjka-found" role="listbox" hidden></ul>
				</div>
				<button type="button" class="button fjka-return" hidden></button>
			</div>
		</div>
		<div class="fjka-js">
			<div class="fjka-map" data-others="[]">
				<svg aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMid slice"></svg>
				<p class="fjka-task" role="status" hidden><span></span> <button type="button" class="button"><?php esc_html_e( 'Avbryt', 'relevant-fjord-kart' ); ?></button></p>
				<div class="fjka-zoom"><button type="button" data-zoom="1" aria-label="<?php esc_attr_e( 'Zoom inn', 'relevant-fjord-kart' ); ?>">+</button><button type="button" data-zoom="-1" aria-label="<?php esc_attr_e( 'Zoom ut', 'relevant-fjord-kart' ); ?>">−</button><button type="button" data-zoom="0" aria-label="<?php esc_attr_e( 'Vis hele ruten', 'relevant-fjord-kart' ); ?>" title="<?php esc_attr_e( 'Vis hele ruten', 'relevant-fjord-kart' ); ?>">⤢</button></div>
				<small><?php esc_html_e( 'Kystlinje ©', 'relevant-fjord-kart' ); ?> <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a></small>
			</div>
			<div class="fjka-route-foot">
				<p class="fjka-route-status" role="status"></p>
				<button type="button" class="button" data-redraw><?php esc_html_e( 'Tegn ruten på nytt', 'relevant-fjord-kart' ); ?></button>
				<button type="button" class="button-link" data-no-line><?php esc_html_e( 'Fjern linjen', 'relevant-fjord-kart' ); ?></button>
			</div>
			<p class="description"><?php esc_html_e( 'Går linjen feil? Dra i den med musen dit den skal gå. Klikk på en hvit prikk for å fjerne den.', 'relevant-fjord-kart' ); ?></p>
		</div>
	</div>
</section>

<section class="fjka-step" data-step="image">
	<h3><?php esc_html_e( 'Bilde', 'relevant-fjord-kart' ); ?></h3>
	<p class="fjka-lead"><?php esc_html_e( 'Vises i kortet ved siden av kartet. Bruk helst et liggende bilde.', 'relevant-fjord-kart' ); ?></p>
	<?php // The ids are WordPress's own: its script puts the chosen picture here. ?>
	<div id="postimagediv"><div class="inside"><?php post_thumbnail_meta_box( $view['post'] ); ?></div></div>
</section>

<section class="fjka-step" data-step="button">
	<h3><?php esc_html_e( 'Knapp', 'relevant-fjord-kart' ); ?></h3>
	<p class="fjka-lead"><?php esc_html_e( 'Har du ikke lenken ennå, la feltet stå tomt. Knappen vises likevel, men leder ingen steder.', 'relevant-fjord-kart' ); ?></p>
	<div class="fjka-form">
		<p><label for="fjk_knapp"><?php esc_html_e( 'Tekst på knappen', 'relevant-fjord-kart' ); ?></label>
			<input type="text" id="fjk_knapp" name="fjk_knapp" value="<?php echo esc_attr( $view['knapp'] ); ?>" placeholder="<?php echo esc_attr( Tours::BUTTON ); ?>"></p>
		<p><label for="fjk_lenke"><?php esc_html_e( 'Lenke for knappen', 'relevant-fjord-kart' ); ?></label>
			<input type="text" id="fjk_lenke" name="fjk_lenke" inputmode="url" spellcheck="false" value="<?php echo esc_attr( $view['lenke'] ); ?>" placeholder="https://… /kontakt-oss/"></p>
		<div class="fjka-wide fjka-button-more">
			<label><input type="checkbox" name="fjk_fane" value="1" <?php checked( $view['fane'], '1' ); ?>> <?php esc_html_e( 'Åpne lenken i ny fane', 'relevant-fjord-kart' ); ?></label>
		</div>
	</div>
</section>

<p class="fjka-done"><?php esc_html_e( 'Ferdig? Trykk på den blå knappen for å publisere eller oppdatere, til høyre på siden. Turen kommer da på siden til havnen av seg selv.', 'relevant-fjord-kart' ); ?></p>
