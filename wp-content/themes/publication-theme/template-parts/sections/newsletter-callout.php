<?php
/**
 * Template part for displaying Newsletter Callout section.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="publication-newsletter-banner" aria-labelledby="newsletter-banner-heading">
	<div class="newsletter-banner-content">
		<span class="category-badge"><?php esc_html_e( 'Direct to Your Inbox', 'publication-theme' ); ?></span>
		<h2 id="newsletter-banner-heading" class="newsletter-banner-title">
			<?php esc_html_e( 'Stay Informed. Daily Intelligence for Decision Makers.', 'publication-theme' ); ?>
		</h2>
		<p class="newsletter-banner-desc">
			<?php esc_html_e( 'Get our investigative journalism, breaking news analysis, and deep-dive editorial perspectives delivered each morning.', 'publication-theme' ); ?>
		</p>

		<form class="newsletter-form-inline" action="#" method="post" onsubmit="event.preventDefault(); alert('Subscribed successfully!');">
			<label for="newsletter-inline-input" class="screen-reader-text"><?php esc_html_e( 'Email Address', 'publication-theme' ); ?></label>
			<input type="email" id="newsletter-inline-input" placeholder="<?php esc_attr_e( 'Enter your email address...', 'publication-theme' ); ?>" required>
			<button type="submit"><?php esc_html_e( 'Subscribe Now', 'publication-theme' ); ?></button>
		</form>
	</div>
</section>
