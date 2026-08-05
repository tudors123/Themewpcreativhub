<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package DigitalPro
 */

?>

<aside id="secondary" class="widget-area" role="complementary">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="widget">
			<h2 class="widget-title"><?php esc_html_e( 'Search', 'digitalpro' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<section class="widget">
			<h2 class="widget-title"><?php esc_html_e( 'Recent Posts', 'digitalpro' ); ?></h2>
			<ul>
				<?php
				wp_get_archives(
					array(
						'type'  => 'postbypost',
						'limit' => 5,
					)
				);
				?>
			</ul>
		</section>
	<?php endif; ?>
</aside>
