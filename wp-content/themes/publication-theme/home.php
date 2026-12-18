<?php
/**
 * The template for displaying the blog posts index (home.php).
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container">
	<header class="archive-header-banner">
		<h1 class="archive-title"><?php esc_html_e( 'Latest News & Stories', 'publication-theme' ); ?></h1>
		<p class="archive-description"><?php esc_html_e( 'Browse all continuous reporting, editorial investigations, and analysis.', 'publication-theme' ); ?></p>
	</header>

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
</main>

<?php
get_footer();
