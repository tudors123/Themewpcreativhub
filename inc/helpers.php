<?php
/**
 * DigitalPro Theme Helper Functions
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a sanitized theme option from the options screen.
 *
 * @param string $key      Option key.
 * @param mixed  $fallback Default value.
 *
 * @return mixed
 */
function digitalpro_get_theme_option( $key, $fallback = '' ) {
	$options = get_option( 'digitalpro_theme_options', array() );

	if ( isset( $options[ $key ] ) ) {
		return $options[ $key ];
	}

	return $fallback;
}

/**
 * Get a customizer theme mod value with a fallback.
 *
 * @param string $key      Setting key.
 * @param mixed  $fallback Default value.
 *
 * @return mixed
 */
function digitalpro_get_customizer_option( $key, $fallback = '' ) {
	return get_theme_mod( $key, $fallback );
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Input value.
 *
 * @return bool
 */
function digitalpro_sanitize_checkbox( $value ) {
	return filter_var( $value, FILTER_VALIDATE_BOOLEAN );
}

/**
 * Sanitize a custom option text field.
 *
 * @param string $value Input value.
 *
 * @return string
 */
function digitalpro_sanitize_text( $value ) {
	return sanitize_text_field( wp_unslash( $value ) );
}

/**
 * Sanitize a textarea input.
 *
 * @param string $value Input value.
 *
 * @return string
 */
function digitalpro_sanitize_textarea( $value ) {
	return sanitize_textarea_field( wp_unslash( $value ) );
}

/**
 * Sanitize a URL input.
 *
 * @param string $value Input value.
 *
 * @return string
 */
function digitalpro_sanitize_url( $value ) {
	return esc_url_raw( wp_unslash( $value ) );
}

/**
 * Sanitize a hex color value.
 *
 * @param string $value Input value.
 * @return string
 */
function digitalpro_sanitize_hex_color( $value ) {
	return sanitize_hex_color( $value );
}
