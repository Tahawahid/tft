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
 * Update URI:        https://github.com/REPLACE_OWNER/REPLACE_REPO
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

require_once TFT_CORE_PATH . 'includes/helpers.php';
require_once TFT_CORE_PATH . 'includes/class-autoloader.php';

TFT_Core_Autoloader::register();

/**
 * Boot the plugin.
 */
function tft_core_init() {
	TFT_Core_Plugin::instance()->init();
}
add_action('plugins_loaded', 'tft_core_init');

/**
 * Activation: flush rewrite rules after CPT/tax register.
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
