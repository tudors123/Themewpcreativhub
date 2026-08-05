<?php
/**
 * DigitalPro Widgets Registration
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_widgets_init' ) ) {
	/**
	 * Register widget areas used by the theme.
	 */
	function digitalpro_widgets_init() {
		register_sidebar(
			array(
				'name'          => __( 'Primary Sidebar', 'digitalpro' ),
				'id'            => 'sidebar-1',
				'description'   => __( 'Main sidebar that appears on blog posts and archive pages.', 'digitalpro' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);

		register_sidebar(
			array(
				'name'          => __( 'Footer Widgets', 'digitalpro' ),
				'id'            => 'footer-widgets',
				'description'   => __( 'Footer widget area for contact info or social links.', 'digitalpro' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'digitalpro_widgets_init' );
