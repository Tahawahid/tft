<?php
/**
 * Theme supports and menus.
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Register supports + menu locations.
 */
function tft_theme_setup() {
	load_theme_textdomain('tft', TFT_THEME_DIR . '/languages');

	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support(
		'html5',
		array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script')
	);
	add_theme_support('custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	));

	register_nav_menus(
		array(
			'primary'   => __('Primary menu', 'tft'),
			'treatments'=> __('Treatments / categories menu', 'tft'),
			'footer'    => __('Footer menu', 'tft'),
			'mobile'    => __('Mobile menu', 'tft'),
		)
	);

	register_sidebar(
		array(
			'name'          => __('Treatment sidebar', 'tft'),
			'id'            => 'treatment-sidebar',
			'description'   => __('Shown on single treatment pages.', 'tft'),
			'before_widget' => '<section class="tft-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="tft-widget__title">',
			'after_title'   => '</h3>',
		)
	);
}

/**
 * Admin notice if TFT Core is missing.
 */
function tft_theme_require_plugin_notice() {
	if (! current_user_can('activate_plugins')) {
		return;
	}
	if (defined('TFT_CORE_VERSION')) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo esc_html__('The Finishing Touch theme expects the TFT Core plugin to be installed and active (treatments, fields, shortcodes, site settings).', 'tft');
	echo '</p></div>';
}
add_action('admin_notices', 'tft_theme_require_plugin_notice');

/**
 * Mobile menu fallback to primary location.
 */
function tft_mobile_menu_fallback() {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'flex flex-col gap-3 text-sm font-medium text-stone-800',
			'fallback_cb'    => false,
		)
	);
}
