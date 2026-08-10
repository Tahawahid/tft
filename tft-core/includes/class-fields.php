<?php
/**
 * Field schemas for pages, treatments, and terms.
 * Used by meta boxes and (later) front-end templates.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Fields {
	/**
	 * Available page shortcodes and labels.
	 *
	 * @return array<string,string>
	 */
	public static function page_shortcodes() {
		return array(
			'tft_home'    => __('Home page', 'tft-core'),
			'tft_about'   => __('About page', 'tft-core'),
			'tft_contact' => __('Contact page', 'tft-core'),
		);
	}

	/**
	 * Meta field groups keyed by shortcode tag.
	 *
	 * @return array<string,array>
	 */
	public static function page_groups() {
		return array(
			'tft_home'    => self::home_fields(),
			'tft_about'   => self::about_fields(),
			'tft_contact' => self::contact_fields(),
		);
	}

	/**
	 * @return array
	 */
	public static function home_fields() {
		return array(
			'title'  => __('Home page content', 'tft-core'),
			'fields' => array(
				array(
					'key'   => '_tft_home_eyebrow',
					'label' => __('Hero eyebrow', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_home_headline',
					'label' => __('Hero headline', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_home_subheadline',
					'label' => __('Hero supporting text', 'tft-core'),
					'type'  => 'textarea',
				),
				array(
					'key'   => '_tft_home_hero_image',
					'label' => __('Hero image', 'tft-core'),
					'type'  => 'image',
				),
				array(
					'key'   => '_tft_home_cta_primary_label',
					'label' => __('Primary CTA label', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_home_cta_primary_url',
					'label' => __('Primary CTA URL', 'tft-core'),
					'type'  => 'url',
				),
				array(
					'key'   => '_tft_home_cta_secondary_label',
					'label' => __('Secondary CTA label', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_home_cta_secondary_url',
					'label' => __('Secondary CTA URL', 'tft-core'),
					'type'  => 'url',
				),
				array(
					'key'   => '_tft_home_intro',
					'label' => __('Intro section (HTML allowed)', 'tft-core'),
					'type'  => 'wysiwyg',
				),
			),
		);
	}

	/**
	 * @return array
	 */
	public static function about_fields() {
		return array(
			'title'  => __('About page content', 'tft-core'),
			'fields' => array(
				array(
					'key'   => '_tft_about_headline',
					'label' => __('Headline', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_about_subheadline',
					'label' => __('Supporting text', 'tft-core'),
					'type'  => 'textarea',
				),
				array(
					'key'   => '_tft_about_hero_image',
					'label' => __('Hero image', 'tft-core'),
					'type'  => 'image',
				),
				array(
					'key'   => '_tft_about_body',
					'label' => __('Main content', 'tft-core'),
					'type'  => 'wysiwyg',
				),
			),
		);
	}

	/**
	 * @return array
	 */
	public static function contact_fields() {
		return array(
			'title'  => __('Contact page content', 'tft-core'),
			'fields' => array(
				array(
					'key'   => '_tft_contact_headline',
					'label' => __('Headline', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_contact_intro',
					'label' => __('Intro text', 'tft-core'),
					'type'  => 'textarea',
				),
				array(
					'key'   => '_tft_contact_show_form',
					'label' => __('Show contact form', 'tft-core'),
					'type'  => 'checkbox',
				),
				array(
					'key'   => '_tft_contact_map_embed',
					'label' => __('Map embed HTML (iframe)', 'tft-core'),
					'type'  => 'textarea',
				),
			),
		);
	}

	/**
	 * Treatment single fields.
	 *
	 * @return array
	 */
	public static function treatment_fields() {
		return array(
			'title'  => __('Treatment details', 'tft-core'),
			'fields' => array(
				array(
					'key'   => '_tft_treatment_eyebrow',
					'label' => __('Eyebrow', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_treatment_headline',
					'label' => __('Override headline (optional)', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_treatment_summary',
					'label' => __('Summary', 'tft-core'),
					'type'  => 'textarea',
				),
				array(
					'key'   => '_tft_treatment_hero_image',
					'label' => __('Hero image (falls back to featured image)', 'tft-core'),
					'type'  => 'image',
				),
				array(
					'key'   => '_tft_treatment_sidebar_blurb',
					'label' => __('Sidebar blurb', 'tft-core'),
					'type'  => 'textarea',
				),
				array(
					'key'   => '_tft_treatment_cta_label',
					'label' => __('CTA label', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_treatment_cta_url',
					'label' => __('CTA URL', 'tft-core'),
					'type'  => 'url',
				),
				array(
					'key'   => '_tft_treatment_faq',
					'label' => __('FAQ (one per line: Question | Answer)', 'tft-core'),
					'type'  => 'textarea',
				),
			),
		);
	}

	/**
	 * Category hub term fields.
	 *
	 * @return array
	 */
	public static function category_fields() {
		return array(
			'title'  => __('Category hub', 'tft-core'),
			'fields' => array(
				array(
					'key'   => '_tft_cat_eyebrow',
					'label' => __('Eyebrow', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_cat_headline',
					'label' => __('Headline', 'tft-core'),
					'type'  => 'text',
				),
				array(
					'key'   => '_tft_cat_intro',
					'label' => __('Intro', 'tft-core'),
					'type'  => 'textarea',
				),
				array(
					'key'   => '_tft_cat_hero_image',
					'label' => __('Hero image ID', 'tft-core'),
					'type'  => 'image',
				),
			),
		);
	}
}
