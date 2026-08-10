<?php
/**
 * Page shortcodes — thin wrappers that load theme template parts when available.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Shortcodes {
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
		add_shortcode('tft_home', array($this, 'render_home'));
		add_shortcode('tft_about', array($this, 'render_about'));
		add_shortcode('tft_contact', array($this, 'render_contact'));
	}

	/**
	 * @return string
	 */
	public function render_home() {
		return $this->render_part('shortcodes/home', 'tft_home');
	}

	/**
	 * @return string
	 */
	public function render_about() {
		return $this->render_part('shortcodes/about', 'tft_about');
	}

	/**
	 * @return string
	 */
	public function render_contact() {
		return $this->render_part('shortcodes/contact', 'tft_contact');
	}

	/**
	 * Load a theme template part or a plugin fallback.
	 *
	 * @param string $slug Theme template-parts relative path without .php.
	 * @param string $layout Layout key for context.
	 * @return string
	 */
	private function render_part($slug, $layout) {
		$post_id = get_the_ID();

		ob_start();

		$theme_file = locate_template('template-parts/' . $slug . '.php');
		if ($theme_file) {
			$tft_page_id = $post_id;
			$tft_layout  = $layout;
			include $theme_file;
		} else {
			echo '<section class="tft-shortcode-fallback"><p>';
			echo esc_html(
				sprintf(
					/* translators: %s shortcode layout */
					__('TFT shortcode “%s” is registered. Theme template part will render this section.', 'tft-core'),
					$layout
				)
			);
			echo '</p></section>';
		}

		return (string) ob_get_clean();
	}
}
