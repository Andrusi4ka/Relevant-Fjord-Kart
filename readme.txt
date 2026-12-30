=== Relevant Fjord Kart ===
Contributors: andrusi4ka
Tags: map, boat, routes, norway, shortcode
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.7.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Interaktivt sjøkart over Sunnhordland med stoppesteder og båtruter.

== Description ==

Fjord Kart viser et kart over kysten i Sunnhordland. Gjesten velger et stoppested, og en båt kjører ruten fra Leirvik mens bildet og teksten byttes.

* Sett inn kartet med kortkoden `[fjord_kart]`. Velg bredde og startsted under Fjord Kart → Innstillinger.
* Rediger stoppestedene i admin: bilde, tekst, tur, rutelinje og plassering. Klikk i kartet for å flytte punktet.
* Legg til en knapp på hvert stoppested, for eksempel til bestilling, og velg stil, form, størrelse, ikon og farger.
* Velg farger (også gjennomsiktige), bokstaver og tekststørrelse for datamaskin, nettbrett og mobil, med forhåndsvisning.
* Velg hvilke roller som har tilgang.
* Kartet ligger i utvidelsen. Det trenger ingen nøkkel og henter ingenting fra andre nettsteder.
* Fungerer med alle temaer, og tar skriften fra temaet.

Kystlinje: © OpenStreetMap-bidragsytere (ODbL). Rutene er skjematiske og ikke for navigasjon.

Rapport til Relevant: Én gang i døgnet, og når en av utvidelsene fra Relevant blir installert, oppdatert, slått av eller på eller slettet, sender nettstedet dette til Relevant AS: adressen, versjonene av WordPress og PHP, versjonen av utvidelsen og en eventuell nyere versjon, hvor mange brukere i hver rolle som har tilgang, og rollen (aldri navnet) til den som gjorde endringen. Det sender også det utvidelsen sier om seg selv: beskrivelse, utvikler, krav, siste endringer og bildene i README. Slik vet Relevant hvor noe må rettes. Relevant kan be nettstedet om å rapportere eller oppdatere utvidelsen. Ingenting av dette kjører på nettstedets egne sider.

Oppdateringer kommer fra GitHub og vises under Utvidelser som vanlig. Bruker [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (MIT). Fargevelgeren er [Pickr](https://github.com/Simonwep/pickr) (MIT).

== Installation ==

1. Last ned `relevant-fjord-kart.zip` fra siste utgivelse på https://github.com/Andrusi4ka/Relevant-Fjord-Kart/releases.
2. Gå til Utvidelser → Legg til → Last opp utvidelse, velg filen og aktiver.
3. Lim inn `[fjord_kart]` på siden der kartet skal vises.

== Frequently Asked Questions ==

= Hva skjer når jeg sletter utvidelsen? =

Stoppestedene, turene, innstillingene og alt annet utvidelsen har lagret i databasen, blir slettet. Bildene blir liggende i mediebiblioteket. Hvis du bare deaktiverer den, slettes ingenting.

== Changelog ==

= 1.7.0 =
* Språk: Velg norsk eller ukrainsk for Fjord Kart i admin, under Innstillinger → Språk. Valget gjelder bare deg.
* Turer: Redigeringen er delt i fire steg, med hjelp og kart.
* Ruten tegnes av seg selv langs vannet når du velger stopp. Dra i linjen for å endre den.
* Søk opp stopp, dra dem i rekkefølge, og legg til nye steder ved å klikke i kartet.
* En ny tur kommer sist i listen.

= 1.6.1 =
* Turer: Velg for nettbrett og mobil om knappene står på flere linjer eller på én linje med rulling, under Innstillinger → Utseende → Turer.

= 1.6.0 =
* Turer: Vis turene fra en havn med kart, bilder av stoppene og knapp, med kortkoden `[fjord_turer havn="leirvik"]`.
* Rediger turene i admin under Turer: bilde, tekst, stopp, rutelinje og knapp.
* Et stoppested kan brukes bare i turkartene.
* Knappen vises også før lenken er klar. Bare teksten må fylles ut.

= 1.5.0 =
* Knapp: Hvert stoppested kan ha en knapp med egen tekst og lenke, også til en ny fane.
* Velg stil, form, størrelse, ikon og farger for knappen under Innstillinger, med forhåndsvisning.
* Velg hvor høyt kartet skal være på datamaskin, nettbrett og mobil.
* Innstillinger er delt i faner, så det er lettere å finne fram.
* Kart uten egne valg ser ut som før.

= 1.4.0 =
* Utseende: Velg farger for sjø, land, rute, båt, tekst og bakgrunnen i fanene under Innstillinger, med forhåndsvisning.
* Fargevelgeren har gjennomsiktighet, pipette og en knapp for standardfargen.
* Velg størrelse på overskrift og tekst for datamaskin, nettbrett og mobil, og om overskriften skal ha store bokstaver.
* Du får en advarsel hvis fargene gjør kartet vanskelig å lese.
* Kart uten egne valg ser ut som før.

= 1.3.0 =
* Nytt navn: Relevant Fjord Kart. Kortkoden er den samme.
* Tilgang: Velg under Innstillinger hvilke roller som kan bruke utvidelsen.
* Dette vinduet viser hva som er nytt etter en oppdatering.
* Du får et spørsmål før du forlater en side med endringer som ikke er lagret.
* Oppdateringer kommer rett i WordPress, under Utvidelser.
* Når du sletter utvidelsen, slettes også stoppestedene og innstillingene. Bildene i mediebiblioteket blir værende.
* Eget ikon i menyen og ved oppdateringer.
* Kartet laster raskere: Filene er omtrent halvert.

= 1.2.0 =
* Nytt utseende i admin, med bilder i listen over stoppesteder.
* Plasser et stoppested ved å klikke i kartet.
* Lag kortkoden med noen få valg under Innstillinger.

= 1.1.0 =
* Bruksanvisning og kortkoder under Innstillinger.

= 1.0.0 =
* Første versjon: Kart med stoppesteder, ruter og kortkode.
