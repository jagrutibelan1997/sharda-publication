<?php
/**
 * The template for displaying Category pages
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container category-archive-main">

	<header class="archive-header-banner">
		<span class="archive-taxonomy-type"><?php esc_html_e( 'Editorial Beat', 'publication-theme' ); ?></span>
		<h1 class="archive-title"><?php single_cat_title(); ?></h1>
		<?php
		$category_description = category_description();
		if ( ! empty( $category_description ) ) :
			?>
			<div class="archive-description"><?php echo wp_kses_post( $category_description ); ?></div>
		<?php endif; ?>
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
