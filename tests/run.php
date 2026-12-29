<?php
/**
 * Tests of the parts that work without WordPress: php tests/run.php
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Changelog;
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

$tests = array(
	'changelog is read'                 => array( '1.10.0' => array( 'a', 'b' ), '1.9.0' => array( 'c' ) ) === $log,
	'only newer versions'               => array( '1.10.0' ) === array_keys( Changelog::after( $log, '1.9.0' ) ),
	'nothing newer'                     => array() === Changelog::after( $log, '1.10.0' ),
	'no changelog'                      => array() === Changelog::parse( 'text' ),
	'the readme has a changelog'        => (bool) Changelog::all(),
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
