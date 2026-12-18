<?php
/**
 * Title: In-Article Newsletter Subscription Box
 * Slug: publication-theme/story-newsletter
 * Categories: publication-editorial, call-to-action
 * Description: Clean in-article newsletter callout for readership expansion.
 *
 * @package Publication_Theme
 */

?>
<!-- wp:group {"className":"publication-newsletter-banner"} -->
<div class="wp-block-group publication-newsletter-banner">
	<div class="newsletter-banner-content">
		<span class="category-badge"><?php esc_html_e( 'Stay Ahead', 'publication-theme' ); ?></span>
		<!-- wp:heading {"level":3,"className":"newsletter-banner-title"} -->
		<h3 class="wp-block-heading newsletter-banner-title"><?php esc_html_e( 'Sign up for the Evening Intelligence Briefing', 'publication-theme' ); ?></h3>
		<!-- /wp:heading -->
		<p class="newsletter-banner-desc"><?php esc_html_e( 'The essential editorial wrap-up on politics, economy, and culture, direct to your inbox every evening.', 'publication-theme' ); ?></p>
	</div>
</div>
<!-- /wp:group -->
