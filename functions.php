<?php
/**
 * DigitalPro Agency Theme Functions
 *
 * @package DigitalPro
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Theme Setup Configuration
 */
function digitalpro_theme_setup() {
	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Register Navigation Menus
	register_nav_menus( array(
		'primary' => __( 'Primary Header Menu', 'digitalpro' ),
		'footer'  => __( 'Footer Menu', 'digitalpro' ),
	) );

	// Switch default core markup to HTML5
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
}
add_action( 'after_setup_theme', 'digitalpro_theme_setup' );

/**
 * Enqueue Scripts and Styles
 */
function digitalpro_enqueue_assets() {
	// Google Fonts
	wp_enqueue_style( 
		'digitalpro-fonts', 
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800;900&display=swap', 
		array(), 
		null 
	);

	// Tailwind CSS CDN (Vite compiled equivalent for full utility class support)
	wp_enqueue_style(
		'tailwind-css',
		'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css',
		array(),
		'2.2.19'
	);

	// Theme Main Stylesheet
	wp_enqueue_style( 
		'digitalpro-style', 
		get_stylesheet_uri(), 
		array('tailwind-css'), 
		'1.0.0' 
	);

	// Lucide Icons Library (Standalone lightweight SVG renderer)
	wp_enqueue_script(
		'lucide-icons',
		'https://unpkg.com/lucide@latest',
		array(),
		null,
		true
	);

	// Main Theme JavaScript
	wp_enqueue_script(
		'digitalpro-js',
		get_template_directory_uri() . '/assets/js/theme.js',
		array('lucide-icons'),
		'1.0.0',
		true
	);

	// Localize AJAX parameters for form handling
	wp_localize_script( 'digitalpro-js', 'digitalproData', array(
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'ajaxNonce' => wp_create_nonce( 'digitalpro_contact_nonce' ),
		'themeUrl'  => get_template_directory_uri(),
	) );
}
add_action( 'wp_enqueue_scripts', 'digitalpro_enqueue_assets' );

/**
 * Contact Form Submission AJAX Handler
 */
function digitalpro_handle_contact_form() {
	// Verify Security Nonce
	if ( ! check_ajax_referer( 'digitalpro_contact_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed.', 'digitalpro' ) ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
	$company = isset( $_POST['company'] ) ? sanitize_text_field( $_POST['company'] ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( $_POST['service'] ) : '';
	$budget  = isset( $_POST['budget'] ) ? sanitize_text_field( $_POST['budget'] ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';

	if ( empty( $name ) || empty( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill out all required fields.', 'digitalpro' ) ) );
	}

	// Prepare email parameters
	$to      = get_option( 'admin_email' );
	$subject = sprintf( __( 'New Cooperation Inquiry from %s', 'digitalpro' ), $name );
	$body    = "Name: $name\nEmail: $email\nCompany: $company\nService: $service\nBudget: $budget\n\nMessage:\n$message";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', "From: $name <$email>" );

	// Send Email (silently logged in local dev)
	@wp_mail( $to, $subject, $body, $headers );

	wp_send_json_success( array(
		'message' => sprintf( __( 'Thank you, %s. Your request has been received.', 'digitalpro' ), $name )
	) );
}
add_action( 'wp_ajax_digitalpro_contact_form', 'digitalpro_handle_contact_form' );
add_action( 'wp_ajax_nopriv_digitalpro_contact_form', 'digitalpro_handle_contact_form' );

/**
 * Fallback Navigation Menu
 */
function digitalpro_default_menu() {
	echo '<nav className="hidden md:flex items-center gap-8 text-xs font-medium tracking-wider text-[#A5A5AE]" id="primary-nav">';
	echo '<a href="#about" class="hover:text-white transition-colors uppercase py-1 nav-link">Expertise</a>';
	echo '<a href="#services" class="hover:text-white transition-colors uppercase py-1 nav-link">Services</a>';
	echo '<a href="#cases" class="hover:text-white transition-colors uppercase py-1 nav-link">Cases</a>';
	echo '<button type="button" id="btn-open-calculator-nav" class="text-[#C8A6FF] hover:text-white transition-colors uppercase py-1 flex items-center gap-1 cursor-pointer">';
	echo '<i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#FF4E9C] animate-pulse"></i> ROI Estimator';
	echo '</button>';
	echo '</nav>';
}
