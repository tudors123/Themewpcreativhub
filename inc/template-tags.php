<?php
/**
 * DigitalPro Template Tags
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_get_header_cta_text' ) ) {
	/**
	 * Return the header CTA button text.
	 *
	 * @return string
	 */
	function digitalpro_get_header_cta_text() {
		return digitalpro_get_customizer_option( 'digitalpro_header_cta_text', __( 'GET STARTED', 'digitalpro' ) );
	}
}

if ( ! function_exists( 'digitalpro_get_header_cta_link' ) ) {
	/**
	 * Return the header CTA button URL.
	 *
	 * @return string
	 */
	function digitalpro_get_header_cta_link() {
		return esc_url( digitalpro_get_customizer_option( 'digitalpro_header_cta_link', home_url( '/' ) ) );
	}
}

if ( ! function_exists( 'digitalpro_custom_logo' ) ) {
	/**
	 * Output the custom logo or fallback brand mark.
	 */
	function digitalpro_custom_logo() {
		if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
			the_custom_logo();
			return;
		}

		printf(
			'<div class="w-7 h-7 bg-gradient-purple-pink rounded flex items-center justify-center font-display font-black text-xs text-black shadow-[0_0_12px_rgba(139,92,255,0.5)] transition-transform duration-300 group-hover:scale-110">DP</div>'
		);
	}
}

if ( ! function_exists( 'digitalpro_get_social_links' ) ) {
	/**
	 * Return configured social network URLs.
	 *
	 * @return array
	 */
	function digitalpro_get_social_links() {
		return array(
			'facebook'  => digitalpro_get_customizer_option( 'digitalpro_social_facebook', '' ),
			'twitter'   => digitalpro_get_customizer_option( 'digitalpro_social_twitter', '' ),
			'linkedin'  => digitalpro_get_customizer_option( 'digitalpro_social_linkedin', '' ),
			'instagram' => digitalpro_get_customizer_option( 'digitalpro_social_instagram', '' ),
		);
	}
}
