<?php
/**
 * DigitalPro Theme Setup
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_theme_setup' ) ) {
	/**
	 * Setup theme defaults and register support for WordPress features.
	 */
	function digitalpro_theme_setup() {
		load_theme_textdomain( 'digitalpro', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 240,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		add_theme_support(
			'custom-background',
			array(
				'default-color' => '09090C',
			)
		);

		add_theme_support(
			'custom-header',
			array(
				'width'       => 1600,
				'height'      => 400,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 300,
				'single_image_width'    => 600,
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Header Menu', 'digitalpro' ),
				'footer'  => __( 'Footer Menu', 'digitalpro' ),
			)
		);

		add_editor_style( 'assets/css/editor-style.css' );
	}
}
add_action( 'after_setup_theme', 'digitalpro_theme_setup' );

if ( ! function_exists( 'digitalpro_content_width' ) ) {
	/**
	 * Set the content width in pixels, based on the theme's design.
	 */
	function digitalpro_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'digitalpro_content_width', 1200 );
	}
}
add_action( 'after_setup_theme', 'digitalpro_content_width', 0 );
