<?php
/**
 * Main plugin orchestrator.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Plugin {
	/**
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * @return self
	 */
	public static function instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hook subsystems.
	 */
	public function init() {
		load_plugin_textdomain('tft-core', false, dirname(plugin_basename(TFT_CORE_FILE)) . '/languages');

		TFT_Core_Post_Types::register();
		TFT_Core_Taxonomies::register();

		TFT_Core_Site_Settings::instance()->hooks();
		TFT_Core_Meta_Boxes::instance()->hooks();
		TFT_Core_Shortcodes::instance()->hooks();
		TFT_Core_Contact_Form::instance()->hooks();
		TFT_Core_Admin_Assets::instance()->hooks();
		TFT_Core_Updater::instance()->hooks();
	}
}
