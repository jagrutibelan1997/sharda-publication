<?php
/**
 * Template part for displaying Latest Stories grid on homepage.
 *
 * Implements 3-second auto-rotating carousel with interactive 3D flip cards.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $publication_featured_ids;
$excluded = ( ! empty( $publication_featured_ids ) && is_array( $publication_featured_ids ) ) ? $publication_featured_ids : array();

// VIP Performance: Query latest stories (at least 6 blogs per slide view, up to 12 total across slides).
$latest_count = apply_filters( 'publication_theme_latest_stories_count', 12 );
$latest_query = new WP_Query(
	array(
		'posts_per_page'         => $latest_count,
		'post__not_in'           => $excluded,
		'post_status'            => 'publish',
		'orderby'                => 'date',
		'order'                  => 'DESC',
		'ignore_sticky_posts'    => 1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	)
);

if ( ! $latest_query->have_posts() ) {
	return;
}

$all_posts = $latest_query->posts;
foreach ( $all_posts as $p ) {
	$publication_featured_ids[] = $p->ID;
}

// Ensure each slide displays at least 6 blogs in the grid.
$slides     = array_chunk( $all_posts, 6 );
$has_multi  = count( $slides ) > 1;
$section_id = 'latest-stories-carousel';
?>

<section class="home-latest-section category-carousel-section" id="<?php echo esc_attr( $section_id ); ?>" aria-labelledby="<?php echo esc_attr( $section_id ); ?>-heading">
	<div class="home-section-header">
		<div class="section-title-wrap">
			<h2 id="<?php echo esc_attr( $section_id ); ?>-heading" class="section-title">
				<?php esc_html_e( 'Latest Reporting', 'publication-theme' ); ?>
			</h2>
			<span class="interactive-flip-hint desktop-only" title="<?php esc_attr_e( 'Stories auto-rotate every 5 seconds. Hover or tap card to flip.', 'publication-theme' ); ?>">
				<span class="flip-hint-icon" aria-hidden="true">&#x21bb;</span> <?php esc_html_e( 'Auto-Rotating (5s)', 'publication-theme' ); ?>
			</span>
		</div>

		<div class="section-actions-wrap">
			<?php if ( $has_multi ) : ?>
				<div class="category-carousel-controls" aria-label="<?php esc_attr_e( 'Latest stories carousel controls', 'publication-theme' ); ?>">
					<button type="button" class="category-carousel-nav prev" data-action="carousel-prev" aria-label="<?php esc_attr_e( 'Previous latest stories', 'publication-theme' ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
					</button>

					<div class="category-carousel-dots" role="tablist" aria-label="<?php esc_attr_e( 'Latest stories carousel slides', 'publication-theme' ); ?>">
						<?php foreach ( $slides as $s_idx => $s_items ) : ?>
							<button type="button" role="tab" class="carousel-dot <?php echo 0 === $s_idx ? 'is-active' : ''; ?>" data-slide-target="<?php echo esc_attr( $s_idx ); ?>" aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'publication-theme' ), $s_idx + 1 ); ?>" aria-selected="<?php echo 0 === $s_idx ? 'true' : 'false'; ?>"></button>
						<?php endforeach; ?>
					</div>

					<button type="button" class="category-carousel-nav next" data-action="carousel-next" aria-label="<?php esc_attr_e( 'Next latest stories', 'publication-theme' ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
					</button>
				</div>
			<?php endif; ?>

			<?php
			$posts_page_id = get_option( 'page_for_posts' );
			$view_all_link = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/#all' );
			?>
			<a href="<?php echo esc_url( $view_all_link ); ?>" class="section-link">
				<?php esc_html_e( 'View All &rarr;', 'publication-theme' ); ?>
			</a>
		</div>
	</div>

	<!-- Latest Stories Carousel Viewport (Auto-rotates every 5 seconds) -->
	<div class="category-carousel-viewport" <?php echo $has_multi ? 'data-auto-rotate="true" data-interval="5000"' : ''; ?>>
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
