<?php
/**
 * Template part for displaying related articles on single posts.
 *
 * Implements 3-second auto-rotating carousel with interactive 3D flip cards,
 * pulling latest stories from the same category with graceful editorial backfill.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories     = get_the_category();
if ( empty( $categories ) ) {
	return;
}

$primary_cat    = $categories[0];
$cat_name       = $primary_cat->name;
$cat_link       = get_category_link( $primary_cat->term_id );
$category_ids   = wp_list_pluck( $categories, 'term_id' );
$posts_per_page = 6;

$related_ids = function_exists( 'publication_theme_get_related_post_ids' ) ? publication_theme_get_related_post_ids( get_the_ID(), $posts_per_page ) : array();

if ( empty( $related_ids ) ) {
	return;
}

$related_query = new WP_Query(
	array(
		'post__in'               => $related_ids,
		'orderby'                => 'post__in',
		'posts_per_page'         => count( $related_ids ),
		'post_status'            => 'publish',
		'ignore_sticky_posts'    => 1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	)
);

$related_posts = ! empty( $related_query->posts ) ? $related_query->posts : array();

if ( empty( $related_posts ) ) {
	return;
}

$slides     = array_chunk( $related_posts, 3 );
$has_multi  = count( $slides ) > 1;
$section_id = 'related-stories-carousel';
?>

<section class="related-posts-section category-carousel-section" id="<?php echo esc_attr( $section_id ); ?>" aria-labelledby="<?php echo esc_attr( $section_id ); ?>-heading">
	<div class="home-section-header">
		<div class="section-title-wrap">
			<h2 id="<?php echo esc_attr( $section_id ); ?>-heading" class="section-title">
				<?php
				/* translators: %s: Category name */
				printf( esc_html__( 'Latest in %s', 'publication-theme' ), esc_html( $cat_name ) );
				?>
			</h2>
			<span class="interactive-flip-hint desktop-only" title="<?php esc_attr_e( 'Stories auto-rotate every 3 seconds. Hover or tap card to flip.', 'publication-theme' ); ?>">
				<span class="flip-hint-icon" aria-hidden="true">&#x21bb;</span> <?php esc_html_e( 'Auto-Rotating (3s)', 'publication-theme' ); ?>
			</span>
		</div>

		<div class="section-actions-wrap">
			<?php if ( $has_multi ) : ?>
				<div class="category-carousel-controls" aria-label="<?php printf( esc_attr__( '%s carousel controls', 'publication-theme' ), esc_attr( $cat_name ) ); ?>">
					<button type="button" class="category-carousel-nav prev" data-action="carousel-prev" aria-label="<?php esc_attr_e( 'Previous stories', 'publication-theme' ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
					</button>

					<div class="category-carousel-dots" role="tablist" aria-label="<?php printf( esc_attr__( '%s carousel slides', 'publication-theme' ), esc_attr( $cat_name ) ); ?>">
						<?php foreach ( $slides as $s_idx => $s_items ) : ?>
							<button type="button" role="tab" class="carousel-dot <?php echo 0 === $s_idx ? 'is-active' : ''; ?>" data-slide-target="<?php echo esc_attr( $s_idx ); ?>" aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'publication-theme' ), $s_idx + 1 ); ?>" aria-selected="<?php echo 0 === $s_idx ? 'true' : 'false'; ?>"></button>
						<?php endforeach; ?>
					</div>

					<button type="button" class="category-carousel-nav next" data-action="carousel-next" aria-label="<?php esc_attr_e( 'Next stories', 'publication-theme' ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
					</button>
				</div>
			<?php endif; ?>

			<a href="<?php echo esc_url( $cat_link ); ?>" class="section-link">
				<?php
				/* translators: %s: Category name */
				printf( esc_html__( 'All in %s &rarr;', 'publication-theme' ), esc_html( $cat_name ) );
				?>
			</a>
		</div>
	</div>

	<!-- Related Stories Carousel Viewport (Auto-rotates every 3 seconds) -->
	<div class="category-carousel-viewport" <?php echo $has_multi ? 'data-auto-rotate="true" data-interval="3000"' : ''; ?>>
		<div class="category-carousel-track">
			<?php
			foreach ( $slides as $slide_index => $slide_posts ) :
				$slide_active = 0 === $slide_index ? 'is-active' : '';
				?>
				<div class="category-carousel-slide <?php echo esc_attr( $slide_active ); ?>" data-slide-index="<?php echo esc_attr( $slide_index ); ?>">
					<div class="stories-grid-3col">
						<?php
						foreach ( $slide_posts as $post ) :
							setup_postdata( $post );
							get_template_part(
								'template-parts/cards/article-card',
								null,
								array(
									'show_excerpt' => true,
									'image_size'   => 'publication-card',
									'heading_tag'  => 'h3',
									'is_flip'      => true,
								)
							);
						endforeach;
						?>
					</div>
				</div>
				<?php
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
