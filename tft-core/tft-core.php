<?php
/**
 * Plugin Name:       TFT Core
 * Plugin URI:        https://github.com/REPLACE_OWNER/REPLACE_REPO
 * Description:       Custom post types, fields, shortcodes, site settings, and contact form for The Finishing Touch.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            The Finishing Touch
 * License:           GPL-2.0-or-later
 * Text Domain:       tft-core
 */

if (! defined('ABSPATH')) {
	exit;
}

define('TFT_CORE_VERSION', '0.1.0');
define('TFT_CORE_FILE', __FILE__);
define('TFT_CORE_PATH', plugin_dir_path(__FILE__));
define('TFT_CORE_URL', plugin_dir_url(__FILE__));

/**
 * GitHub public repo for plugin updates (owner/repo).
 * Change after the repo exists. Release assets must include tft-core.zip.
 */
if (! defined('TFT_CORE_GITHUB_REPO')) {
	define('TFT_CORE_GITHUB_REPO', 'REPLACE_OWNER/REPLACE_REPO');
}

/**
 * Load plugin PHP files. Fails clearly if the zip was incomplete.
 *
 * @return bool
 */
function tft_core_load_files() {
	$files = array(
		'includes/helpers.php',
		'includes/class-post-types.php',
		'includes/class-taxonomies.php',
		'includes/class-meta.php',
		'includes/class-fields.php',
		'includes/class-meta-boxes.php',
		'includes/class-site-settings.php',
		'includes/class-shortcodes.php',
		'includes/class-contact-form.php',
		'includes/class-updater.php',
		'includes/class-admin-assets.php',
		'includes/class-plugin.php',
	);

	foreach ($files as $relative) {
		$path = TFT_CORE_PATH . $relative;
		if (! file_exists($path)) {
			if (function_exists('wp_die')) {
				wp_die(
					sprintf(
						/* translators: %s: relative file path */
						esc_html__('TFT Core is missing required file: %s. Re-upload the full plugin folder (not a partial zip).', 'tft-core'),
						esc_html($relative)
					),
					esc_html__('TFT Core install error', 'tft-core'),
					array('response' => 500, 'back_link' => true)
				);
			}
			return false;
		}
		require_once $path;
	}

	return true;
}

if (! tft_core_load_files()) {
	return;
}

/**
 * Boot the plugin after WordPress is ready.
 */
function tft_core_init() {
	TFT_Core_Plugin::instance()->init();
}
add_action('plugins_loaded', 'tft_core_init');

/**
 * CPT / taxonomies must register on init (not plugins_loaded).
 */
function tft_core_register_content_types() {
	TFT_Core_Post_Types::register();
	TFT_Core_Taxonomies::register();
}
add_action('init', 'tft_core_register_content_types', 5);

/**
 * Activation: register types then flush rewrites.
 */
function tft_core_activate() {
	TFT_Core_Post_Types::register();
	TFT_Core_Taxonomies::register();
	flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'tft_core_activate');

/**
 * Deactivation: flush rewrite rules.
 */
function tft_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'tft_core_deactivate');
