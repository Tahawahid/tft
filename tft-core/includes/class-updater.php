<?php
/**
 * Public GitHub Releases updater for the plugin (and helper for the theme).
 *
 * Expects a Release with asset: tft-core.zip
 * Repo configured via TFT → Site Settings → Updates, or TFT_CORE_GITHUB_REPO.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Updater {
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
		add_filter('pre_set_site_transient_update_plugins', array($this, 'check_plugin'));
		add_filter('plugins_api', array($this, 'plugins_api'), 10, 3);
	}

	/**
	 * Resolve owner/repo.
	 *
	 * @return string
	 */
	public static function repo_slug() {
		$repo = tft_get_setting('github_repo', TFT_CORE_GITHUB_REPO);
		$repo = trim((string) $repo);
		if ('' === $repo || false !== strpos($repo, 'REPLACE_')) {
			return '';
		}
		return $repo;
	}

	/**
	 * Fetch latest release JSON from GitHub.
	 *
	 * @return object|null
	 */
	public static function latest_release() {
		$repo = self::repo_slug();
		if (! $repo) {
			return null;
		}

		$cache_key = 'tft_gh_release_' . md5($repo);
		$cached    = get_transient($cache_key);
		if (false !== $cached) {
			return $cached ? $cached : null;
		}

		$url      = 'https://api.github.com/repos/' . $repo . '/releases/latest';
		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 15,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'TFT-WordPress-Updater',
				),
			)
		);

		if (is_wp_error($response) || 200 !== (int) wp_remote_retrieve_response_code($response)) {
			set_transient($cache_key, 0, HOUR_IN_SECONDS);
			return null;
		}

		$data = json_decode(wp_remote_retrieve_body($response));
		if (! is_object($data) || empty($data->tag_name)) {
			set_transient($cache_key, 0, HOUR_IN_SECONDS);
			return null;
		}

		set_transient($cache_key, $data, 6 * HOUR_IN_SECONDS);
		return $data;
	}

	/**
	 * Find a release asset by filename.
	 *
	 * @param object $release Release.
	 * @param string $filename Asset name.
	 * @return object|null
	 */
	public static function find_asset($release, $filename) {
		if (empty($release->assets) || ! is_array($release->assets)) {
			return null;
		}
		foreach ($release->assets as $asset) {
			if (! empty($asset->name) && $asset->name === $filename) {
				return $asset;
			}
		}
		return null;
	}

	/**
	 * Normalize tag to version (strips leading v).
	 *
	 * @param string $tag Tag.
	 * @return string
	 */
	public static function normalize_version($tag) {
		$tag = (string) $tag;
		if (0 === strpos($tag, 'v') || 0 === strpos($tag, 'V')) {
			$tag = substr($tag, 1);
		}
		// Support tags like plugin-0.1.0 or tft-core-0.1.0.
		if (preg_match('/(\d+\.\d+\.\d+.*)$/', $tag, $m)) {
			return $m[1];
		}
		return $tag;
	}

	/**
	 * Inject plugin update when newer release exists.
	 *
	 * @param object $transient Transient.
	 * @return object
	 */
	public function check_plugin($transient) {
		if (! is_object($transient)) {
			return $transient;
		}

		$release = self::latest_release();
		if (! $release) {
			return $transient;
		}

		$asset = self::find_asset($release, 'tft-core.zip');
		if (! $asset || empty($asset->browser_download_url)) {
			return $transient;
		}

		$new_version = self::normalize_version($release->tag_name);
		if (version_compare(TFT_CORE_VERSION, $new_version, '>=')) {
			return $transient;
		}

		$plugin_file = plugin_basename(TFT_CORE_FILE);
		$transient->response[ $plugin_file ] = (object) array(
			'slug'        => 'tft-core',
			'plugin'      => $plugin_file,
			'new_version' => $new_version,
			'url'         => isset($release->html_url) ? $release->html_url : '',
			'package'     => $asset->browser_download_url,
			'icons'       => array(),
			'banners'     => array(),
			'tested'      => get_bloginfo('version'),
		);

		return $transient;
	}

	/**
	 * Plugin info modal.
	 *
	 * @param false|object|array $result Result.
	 * @param string             $action Action.
	 * @param object             $args   Args.
	 * @return false|object|array
	 */
	public function plugins_api($result, $action, $args) {
		if ('plugin_information' !== $action || empty($args->slug) || 'tft-core' !== $args->slug) {
			return $result;
		}

		$release = self::latest_release();
		if (! $release) {
			return $result;
		}

		$new_version = self::normalize_version($release->tag_name);
		$asset       = self::find_asset($release, 'tft-core.zip');

		return (object) array(
			'name'          => 'TFT Core',
			'slug'          => 'tft-core',
			'version'       => $new_version,
			'author'        => '<a href="https://thefinishingtouchsalon.co.uk">The Finishing Touch</a>',
			'homepage'      => isset($release->html_url) ? $release->html_url : '',
			'download_link' => $asset ? $asset->browser_download_url : '',
			'sections'      => array(
				'description' => isset($release->body) ? $release->body : 'TFT Core plugin updates.',
			),
		);
	}
}
