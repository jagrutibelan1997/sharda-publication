<?php
/**
 * The template for displaying search results pages
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container search-results-main">

	<header class="archive-header-banner">
		<span class="archive-taxonomy-type"><?php esc_html_e( 'Search Results', 'publication-theme' ); ?></span>
		<h1 class="archive-title">
			<?php
			printf(
				wp_kses(
					/* translators: %s: search query. */
					__( 'Results for: <span>%s</span>', 'publication-theme' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p class="archive-description">
			<?php
			global $wp_query;
			/* translators: %d: number of search results found. */
			printf( esc_html( _n( '%d matching article found.', '%d matching articles found.', (int) $wp_query->found_posts, 'publication-theme' ) ), number_format_i18n( (int) $wp_query->found_posts ) );
			?>
		</p>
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

</main><!-- #primary -->

<?php
get_footer();
