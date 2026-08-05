<?php
/**
 * DigitalPro Compatibility Helpers
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_elementor_support' ) ) {
	/**
	 * Register Elementor theme support.
	 */
	function digitalpro_elementor_support() {
		add_theme_support( 'elementor' );
		add_theme_support( 'elementor-templates' );
	}
}
add_action( 'after_setup_theme', 'digitalpro_elementor_support' );

if ( ! function_exists( 'digitalpro_woocommerce_template_support' ) ) {
	/**
	 * Configure WooCommerce compatibility settings.
	 */
	function digitalpro_woocommerce_template_support() {
		add_filter( 'woocommerce_enqueue_styles', '__return_false' );
		add_filter( 'woocommerce_product_thumbnails_columns', 'digitalpro_woocommerce_product_thumbnails_columns' );
	}
}
add_action( 'after_setup_theme', 'digitalpro_woocommerce_template_support' );

if ( ! function_exists( 'digitalpro_woocommerce_product_thumbnails_columns' ) ) {
	/**
	 * Set WooCommerce product thumbnail column count.
	 *
	 * @return int
	 */
	function digitalpro_woocommerce_product_thumbnails_columns() {
		return 4;
	}
}
