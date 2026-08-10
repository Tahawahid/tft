<?php
/**
 * Taxonomies.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Taxonomies {
	/**
	 * Register taxonomies.
	 */
	public static function register() {
		register_taxonomy(
			'treatment_category',
			'treatment',
			array(
				'labels'            => array(
					'name'              => __('Treatment Categories', 'tft-core'),
					'singular_name'     => __('Treatment Category', 'tft-core'),
					'search_items'      => __('Search Categories', 'tft-core'),
					'all_items'         => __('All Categories', 'tft-core'),
					'parent_item'       => __('Parent Category', 'tft-core'),
					'parent_item_colon' => __('Parent Category:', 'tft-core'),
					'edit_item'         => __('Edit Category', 'tft-core'),
					'update_item'       => __('Update Category', 'tft-core'),
					'add_new_item'      => __('Add New Category', 'tft-core'),
					'new_item_name'     => __('New Category Name', 'tft-core'),
					'menu_name'         => __('Categories', 'tft-core'),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'         => 'treatment-category',
					'with_front'   => false,
					'hierarchical' => true,
				),
			)
		);
	}
}
