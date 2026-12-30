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
	<h2><?php esc_html_e( 'Tilgang', 'relevant-fjord-kart' ); ?></h2>
	<form method="post" action="options.php" class="fjka-roles" data-unsaved>
		<?php settings_fields( Settings_Page::GROUP ); ?>
		<p><?php esc_html_e( 'Velg hvilke roller som kan bruke Fjord Kart: se, endre, legge til og slette stoppesteder. Administratorer har alltid tilgang, og bare de kan endre dette valget.', 'relevant-fjord-kart' ); ?></p>
		<fieldset>
			<legend class="screen-reader-text"><?php esc_html_e( 'Roller med tilgang', 'relevant-fjord-kart' ); ?></legend>
			<label class="fjka-check"><input type="checkbox" checked disabled> <?php esc_html_e( 'Administrator', 'relevant-fjord-kart' ); ?> <span><?php esc_html_e( 'alltid', 'relevant-fjord-kart' ); ?></span></label>
			<?php foreach ( Access::choices() as $role => $name ) : ?>
				<label class="fjka-check"><input type="checkbox" name="<?php echo esc_attr( Access::OPTION ); ?>[]" value="<?php echo esc_attr( $role ); ?>" <?php checked( in_array( $role, Access::chosen(), true ) ); ?>> <?php echo esc_html( translate_user_role( $name ) ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<?php submit_button( __( 'Lagre endringer', 'relevant-fjord-kart' ), 'primary', 'submit', false ); ?>
	</form>
</section>
