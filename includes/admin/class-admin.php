<?php
/**
 * Starts the parts of the admin.
 *
 * @package Relevant_Fjord_Kart
 */

namespace Relevant\FjordKart\Admin;

defined( 'ABSPATH' ) || exit;

class Admin {

	public static function init() {
		Admin_Assets::init();
		Header::init();
		Stop_List::init();
		Stop_Editor::init();
		Stop_Saver::init();
		Settings_Page::init();
		Design_Settings::init();
		Color_Picker::init();
		Whats_New::init();
		Plugin_Row::init();
	}
}
