<?php
/**
 * Custom post types.
 */

if (! defined('ABSPATH')) {
	exit;
}

class TFT_Core_Post_Types {
	/**
	 * Register CPTs.
	 */
	public static function register() {
		register_post_type(
			'treatment',
			array(
				'labels'              => array(
					'name'               => __('Treatments', 'tft-core'),
					'singular_name'      => __('Treatment', 'tft-core'),
					'add_new'            => __('Add Treatment', 'tft-core'),
					'add_new_item'       => __('Add New Treatment', 'tft-core'),
					'edit_item'          => __('Edit Treatment', 'tft-core'),
					'new_item'           => __('New Treatment', 'tft-core'),
					'view_item'          => __('View Treatment', 'tft-core'),
					'search_items'       => __('Search Treatments', 'tft-core'),
					'not_found'          => __('No treatments found', 'tft-core'),
					'not_found_in_trash' => __('No treatments found in Trash', 'tft-core'),
					'menu_name'          => __('Treatments', 'tft-core'),
					'all_items'          => __('All Treatments', 'tft-core'),
				),
				'public'              => true,
				'has_archive'         => true,
				'rewrite'             => array(
					'slug'       => 'treatments',
					'with_front' => false,
				),
				'menu_icon'           => 'dashicons-heart',
				'menu_position'       => 5,
				'show_in_rest'        => true,
				'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
				'taxonomies'          => array('treatment_category'),
				'exclude_from_search' => false,
				'publicly_queryable'  => true,
			)
		);
	}
}
