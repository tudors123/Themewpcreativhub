<?php
/**
 * The template for displaying search results pages.
 *
 * @package DigitalPro
 */

get_header();
?>

<section class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 relative min-h-[70vh]">
	<div class="max-w-6xl mx-auto">
		<header class="mb-12">
			<span class="text-xs font-mono tracking-[0.25em] text-[#C8A6FF] uppercase mb-2 block">
				<?php esc_html_e( '// SEARCH RESULTS', 'digitalpro' ); ?>
			</span>
			<h1 class="font-display font-black text-4xl sm:text-6xl text-white uppercase tracking-tight">
			<?php
			printf(
				/* translators: %s is the search query. */
				esc_html__( 'Search Results for: %s', 'digitalpro' ),
				'<span class="text-gradient-purple-pink">' . esc_html( get_search_query() ) . '</span>'
			);
			?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-[#100C1B] rounded-xl border border-[#2A233A] hover:border-[#8B5CFF]/60 p-6 flex flex-col justify-between transition-all duration-300 group' ); ?>>
						<div>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="mb-4 overflow-hidden rounded-lg aspect-video">
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105' ) ); ?>
								</div>
							<?php endif; ?>

							<div class="text-[10px] font-mono text-[#C8A6FF] uppercase mb-2">
								<?php echo esc_html( get_the_date() ); ?>
							</div>

							<h2 class="font-display font-bold text-xl text-white mb-3 group-hover:text-[#C8A6FF] transition-colors">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="text-xs text-[#A5A5AE] leading-relaxed mb-6">
								<?php the_excerpt(); ?>
							</div>
						</div>

						<a href="<?php the_permalink(); ?>" class="text-xs font-bold text-[#FF4E9C] uppercase tracking-wider flex items-center gap-1.5 hover:text-white transition-colors">
							<span><?php esc_html_e( 'READ ARTICLE', 'digitalpro' ); ?></span>
							<i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
						</a>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="mt-12 flex justify-between items-center text-xs font-mono text-[#A5A5AE]">
				<div><?php previous_posts_link( esc_html__( '← Newer Posts', 'digitalpro' ) ); ?></div>
				<div><?php next_posts_link( esc_html__( 'Older Posts →', 'digitalpro' ) ); ?></div>
			</div>
		<?php else : ?>
			<div class="p-8 bg-[#100C1B] rounded-xl border border-[#2A233A] text-center">
				<p class="text-sm text-[#A5A5AE]">
					<?php esc_html_e( 'No results found for your search. Try another keyword.', 'digitalpro' ); ?>
				</p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
