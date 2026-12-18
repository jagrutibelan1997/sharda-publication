<?php
/**
 * Template part for displaying Opinion & Perspectives columnists on homepage.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $publication_featured_ids;
$excluded = ( ! empty( $publication_featured_ids ) && is_array( $publication_featured_ids ) ) ? $publication_featured_ids : array();

$opinion_query = new WP_Query(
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

if ( ! $opinion_query->have_posts() ) {
	return;
}
?>

<section class="home-opinions-section" aria-labelledby="opinions-section-heading">
	<div class="home-section-header">
		<div class="section-title-wrap">
			<span class="editorial-kicker"><?php esc_html_e( 'Perspectives', 'publication-theme' ); ?></span>
			<h2 id="opinions-section-heading" class="section-title">
				<?php esc_html_e( 'Opinion, Analysis & Columns', 'publication-theme' ); ?>
			</h2>
		</div>
		<div class="section-actions-wrap">
			<span class="opinions-header-quote screen-reader-text"><?php esc_html_e( 'Independent viewpoints', 'publication-theme' ); ?></span>
		</div>
	</div>

	<div class="opinions-grid-4col">
		<?php
		while ( $opinion_query->have_posts() ) :
			$opinion_query->the_post();
			$publication_featured_ids[] = get_the_ID();
			$author_id = get_the_author_meta( 'ID' );
			?>
			<article class="opinion-card">
				<div class="opinion-author-header">
					<div class="opinion-avatar">
						<?php echo get_avatar( $author_id, 48, '', esc_attr( get_the_author() ) ); ?>
					</div>
					<div class="opinion-author-meta">
						<span class="opinion-author-name">
							<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
								<?php the_author(); ?>
							</a>
						</span>
						<span class="opinion-label"><?php esc_html_e( 'Columnist', 'publication-theme' ); ?></span>
					</div>
				</div>

				<h3 class="opinion-card-title">
					<a href="<?php the_permalink(); ?>">
						<?php the_title(); ?>
					</a>
				</h3>

				<div class="opinion-card-excerpt">
					<?php
					if ( has_excerpt() ) {
						the_excerpt();
					} else {
						echo '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 18 ) ) . '</p>';
					}
					?>
				</div>

				<div class="opinion-card-footer">
					<span class="reading-time"><?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?></span>
					<span class="meta-sep" aria-hidden="true">&bull;</span>
					<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>
				</div>
			</article>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
