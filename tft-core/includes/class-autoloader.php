<?php
/**
 * Simple PSR-4-ish autoloader for TFT_Core_* classes.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Autoloader {
	/**
	 * Register autoloader.
	 */
	public static function register() {
		spl_autoload_register(array(__CLASS__, 'autoload'));
	}

	/**
	 * @param string $class Class name.
	 */
	public static function autoload($class) {
		if (strpos($class, 'TFT_Core_') !== 0) {
			return;
		}

		$map = array(
			'TFT_Core_Plugin'           => 'class-plugin.php',
			'TFT_Core_Post_Types'       => 'class-post-types.php',
			'TFT_Core_Taxonomies'       => 'class-taxonomies.php',
			'TFT_Core_Meta'             => 'class-meta.php',
			'TFT_Core_Meta_Boxes'       => 'class-meta-boxes.php',
			'TFT_Core_Fields'           => 'class-fields.php',
			'TFT_Core_Site_Settings'    => 'class-site-settings.php',
			'TFT_Core_Shortcodes'       => 'class-shortcodes.php',
			'TFT_Core_Contact_Form'     => 'class-contact-form.php',
			'TFT_Core_Updater'          => 'class-updater.php',
			'TFT_Core_Admin_Assets'     => 'class-admin-assets.php',
		);

		if (! isset($map[ $class ])) {
			return;
		}

		$file = TFT_CORE_PATH . 'includes/' . $map[ $class ];
		if (file_exists($file)) {
			require_once $file;
		}
	}
}
