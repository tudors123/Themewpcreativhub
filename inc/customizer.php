<?php
/**
 * DigitalPro Theme Customizer
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_customize_register' ) ) {
	/**
	 * Register theme customizer settings.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer instance.
	 */
	function digitalpro_customize_register( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_section(
			'digitalpro_header_section',
			array(
				'title'    => __( 'Header Settings', 'digitalpro' ),
				'priority' => 20,
			)
		);

		$wp_customize->add_setting(
			'digitalpro_header_cta_text',
			array(
				'default'           => __( 'GET STARTED', 'digitalpro' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'digitalpro_header_cta_text',
			array(
				'label'   => __( 'Header CTA Text', 'digitalpro' ),
				'section' => 'digitalpro_header_section',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'digitalpro_header_cta_link',
			array(
				'default'           => home_url( '/' ),
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			'digitalpro_header_cta_link',
			array(
				'label'   => __( 'Header CTA Link', 'digitalpro' ),
				'section' => 'digitalpro_header_section',
				'type'    => 'url',
			)
		);

		$wp_customize->add_section(
			'digitalpro_footer_section',
			array(
				'title'    => __( 'Footer Settings', 'digitalpro' ),
				'priority' => 21,
			)
		);

		$wp_customize->add_setting(
			'digitalpro_footer_text',
			array(
				'default'           => __( 'SWISS EDITORIAL // LUXURY MINIMALISM', 'digitalpro' ),
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);

		$wp_customize->add_control(
			'digitalpro_footer_text',
			array(
				'label'   => __( 'Footer Text', 'digitalpro' ),
				'section' => 'digitalpro_footer_section',
				'type'    => 'textarea',
			)
		);

		$wp_customize->add_section(
			'digitalpro_social_section',
			array(
				'title'    => __( 'Social Links', 'digitalpro' ),
				'priority' => 22,
			)
		);

		$social_networks = array(
			'facebook'  => __( 'Facebook URL', 'digitalpro' ),
			'twitter'   => __( 'Twitter URL', 'digitalpro' ),
			'linkedin'  => __( 'LinkedIn URL', 'digitalpro' ),
			'instagram' => __( 'Instagram URL', 'digitalpro' ),
		);

		foreach ( $social_networks as $key => $label ) {
			$wp_customize->add_setting(
				"digitalpro_social_{$key}",
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);
			$wp_customize->add_control(
				"digitalpro_social_{$key}",
				array(
					'label'   => $label,
					'section' => 'digitalpro_social_section',
					'type'    => 'url',
				)
			);
		}

		$wp_customize->add_section(
			'digitalpro_display_section',
			array(
				'title'    => __( 'Display Settings', 'digitalpro' ),
				'priority' => 23,
			)
		);

		$wp_customize->add_setting(
			'digitalpro_back_to_top',
			array(
				'default'           => false,
				'sanitize_callback' => 'digitalpro_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'digitalpro_back_to_top',
			array(
				'label'   => __( 'Enable Back To Top Button', 'digitalpro' ),
				'section' => 'digitalpro_display_section',
				'type'    => 'checkbox',
			)
		);

		$wp_customize->add_setting(
			'digitalpro_enable_animations',
			array(
				'default'           => true,
				'sanitize_callback' => 'digitalpro_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'digitalpro_enable_animations',
			array(
				'label'   => __( 'Enable Animations', 'digitalpro' ),
				'section' => 'digitalpro_display_section',
				'type'    => 'checkbox',
			)
		);

		$wp_customize->add_section(
			'digitalpro_branding_section',
			array(
				'title'    => __( 'Brand Colors', 'digitalpro' ),
				'priority' => 24,
			)
		);

		$wp_customize->add_setting(
			'digitalpro_brand_color',
			array(
				'default'           => '#C8A6FF',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'digitalpro_brand_color',
				array(
					'label'    => __( 'Primary Brand Color', 'digitalpro' ),
					'section'  => 'digitalpro_branding_section',
					'settings' => 'digitalpro_brand_color',
				)
			)
		);

		$wp_customize->add_setting(
			'digitalpro_accent_color',
			array(
				'default'           => '#FF4E9C',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'digitalpro_accent_color',
				array(
					'label'    => __( 'Accent Color', 'digitalpro' ),
					'section'  => 'digitalpro_branding_section',
					'settings' => 'digitalpro_accent_color',
				)
			)
		);

		$wp_customize->add_setting(
			'digitalpro_container_width',
			array(
				'default'           => '1440',
				'sanitize_callback' => 'absint',
			)
		);

		$wp_customize->add_control(
			'digitalpro_container_width',
			array(
				'label'       => __( 'Container Max Width', 'digitalpro' ),
				'section'     => 'digitalpro_branding_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 960,
					'max'  => 1960,
					'step' => 10,
				),
			)
		);

		$wp_customize->add_section(
			'digitalpro_blog_section',
			array(
				'title'    => __( 'Blog Settings', 'digitalpro' ),
				'priority' => 25,
			)
		);

		$wp_customize->add_setting(
			'digitalpro_blog_excerpt_length',
			array(
				'default'           => 20,
				'sanitize_callback' => 'absint',
			)
		);

		$wp_customize->add_control(
			'digitalpro_blog_excerpt_length',
			array(
				'label'   => __( 'Excerpt Length', 'digitalpro' ),
				'section' => 'digitalpro_blog_section',
				'type'    => 'number',
			)
		);

		$wp_customize->add_section(
			'digitalpro_404_section',
			array(
				'title'    => __( '404 Page Settings', 'digitalpro' ),
				'priority' => 26,
			)
		);

		$wp_customize->add_setting(
			'digitalpro_404_heading',
			array(
				'default'           => __( 'Page Not Found', 'digitalpro' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'digitalpro_404_heading',
			array(
				'label'   => __( '404 Heading', 'digitalpro' ),
				'section' => 'digitalpro_404_section',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'digitalpro_404_text',
			array(
				'default'           => __( 'Sorry, we couldn\'t find that page. Please use the navigation to continue browsing.', 'digitalpro' ),
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);

		$wp_customize->add_control(
			'digitalpro_404_text',
			array(
				'label'   => __( '404 Description', 'digitalpro' ),
				'section' => 'digitalpro_404_section',
				'type'    => 'textarea',
			)
		);
	}
}
add_action( 'customize_register', 'digitalpro_customize_register' );
