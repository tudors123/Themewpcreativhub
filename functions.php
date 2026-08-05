<?php
/**
 * DigitalPro Agency Theme Functions
 *
 * @package DigitalPro
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/admin-options.php';
require_once get_template_directory() . '/inc/widgets.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/theme-support.php';
require_once get_template_directory() . '/inc/compatibility.php';
require_once get_template_directory() . '/inc/cleanup.php';
require_once get_template_directory() . '/inc/seo.php';

/**
 * Theme Fallback Navigation Menu.
 *
 * @return void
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
