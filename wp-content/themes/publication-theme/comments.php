<?php
/**
 * The template for displaying comments.
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$publication_comment_count = get_comments_number();
			if ( '1' === $publication_comment_count ) {
				printf(
					wp_kses(
						/* translators: 1: title. */
						__( 'One thought on &ldquo;<span>%1$s</span>&rdquo;', 'publication-theme' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				);
			} else {
				printf(
					wp_kses(
						/* translators: 1: comment count number, 2: title. */
						_nx( '%1$s thought on &ldquo;<span>%2$s</span>&rdquo;', '%1$s thoughts on &ldquo;<span>%2$s</span>&rdquo;', $publication_comment_count, 'comments title', 'publication-theme' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					number_format_i18n( $publication_comment_count ),
					wp_kses_post( get_the_title() )
				);
			}
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => '&larr; ' . esc_html__( 'Older comments', 'publication-theme' ),
				'next_text' => esc_html__( 'Newer comments', 'publication-theme' ) . ' &rarr;',
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed for this editorial discussion.', 'publication-theme' ); ?></p>
		<?php endif; ?>

	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => esc_html__( 'Join the Discussion', 'publication-theme' ),
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>

</div><!-- #comments -->
