<?php
/**
 * DigitalPro Asset Enqueue
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_enqueue_styles' ) ) {
	/**
	 * Enqueue theme stylesheet and font resources.
	 */
	function digitalpro_enqueue_styles() {
		$theme = wp_get_theme();

		wp_enqueue_style(
			'digitalpro-google-fonts',
			'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800;900&display=swap',
			array(),
			'1.0.0'
		);

		wp_enqueue_style(
			'digitalpro-style',
			get_stylesheet_uri(),
			array( 'digitalpro-google-fonts' ),
			$theme->get( 'Version' )
		);

		$custom_css = digitalpro_get_theme_option( 'custom_css', '' );
		if ( ! empty( $custom_css ) ) {
			wp_add_inline_style( 'digitalpro-style', wp_strip_all_tags( $custom_css ) );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'digitalpro_enqueue_styles' );

if ( ! function_exists( 'digitalpro_enqueue_scripts' ) ) {
	/**
	 * Enqueue theme JavaScript and localized data.
	 */
	function digitalpro_enqueue_scripts() {
		$theme = wp_get_theme();

		wp_enqueue_script(
			'lucide-icons',
			'https://cdn.jsdelivr.net/npm/lucide@latest/dist/lucide.min.js',
			array(),
			'1.0.0',
			true
		);

		wp_enqueue_script(
			'digitalpro-js',
			get_template_directory_uri() . '/assets/js/theme.js',
			array( 'lucide-icons' ),
			$theme->get( 'Version' ),
			true
		);

		wp_script_add_data( 'digitalpro-js', 'defer', true );

		wp_localize_script(
			'digitalpro-js',
			'digitalproData',
			array(
				'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
				'ajaxNonce'        => wp_create_nonce( 'digitalpro_contact_nonce' ),
				'themeUrl'         => get_template_directory_uri(),
				'enableAnimations' => digitalpro_get_customizer_option( 'digitalpro_enable_animations', true ),
				'backToTopEnabled' => digitalpro_get_customizer_option( 'digitalpro_back_to_top', false ),
				'headerCtaText'    => digitalpro_get_customizer_option( 'digitalpro_header_cta_text', __( 'GET STARTED', 'digitalpro' ) ),
				'headerCtaUrl'     => esc_url( digitalpro_get_customizer_option( 'digitalpro_header_cta_link', home_url( '/' ) ) ),
			)
		);

		$custom_js = digitalpro_get_theme_option( 'custom_js', '' );
		if ( ! empty( $custom_js ) ) {
			wp_add_inline_script( 'digitalpro-js', $custom_js );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'digitalpro_enqueue_scripts' );
