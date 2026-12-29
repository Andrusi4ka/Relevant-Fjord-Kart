<?php
/**
 * Prints update.json, which every release has beside relevant-fjord-kart.zip: what
 * WordPress on a site needs to know about the newest version. The sites read
 * this one file instead of asking GitHub's API, which allows only 60 requests
 * an hour from one server (includes/class-updates.php).
 *
 * Run by release.yml, without WordPress: php .github/update-json.php > update.json
 */

$root = dirname( __DIR__ );

// The readme parser of the update checker, and what it needs of WordPress.
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ) {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8', false );
	}
	function esc_url( $url ) {
		return esc_html( $url );
	}
	function balanceTags( $text ) {
		return $text;
	}
	function wp_kses( $text ) {
		return $text; // Our own readme.txt: WordPress cleans it again when it shows it.
	}
}
require_once $root . '/vendor/plugin-update-checker/vendor/Parsedown.php';
require_once $root . '/vendor/plugin-update-checker/vendor/PucReadmeParser.php';

$main   = file_get_contents( $root . '/relevant-fjord-kart.php' );
$header = function ( $name ) use ( $main ) {
	return preg_match( '/^ \* ' . preg_quote( $name, '/' ) . ':\s*(.+?)\s*$/m', $main, $match ) ? $match[1] : '';
};
$parser = new PucReadmeParser();
$readme = $parser->parse_readme_contents( file_get_contents( $root . '/readme.txt' ) );

echo json_encode(
	array(
		'name'            => $header( 'Plugin Name' ),
		'version'         => $header( 'Version' ),
		'download_url'    => $header( 'Update URI' ) . '/releases/download/v' . $header( 'Version' ) . '/relevant-fjord-kart.zip',
		'author'          => $header( 'Author' ),
		'author_homepage' => $header( 'Author URI' ),
		'requires'        => $readme['requires_at_least'],
		'tested'          => $readme['tested_up_to'],
		'requires_php'    => $readme['requires_php'],
		'last_updated'    => gmdate( 'Y-m-d H:i:s' ),
		// Shown beside the update; from the tag, as it was in that version.
		'icons'           => array( 'svg' => str_replace( 'https://github.com/', 'https://raw.githubusercontent.com/', $header( 'Update URI' ) ) . '/v' . $header( 'Version' ) . '/docs/icon.svg' ),
		'sections'        => $readme['sections'],
	),
	JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
