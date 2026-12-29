<?php
/**
 * The band at the top of the plugin's screens: on_settings (bool).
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
	<strong>Fjord Kart</strong>
	<nav aria-label="Fjord Kart">
		<a href="<?php echo esc_url( Screen::list_url() ); ?>"<?php echo $view['on_settings'] ? '' : ' aria-current="page"'; ?>>Stoppesteder</a>
		<a href="<?php echo esc_url( Screen::settings_url() ); ?>"<?php echo $view['on_settings'] ? ' aria-current="page"' : ''; ?>>Innstillinger</a>
	</nav>
	<?php View::show( 'admin/code', array( 'code' => '[fjord_kart]' ) ); ?>
</div>
