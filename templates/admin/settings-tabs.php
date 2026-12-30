<?php
/**
 * The tabs of Innstillinger: tabs (key => name), current (key).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Screen;

defined( 'ABSPATH' ) || exit;
?>
<nav class="fjka-tabs" aria-label="Innstillinger">
	<?php foreach ( $view['tabs'] as $key => $name ) : ?>
		<a href="<?php echo esc_url( Screen::settings_url( $key ) ); ?>"<?php echo $key === $view['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $name ); ?></a>
	<?php endforeach; ?>
</nav>
