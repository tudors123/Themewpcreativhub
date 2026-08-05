<?php
/**
 * DigitalPro SEO helpers
 *
 * @package DigitalPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'digitalpro_add_open_graph_tags' ) ) {
	/**
	 * Output Open Graph meta tags for singular content.
	 */
	function digitalpro_add_open_graph_tags() {
		if ( is_singular() ) {
			global $post;
			setup_postdata( $post );

			$title       = get_the_title( $post );
			$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( get_the_content( null, false, $post ) ), 30 );
			$url         = get_permalink( $post );
			$image       = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' );
			$image_url   = $image ? $image[0] : '';

			echo '<meta property="og:title" content="' . esc_attr( $title ) . "\" />\n";
			echo '<meta property="og:description" content="' . esc_attr( $description ) . "\" />\n";
			echo "<meta property=\"og:type\" content=\"article\" />\n";
			echo '<meta property="og:url" content="' . esc_url( $url ) . "\" />\n";
			if ( $image_url ) {
				echo '<meta property="og:image" content="' . esc_url( $image_url ) . "\" />\n";
			}

			wp_reset_postdata();
		}
	}
}
add_action( 'wp_head', 'digitalpro_add_open_graph_tags', 5 );
