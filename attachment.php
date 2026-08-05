<?php
/**
 * The template for displaying attachments.
 *
 * @package DigitalPro
 */

get_header();
?>

<section class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 relative min-h-[60vh]">
	<div class="max-w-3xl mx-auto">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="mb-10 pb-8 border-b border-[#2A233A]">
					<h1 class="font-display font-black text-3xl sm:text-5xl text-white uppercase tracking-tight mb-6">
						<?php the_title(); ?>
					</h1>
				</header>

				<div class="entry-content text-sm sm:text-base text-[#A5A5AE] leading-relaxed space-y-6">
					<div class="mb-8">
						<?php echo wp_get_attachment_image( get_the_ID(), 'large', false, array( 'class' => 'w-full rounded-xl' ) ); ?>
					</div>
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</section>

<?php
get_footer();
