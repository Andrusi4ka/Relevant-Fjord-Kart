<?php
/**
 * Finds the plugin's classes: Relevant\FjordKart\Admin\Stop_List is
 * includes/admin/class-stop-list.php.
 *
 * @package Relevant_Fjord_Kart
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	function ( $class ) {
		$prefix = 'Relevant\\FjordKart\\';
		if ( 0 !== strpos( $class, $prefix ) ) {
			return;
		}
		$parts = explode( '\\', strtolower( str_replace( '_', '-', substr( $class, strlen( $prefix ) ) ) ) );
		$name  = 'class-' . array_pop( $parts ) . '.php';
		$file  = __DIR__ . '/' . implode( '/', array_merge( $parts, array( $name ) ) );
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);
