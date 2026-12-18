<?php
/**
 * Title: Two-Column Editorial Perspective Grid
 * Slug: publication-theme/two-column-perspectives
 * Categories: publication-editorial, columns
 * Description: Side-by-side editorial viewpoints comparing arguments or contrasting findings.
 *
 * @package Publication_Theme
 */

?>
<!-- wp:columns {"className":"editorial-perspectives-grid"} -->
<div class="wp-block-columns editorial-perspectives-grid">
	<!-- wp:column {"className":"editorial-perspective-col perspective-pro"} -->
	<div class="wp-block-column editorial-perspective-col perspective-pro">
		<span class="perspective-badge"><?php esc_html_e( 'The Case For Accelerating', 'publication-theme' ); ?></span>
		<!-- wp:heading {"level":4} -->
		<h4 class="wp-block-heading"><?php esc_html_e( 'Technological Advantage & Scale', 'publication-theme' ); ?></h4>
		<!-- /wp:heading -->
		<p><?php esc_html_e( 'Early adopters gain foundational network effects, reduced operational overhead, and localized processing security.', 'publication-theme' ); ?></p>
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"className":"editorial-perspective-col perspective-con"} -->
	<div class="wp-block-column editorial-perspective-col perspective-con">
		<span class="perspective-badge"><?php esc_html_e( 'The Strategic Counterweight', 'publication-theme' ); ?></span>
		<!-- wp:heading {"level":4} -->
		<h4 class="wp-block-heading"><?php esc_html_e( 'Governance & Reliability Risks', 'publication-theme' ); ?></h4>
		<!-- /wp:heading -->
		<p><?php esc_html_e( 'Premature rollout across mission-critical infrastructure creates vendor lock-in and unresolved privacy vulnerabilities.', 'publication-theme' ); ?></p>
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
