<?php
/**
 * The texts of a stop in its editor: tekst, tur, via,
 * and its button: knapp, lenke, fane.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Screen;

defined( 'ABSPATH' ) || exit;
?>
<div class="fjka-form">
	<p class="fjka-wide"><label for="fjk_tekst">Tekst</label>
		<textarea id="fjk_tekst" name="fjk_tekst" rows="4"><?php echo esc_textarea( $view['tekst'] ); ?></textarea></p>
	<p><label for="fjk_tur">Navn på turen</label>
		<input type="text" id="fjk_tur" name="fjk_tur" value="<?php echo esc_attr( $view['tur'] ); ?>"></p>
	<p><label for="fjk_via">Rutebeskrivelse</label>
		<input type="text" id="fjk_via" name="fjk_via" value="<?php echo esc_attr( $view['via'] ); ?>" placeholder="Leirvik – Røyksund – Espevær – Leirvik"></p>
	<p><label for="fjk_knapp">Tekst på knappen</label>
		<input type="text" id="fjk_knapp" name="fjk_knapp" value="<?php echo esc_attr( $view['knapp'] ); ?>" placeholder="Bestill turen"></p>
	<p><label for="fjk_lenke">Lenke for knappen</label>
		<input type="text" id="fjk_lenke" name="fjk_lenke" inputmode="url" spellcheck="false" value="<?php echo esc_attr( $view['lenke'] ); ?>" placeholder="https://… eller /kontakt-oss/"></p>
	<div class="fjka-wide fjka-button-more">
		<label><input type="checkbox" name="fjk_fane" value="1" <?php checked( $view['fane'], '1' ); ?>> Åpne lenken i ny fane</label>
		<p class="description">Knappen vises under teksten når både tekst og lenke er fylt ut. Utseendet velger du under <a href="<?php echo esc_url( Screen::settings_url() ); ?>">Innstillinger</a>.</p>
	</div>
</div>
