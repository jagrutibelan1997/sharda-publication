<?php
/**
 * Template part for displaying Multimedia & Executive Audio Briefings on homepage.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $publication_featured_ids;
$excluded = ( ! empty( $publication_featured_ids ) && is_array( $publication_featured_ids ) ) ? $publication_featured_ids : array();

$briefing_query = new WP_Query(
	array(
		'posts_per_page'         => 3,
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

if ( ! $briefing_query->have_posts() ) {
	return;
}
?>

<section class="home-multimedia-section" aria-labelledby="multimedia-section-heading">
	<div class="home-section-header">
		<div class="section-title-wrap">
			<span class="editorial-kicker"><?php esc_html_e( 'Audio & Visual Journalism', 'publication-theme' ); ?></span>
			<h2 id="multimedia-section-heading" class="section-title">
				<?php esc_html_e( 'Executive Briefings & Podcasts', 'publication-theme' ); ?>
			</h2>
		</div>
		<div class="section-actions-wrap">
			<span class="media-live-badge">
				<span class="live-dot" aria-hidden="true"></span>
				<?php esc_html_e( 'Daily Audio Editions', 'publication-theme' ); ?>
			</span>
		</div>
	</div>

	<div class="multimedia-grid-3col">
		<?php
		while ( $briefing_query->have_posts() ) :
			$briefing_query->the_post();
			$publication_featured_ids[] = get_the_ID();
			?>
			<article class="multimedia-card">
				<div class="multimedia-card-media">
					<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php
						the_post_thumbnail(
							'publication-card',
							array(
								'class'   => 'multimedia-card-img',
								'loading' => 'lazy',
								'alt'     => the_title_attribute( array( 'echo' => false ) ),
							)
						);
						?>
					</a>

					<div class="media-play-overlay">
						<span class="media-play-btn" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
						</span>
						<span class="media-duration-pill">
							<?php
							/* Simulated editorial audio length from reading time */
							$rt = publication_theme_reading_time( get_the_ID() );
							echo esc_html( str_replace( 'read', 'listen', $rt ) );
							?>
						</span>
					</div>
				</div>

				<div class="multimedia-card-body">
					<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>
					
					<h3 class="multimedia-card-title">
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h3>

					<div class="card-meta">
						<?php publication_theme_posted_on(); ?>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<?php publication_theme_posted_by( false ); ?>
					</div>
				</div>
			</article>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
