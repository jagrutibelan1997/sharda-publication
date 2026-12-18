<?php
/**
 * Template part for displaying footer multi-column content and navigation.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="footer-columns-wrapper">
	<div class="site-container footer-columns-grid">
		
		<!-- Publication Identity & Mission -->
		<div class="footer-column footer-col-brand">
			<h2 class="footer-brand-title"><?php bloginfo( 'name' ); ?></h2>
			<p class="footer-brand-tagline">
				<?php
				$description = get_bloginfo( 'description', 'display' );
				echo $description ? esc_html( $description ) : esc_html__( 'Independent journalism, authoritative reporting, and in-depth cultural analysis for the global digital audience.', 'publication-theme' );
				?>
			</p>
			<div class="footer-social-links" aria-label="<?php esc_attr_e( 'Editorial Social Channels', 'publication-theme' ); ?>">
				<a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Twitter">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
				</a>
				<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="LinkedIn">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
				</a>
				<a href="<?php echo esc_url( get_feed_link() ); ?>" class="social-icon" aria-label="<?php esc_attr_e( 'RSS Feed', 'publication-theme' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 11a9 9 0 0 1 9 9"></path><path d="M4 4a16 16 0 0 1 16 16"></path><circle cx="5" cy="19" r="1"></circle></svg>
				</a>
			</div>
		</div>

		<!-- Coverage / Topic Sections -->
		<div class="footer-column footer-col-sections">
			<h3 class="footer-heading"><?php esc_html_e( 'Sections', 'publication-theme' ); ?></h3>
			<ul class="footer-list">
				<?php
				$categories = get_categories(
					array(
						'number'     => 6,
						'orderby'    => 'count',
						'order'      => 'DESC',
						'hide_empty' => false,
					)
				);
				foreach ( $categories as $category ) :
					?>
					<li><a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
					<?php
				endforeach;
				?>
			</ul>
		</div>

		<!-- Editorial Standards & Company -->
		<div class="footer-column footer-col-links">
			<h3 class="footer-heading"><?php esc_html_e( 'Editorial', 'publication-theme' ); ?></h3>
			<ul class="footer-list">
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us & Masthead', 'publication-theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/ethics/' ) ); ?>"><?php esc_html_e( 'Editorial Standards', 'publication-theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/corrections/' ) ); ?>"><?php esc_html_e( 'Corrections Policy', 'publication-theme' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Pitch a Story', 'publication-theme' ); ?></a></li>
			</ul>
		</div>

		<!-- Newsletter Briefing Box -->
		<div class="footer-column footer-col-newsletter" id="newsletter">
			<h3 class="footer-heading"><?php esc_html_e( 'The Morning Edition', 'publication-theme' ); ?></h3>
			<p class="footer-newsletter-text">
				<?php esc_html_e( 'Join 85,000+ readers receiving our curated daily intelligence briefing each weekday morning.', 'publication-theme' ); ?>
			</p>
			<form class="footer-newsletter-form" action="#" method="post" onsubmit="event.preventDefault(); alert('Thank you for subscribing to our morning edition.');">
				<label for="footer-email-input" class="screen-reader-text"><?php esc_html_e( 'Email Address', 'publication-theme' ); ?></label>
				<div class="newsletter-input-group">
					<input type="email" id="footer-email-input" name="email" placeholder="<?php esc_attr_e( 'Enter your work email...', 'publication-theme' ); ?>" required class="newsletter-field">
					<button type="submit" class="newsletter-submit-btn"><?php esc_html_e( 'Join', 'publication-theme' ); ?></button>
				</div>
				<p class="newsletter-disclaimer"><?php esc_html_e( 'Zero spam. Unsubscribe anytime.', 'publication-theme' ); ?></p>
			</form>
		</div>

	</div>
</div>
