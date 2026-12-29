<?php
/**
 * The texts of a stop in its editor: tekst, tur, via.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fjka-form">
	<p class="fjka-wide"><label for="fjk_tekst">Tekst</label>
		<textarea id="fjk_tekst" name="fjk_tekst" rows="4"><?php echo esc_textarea( $view['tekst'] ); ?></textarea></p>
	<p><label for="fjk_tur">Navn på turen</label>
		<input type="text" id="fjk_tur" name="fjk_tur" value="<?php echo esc_attr( $view['tur'] ); ?>"></p>
	<p><label for="fjk_via">Rutebeskrivelse</label>
		<input type="text" id="fjk_via" name="fjk_via" value="<?php echo esc_attr( $view['via'] ); ?>" placeholder="Leirvik – Røyksund – Espevær – Leirvik"></p>
</div>
