<?php
/**
 * Template part for displaying Editors' Picks and Deep Dives on the homepage.
 *
 * Implements a high-contrast editorial showcase section highlighting long-form
 * investigative journalism and essential analysis.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $publication_featured_ids;
$excluded = ( ! empty( $publication_featured_ids ) && is_array( $publication_featured_ids ) ) ? $publication_featured_ids : array();

// VIP Performance: Query 4 deep dive / editorial stories with primed caches.
$editors_query = new WP_Query(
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

if ( ! $editors_query->have_posts() ) {
	return;
}

$lead_post = null;
$side_posts = array();
$idx = 0;

while ( $editors_query->have_posts() ) {
	$editors_query->the_post();
	$publication_featured_ids[] = get_the_ID();
	if ( 0 === $idx ) {
		$lead_post = get_post();
	} else {
		$side_posts[] = get_post();
	}
	$idx++;
}
wp_reset_postdata();
?>

<section class="home-editors-picks-section" aria-labelledby="editors-picks-heading">
	<div class="home-section-header editors-picks-header">
		<div class="section-title-wrap">
			<span class="editorial-kicker"><?php esc_html_e( 'Curated Journalism', 'publication-theme' ); ?></span>
			<h2 id="editors-picks-heading" class="section-title">
				<?php esc_html_e( 'Editors’ Picks & Deep Dives', 'publication-theme' ); ?>
			</h2>
		</div>
		<div class="section-actions-wrap">
			<span class="curated-badge">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
				<?php esc_html_e( 'Handpicked by the Masthead', 'publication-theme' ); ?>
			</span>
		</div>
	</div>

	<div class="editors-picks-grid">
		<!-- Lead Investigation Card (Spans large left column) -->
		<?php if ( $lead_post ) :
			setup_postdata( $lead_post );
			?>
			<article class="editors-lead-card">
				<?php if ( has_post_thumbnail( $lead_post->ID ) ) : ?>
					<div class="editors-lead-media">
						<a href="<?php the_permalink( $lead_post->ID ); ?>" aria-hidden="true" tabindex="-1">
							<?php
							echo get_the_post_thumbnail(
								$lead_post->ID,
								'publication-lead',
								array(
									'class'   => 'editors-lead-image',
									'loading' => 'lazy',
									'alt'     => the_title_attribute( array( 'post' => $lead_post->ID, 'echo' => false ) ),
								)
							);
							?>
						</a>
						<span class="selection-pill"><?php esc_html_e( 'Must Read', 'publication-theme' ); ?></span>
					</div>
				<?php endif; ?>

				<div class="editors-lead-body">
					<?php publication_theme_category_badge( $lead_post->ID, 1 ); ?>
					
					<h3 class="editors-lead-title">
						<a href="<?php the_permalink( $lead_post->ID ); ?>">
							<?php echo esc_html( get_the_title( $lead_post->ID ) ); ?>
						</a>
					</h3>

					<p class="editors-lead-excerpt">
						<?php
						if ( has_excerpt( $lead_post->ID ) ) {
							echo esc_html( get_the_excerpt( $lead_post->ID ) );
						} else {
							echo esc_html( wp_trim_words( wp_strip_all_tags( $lead_post->post_content ), 26 ) );
						}
						?>
					</p>

					<div class="card-meta">
						<?php publication_theme_posted_by( true ); ?>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<?php publication_theme_posted_on(); ?>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<span class="reading-time"><?php echo esc_html( publication_theme_reading_time( $lead_post->ID ) ); ?></span>
					</div>
				</div>
			</article>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>

		<!-- Secondary Stack Cards (3 side cards) -->
		<div class="editors-side-stack">
			<?php
			foreach ( $side_posts as $s_post ) :
				setup_postdata( $s_post );
				?>
				<article class="editors-mini-card">
					<?php if ( has_post_thumbnail( $s_post->ID ) ) : ?>
						<div class="editors-mini-thumb">
							<a href="<?php the_permalink( $s_post->ID ); ?>" aria-hidden="true" tabindex="-1">
								<?php
								echo get_the_post_thumbnail(
									$s_post->ID,
									'publication-thumb',
									array(
										'class'   => 'mini-thumb-image',
										'loading' => 'lazy',
										'alt'     => the_title_attribute( array( 'post' => $s_post->ID, 'echo' => false ) ),
									)
								);
								?>
							</a>
						</div>
					<?php endif; ?>

					<div class="editors-mini-content">
						<?php publication_theme_category_badge( $s_post->ID, 1 ); ?>
						<h4 class="editors-mini-title">
							<a href="<?php the_permalink( $s_post->ID ); ?>">
								<?php echo esc_html( get_the_title( $s_post->ID ) ); ?>
							</a>
						</h4>
						<div class="card-meta">
							<?php publication_theme_posted_on(); ?>
							<span class="meta-sep" aria-hidden="true">&bull;</span>
							<span class="reading-time"><?php echo esc_html( publication_theme_reading_time( $s_post->ID ) ); ?></span>
						</div>
					</div>
				</article>
				<?php
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
