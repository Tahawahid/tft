<?php
/**
 * Admin meta boxes for pages, treatments, and category terms.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Meta_Boxes {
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
		add_action('add_meta_boxes', array($this, 'register_boxes'));
		add_action('save_post_page', array($this, 'save_page'), 10, 2);
		add_action('save_post_treatment', array($this, 'save_treatment'), 10, 2);
		add_action('treatment_category_add_form_fields', array($this, 'category_add_fields'));
		add_action('treatment_category_edit_form_fields', array($this, 'category_edit_fields'));
		add_action('created_treatment_category', array($this, 'save_category'));
		add_action('edited_treatment_category', array($this, 'save_category'));
	}

	/**
	 * Register meta boxes.
	 */
	public function register_boxes() {
		add_meta_box(
			'tft_page_layout',
			__('TFT page layout', 'tft-core'),
			array($this, 'render_page_layout_box'),
			'page',
			'side',
			'high'
		);

		add_meta_box(
			'tft_page_fields',
			__('TFT page fields', 'tft-core'),
			array($this, 'render_page_fields_box'),
			'page',
			'normal',
			'high'
		);

		add_meta_box(
			'tft_treatment_fields',
			__('Treatment fields', 'tft-core'),
			array($this, 'render_treatment_fields_box'),
			'treatment',
			'normal',
			'high'
		);
	}

	/**
	 * Side box: layout selector + shortcode hint.
	 *
	 * @param WP_Post $post Post.
	 */
	public function render_page_layout_box($post) {
		wp_nonce_field('tft_page_meta', 'tft_page_meta_nonce');

		$layout    = get_post_meta($post->ID, '_tft_page_layout', true);
		$detected  = tft_detect_page_shortcode($post->post_content);
		$active    = $layout ? $layout : $detected;
		$shortcodes = TFT_Core_Fields::page_shortcodes();

		echo '<p><label for="tft_page_layout"><strong>' . esc_html__('Page type', 'tft-core') . '</strong></label></p>';
		echo '<select name="_tft_page_layout" id="tft_page_layout" class="widefat">';
		echo '<option value="">' . esc_html__('— Select —', 'tft-core') . '</option>';
		foreach ($shortcodes as $tag => $label) {
			printf(
				'<option value="%1$s" %2$s>%3$s</option>',
				esc_attr($tag),
				selected($active, $tag, false),
				esc_html($label)
			);
		}
		echo '</select>';

		if ($active && isset($shortcodes[ $active ])) {
			echo '<p class="description" style="margin-top:12px;">' . esc_html__('Paste this shortcode in the page content:', 'tft-core') . '</p>';
			echo '<code style="display:block;padding:8px;background:#f6f7f7;">[' . esc_html($active) . ']</code>';
		} else {
			echo '<p class="description" style="margin-top:12px;">' . esc_html__('Select a page type to show fields and the shortcode to paste. All shortcodes are also listed under TFT → Site Settings.', 'tft-core') . '</p>';
		}
	}

	/**
	 * Main page fields box (conditional).
	 *
	 * @param WP_Post $post Post.
	 */
	public function render_page_fields_box($post) {
		$layout   = get_post_meta($post->ID, '_tft_page_layout', true);
		$detected = tft_detect_page_shortcode($post->post_content);
		$active   = $layout ? $layout : $detected;
		$groups   = TFT_Core_Fields::page_groups();

		if (! $active || ! isset($groups[ $active ])) {
			echo '<p>' . esc_html__('Select a TFT page type in the sidebar (or paste a TFT shortcode and update) to edit page fields.', 'tft-core') . '</p>';
			return;
		}

		$group = $groups[ $active ];
		echo '<p><strong>' . esc_html($group['title']) . '</strong></p>';
		$this->render_fields($group['fields'], 'post', $post->ID);
	}

	/**
	 * Treatment fields.
	 *
	 * @param WP_Post $post Post.
	 */
	public function render_treatment_fields_box($post) {
		wp_nonce_field('tft_treatment_meta', 'tft_treatment_meta_nonce');
		$group = TFT_Core_Fields::treatment_fields();
		$this->render_fields($group['fields'], 'post', $post->ID);
	}

	/**
	 * Add category fields.
	 */
	public function category_add_fields() {
		$group = TFT_Core_Fields::category_fields();
		echo '<div class="form-field">';
		echo '<h3>' . esc_html($group['title']) . '</h3>';
		foreach ($group['fields'] as $field) {
			echo '<div class="form-field">';
			echo '<label for="' . esc_attr($field['key']) . '">' . esc_html($field['label']) . '</label>';
			$this->render_input($field, '');
			echo '</div>';
		}
		echo '</div>';
	}

	/**
	 * Edit category fields.
	 *
	 * @param WP_Term $term Term.
	 */
	public function category_edit_fields($term) {
		$group = TFT_Core_Fields::category_fields();
		foreach ($group['fields'] as $field) {
			$value = get_term_meta($term->term_id, $field['key'], true);
			echo '<tr class="form-field">';
			echo '<th scope="row"><label for="' . esc_attr($field['key']) . '">' . esc_html($field['label']) . '</label></th>';
			echo '<td>';
			$this->render_input($field, $value);
			echo '</td></tr>';
		}
	}

	/**
	 * Render field rows.
	 *
	 * @param array  $fields  Fields.
	 * @param string $context post|term.
	 * @param int    $object_id Object ID.
	 */
	private function render_fields(array $fields, $context, $object_id) {
		echo '<table class="form-table tft-meta-table"><tbody>';
		foreach ($fields as $field) {
			$value = ('post' === $context)
				? get_post_meta($object_id, $field['key'], true)
				: get_term_meta($object_id, $field['key'], true);

			echo '<tr>';
			echo '<th scope="row"><label for="' . esc_attr($field['key']) . '">' . esc_html($field['label']) . '</label></th>';
			echo '<td>';
			$this->render_input($field, $value);
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}

	/**
	 * Render a single input.
	 *
	 * @param array $field Field schema.
	 * @param mixed $value Current value.
	 */
	private function render_input(array $field, $value) {
		$key  = $field['key'];
		$type = isset($field['type']) ? $field['type'] : 'text';

		switch ($type) {
			case 'textarea':
				printf(
					'<textarea class="large-text" rows="4" name="%1$s" id="%1$s">%2$s</textarea>',
					esc_attr($key),
					esc_textarea((string) $value)
				);
				break;

			case 'wysiwyg':
				wp_editor(
					(string) $value,
					sanitize_key($key),
					array(
						'textarea_name' => $key,
						'media_buttons' => true,
						'textarea_rows' => 8,
					)
				);
				break;

			case 'checkbox':
				printf(
					'<label><input type="checkbox" name="%1$s" id="%1$s" value="1" %2$s /> %3$s</label>',
					esc_attr($key),
					checked((string) $value, '1', false),
					esc_html__('Yes', 'tft-core')
				);
				break;

			case 'image':
				$image_id = absint($value);
				$url      = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';
				echo '<div class="tft-image-field" data-target="' . esc_attr($key) . '">';
				printf('<input type="hidden" name="%1$s" id="%1$s" value="%2$s" />', esc_attr($key), esc_attr((string) $image_id));
				echo '<div class="tft-image-preview" style="margin-bottom:8px;">';
				if ($url) {
					echo '<img src="' . esc_url($url) . '" alt="" style="max-width:220px;height:auto;" />';
				}
				echo '</div>';
				echo '<button type="button" class="button tft-image-select">' . esc_html__('Select image', 'tft-core') . '</button> ';
				echo '<button type="button" class="button tft-image-clear">' . esc_html__('Clear', 'tft-core') . '</button>';
				echo '</div>';
				break;

			case 'url':
				printf(
					'<input type="url" class="large-text" name="%1$s" id="%1$s" value="%2$s" />',
					esc_attr($key),
					esc_attr((string) $value)
				);
				break;

			case 'text':
			default:
				printf(
					'<input type="text" class="large-text" name="%1$s" id="%1$s" value="%2$s" />',
					esc_attr($key),
					esc_attr((string) $value)
				);
				break;
		}
	}

	/**
	 * Save page meta.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post.
	 */
	public function save_page($post_id, $post) {
		if (! isset($_POST['tft_page_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tft_page_meta_nonce'])), 'tft_page_meta')) {
			return;
		}
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}
		if (! current_user_can('edit_post', $post_id)) {
			return;
		}

		$layout = isset($_POST['_tft_page_layout']) ? sanitize_key(wp_unslash($_POST['_tft_page_layout'])) : '';
		$allowed = array_keys(TFT_Core_Fields::page_shortcodes());
		if ($layout && ! in_array($layout, $allowed, true)) {
			$layout = '';
		}
		update_post_meta($post_id, '_tft_page_layout', $layout);

		$active = $layout ? $layout : tft_detect_page_shortcode($post->post_content);
		$groups = TFT_Core_Fields::page_groups();
		if ($active && isset($groups[ $active ])) {
			TFT_Core_Meta::save_post_fields($post_id, $groups[ $active ]['fields']);
		}
	}

	/**
	 * Save treatment meta.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_treatment($post_id) {
		if (! isset($_POST['tft_treatment_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tft_treatment_meta_nonce'])), 'tft_treatment_meta')) {
			return;
		}
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}
		if (! current_user_can('edit_post', $post_id)) {
			return;
		}

		$group = TFT_Core_Fields::treatment_fields();
		TFT_Core_Meta::save_post_fields($post_id, $group['fields']);
	}

	/**
	 * Save category term meta.
	 *
	 * @param int $term_id Term ID.
	 */
	public function save_category($term_id) {
		if (! current_user_can('manage_categories')) {
			return;
		}
		$group = TFT_Core_Fields::category_fields();
		TFT_Core_Meta::save_term_fields($term_id, $group['fields']);
	}
}
