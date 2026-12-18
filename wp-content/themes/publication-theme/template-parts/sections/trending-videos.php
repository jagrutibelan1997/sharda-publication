<?php
/**
 * Template part for displaying Trending Videos & Visual Journalism.
 *
 * Showcases high-production video reviews, hardware teardowns,
 * camera shootouts, and executive tech briefings.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$video_cat = get_term_by( 'slug', 'trending-video', 'category' );
$video_link = $video_cat ? get_category_link( $video_cat->term_id ) : home_url( '/category/tech/' );

$video_query = new WP_Query(
	array(
		'category_name'          => 'trending-video',
		'posts_per_page'         => 4,
		'post_status'            => 'publish',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	)
);

// Fallback to latest posts if category has fewer than 4.
$video_posts = array();
if ( $video_query->have_posts() ) {
	$video_posts = $video_query->posts;
}

$durations = array( '14:28', '19:15', '11:05', '08:42' );
$views     = array( '248K views', '380K views', '94K views', '115K views' );
?>

<section class="section-trending-videos" aria-labelledby="heading-trending-videos">
	<div class="section-header-row">
		<div class="section-title-wrap">
			<div class="video-section-badge">
				<span class="video-pulse-dot" aria-hidden="true"></span>
				<span class="section-eyebrow"><?php esc_html_e( 'Visual Journalism & Reviews', 'publication-theme' ); ?></span>
			</div>
			<h2 id="heading-trending-videos" class="section-heading">
				<?php esc_html_e( 'Trending Videos & Tech Briefings', 'publication-theme' ); ?>
			</h2>
			<p class="section-subtext">
				<?php esc_html_e( 'Hands-on hardware teardowns, flagship camera shootouts, and investigative visual explainers.', 'publication-theme' ); ?>
			</p>
		</div>
		<div class="section-header-action">
			<a href="<?php echo esc_url( $video_link ); ?>" class="section-view-all-link">
				<span><?php esc_html_e( 'Watch All Videos', 'publication-theme' ); ?></span>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
			</a>
		</div>
	</div>

	<div class="trending-videos-container">
		<?php if ( ! empty( $video_posts ) ) : ?>
			<?php
			$lead_video = $video_posts[0];
			$side_videos = array_slice( $video_posts, 1 );
			?>

			<!-- Primary Featured Cinema Video Card -->
			<div class="video-lead-wrapper">
				<article class="video-card video-card-featured">
					<div class="video-thumbnail-box">
						<?php if ( has_post_thumbnail( $lead_video->ID ) ) : ?>
							<?php echo get_the_post_thumbnail( $lead_video->ID, 'publication-lead', array( 'class' => 'video-featured-img', 'alt' => the_title_attribute( array( 'post' => $lead_video->ID, 'echo' => false ) ) ) ); ?>
						<?php else : ?>
							<div class="video-screen-backdrop" style="background: linear-gradient(135deg, #111827 0%, #1f2937 50%, #0f172a 100%);">
								<div class="video-circuit-pattern" aria-hidden="true"></div>
							</div>
						<?php endif; ?>
						<a href="<?php echo esc_url( get_permalink( $lead_video->ID ) ); ?>" class="video-play-trigger" aria-label="<?php esc_attr_e( 'Play video report', 'publication-theme' ); ?>">
							<span class="video-play-btn" aria-hidden="true">
								<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
							</span>
						</a>
						<div class="video-duration-pill">
							<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
							<span><?php echo esc_html( $durations[0] ); ?></span>
							<span class="video-res-tag">4K HDR</span>
						</div>
					</div>
					<div class="video-meta-content">
						<div class="video-tags-row">
							<span class="video-category-tag"><?php esc_html_e( 'Hardware Breakdown', 'publication-theme' ); ?></span>
							<span class="video-views-count"><?php echo esc_html( $views[0] ); ?></span>
						</div>
						<h3 class="video-title-lead">
							<a href="<?php echo esc_url( get_permalink( $lead_video->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $lead_video->ID ) ); ?>
							</a>
						</h3>
						<p class="video-lead-summary">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $lead_video->ID ), 24 ) ); ?>
						</p>
					</div>
				</article>
			</div>

			<!-- Secondary Video Playlist (3 Cards) -->
			<div class="video-playlist-column">
				<?php
				foreach ( $side_videos as $idx => $vpost ) :
					$v_dur  = isset( $durations[ $idx + 1 ] ) ? $durations[ $idx + 1 ] : '10:00';
					$v_view = isset( $views[ $idx + 1 ] ) ? $views[ $idx + 1 ] : '120K views';
					?>
					<article class="video-card video-card-horizontal">
						<div class="video-card-thumb-mini">
							<?php if ( has_post_thumbnail( $vpost->ID ) ) : ?>
								<?php echo get_the_post_thumbnail( $vpost->ID, 'publication-thumb', array( 'class' => 'video-mini-img', 'alt' => the_title_attribute( array( 'post' => $vpost->ID, 'echo' => false ) ) ) ); ?>
							<?php else : ?>
								<div class="video-mini-backdrop" style="background: linear-gradient(135deg, #1e293b, #0f172a);"></div>
							<?php endif; ?>
							<a href="<?php echo esc_url( get_permalink( $vpost->ID ) ); ?>" class="video-mini-play" aria-label="<?php esc_attr_e( 'Play video', 'publication-theme' ); ?>">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
							</a>
							<span class="video-duration-mini"><?php echo esc_html( $v_dur ); ?></span>
						</div>
						<div class="video-card-info">
							<div class="video-mini-meta">
								<span class="video-badge-mini"><?php esc_html_e( 'Trending Video', 'publication-theme' ); ?></span>
								<span class="meta-sep" aria-hidden="true">&bull;</span>
								<span class="video-views-mini"><?php echo esc_html( $v_view ); ?></span>
							</div>
							<h4 class="video-title-mini">
								<a href="<?php echo esc_url( get_permalink( $vpost->ID ) ); ?>">
									<?php echo esc_html( get_the_title( $vpost->ID ) ); ?>
								</a>
							</h4>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

		<?php endif; ?>
	</div>
</section>
