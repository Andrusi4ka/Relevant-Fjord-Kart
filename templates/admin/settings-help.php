<?php
/**
 * How the plugin is used, under Innstillinger.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Admin\Screen;
use Relevant\FjordKart\Tour_Type;
use Relevant\FjordKart\Tours;

defined( 'ABSPATH' ) || exit;
?>
<section>
	<h2><?php esc_html_e( 'Kortkoder', 'relevant-fjord-kart' ); ?></h2>
	<dl>
		<dt><code>[fjord_kart]</code></dt><dd><?php esc_html_e( 'Vanlig kart. Det første stoppestedet er valgt.', 'relevant-fjord-kart' ); ?></dd>
		<dt><code>bredde="full"</code></dt><dd><?php esc_html_e( 'Viser kartet i full bredde, for eksempel', 'relevant-fjord-kart' ); ?> <code>[fjord_kart bredde="full"]</code>.</dd>
		<dt><code>start="…"</code></dt><dd><?php esc_html_e( 'Åpner kartet på et bestemt sted, for eksempel', 'relevant-fjord-kart' ); ?> <code>[fjord_kart start="langfoss"]</code>.</dd>
		<dt><code>[fjord_turer havn="leirvik"]</code></dt><dd><?php esc_html_e( 'Turene fra en havn, med kart, bilder og knapp. Havner:', 'relevant-fjord-kart' ); ?> <?php echo esc_html( implode( ', ', array_keys( Tours::HARBOURS ) ) ); ?>.</dd>
		<dt><code>gruppe="…"</code></dt><dd><code>turer</code> <?php esc_html_e( 'eller', 'relevant-fjord-kart' ); ?> <code>stopp</code> <?php esc_html_e( 'viser bare den ene gruppen.', 'relevant-fjord-kart' ); ?></dd>
		<dt><code>farge="lys"</code></dt><dd><?php esc_html_e( 'For turer på lys bakgrunn. Uten er de laget for mørk bakgrunn.', 'relevant-fjord-kart' ); ?></dd>
	</dl>
</section>

<section>
	<h2><?php esc_html_e( 'Legg til en tur', 'relevant-fjord-kart' ); ?></h2>
	<ol>
		<li><?php esc_html_e( 'Gå til', 'relevant-fjord-kart' ); ?> <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . Tour_Type::TYPE ) ); ?>"><?php esc_html_e( 'Legg til tur', 'relevant-fjord-kart' ); ?></a>. <?php esc_html_e( 'Skriv navnet, og velg havnen turen starter fra.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Søk opp stoppene i den rekkefølgen båten kjører. Ruten tegnes av seg selv.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Finnes ikke stedet? Skriv navnet, velg «Nytt sted» og klikk i kartet.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Velg et bilde, og lim inn lenken for knappen hvis du har den.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Publiser. Turen kommer sist i listen på siden til havnen.', 'relevant-fjord-kart' ); ?></li>
	</ol>
</section>

<section>
	<h2><?php esc_html_e( 'Endre en tur', 'relevant-fjord-kart' ); ?></h2>
	<div>
		<p><?php esc_html_e( 'Åpne turen under', 'relevant-fjord-kart' ); ?> <a href="<?php echo esc_url( Screen::tours_url() ); ?>"><?php esc_html_e( 'Turer', 'relevant-fjord-kart' ); ?></a><?php esc_html_e( ', endre feltene og lagre.', 'relevant-fjord-kart' ); ?></p>
		<dl>
			<dt><?php esc_html_e( 'Ruten går feil', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Dra i linjen med musen dit den skal gå. Klikk på en hvit prikk for å fjerne den. «Tegn ruten på nytt» fjerner alle prikkene.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Bilde av et stopp', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Trykk på «Legg til bilde» under stoppet. Bildet vises når gjesten velger stoppet, i alle turer med det stedet.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Rekkefølge', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Lavest tall vises først. Feltet står til høyre når du redigerer turen.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Knapp', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Lim inn lenken når den er klar. Uten lenke vises knappen, men leder ingen steder.', 'relevant-fjord-kart' ); ?></dd>
		</dl>
	</div>
</section>

<section>
	<h2><?php esc_html_e( 'Sett inn kartet', 'relevant-fjord-kart' ); ?></h2>
	<ol>
		<li><?php esc_html_e( 'Kopier kortkoden.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Åpne siden og lim den inn i en tekstblokk i WPBakery, blokken «Kortkode» i WordPress eller modulen «Shortcode» i Elementor.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Lagre siden.', 'relevant-fjord-kart' ); ?></li>
	</ol>
</section>

<section>
	<h2><?php esc_html_e( 'Endre et stoppested', 'relevant-fjord-kart' ); ?></h2>
	<div>
		<p><?php esc_html_e( 'Åpne stedet under', 'relevant-fjord-kart' ); ?> <a href="<?php echo esc_url( Screen::list_url() ); ?>"><?php esc_html_e( 'Stoppesteder', 'relevant-fjord-kart' ); ?></a><?php esc_html_e( ', endre feltene og lagre. Endringen vises på alle sider som har kartet.', 'relevant-fjord-kart' ); ?></p>
		<dl>
			<dt><?php esc_html_e( 'Tittel', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Navnet i kartet og på knappen over kartet.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Tekst', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Teksten under bildet.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Navn på turen', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Vises som «Turen heter …».', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Rutebeskrivelse', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Ruten med ord, for eksempel «Leirvik – Røyksund – Espevær – Leirvik».', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Knapp', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Tekst og lenke for knappen under teksten. Uten tekst vises ingen knapp. Uten lenke vises knappen, men leder ingen steder.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Rutelinje i kartet', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Linjen som tegnes når stedet er valgt.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Breddegrad og lengdegrad', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Hvor punktet står. Fylles ut når du klikker i kartet.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Bilde', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Bildet ved siden av kartet. Bruk helst et liggende bilde.', 'relevant-fjord-kart' ); ?></dd>
			<dt><?php esc_html_e( 'Rekkefølge', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Lavest tall vises først.', 'relevant-fjord-kart' ); ?></dd>
		</dl>
	</div>
</section>

<section>
	<h2><?php esc_html_e( 'Legg til et stoppested', 'relevant-fjord-kart' ); ?></h2>
	<ol>
		<li><?php esc_html_e( 'Gå til', 'relevant-fjord-kart' ); ?> <a href="<?php echo esc_url( Screen::new_url() ); ?>"><?php esc_html_e( 'Legg til stoppested', 'relevant-fjord-kart' ); ?></a> <?php esc_html_e( 'og fyll ut feltene.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Klikk i kartet der stedet ligger.', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Velg en rutelinje, eller «Ingen, vis bare punktet».', 'relevant-fjord-kart' ); ?></li>
		<li><?php esc_html_e( 'Publiser. Stedet vises i kartet med en gang.', 'relevant-fjord-kart' ); ?></li>
	</ol>
</section>

<section>
	<h2><?php esc_html_e( 'Skjul et stoppested', 'relevant-fjord-kart' ); ?></h2>
	<p><?php esc_html_e( 'Endre status til «Kladd» og lagre. Når du publiserer stedet igjen, kommer det tilbake med samme innhold.', 'relevant-fjord-kart' ); ?></p>
</section>

<section>
	<h2><?php esc_html_e( 'Hvis noe ikke stemmer', 'relevant-fjord-kart' ); ?></h2>
	<dl>
		<dt><?php esc_html_e( 'Kortkoden vises som tekst', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Sjekk at utvidelsen Fjord Kart er aktivert, og at anførselstegnene i kortkoden er rette (").', 'relevant-fjord-kart' ); ?></dd>
		<dt><?php esc_html_e( 'Punktet mangler i kartet', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Åpne stoppestedet og klikk i kartet for å plassere punktet på nytt.', 'relevant-fjord-kart' ); ?></dd>
		<dt><?php esc_html_e( 'Fargene endres ikke', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Sjekk at temaet ikke har egen CSS for kartet, og tøm mellomlageret (cache).', 'relevant-fjord-kart' ); ?></dd>
		<dt><?php esc_html_e( 'Endringen vises ikke', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Tøm mellomlageret (cache) på nettstedet og last siden på nytt.', 'relevant-fjord-kart' ); ?></dd>
		<dt><?php esc_html_e( 'Du trenger en ny havn', 'relevant-fjord-kart' ); ?></dt><dd><?php esc_html_e( 'Nye havner, nye rutelinjer på forsiden og et større kartområde må legges inn av utvikleren.', 'relevant-fjord-kart' ); ?></dd>
	</dl>
</section>
