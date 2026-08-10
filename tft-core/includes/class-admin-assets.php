<?php
/**
 * Admin CSS/JS (media picker for image fields).
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Admin_Assets {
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
	 * Hooks.
	 */
	public function hooks() {
		add_action('admin_enqueue_scripts', array($this, 'enqueue'));
	}

	/**
	 * @param string $hook Hook suffix.
	 */
	public function enqueue($hook) {
		$screen = function_exists('get_current_screen') ? get_current_screen() : null;
		if (! $screen) {
			return;
		}

		$allowed  = array('page', 'treatment', 'edit-treatment_category');
		$taxonomy = isset($screen->taxonomy) ? $screen->taxonomy : '';
		if (! in_array($screen->id, $allowed, true) && 'treatment_category' !== $taxonomy) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script(
			'tft-core-admin',
			TFT_CORE_URL . 'assets/js/admin.js',
			array('jquery'),
			TFT_CORE_VERSION,
			true
		);
		wp_enqueue_style(
			'tft-core-admin',
			TFT_CORE_URL . 'assets/css/admin.css',
			array(),
			TFT_CORE_VERSION
		);
	}
}
