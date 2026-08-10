<?php
/**
 * Theme bootstrap.
 */

if (! defined('ABSPATH')) {
	exit;
}

define('TFT_THEME_VERSION', '0.1.0');
define('TFT_THEME_DIR', get_template_directory());
define('TFT_THEME_URI', get_template_directory_uri());

/**
 * GitHub repo for theme zip updates (owner/repo). Overridden by TFT Core setting when available.
 */
if (! defined('TFT_THEME_GITHUB_REPO')) {
	define('TFT_THEME_GITHUB_REPO', 'REPLACE_OWNER/REPLACE_REPO');
}

require_once TFT_THEME_DIR . '/inc/setup.php';
require_once TFT_THEME_DIR . '/inc/assets.php';
require_once TFT_THEME_DIR . '/inc/updater.php';

add_action('after_setup_theme', 'tft_theme_setup');
add_action('wp_enqueue_scripts', 'tft_theme_assets');
add_action('after_setup_theme', 'tft_theme_updater_boot', 20);
