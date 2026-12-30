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
<nav class="fjka-tabs" aria-label="<?php esc_attr_e( 'Innstillinger', 'relevant-fjord-kart' ); ?>">
	<?php foreach ( $view['tabs'] as $key => $name ) : ?>
		<a href="<?php echo esc_url( Screen::settings_url( $key ) ); ?>"<?php echo $key === $view['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( translate( $name, 'relevant-fjord-kart' ) ); ?></a>
	<?php endforeach; ?>
</nav>
