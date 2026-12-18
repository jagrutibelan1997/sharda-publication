<?php
/**
 * Template part for displaying Opinion, Columnists & Perspectives inside the dark footer.
 *
 * Provides a high-traffic, authoritative editorial voices section integrated
 * seamlessly into the dark footer for an immersive experience.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// VIP Performance: Fetch 4 distinct opinions / columnists stories with primed caches.
global $publication_featured_ids;
$excluded = ( ! empty( $publication_featured_ids ) && is_array( $publication_featured_ids ) ) ? $publication_featured_ids : array();

$footer_opinion_query = new WP_Query(
	array(
		'posts_per_page'         => 4,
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

// Graceful fallback to guarantee 4 articles if earlier homepage sections claimed posts
if ( ! $footer_opinion_query->have_posts() || $footer_opinion_query->post_count < 2 ) {
	$footer_opinion_query = new WP_Query(
		array(
			'posts_per_page'         => 4,
			'post_status'            => 'publish',
			'orderby'                => 'comment_count',
			'order'                  => 'DESC',
			'ignore_sticky_posts'    => 1,
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => true,
		)
	);
}

if ( ! $footer_opinion_query->have_posts() ) {
	return;
}
?>

<div class="footer-opinions-wrapper" aria-labelledby="footer-opinions-heading">
	<div class="site-container">
		<div class="footer-opinions-header">
			<div class="footer-opinions-title-wrap">
				<span class="editorial-kicker"><?php esc_html_e( 'Perspectives & Voices', 'publication-theme' ); ?></span>
				<h2 id="footer-opinions-heading" class="footer-opinions-title">
					<?php esc_html_e( 'Opinion, Cultural Analysis & Columns', 'publication-theme' ); ?>
				</h2>
			</div>
			<div class="footer-opinions-badge">
				<span class="opinions-live-pill"><?php esc_html_e( 'Editorial Board', 'publication-theme' ); ?></span>
			</div>
		</div>

		<div class="footer-opinions-grid">
			<?php
			while ( $footer_opinion_query->have_posts() ) :
				$footer_opinion_query->the_post();
				$author_id = get_the_author_meta( 'ID' );
				?>
				<article class="footer-opinion-card">
					<div class="footer-opinion-author-header">
						<div class="footer-opinion-avatar">
							<?php echo get_avatar( $author_id, 48, '', esc_attr( get_the_author() ) ); ?>
						</div>
						<div class="footer-opinion-author-meta">
							<span class="footer-opinion-author-name">
								<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
									<?php the_author(); ?>
								</a>
							</span>
							<span class="footer-opinion-role"><?php esc_html_e( 'Columnist', 'publication-theme' ); ?></span>
						</div>
					</div>

					<h3 class="footer-opinion-title">
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h3>

					<div class="footer-opinion-excerpt">
						<?php
						if ( has_excerpt() ) {
							the_excerpt();
						} else {
							echo '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 16 ) ) . '</p>';
						}
						?>
					</div>

					<div class="footer-opinion-footer">
						<span class="footer-opinion-reading-time">
							<?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?>
						</span>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</div>
