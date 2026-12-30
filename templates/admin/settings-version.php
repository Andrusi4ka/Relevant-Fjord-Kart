<?php
/**
 * The version and its log, under Innstillinger.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

defined( 'ABSPATH' ) || exit;
?>
<section>
	<h2><?php esc_html_e( 'Versjon', 'relevant-fjord-kart' ); ?></h2>
	<p><?php esc_html_e( 'Du bruker versjon', 'relevant-fjord-kart' ); ?> <?php echo esc_html( RELEVANT_FJORD_KART_VERSION ); ?>. <button type="button" class="button-link" data-news-open><?php esc_html_e( 'Se hva som er nytt', 'relevant-fjord-kart' ); ?></button></p>
</section>
