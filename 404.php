<?php
/**
 * The template for displaying 404 pages (Not Found).
 *
 * @package DigitalPro
 */

get_header();
?>

<section class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 relative min-h-[70vh]">
	<div class="max-w-4xl mx-auto text-center">
		<span class="text-xs font-mono tracking-[0.25em] text-[#C8A6FF] uppercase mb-4 block">
			<?php esc_html_e( '// PAGE LOST', 'digitalpro' ); ?>
		</span>
		<h1 class="font-display font-black text-5xl sm:text-7xl text-white uppercase tracking-tight mb-8">
			<?php esc_html_e( '404', 'digitalpro' ); ?>
		</h1>
		<p class="text-sm sm:text-base text-[#A5A5AE] leading-relaxed mb-10">
			<?php esc_html_e( 'Sorry, we could not find that page. Use the search form below or return to the homepage.', 'digitalpro' ); ?>
		</p>
		<?php get_search_form(); ?>
		<div class="mt-12">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center justify-center px-8 py-4 bg-[#140F24] border border-[rgba(255,0,255,0.4)] text-white uppercase tracking-widest rounded hover:border-[#FF4E9C] transition-all duration-300">
				<?php esc_html_e( 'Return Home', 'digitalpro' ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
