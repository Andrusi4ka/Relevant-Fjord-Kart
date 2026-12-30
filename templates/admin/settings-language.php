<?php
/**
 * The language of the plugin for this user, under Innstillinger.
 *
 * @var array $view
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Admin\Language_Setting;
use Relevant\FjordKart\Language;

defined( 'ABSPATH' ) || exit;
?>
<section>
	<h2><?php esc_html_e( 'Språk', 'relevant-fjord-kart' ); ?></h2>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="fjka-roles" data-unsaved>
		<input type="hidden" name="action" value="<?php echo esc_attr( Language_Setting::ACTION ); ?>">
		<?php wp_nonce_field( Language_Setting::ACTION ); ?>
		<p><?php esc_html_e( 'Språket i Fjord Kart her i admin. Valget gjelder bare deg. Nettstedet er alltid på norsk.', 'relevant-fjord-kart' ); ?></p>
		<fieldset>
			<legend class="screen-reader-text"><?php esc_html_e( 'Språk', 'relevant-fjord-kart' ); ?></legend>
			<?php foreach ( Language::CHOICES as $key => $name ) : ?>
				<label class="fjka-check" lang="<?php echo esc_attr( $key ); ?>"><input type="radio" name="fjk_sprak" value="<?php echo esc_attr( $key ); ?>" <?php checked( Language::current(), $key ); ?>> <?php echo esc_html( $name ); ?></label>
			<?php endforeach; ?>
		</fieldset>
		<?php submit_button( __( 'Lagre språk', 'relevant-fjord-kart' ), 'primary', 'submit', false ); ?>
	</form>
</section>
