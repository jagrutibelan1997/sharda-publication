<?php
/**
 * Template part for displaying Politics, National Governance & Geopolitics.
 *
 * Covers regulatory shifts, parliamentary legislation, semiconductor policy,
 * digital sovereignty, and international technology treaties.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$politics_cat = get_term_by( 'slug', 'politics', 'category' );
$politics_link = $politics_cat ? get_category_link( $politics_cat->term_id ) : home_url( '/category/news/' );

$politics_query = new WP_Query(
	array(
		'category_name'          => 'politics',
		'posts_per_page'         => 3,
		'post_status'            => 'publish',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	)
);

// Fallback to News/India if needed.
if ( ! $politics_query->have_posts() ) {
	$politics_query = new WP_Query(
		array(
			'category_name'       => 'india,news',
			'posts_per_page'      => 3,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}
?>

<section class="section-politics-policy" aria-labelledby="heading-politics-policy">
	<div class="section-header-row">
		<div class="section-title-wrap">
			<span class="section-eyebrow"><?php esc_html_e( 'Governance, Diplomacy & Law', 'publication-theme' ); ?></span>
			<h2 id="heading-politics-policy" class="section-heading">
				<?php esc_html_e( 'Politics & Strategic Policy', 'publication-theme' ); ?>
			</h2>
			<p class="section-subtext">
				<?php esc_html_e( 'Regulatory frameworks, semiconductor sovereignty, digital privacy legislation, and geopolitical tech corridors across India and the world.', 'publication-theme' ); ?>
			</p>
		</div>
		<div class="section-header-action">
			<a href="<?php echo esc_url( $politics_link ); ?>" class="section-view-all-link">
				<span><?php esc_html_e( 'All Politics & Policy Coverage', 'publication-theme' ); ?></span>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
			</a>
		</div>
	</div>

	<?php if ( $politics_query->have_posts() ) : ?>
		<?php
		$politics_posts = $politics_query->posts;
		$lead_pol = $politics_posts[0];
		$side_pols = array_slice( $politics_posts, 1 );
		?>

		<div class="politics-layout-grid">
			<!-- Main Political Deep-Dive Feature -->
			<div class="politics-lead-col">
				<article class="politics-lead-card">
					<?php if ( has_post_thumbnail( $lead_pol->ID ) ) : ?>
						<div class="politics-lead-thumb">
							<a href="<?php echo esc_url( get_permalink( $lead_pol->ID ) ); ?>" aria-hidden="true" tabindex="-1">
								<?php echo get_the_post_thumbnail( $lead_pol->ID, 'publication-card', array( 'class' => 'pol-lead-img', 'alt' => the_title_attribute( array( 'post' => $lead_pol->ID, 'echo' => false ) ) ) ); ?>
							</a>
						</div>
					<?php endif; ?>
					<div class="politics-lead-badge-row">
						<span class="pol-badge pol-badge-lead"><?php esc_html_e( 'National Policy Analysis', 'publication-theme' ); ?></span>
						<span class="pol-impact-tag"><?php esc_html_e( 'High Impact', 'publication-theme' ); ?></span>
					</div>
					<h3 class="politics-lead-title">
						<a href="<?php echo esc_url( get_permalink( $lead_pol->ID ) ); ?>">
							<?php echo esc_html( get_the_title( $lead_pol->ID ) ); ?>
						</a>
					</h3>
					<div class="politics-lead-excerpt">
						<?php echo esc_html( wp_trim_words( get_the_excerpt( $lead_pol->ID ), 32 ) ); ?>
					</div>
					<div class="politics-card-meta">
						<span class="pol-byline"><?php esc_html_e( 'By Political & Bureau Desk', 'publication-theme' ); ?></span>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $lead_pol->ID ) ); ?>">
							<?php echo esc_html( get_the_date( '', $lead_pol->ID ) ); ?>
						</time>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<span class="pol-reading"><?php echo esc_html( publication_theme_reading_time( $lead_pol->ID ) ); ?></span>
					</div>
				</article>
			</div>

			<!-- Secondary Policy & Legal Dispatch Cards -->
			<div class="politics-side-col">
				<?php foreach ( $side_pols as $spost ) : ?>
					<article class="politics-dispatch-card">
						<?php if ( has_post_thumbnail( $spost->ID ) ) : ?>
							<div class="pol-dispatch-thumb">
								<a href="<?php echo esc_url( get_permalink( $spost->ID ) ); ?>" aria-hidden="true" tabindex="-1">
									<?php echo get_the_post_thumbnail( $spost->ID, 'publication-thumb', array( 'class' => 'pol-mini-thumb-img', 'alt' => the_title_attribute( array( 'post' => $spost->ID, 'echo' => false ) ) ) ); ?>
								</a>
							</div>
						<?php endif; ?>
						<div class="pol-dispatch-header">
							<span class="pol-dispatch-tag"><?php esc_html_e( 'Policy Brief', 'publication-theme' ); ?></span>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $spost->ID ) ); ?>" class="pol-dispatch-date">
								<?php echo esc_html( get_the_date( 'M j', $spost->ID ) ); ?>
							</time>
						</div>
						<h4 class="pol-dispatch-title">
							<a href="<?php echo esc_url( get_permalink( $spost->ID ) ); ?>">
								<?php echo esc_html( get_the_title( $spost->ID ) ); ?>
							</a>
						</h4>
						<p class="pol-dispatch-summary">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $spost->ID ), 16 ) ); ?>
						</p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

	<?php endif; ?>
</section>
