<?php
/**
 * Front-end assets.
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Enqueue compiled Tailwind CSS + theme JS.
 */
function tft_theme_assets() {
	wp_enqueue_style(
		'tft-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Sora:wght@300;400;500;600;700;800&display=swap',
		array(),
		null
	);

	$css_path = TFT_THEME_DIR . '/assets/css/main.css';
	$css_ver  = file_exists($css_path) ? (string) filemtime($css_path) : TFT_THEME_VERSION;

	wp_enqueue_style(
		'tft-main',
		TFT_THEME_URI . '/assets/css/main.css',
		array('tft-fonts'),
		$css_ver
	);

	$js_path = TFT_THEME_DIR . '/assets/js/theme.js';
	$js_ver  = file_exists($js_path) ? (string) filemtime($js_path) : TFT_THEME_VERSION;

	wp_enqueue_script(
		'tft-theme',
		TFT_THEME_URI . '/assets/js/theme.js',
		array(),
		$js_ver,
		true
	);
}
