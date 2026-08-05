<?php
/**
 * The template for displaying search forms.
 *
 * @package DigitalPro
 */

?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'digitalpro' ); ?></span>
		<input type="search" class="search-field bg-[#140F24] border border-[#2A233A] rounded px-4 py-3 text-sm text-white w-full" placeholder="<?php echo esc_attr_x( 'Search …', 'placeholder', 'digitalpro' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	</label>
	<button type="submit" class="search-submit mt-4 inline-flex items-center justify-center px-6 py-3 bg-[#140F24] border border-[rgba(255,0,255,0.4)] text-white uppercase tracking-widest rounded hover:border-[#FF4E9C] transition-all duration-300">
		<?php esc_html_e( 'Search', 'digitalpro' ); ?>
	</button>
</form>
