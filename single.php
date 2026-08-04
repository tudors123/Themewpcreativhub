<?php
/**
 * The template for displaying single posts.
 *
 * @package DigitalPro
 */

get_header();
?>

<section class="px-6 sm:px-8 lg:px-12 py-16 lg:py-24 relative min-h-[70vh]">
    <div class="max-w-3xl mx-auto">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <header class="mb-10 pb-8 border-b border-[#2A233A]">
                    <div class="flex items-center gap-3 text-xs font-mono text-[#C8A6FF] uppercase mb-4">
                        <span><?php echo get_the_date(); ?></span>
                        <span>//</span>
                        <span><?php the_author(); ?></span>
                    </div>

                    <h1 class="font-display font-black text-3xl sm:text-5xl text-white uppercase tracking-tight leading-tight mb-6">
                        <?php the_title(); ?>
                    </h1>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="mt-8 rounded-xl overflow-hidden border border-[#2A233A] shadow-2xl">
                            <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="entry-content text-sm sm:text-base text-[#A5A5AE] leading-relaxed space-y-6">
                    <?php the_content(); ?>
                </div>

                <footer class="mt-12 pt-8 border-t border-[#2A233A] flex flex-wrap items-center justify-between gap-4">
                    <div class="text-xs font-mono text-[#C8A6FF]">
                        CATEGORY: <?php the_category( ', ' ); ?>
                    </div>
                    <div class="flex gap-4 text-xs font-mono text-[#A5A5AE]">
                        <?php previous_post_link( '%link', '← Previous Post' ); ?>
                        <?php next_post_link( '%link', 'Next Post →' ); ?>
                    </div>
                </footer>

                <?php
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<?php
get_footer();
