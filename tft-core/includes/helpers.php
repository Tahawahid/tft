<?php
/**
 * Shared helpers.
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Get a site setting option value.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Default.
 * @return mixed
 */
function tft_get_setting($key, $default = '') {
	$settings = get_option('tft_site_settings', array());
	return isset($settings[ $key ]) ? $settings[ $key ] : $default;
}

/**
 * Get post meta with default.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key (without tft_ prefix handling — pass full key).
 * @param mixed  $default Default.
 * @return mixed
 */
function tft_get_meta($post_id, $key, $default = '') {
	$value = get_post_meta($post_id, $key, true);
	return ('' === $value || null === $value) ? $default : $value;
}

/**
 * Get term meta with default.
 *
 * @param int    $term_id Term ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default.
 * @return mixed
 */
function tft_get_term_meta($term_id, $key, $default = '') {
	$value = get_term_meta($term_id, $key, true);
	return ('' === $value || null === $value) ? $default : $value;
}

/**
 * Detect which TFT page shortcode is present in content.
 *
 * @param string $content Post content.
 * @return string Shortcode tag without brackets, or empty.
 */
function tft_detect_page_shortcode($content) {
	$tags = array('tft_home', 'tft_about', 'tft_contact');
	foreach ($tags as $tag) {
		if (has_shortcode($content, $tag) || false !== strpos($content, '[' . $tag)) {
			return $tag;
		}
	}
	return '';
}

/**
 * Sanitize a text field that allows basic HTML (for short blurbs).
 *
 * @param string $value Raw.
 * @return string
 */
function tft_sanitize_html($value) {
	return wp_kses_post($value);
}
