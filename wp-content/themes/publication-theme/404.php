<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container error-404 not-found">
	
	<section class="error-404-hero">
		<span class="category-badge"><?php esc_html_e( 'Error 404', 'publication-theme' ); ?></span>
		<h1 class="page-title"><?php esc_html_e( 'Page or Article Not Found', 'publication-theme' ); ?></h1>
		<p class="error-description">
			<?php esc_html_e( 'The story, beat, or document you requested might have been moved, updated, or is temporarily unavailable.', 'publication-theme' ); ?>
		</p>

		<div class="error-search-box">
			<p class="error-search-label"><?php esc_html_e( 'Try searching our archives:', 'publication-theme' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	</section>

	<!-- Suggestions: Trending Stories -->
	<section class="error-trending-suggestions">
		<?php get_template_part( 'template-parts/sections/trending-stories' ); ?>
	</section>

</main><!-- #primary -->

<?php
get_footer();
