<?php
/**
 * Who may use the plugin: site managers always, other roles as chosen under
 * Innstillinger. The right is given at run time and never written into the
 * roles, so deleting the plugin leaves them as they were.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart;

defined( 'ABSPATH' ) || exit;

class Access {

	const CAPABILITY = 'relevant_fjord_kart_edit';
	const MANAGE     = 'manage_options';
	const OPTION     = 'relevant_fjord_kart_roles';

	/** Everywhere, not only in the admin: the beacon counts users in WP-Cron. */
	public static function init() {
		add_filter( 'user_has_cap', array( __CLASS__, 'grant' ), 10, 4 );
	}

	/**
	 * @param array    $allcaps The user's capabilities.
	 * @param array    $caps    Asked for.
	 * @param array    $args    The check.
	 * @param \WP_User $user    The user.
	 * @return array
	 */
	public static function grant( $allcaps, $caps, $args, $user ) {
		if ( ! in_array( self::CAPABILITY, $caps, true ) ) {
			return $allcaps;
		}
		if ( ! empty( $allcaps[ self::MANAGE ] ) || array_intersect( (array) $user->roles, self::chosen() ) ) {
			$allcaps[ self::CAPABILITY ] = true;
		}
		return $allcaps;
	}

	/** @return string[] Roles given access. */
	public static function chosen() {
		return self::sanitize( get_option( self::OPTION, array() ) );
	}

	/** @return array role => name, of the roles that can be given access. */
	public static function choices() {
		$choices = array();
		foreach ( wp_roles()->roles as $role => $data ) {
			$caps = $data['capabilities'];
			// Subscribers and customers do not work with the site's content.
			if ( ! empty( $caps['edit_posts'] ) && empty( $caps[ self::MANAGE ] ) ) {
				$choices[ $role ] = $data['name'];
			}
		}
		return $choices;
	}

	/**
	 * @param mixed $value Posted or saved.
	 * @return string[]
	 */
	public static function sanitize( $value ) {
		$roles = array_filter( (array) $value, 'is_string' );
		return array_values( array_intersect( array_keys( self::choices() ), $roles ) );
	}
}
