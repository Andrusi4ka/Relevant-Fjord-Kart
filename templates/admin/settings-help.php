<?php
/**
 * How the plugin is used, under Innstillinger.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Screen;

defined( 'ABSPATH' ) || exit;
?>
<section>
	<h2>Kortkoder</h2>
	<dl>
		<dt><code>[fjord_kart]</code></dt><dd>Vanlig kart. Det første stoppestedet er valgt.</dd>
		<dt><code>bredde="full"</code></dt><dd>Viser kartet i full bredde, for eksempel <code>[fjord_kart bredde="full"]</code>.</dd>
		<dt><code>start="…"</code></dt><dd>Åpner kartet på et bestemt sted, for eksempel <code>[fjord_kart start="langfoss"]</code>.</dd>
	</dl>
</section>

<section>
	<h2>Sett inn kartet</h2>
	<ol>
		<li>Kopier kortkoden.</li>
		<li>Åpne siden og lim den inn i en tekstblokk i WPBakery, blokken «Kortkode» i WordPress eller modulen «Shortcode» i Elementor.</li>
		<li>Lagre siden.</li>
	</ol>
</section>

<section>
	<h2>Endre et stoppested</h2>
	<div>
		<p>Åpne stedet under <a href="<?php echo esc_url( Screen::list_url() ); ?>">Stoppesteder</a>, endre feltene og lagre. Endringen vises på alle sider som har kartet.</p>
		<dl>
			<dt>Tittel</dt><dd>Navnet i kartet og på knappen over kartet.</dd>
			<dt>Tekst</dt><dd>Teksten under bildet.</dd>
			<dt>Navn på turen</dt><dd>Vises som «Turen heter …».</dd>
			<dt>Rutebeskrivelse</dt><dd>Ruten med ord, for eksempel «Leirvik – Røyksund – Espevær – Leirvik».</dd>
			<dt>Knapp</dt><dd>Tekst og lenke for knappen under teksten. Uten begge deler vises ingen knapp.</dd>
			<dt>Rutelinje i kartet</dt><dd>Linjen som tegnes når stedet er valgt.</dd>
			<dt>Breddegrad og lengdegrad</dt><dd>Hvor punktet står. Fylles ut når du klikker i kartet.</dd>
			<dt>Bilde</dt><dd>Bildet ved siden av kartet. Bruk helst et liggende bilde.</dd>
			<dt>Rekkefølge</dt><dd>Lavest tall vises først.</dd>
		</dl>
	</div>
</section>

<section>
	<h2>Legg til et stoppested</h2>
	<ol>
		<li>Gå til <a href="<?php echo esc_url( Screen::new_url() ); ?>">Legg til stoppested</a> og fyll ut feltene.</li>
		<li>Klikk i kartet der stedet ligger.</li>
		<li>Velg en rutelinje, eller «Ingen, vis bare punktet».</li>
		<li>Publiser. Stedet vises i kartet med en gang.</li>
	</ol>
</section>

<section>
	<h2>Skjul et stoppested</h2>
	<p>Endre status til «Kladd» og lagre. Når du publiserer stedet igjen, kommer det tilbake med samme innhold.</p>
</section>

<section>
	<h2>Hvis noe ikke stemmer</h2>
	<dl>
		<dt>Kortkoden vises som tekst</dt><dd>Sjekk at utvidelsen Fjord Kart er aktivert, og at anførselstegnene i kortkoden er rette (").</dd>
		<dt>Punktet mangler i kartet</dt><dd>Åpne stoppestedet og klikk i kartet for å plassere punktet på nytt.</dd>
		<dt>Fargene endres ikke</dt><dd>Sjekk at temaet ikke har egen CSS for kartet, og tøm mellomlageret (cache).</dd>
		<dt>Endringen vises ikke</dt><dd>Tøm mellomlageret (cache) på nettstedet og last siden på nytt.</dd>
		<dt>Du trenger en ny rutelinje</dt><dd>Nye linjer og et større kartområde må legges inn av utvikleren.</dd>
	</dl>
</section>
