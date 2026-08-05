<?php
/**
 * DigitalPro Post Types
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_register_custom_post_types' ) ) {
	/**
	 * Register custom post types used by the theme.
	 */
	function digitalpro_register_custom_post_types() {
		$post_types = array(
			'portfolio'    => array(
				'name'        => __( 'Portfolios', 'digitalpro' ),
				'singular'    => __( 'Portfolio', 'digitalpro' ),
				'slug'        => 'portfolio',
				'menu_icon'   => 'dashicons-portfolio',
				'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'has_archive' => true,
			),
			'services'     => array(
				'name'        => __( 'Services', 'digitalpro' ),
				'singular'    => __( 'Service', 'digitalpro' ),
				'slug'        => 'services',
				'menu_icon'   => 'dashicons-hammer',
				'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'has_archive' => true,
			),
			'testimonials' => array(
				'name'        => __( 'Testimonials', 'digitalpro' ),
				'singular'    => __( 'Testimonial', 'digitalpro' ),
				'slug'        => 'testimonials',
				'menu_icon'   => 'dashicons-format-quote',
				'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'has_archive' => true,
			),
			'team'         => array(
				'name'        => __( 'Team', 'digitalpro' ),
				'singular'    => __( 'Team Member', 'digitalpro' ),
				'slug'        => 'team',
				'menu_icon'   => 'dashicons-groups',
				'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'has_archive' => true,
			),
			'faqs'         => array(
				'name'        => __( 'FAQs', 'digitalpro' ),
				'singular'    => __( 'FAQ', 'digitalpro' ),
				'slug'        => 'faqs',
				'menu_icon'   => 'dashicons-info',
				'supports'    => array( 'title', 'editor', 'excerpt', 'revisions' ),
				'has_archive' => true,
			),
			'projects'     => array(
				'name'        => __( 'Projects', 'digitalpro' ),
				'singular'    => __( 'Project', 'digitalpro' ),
				'slug'        => 'projects',
				'menu_icon'   => 'dashicons-portfolio',
				'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'has_archive' => true,
			),
		);

		foreach ( $post_types as $type => $details ) {
			$labels = array(
				'name'               => $details['name'],
				'singular_name'      => $details['singular'],
				'menu_name'          => $details['name'],
				'name_admin_bar'     => $details['singular'],
				'add_new'            => __( 'Add New', 'digitalpro' ),
				/* translators: %s is the custom post type singular name. */
				'add_new_item'       => sprintf( __( 'Add New %s', 'digitalpro' ), $details['singular'] ),
				/* translators: %s is the custom post type singular name. */
				'new_item'           => sprintf( __( 'New %s', 'digitalpro' ), $details['singular'] ),
				/* translators: %s is the custom post type singular name. */
				'edit_item'          => sprintf( __( 'Edit %s', 'digitalpro' ), $details['singular'] ),
				/* translators: %s is the custom post type singular name. */
				'view_item'          => sprintf( __( 'View %s', 'digitalpro' ), $details['singular'] ),
				/* translators: %s is the custom post type name. */
				'all_items'          => sprintf( __( 'All %s', 'digitalpro' ), $details['name'] ),
				/* translators: %s is the custom post type name. */
				'search_items'       => sprintf( __( 'Search %s', 'digitalpro' ), $details['name'] ),
				/* translators: %s is the custom post type singular name. */
				'parent_item_colon'  => sprintf( __( 'Parent %s:', 'digitalpro' ), $details['singular'] ),
				/* translators: %s is the custom post type name. */
				'not_found'          => sprintf( __( 'No %s found.', 'digitalpro' ), strtolower( $details['name'] ) ),
				/* translators: %s is the custom post type name. */
				'not_found_in_trash' => sprintf( __( 'No %s found in Trash.', 'digitalpro' ), strtolower( $details['name'] ) ),
			);

			$args = array(
				'labels'             => $labels,
				'public'             => true,
				'show_in_menu'       => true,
				'menu_position'      => 20,
				'menu_icon'          => $details['menu_icon'],
				'supports'           => $details['supports'],
				'has_archive'        => $details['has_archive'],
				'rewrite'            => array( 'slug' => $details['slug'] ),
				'show_in_rest'       => true,
				'publicly_queryable' => true,
			);

			register_post_type( $type, $args );
		}
	}
}

add_action( 'init', 'digitalpro_register_custom_post_types' );
