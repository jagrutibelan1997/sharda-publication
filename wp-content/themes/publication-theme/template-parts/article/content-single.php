<?php
/**
 * Template part for displaying single post content.
 *
 * Follows semantic HTML structure:
 * <article> -> <header> -> <div class="article-content"> -> <footer>
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'publication-article-entry' ); ?>>

	<!-- Article Header -->
	<header class="article-header">
		<?php publication_theme_category_badge( get_the_ID(), 2 ); ?>

		<h1 class="entry-title"><?php the_title(); ?></h1>

		<?php if ( has_excerpt() ) : ?>
			<div class="article-subtitle">
				<?php the_excerpt(); ?>
			</div>
		<?php endif; ?>

		<div class="article-byline-bar">
			<div class="byline-author-box">
				<?php publication_theme_posted_by( true ); ?>
			</div>

			<div class="byline-timestamps">
				<span class="published-label screen-reader-text"><?php esc_html_e( 'Published on:', 'publication-theme' ); ?></span>
				<?php publication_theme_posted_on(); ?>
				<span class="meta-sep" aria-hidden="true">&bull;</span>
				<span class="reading-time" aria-label="<?php esc_attr_e( 'Estimated reading duration', 'publication-theme' ); ?>">
					<?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?>
				</span>
			</div>
		</div>
	</header>

	<!-- Prominent Featured Media -->
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="article-featured-media-container">
			<?php publication_theme_post_thumbnail( 'publication-lead' ); ?>
		</div>
	<?php endif; ?>

	<!-- Article Body Container -->
	<div class="article-body-container">
		
		<!-- Editorial Content -->
		<div class="article-content entry-content">
			<?php
			the_content(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'publication-theme' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);

			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'publication-theme' ),
					'after'  => '</div>',
				)
			);
			?>
		</div>

		<!-- In-Article Sponsor / Monetization Unit -->
		<?php publication_theme_ad_slot( 'article_in_content' ); ?>

		<!-- Article Footer -->
		<footer class="article-footer">
			
			<!-- Tags List -->
			<?php
			$post_tags = get_the_tags();
			if ( ! empty( $post_tags ) && ! is_wp_error( $post_tags ) ) :
				?>
				<div class="article-tags-section" aria-label="<?php esc_attr_e( 'Article Tags', 'publication-theme' ); ?>">
					<span class="tag-label"><?php esc_html_e( 'Filed Under:', 'publication-theme' ); ?></span>
					<div class="tag-cloud">
						<?php
						foreach ( $post_tags as $tag_item ) {
							printf(
								'<a href="%1$s" class="tag-pill" rel="tag">#%2$s</a> ',
								esc_url( get_tag_link( $tag_item->term_id ) ),
								esc_html( $tag_item->name )
							);
						}
						?>
					</div>
				</div>
			<?php endif; ?>

			<!-- Reusable Author Bio Component -->
			<?php get_template_part( 'template-parts/article/author-bio' ); ?>

			<!-- Previous / Next Story Navigation -->
			<nav class="post-navigation-split" aria-label="<?php esc_attr_e( 'Articles navigation', 'publication-theme' ); ?>">
				<div class="nav-previous-item">
					<?php
					$prev_post = get_previous_post();
					if ( ! empty( $prev_post ) ) :
						?>
						<span class="nav-direction-label">&larr; <?php esc_html_e( 'Previous Story', 'publication-theme' ); ?></span>
						<a class="nav-post-title" href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" rel="prev">
							<?php echo esc_html( get_the_title( $prev_post->ID ) ); ?>
						</a>
					<?php endif; ?>
				</div>

				<div class="nav-next-item">
					<?php
					$next_post = get_next_post();
					if ( ! empty( $next_post ) ) :
						?>
						<span class="nav-direction-label"><?php esc_html_e( 'Next Story', 'publication-theme' ); ?> &rarr;</span>
						<a class="nav-post-title" href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" rel="next">
							<?php echo esc_html( get_the_title( $next_post->ID ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			</nav>

		</footer><!-- .article-footer -->

	</div><!-- .article-body-container -->

</article><!-- #post-<?php the_ID(); ?> -->
