<?php
/**
 * Template part for displaying Trending Topics & Beats pill strip on homepage.
 *
 * Implements smooth auto-rotating ticker tags without count numbers,
 * with pause-on-hover accessibility and seamless infinite marquee.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$topics = get_terms(
	array(
		'taxonomy'   => 'post_tag',
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 15,
		'hide_empty' => true,
	)
);

if ( empty( $topics ) || is_wp_error( $topics ) ) {
	return;
}
?>

<nav class="home-topics-bar" aria-label="<?php esc_attr_e( 'Trending Editorial Topics', 'publication-theme' ); ?>">
	<div class="topics-bar-inner">
		<div class="topics-bar-label">
			<span class="topics-pulse-icon" aria-hidden="true"></span>
			<span class="topics-heading"><?php esc_html_e( 'Trending Topics:', 'publication-theme' ); ?></span>
		</div>
		<div class="topics-pills-scroll" id="topics-ticker-scroll" title="<?php esc_attr_e( 'Hover to pause topic stream', 'publication-theme' ); ?>">
			<div class="topics-pills-track">
				<?php foreach ( $topics as $topic ) : ?>
					<a href="<?php echo esc_url( get_term_link( $topic ) ); ?>" class="topic-pill">
						<span class="topic-hash">#</span><span class="topic-name"><?php echo esc_html( $topic->name ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<!-- Seamless infinite loop duplicate (aria-hidden and non-focusable for screen readers) -->
			<div class="topics-pills-track topics-pills-track-duplicate" aria-hidden="true">
				<?php foreach ( $topics as $topic ) : ?>
					<a href="<?php echo esc_url( get_term_link( $topic ) ); ?>" class="topic-pill" tabindex="-1">
						<span class="topic-hash">#</span><span class="topic-name"><?php echo esc_html( $topic->name ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</nav>
