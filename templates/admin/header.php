<?php
/**
 * The band at the top of the plugin's screens: screen (see Screen::current()).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Screen;
use Relevant\FjordKart\View;

defined( 'ABSPATH' ) || exit;
?>
<div class="fjka-top">
	<svg aria-hidden="true" focusable="false" viewBox="330 330 760 90" preserveAspectRatio="xMidYMid slice"></svg>
	<strong><?php esc_html_e( 'Fjord Kart', 'relevant-fjord-kart' ); ?></strong>
	<nav aria-label="<?php esc_attr_e( 'Fjord Kart', 'relevant-fjord-kart' ); ?>">
		<a href="<?php echo esc_url( Screen::list_url() ); ?>"<?php echo in_array( $view['screen'], array( Screen::LIST_VIEW, Screen::EDITOR ), true ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Stoppesteder', 'relevant-fjord-kart' ); ?></a>
		<a href="<?php echo esc_url( Screen::tours_url() ); ?>"<?php echo in_array( $view['screen'], array( Screen::TOURS, Screen::TOUR ), true ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Turer', 'relevant-fjord-kart' ); ?></a>
		<a href="<?php echo esc_url( Screen::settings_url() ); ?>"<?php echo Screen::SETTINGS === $view['screen'] ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Innstillinger', 'relevant-fjord-kart' ); ?></a>
	</nav>
	<?php View::show( 'admin/code', array( 'code' => '[fjord_kart]' ) ); ?>
</div>
