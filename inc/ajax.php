<?php
/**
 * DigitalPro AJAX and fallback functionality.
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_handle_contact_form' ) ) {
	/**
	 * Handle AJAX contact form submissions.
	 */
	function digitalpro_handle_contact_form() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'digitalpro_contact_nonce' ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Security verification failed.', 'digitalpro' ),
				)
			);
		}

		$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
		$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
		$budget  = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		if ( empty( $name ) || empty( $email ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Please fill out all required fields.', 'digitalpro' ),
				)
			);
		}

		$to = get_option( 'admin_email' );
		/* translators: %s is the sender name. */
		$subject = sprintf( __( 'New Cooperation Inquiry from %s', 'digitalpro' ), $name );
		$body    = sprintf(
			"%s: %s\n%s: %s\n%s: %s\n%s: %s\n%s: %s\n\n%s:\n%s",
			__( 'Name', 'digitalpro' ),
			$name,
			__( 'Email', 'digitalpro' ),
			$email,
			__( 'Company', 'digitalpro' ),
			$company,
			__( 'Service', 'digitalpro' ),
			$service,
			__( 'Budget', 'digitalpro' ),
			$budget,
			__( 'Message', 'digitalpro' ),
			$message
		);
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'From: ' . sanitize_email( $email ),
		);

		wp_mail( $to, $subject, $body, $headers );

		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: %s is the sender name. */
					__( 'Thank you, %s. Your request has been received.', 'digitalpro' ),
					$name
				),
			)
		);
	}
}
add_action( 'wp_ajax_digitalpro_contact_form', 'digitalpro_handle_contact_form' );
add_action( 'wp_ajax_nopriv_digitalpro_contact_form', 'digitalpro_handle_contact_form' );

if ( ! function_exists( 'digitalpro_default_menu' ) ) {
	/**
	 * Output a fallback navigation menu when no menu is set.
	 */
	function digitalpro_default_menu() {
		?>
		<nav class="hidden md:flex items-center gap-8 text-xs font-medium tracking-wider text-[#A5A5AE]" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'digitalpro' ); ?>">
			<a href="#about" class="hover:text-white transition-colors uppercase py-1 nav-link"><?php esc_html_e( 'Expertise', 'digitalpro' ); ?></a>
			<a href="#services" class="hover:text-white transition-colors uppercase py-1 nav-link"><?php esc_html_e( 'Services', 'digitalpro' ); ?></a>
			<a href="#cases" class="hover:text-white transition-colors uppercase py-1 nav-link"><?php esc_html_e( 'Cases', 'digitalpro' ); ?></a>
			<button type="button" id="btn-open-calculator-nav" class="text-[#C8A6FF] hover:text-white transition-colors uppercase py-1 flex items-center gap-1 cursor-pointer">
				<i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#FF4E9C] animate-pulse"></i> <?php esc_html_e( 'ROI Estimator', 'digitalpro' ); ?>
			</button>
		</nav>
		<?php
	}
}
