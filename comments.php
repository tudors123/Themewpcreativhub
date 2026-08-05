<?php
/**
 * The template for displaying comments.
 *
 * @package DigitalPro
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area mt-12">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title text-2xl font-display font-black text-white mb-6">
			<?php
			printf(
				esc_html(
					/* translators: 1: comment count, 2: post title. */
					_nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', get_comments_number(), 'comments title', 'digitalpro' )
				),
				esc_html( number_format_i18n( get_comments_number() ) ),
				esc_html( get_the_title() )
			);
			?>
		</h2>

		<ol class="comment-list space-y-8">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 64,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() ) :
		?>
		<p class="no-comments text-sm text-[#A5A5AE]">
			<?php esc_html_e( 'Comments are closed.', 'digitalpro' ); ?>
		</p>
		<?php
	endif;

	$comment_form_args = array(
		'title_reply'         => esc_html__( 'Leave a Reply', 'digitalpro' ),
		'comment_notes_after' => '',
		'class_submit'        => 'bg-[#140F24] border border-[rgba(255,0,255,0.4)] text-white uppercase tracking-widest px-6 py-3 rounded hover:border-[#FF4E9C] transition-all duration-300 cursor-pointer',
		'label_submit'        => esc_html__( 'Post Comment', 'digitalpro' ),
		'comment_field'       => '<p class="comment-form-comment"><label for="comment" class="hidden">' . esc_html__( 'Comment', 'digitalpro' ) . '</label><textarea id="comment" name="comment" class="w-full bg-[#140F24] border border-[#2A233A] rounded px-4 py-3 text-sm text-white" rows="6" required></textarea></p>',
		'fields'              => array(
			'author' => '<p class="comment-form-author"><label for="author" class="hidden">' . esc_html__( 'Name', 'digitalpro' ) . '</label><input id="author" name="author" type="text" class="w-full bg-[#140F24] border border-[#2A233A] rounded px-4 py-3 text-sm text-white" placeholder="' . esc_attr__( 'Name', 'digitalpro' ) . '" required></p>',
			'email'  => '<p class="comment-form-email"><label for="email" class="hidden">' . esc_html__( 'Email', 'digitalpro' ) . '</label><input id="email" name="email" type="email" class="w-full bg-[#140F24] border border-[#2A233A] rounded px-4 py-3 text-sm text-white" placeholder="' . esc_attr__( 'Email', 'digitalpro' ) . '" required></p>',
		),
	);
	comment_form( $comment_form_args );
	?>

</div>
