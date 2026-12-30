<?php
/**
 * The texts of a stop in its editor: tekst, tur, via,
 * its button: knapp, lenke, fane, and skjult.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Screen;

defined( 'ABSPATH' ) || exit;
?>
<div class="fjka-form">
	<p class="fjka-wide"><label for="fjk_tekst"><?php esc_html_e( 'Tekst', 'relevant-fjord-kart' ); ?></label>
		<textarea id="fjk_tekst" name="fjk_tekst" rows="4"><?php echo esc_textarea( $view['tekst'] ); ?></textarea></p>
	<p><label for="fjk_tur"><?php esc_html_e( 'Navn på turen', 'relevant-fjord-kart' ); ?></label>
		<input type="text" id="fjk_tur" name="fjk_tur" value="<?php echo esc_attr( $view['tur'] ); ?>"></p>
	<p><label for="fjk_via"><?php esc_html_e( 'Rutebeskrivelse', 'relevant-fjord-kart' ); ?></label>
		<input type="text" id="fjk_via" name="fjk_via" value="<?php echo esc_attr( $view['via'] ); ?>" placeholder="Leirvik – Røyksund – Espevær – Leirvik"></p>
	<p><label for="fjk_knapp"><?php esc_html_e( 'Tekst på knappen', 'relevant-fjord-kart' ); ?></label>
		<input type="text" id="fjk_knapp" name="fjk_knapp" value="<?php echo esc_attr( $view['knapp'] ); ?>" placeholder="<?php esc_attr_e( 'Bestill turen', 'relevant-fjord-kart' ); ?>"></p>
	<p><label for="fjk_lenke"><?php esc_html_e( 'Lenke for knappen', 'relevant-fjord-kart' ); ?></label>
		<input type="text" id="fjk_lenke" name="fjk_lenke" inputmode="url" spellcheck="false" value="<?php echo esc_attr( $view['lenke'] ); ?>" placeholder="https://… eller /kontakt-oss/"></p>
	<div class="fjka-wide fjka-button-more">
		<label><input type="checkbox" name="fjk_fane" value="1" <?php checked( $view['fane'], '1' ); ?>> <?php esc_html_e( 'Åpne lenken i ny fane', 'relevant-fjord-kart' ); ?></label>
		<p class="description"><?php esc_html_e( 'Knappen vises under teksten når tekst er fylt ut. Uten lenke vises den, men leder ingen steder. Utseendet velger du under', 'relevant-fjord-kart' ); ?> <a href="<?php echo esc_url( Screen::settings_url() ); ?>"><?php esc_html_e( 'Innstillinger', 'relevant-fjord-kart' ); ?></a>.</p>
	</div>
	<div class="fjka-wide fjka-button-more">
		<label><input type="checkbox" name="fjk_skjult" value="1" <?php checked( $view['skjult'], '1' ); ?>> <?php esc_html_e( 'Bruk bare i turkartene', 'relevant-fjord-kart' ); ?></label>
		<p class="description"><?php esc_html_e( 'Stedet vises ikke i', 'relevant-fjord-kart' ); ?> <code>[fjord_kart]</code><?php esc_html_e( ', men bildet brukes når en tur har et stopp med samme navn.', 'relevant-fjord-kart' ); ?></p>
	</div>
</div>
