<?php
/**
 * DigitalPro Theme Options Page
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_register_theme_options' ) ) {
	/**
	 * Register theme options setting.
	 */
	function digitalpro_register_theme_options() {
		register_setting(
			'digitalpro_theme_options_group',
			'digitalpro_theme_options',
			array(
				'sanitize_callback' => 'digitalpro_sanitize_theme_options',
			)
		);
	}
}
add_action( 'admin_init', 'digitalpro_register_theme_options' );

if ( ! function_exists( 'digitalpro_sanitize_theme_options' ) ) {
	/**
	 * Sanitize saved theme options.
	 *
	 * @param array $input User input values.
	 *
	 * @return array
	 */
	function digitalpro_sanitize_theme_options( $input ) {
		$output = array();

		$output['custom_css'] = isset( $input['custom_css'] ) ? wp_strip_all_tags( wp_unslash( $input['custom_css'] ) ) : '';
		$output['custom_js']  = isset( $input['custom_js'] ) ? wp_strip_all_tags( wp_unslash( $input['custom_js'] ) ) : '';

		return $output;
	}
}

if ( ! function_exists( 'digitalpro_add_theme_menu' ) ) {
	/**
	 * Register the theme options admin page.
	 */
	function digitalpro_add_theme_menu() {
		add_theme_page(
			__( 'DigitalPro Theme Options', 'digitalpro' ),
			__( 'Theme Options', 'digitalpro' ),
			'manage_options',
			'digitalpro-theme-options',
			'digitalpro_render_theme_options_page'
		);
	}
}
add_action( 'admin_menu', 'digitalpro_add_theme_menu' );

if ( ! function_exists( 'digitalpro_render_theme_options_page' ) ) {
	/**
	 * Render the theme options admin page.
	 */
	function digitalpro_render_theme_options_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$options = get_option( 'digitalpro_theme_options', array() );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalPro Theme Options', 'digitalpro' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'digitalpro_theme_options_group' );
				do_settings_sections( 'digitalpro_theme_options_group' );
				?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="digitalpro_custom_css"><?php esc_html_e( 'Custom CSS', 'digitalpro' ); ?></label>
						</th>
						<td>
							<textarea name="digitalpro_theme_options[custom_css]" id="digitalpro_custom_css" rows="10" cols="50" class="large-text code"><?php echo esc_textarea( isset( $options['custom_css'] ) ? $options['custom_css'] : '' ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Add custom CSS that will be loaded by the theme.', 'digitalpro' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="digitalpro_custom_js"><?php esc_html_e( 'Custom JS', 'digitalpro' ); ?></label>
						</th>
						<td>
							<textarea name="digitalpro_theme_options[custom_js]" id="digitalpro_custom_js" rows="10" cols="50" class="large-text code"><?php echo esc_textarea( isset( $options['custom_js'] ) ? $options['custom_js'] : '' ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Add custom JavaScript that will be loaded by the theme.', 'digitalpro' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
