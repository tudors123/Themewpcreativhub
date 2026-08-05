<?php
/**
 * DigitalPro Theme Support Enhancements
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_setup_theme_support' ) ) {
	/**
	 * Add theme support features.
	 */
	function digitalpro_setup_theme_support() {
		add_theme_support( 'widgets-block-editor' );
	}
}
add_action( 'after_setup_theme', 'digitalpro_setup_theme_support' );
