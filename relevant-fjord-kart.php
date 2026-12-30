<?php
/**
 * Plugin Name:       Relevant Fjord Kart
 * Description:       Interaktivt sjøkart over Sunnhordland med stoppesteder og båtruter. Settes inn med kortkoden [fjord_kart], og turene med [fjord_turer].
 * Version:           1.7.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Relevant AS
 * Author URI:        https://relevant.no/
 * Update URI:        https://github.com/Andrusi4ka/Relevant-Fjord-Kart
 * License:           GPL-2.0-or-later
 * Text Domain:       relevant-fjord-kart
 *
 * @package Relevant_Fjord_Kart
 */

defined( 'ABSPATH' ) || exit;

define( 'RELEVANT_FJORD_KART_VERSION', '1.7.0' );
define( 'RELEVANT_FJORD_KART_FILE', __FILE__ );
define( 'RELEVANT_FJORD_KART_DIR', plugin_dir_path( __FILE__ ) );
define( 'RELEVANT_FJORD_KART_REPOSITORY', 'https://github.com/Andrusi4ka/Relevant-Fjord-Kart/' );

// Reports to Relevant (beacon/README.md): never on the site's own pages.
require_once __DIR__ . '/beacon/load.php';
Relevant_Beacon_Loader::plugin( 'relevant-fjord-kart', __FILE__, 'Relevant Fjord Kart', 'relevant_fjord_kart_edit', 'Andrusi4ka/Relevant-Fjord-Kart' );

require_once __DIR__ . '/includes/autoload.php';
Relevant\FjordKart\Plugin::init();
