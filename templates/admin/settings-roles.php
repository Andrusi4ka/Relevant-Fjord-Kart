<?php
/**
 * Who has access, under Innstillinger. Shown to site managers only.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Access;
use Relevant\FjordKart\Admin\Settings_Page;

defined( 'ABSPATH' ) || exit;
?>
<section>
	<h2>Tilgang</h2>
	<form method="post" action="options.php" class="fjka-roles" data-unsaved>
		<?php settings_fields( Settings_Page::GROUP ); ?>
		<p>Velg hvilke roller som kan bruke Fjord Kart: se, endre, legge til og slette stoppesteder. Administratorer har alltid tilgang, og bare de kan endre dette valget.</p>
		<fieldset>
			<legend class="screen-reader-text">Roller med tilgang</legend>
			<label class="fjka-check"><input type="checkbox" checked disabled> Administrator <span>alltid</span></label>
			<?php foreach ( Access::choices() as $role => $name ) : ?>
				<label class="fjka-check"><input type="checkbox" name="<?php echo esc_attr( Access::OPTION ); ?>[]" value="<?php echo esc_attr( $role ); ?>" <?php checked( in_array( $role, Access::chosen(), true ) ); ?>> <?php echo esc_html( translate_user_role( $name ) ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<?php submit_button( 'Lagre endringer', 'primary', 'submit', false ); ?>
	</form>
</section>
