<?php
/**
 * The template for displaying Tag archive pages.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$current_tag = get_queried_object();
?>

<main id="primary" class="site-main site-container tag-archive-main">

	<header class="archive-header-banner">
		<span class="archive-taxonomy-type"><?php esc_html_e( 'Topic Tag', 'publication-theme' ); ?></span>
		<h1 class="archive-title">#<?php single_tag_title(); ?></h1>
		<?php
		$tag_description = tag_description();
		if ( ! empty( $tag_description ) ) :
			?>
			<div class="archive-description"><?php echo wp_kses_post( $tag_description ); ?></div>
		<?php endif; ?>

		<?php if ( $current_tag && isset( $current_tag->count ) ) : ?>
			<div class="archive-meta-count">
				<?php
				/* translators: %s: number of tagged stories */
				printf( esc_html( _n( '%s tagged article', '%s tagged articles', (int) $current_tag->count, 'publication-theme' ) ), number_format_i18n( (int) $current_tag->count ) );
				?>
			</div>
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
