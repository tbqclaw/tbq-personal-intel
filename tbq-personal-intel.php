<?php
/**
 * Plugin Name: TBQ Personal Intel
 * Plugin URI:  https://github.com/tbqclaw/tbq-personal-intel
 * Description: Custom post type for personal AI, PM, and career intelligence — kept separate from the main posts stream.
 * Version:     1.0.0
 * Author:      Q (TBQ)
 * Author URI:  https://tbq.newspackstaging.com
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires PHP: 7.4
 * Requires at least: 6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Personal Intel custom post type.
 */
add_action( 'init', function () {
	$labels = [
		'name'               => 'Personal Intel',
		'singular_name'      => 'Personal Intel',
		'add_new'            => 'Add New',
		'add_new_item'       => 'Add New Personal Intel',
		'edit_item'          => 'Edit Personal Intel',
		'new_item'           => 'New Personal Intel',
		'view_item'          => 'View Personal Intel',
		'view_items'         => 'View All Personal Intel',
		'search_items'       => 'Search Personal Intel',
		'not_found'          => 'No personal intel found.',
		'not_found_in_trash' => 'No personal intel found in trash.',
		'all_items'          => 'All Personal Intel',
		'archives'           => 'Personal Intel Archives',
		'menu_name'          => 'Personal Intel',
	];

	register_post_type( 'personal_intel', [
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_nav_menus'  => true,
		'show_in_rest'       => true,
		'rest_base'          => 'personal-intel',
		'has_archive'        => true,
		'rewrite'            => [
			'slug'       => 'personal-intel',
			'with_front' => false,
		],
		'menu_icon'          => 'dashicons-shield',
		'supports'           => [ 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'custom-fields' ],
		'taxonomies'         => [ 'category', 'post_tag' ],
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
		'hierarchical'       => false,
		'can_export'         => true,
	] );
} );

/**
 * Add noindex/nofollow meta tag for personal intel posts and archive.
 */
add_action( 'wp_head', function () {
	if ( is_singular( 'personal_intel' ) || is_post_type_archive( 'personal_intel' ) ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
} );

/**
 * Exclude personal intel from the main blog query, RSS feeds, and search.
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() || $query->is_feed() || $query->is_search() ) {
		$current = $query->get( 'post_type' );

		// Only intervene if we're in the default post query.
		if ( empty( $current ) || 'post' === $current ) {
			$query->set( 'post_type', 'post' );
		}
	}
} );

/**
 * Exclude personal intel from Yoast SEO sitemap (if Yoast is active).
 */
add_filter( 'wpseo_sitemap_exclude_post_type', function ( $excluded, $post_type ) {
	if ( 'personal_intel' === $post_type ) {
		return true;
	}
	return $excluded;
}, 10, 2 );

/**
 * Flush rewrite rules on activation.
 */
register_activation_hook( __FILE__, function () {
	// Fire init to register the post type before flushing.
	do_action( 'init' );
	flush_rewrite_rules();
} );

/**
 * Flush rewrite rules on deactivation.
 */
register_deactivation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );
