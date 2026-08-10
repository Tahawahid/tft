<?php
/**
 * Meta save / sanitize helpers.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Meta {
	/**
	 * Sanitize a field value by type.
	 *
	 * @param mixed  $value Raw value.
	 * @param string $type  Field type.
	 * @return mixed
	 */
	public static function sanitize($value, $type) {
		switch ($type) {
			case 'url':
				return esc_url_raw((string) $value);
			case 'image':
				return absint($value);
			case 'checkbox':
				return empty($value) ? '0' : '1';
			case 'textarea':
				return sanitize_textarea_field((string) $value);
			case 'wysiwyg':
				return wp_kses_post((string) $value);
			case 'text':
			default:
				return sanitize_text_field((string) $value);
		}
	}

	/**
	 * Save a list of fields from $_POST for a post.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $fields  Field schema list.
	 */
	public static function save_post_fields($post_id, array $fields) {
		foreach ($fields as $field) {
			$key = $field['key'];
			$type = isset($field['type']) ? $field['type'] : 'text';

			if ('checkbox' === $type) {
				$value = isset($_POST[ $key ]) ? '1' : '0';
			} elseif (! isset($_POST[ $key ])) {
				continue;
			} else {
				$value = wp_unslash($_POST[ $key ]);
			}

			update_post_meta($post_id, $key, self::sanitize($value, $type));
		}
	}

	/**
	 * Save term fields.
	 *
	 * @param int   $term_id Term ID.
	 * @param array $fields  Field schema list.
	 */
	public static function save_term_fields($term_id, array $fields) {
		foreach ($fields as $field) {
			$key  = $field['key'];
			$type = isset($field['type']) ? $field['type'] : 'text';

			if ('checkbox' === $type) {
				$value = isset($_POST[ $key ]) ? '1' : '0';
			} elseif (! isset($_POST[ $key ])) {
				continue;
			} else {
				$value = wp_unslash($_POST[ $key ]);
			}

			update_term_meta($term_id, $key, self::sanitize($value, $type));
		}
	}
}
