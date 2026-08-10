<?php
/**
 * Theme updates from public GitHub Releases (asset: tft.zip).
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Boot theme updater filters.
 */
function tft_theme_updater_boot() {
	add_filter('pre_set_site_transient_update_themes', 'tft_theme_check_update');
}

/**
 * Resolve GitHub repo slug.
 *
 * @return string
 */
function tft_theme_github_repo() {
	if (function_exists('tft_get_setting')) {
		$repo = tft_get_setting('github_repo', TFT_THEME_GITHUB_REPO);
	} else {
		$repo = TFT_THEME_GITHUB_REPO;
	}
	$repo = trim((string) $repo);
	if ('' === $repo || false !== strpos($repo, 'REPLACE_')) {
		return '';
	}
	return $repo;
}

/**
 * @param object $transient Transient.
 * @return object
 */
function tft_theme_check_update($transient) {
	if (! is_object($transient)) {
		return $transient;
	}

	$repo = tft_theme_github_repo();
	if (! $repo) {
		return $transient;
	}

	// Reuse plugin helper when available.
	if (class_exists('TFT_Core_Updater')) {
		$release = TFT_Core_Updater::latest_release();
		if (! $release) {
			return $transient;
		}
		$asset = TFT_Core_Updater::find_asset($release, 'tft.zip');
		if (! $asset || empty($asset->browser_download_url)) {
			return $transient;
		}
		$new_version = TFT_Core_Updater::normalize_version($release->tag_name);
	} else {
		return $transient;
	}

	if (version_compare(TFT_THEME_VERSION, $new_version, '>=')) {
		return $transient;
	}

	$theme_slug = get_template();
	$transient->response[ $theme_slug ] = array(
		'theme'       => $theme_slug,
		'new_version' => $new_version,
		'url'         => isset($release->html_url) ? $release->html_url : '',
		'package'     => $asset->browser_download_url,
	);

	return $transient;
}
