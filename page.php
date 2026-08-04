<?php
/**
 * The template for displaying all static pages.
 *
 * @package DigitalPro
 */

get_header();
?>

<section class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 relative min-h-[60vh]">
    <div class="max-w-4xl mx-auto">
        <?php while ( have_posts() ) : the_post(); ?>
            <header class="mb-10 pb-8 border-b border-[#2A233A]">
                <span class="text-xs font-mono tracking-[0.25em] text-[#C8A6FF] uppercase mb-2 block">
                    // DIGITALPRO PAGE
                </span>
                <h1 class="font-display font-black text-3xl sm:text-5xl text-white uppercase tracking-tight">
                    <?php the_title(); ?>
                </h1>
            </header>

            <div class="prose prose-invert max-w-none text-sm text-[#A5A5AE] leading-relaxed space-y-6">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php
get_footer();
