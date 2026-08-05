<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 *
 * @package DigitalPro
 */

get_header();
?>

<section class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 relative min-h-[60vh]">
	<div class="max-w-7xl mx-auto">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'prose prose-invert max-w-none text-sm sm:text-base text-[#A5A5AE] leading-relaxed space-y-6' ); ?>>
				<header class="mb-10 pb-8 border-b border-[#2A233A]">
					<h1 class="font-display font-black text-4xl sm:text-6xl text-white uppercase tracking-tight mb-4"><?php the_title(); ?></h1>
				</header>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</section>

<?php
get_footer();
