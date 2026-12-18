<?php
/**
 * The template for displaying Author archive pages
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$curauth = get_queried_object();
?>

<main id="primary" class="site-main site-container author-archive-main">

	<?php if ( $curauth ) : ?>
		<header class="author-profile-header archive-header-banner">
			<div class="author-bio-box">
				<div class="author-bio-avatar">
					<?php echo get_avatar( $curauth->ID, 96, '', esc_attr( $curauth->display_name ) ); ?>
				</div>
				<div class="author-bio-details">
					<span class="category-badge"><?php esc_html_e( 'Journalist Profile', 'publication-theme' ); ?></span>
					<h1 class="author-bio-title archive-title"><?php echo esc_html( $curauth->display_name ); ?></h1>
					
					<?php if ( ! empty( $curauth->user_description ) ) : ?>
						<p class="author-bio-desc"><?php echo esc_html( $curauth->user_description ); ?></p>
					<?php endif; ?>

					<div class="author-profile-meta">
						<span class="author-story-count">
							<?php
							$author_post_count = (int) count_user_posts( $curauth->ID );
							/* translators: %s: number of published articles */
							printf( esc_html( _n( '%s Published Story', '%s Published Stories', $author_post_count, 'publication-theme' ) ), number_format_i18n( $author_post_count ) );
							?>
						</span>
						<?php if ( ! empty( $curauth->user_url ) ) : ?>
							<span class="meta-sep" aria-hidden="true">&bull;</span>
							<a href="<?php echo esc_url( $curauth->user_url ); ?>" target="_blank" rel="noopener noreferrer" class="author-website-link">
								<?php esc_html_e( 'Website', 'publication-theme' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</header>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>

		<div class="stories-grid-3col">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part(
					'template-parts/cards/article-card',
					null,
					array(
						'show_excerpt' => true,
						'image_size'   => 'publication-card',
						'heading_tag'  => 'h2',
					)
				);
			endwhile;
			?>
		</div>

		<?php publication_theme_pagination(); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/article/content-none' ); ?>

	<?php endif; ?>

</main><!-- #primary -->

<?php
get_footer();
