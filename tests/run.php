<?php
/**
 * Tests of the parts that work without WordPress: php tests/run.php
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Button;
use Relevant\FjordKart\Changelog;
use Relevant\FjordKart\Color;
use Relevant\FjordKart\Design;
use Relevant\FjordKart\Map_Area;
use Relevant\FjordKart\Updates;

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

define( 'ABSPATH', __DIR__ );
define( 'RELEVANT_FJORD_KART_DIR', dirname( __DIR__ ) . '/' );
define( 'RELEVANT_FJORD_KART_REPOSITORY', 'https://github.com/Andrusi4ka/Relevant-Fjord-Kart/' );
require dirname( __DIR__ ) . '/includes/autoload.php';

$release = function ( $url ) {
	return Updates::only_own_releases( (object) array( 'download_url' => $url ) );
};
$log     = Changelog::parse( "== Changelog ==\r\n\r\n= 1.10.0 =\r\n* a\r\n* b\r\n\r\n= 1.9.0 =\r\n* c\r\n" );
$plain   = Design::sanitize( array() );
$chosen  = Design::sanitize( array( 'sea' => '#FF0000', 'land' => 'red;}', 'heading' => '900', 'body' => '-3', 'case' => 'x', 'text' => array( 'a' ) ) );
$button  = Design::sanitize( array( 'button_style' => 'link', 'button_shape' => 'round', 'button_icon' => '../../x', 'button_color' => '#FF0000' ) );

$tests = array(
	'changelog is read'                 => array( '1.10.0' => array( 'a', 'b' ), '1.9.0' => array( 'c' ) ) === $log,
	'only newer versions'               => array( '1.10.0' ) === array_keys( Changelog::after( $log, '1.9.0' ) ),
	'nothing newer'                     => array() === Changelog::after( $log, '1.10.0' ),
	'no changelog'                      => array() === Changelog::parse( 'text' ),
	'the readme has a changelog'        => (bool) Changelog::all(),
	'nothing chosen, nothing written'   => '' === Design::style( $plain ) && array() === Design::classes( $plain ),
	'a chosen colour is written'        => 0 === strpos( Design::style( $chosen ), '--fjk-sea:#ff0000;--fjk-land:#ffffff;' ),
	'wrong values get the default'      => '#ffffff' === $chosen['land'] && '#29495b' === $chosen['text'] && '' === $chosen['case'],
	'sizes stay within the limits'      => 48 === $chosen['heading'] && 0 === $chosen['body'],
	'a see-through colour'              => 'rgba(255,0,0,0.5)' === Design::sanitize( array( 'sea' => 'RGBA(255, 0, 0, 0.5)' ) )['sea'],
	'no other colour text'              => '' === Color::sanitize( 'rgba(256,0,0,0.5)' ) . Color::sanitize( 'rgba(1,1,1,2)' ) . Color::sanitize( "#ffffff\n" ) . Color::sanitize( 'red;}' ),
	'only the tabs chosen'              => '--fjk-tabs:#dddddd;' === Design::style( Design::sanitize( array( 'tabs' => '#dddddd' ) ) ),
	'white names on dark tabs'          => '--fjk-tabs:#0a2c42;--fjk-tabs-text:#ffffff;' === Design::style( Design::sanitize( array( 'tabs' => '#0a2c42' ) ) ) && ! Color::is_dark( 'rgba(0,0,0,0.2)' ),
	'a size for one screen'             => array( 'fjk-has-body-mobile' ) === Design::classes( Design::sanitize( array( 'body_mobile' => '15' ) ) ) && '--fjk-body-mobile:15px;' === Design::style( Design::sanitize( array( 'body_mobile' => '15' ) ) ),
	'a height for each screen'          => '--fjk-height:900px;--fjk-height-mobile:250px;' === Design::style( Design::sanitize( array( 'height' => '900', 'height_mobile' => '10' ) ) ),
	'only the button colour chosen'     => '--fjk-button-color:#ff0000;' === Design::style( $button ),
	'no other icon'                     => 'none' === $button['button_icon'],
	'a link has no shape'               => array( 'fjk-button', 'fjk-button--link', 'fjk-button--default' ) === Button::classes( $button ),
	'every icon has its file'           => ! array_filter( Button::icons(), function ( $svg ) {
		return 0 !== strpos( $svg, '<svg class="fjk-button-icon"' );
	} ),
	'no text, no button'                => '' === Button::render( array( 'knapp' => '', 'lenke' => '/', 'fane' => '' ), $plain ),
	'inside the map'                    => Map_Area::contains( '59.9081', '5.0673' ),
	'outside the map'                   => ! Map_Area::contains( '58.9', '5.7' ),
	'coordinates missing'               => ! Map_Area::contains( '', '' ),
	'unknown route'                     => '' === Map_Area::known_route( 'x' ),
	'own release'                       => null !== $release( RELEVANT_FJORD_KART_REPOSITORY . 'releases/download/v1.0.0/relevant-fjord-kart.zip' ),
	'release from elsewhere refused'    => null === $release( 'https://example.com/relevant-fjord-kart.zip' ),
	'no answer'                         => null === Updates::only_own_releases( null ),
);

$failed = array_keys( array_filter( $tests, function ( $passed ) {
	return ! $passed;
} ) );
echo count( $tests ) - count( $failed ), ' of ', count( $tests ), " passed\n";
foreach ( $failed as $name ) {
	echo "FAILED: $name\n";
}
exit( $failed ? 1 : 0 );
