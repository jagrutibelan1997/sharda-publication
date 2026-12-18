<?php
/**
 * Template part for displaying Category sections on the homepage.
 *
 * Implements interactive 3D flip cards and auto-rotating carousels for each category,
 * cycling through latest stories with newest posts displayed first.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$single_slug = isset( $args['category'] ) ? sanitize_key( $args['category'] ) : '';

if ( $single_slug ) {
	$cat_item = get_category_by_slug( $single_slug );
	$categories_to_display = $cat_item ? array( $cat_item ) : array();
} else {
	$categories_to_display = get_categories(
		apply_filters(
			'publication_theme_category_highlights_args',
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 20,
				'hide_empty' => true,
			)
		)
	);

	// Ensure sample category 'gadgets' is featured prominently at the top of homepage beats.
	if ( ! empty( $categories_to_display ) ) {
		usort(
			$categories_to_display,
			function ( $a, $b ) {
				if ( 'gadgets' === $a->slug ) {
					return -1;
				}
				if ( 'gadgets' === $b->slug ) {
					return 1;
				}
				return strcasecmp( $a->name, $b->name );
			}
		);
	}
}

if ( empty( $categories_to_display ) ) {
	return;
}

foreach ( $categories_to_display as $cat_obj ) :
	// Query up to 6 latest posts for this category, newest first (order DESC).
	$cat_query = new WP_Query(
		array(
			'posts_per_page'         => 6,
			'cat'                    => $cat_obj->term_id,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'post_status'            => 'publish',
			'ignore_sticky_posts'    => 1,
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => true,
		)
	);

	if ( ! $cat_query->have_posts() ) {
		continue;
	}

	$all_posts = $cat_query->posts;
	$slides    = array_chunk( $all_posts, 3 );
	$has_multi = count( $slides ) > 1;
	$section_id = 'cat-highlight-' . esc_attr( $cat_obj->slug );
	?>

	<section class="home-category-highlight-section category-carousel-section" id="<?php echo esc_attr( $section_id ); ?>" aria-labelledby="<?php echo esc_attr( $section_id ); ?>-heading">
		
		<!-- Section Header with Title, Auto-Rotate Carousel Controls, and Archive Link -->
		<div class="home-section-header">
			<div class="section-title-wrap">
				<h2 id="<?php echo esc_attr( $section_id ); ?>-heading" class="section-title">
					<?php echo esc_html( $cat_obj->name ); ?>
				</h2>
				<span class="interactive-flip-hint desktop-only" title="<?php esc_attr_e( 'Stories auto-rotate every 3 seconds. Hover or tap card to flip.', 'publication-theme' ); ?>">
					<span class="flip-hint-icon" aria-hidden="true">&#x21bb;</span> <?php esc_html_e( 'Auto-Rotating (3s)', 'publication-theme' ); ?>
				</span>
			</div>

			<div class="section-actions-wrap">
				<?php if ( $has_multi ) : ?>
					<div class="category-carousel-controls" aria-label="<?php esc_attr_e( 'Story carousel controls', 'publication-theme' ); ?>">
						<button type="button" class="category-carousel-nav prev" data-action="carousel-prev" aria-label="<?php esc_attr_e( 'Previous stories', 'publication-theme' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
						</button>

						<div class="category-carousel-dots" role="tablist" aria-label="<?php esc_attr_e( 'Carousel slides', 'publication-theme' ); ?>">
							<?php foreach ( $slides as $s_idx => $s_items ) : ?>
								<button type="button" role="tab" class="carousel-dot <?php echo 0 === $s_idx ? 'is-active' : ''; ?>" data-slide-target="<?php echo esc_attr( $s_idx ); ?>" aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'publication-theme' ), $s_idx + 1 ); ?>" aria-selected="<?php echo 0 === $s_idx ? 'true' : 'false'; ?>"></button>
							<?php endforeach; ?>
						</div>

						<button type="button" class="category-carousel-nav next" data-action="carousel-next" aria-label="<?php esc_attr_e( 'Next stories', 'publication-theme' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
						</button>
					</div>
				<?php endif; ?>

				<a href="<?php echo esc_url( get_category_link( $cat_obj->term_id ) ); ?>" class="section-link">
					<?php
					/* translators: %s: Category name */
					printf( esc_html__( 'All in %s &rarr;', 'publication-theme' ), esc_html( $cat_obj->name ) );
					?>
				</a>
			</div>
		</div>

		<!-- Category Carousel Track (Auto-Rotating) -->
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

	<?php
endforeach;
