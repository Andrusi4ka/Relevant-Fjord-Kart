<?php
/**
 * The window with the changes: versions (version => items).
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog class="fjka-news" aria-labelledby="fjka-news-title">
	<h2 id="fjka-news-title">Hva er nytt i Fjord Kart</h2>
	<div class="fjka-news-body">
		<?php foreach ( $view['versions'] as $version => $items ) : ?>
			<h3>Versjon <?php echo esc_html( $version ); ?></h3>
			<ul>
				<?php foreach ( $items as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</div>
	<p class="fjka-news-foot"><button type="button" class="button button-primary" data-news-close>Lukk</button></p>
</dialog>
