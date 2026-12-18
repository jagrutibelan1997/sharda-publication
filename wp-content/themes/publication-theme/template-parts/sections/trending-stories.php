<?php
/**
 * Template part for displaying Trending / Popular Stories on the homepage.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$trending_ids = function_exists( 'publication_theme_get_trending_post_ids' ) ? publication_theme_get_trending_post_ids( 5 ) : array();

if ( empty( $trending_ids ) ) {
	return;
}

$trending_query = new WP_Query(
	array(
		'post__in'               => $trending_ids,
		'orderby'                => 'post__in',
		'posts_per_page'         => count( $trending_ids ),
		'post_status'            => 'publish',
		'ignore_sticky_posts'    => 1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	)
);

if ( ! $trending_query->have_posts() ) {
	return;
}
?>

<aside class="home-trending-section" aria-labelledby="trending-stories-heading">
	<div class="home-section-header">
		<h2 id="trending-stories-heading" class="section-title"><?php esc_html_e( 'Trending Now', 'publication-theme' ); ?></h2>
	</div>

	<div class="trending-list">
		<?php
		$rank = 1;
		while ( $trending_query->have_posts() ) :
			$trending_query->the_post();
			?>
			<article class="trending-number-card">
				<span class="trending-rank" aria-hidden="true"><?php echo esc_html( str_pad( (string) $rank, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<div class="trending-content">
					<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>
					<h3 class="trending-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					<div class="card-meta">
						<?php publication_theme_posted_on(); ?>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<span class="reading-time"><?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?></span>
					</div>
				</div>
			</article>
			<?php
			$rank++;
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</aside>
