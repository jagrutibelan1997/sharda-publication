<?php
/**
 * Title: Key Takeaways Summary Box
 * Slug: publication-theme/key-takeaways
 * Categories: publication-editorial, text
 * Description: Highlighted editorial key takeaways card for investigative and long-form reporting.
 *
 * @package Publication_Theme
 */

?>
<!-- wp:group {"className":"is-style-key-takeaways-card"} -->
<div class="wp-block-group is-style-key-takeaways-card">
	<!-- wp:heading {"level":4} -->
	<h4 class="wp-block-heading"><?php esc_html_e( 'Key Takeaways & Findings', 'publication-theme' ); ?></h4>
	<!-- /wp:heading -->

	<!-- wp:list -->
	<ul class="wp-block-list">
		<li><?php esc_html_e( 'Major strategic development impacting industry policy and global market dynamics.', 'publication-theme' ); ?></li>
		<li><?php esc_html_e( 'Key stakeholders responded with new regulatory compliance roadmaps.', 'publication-theme' ); ?></li>
		<li><?php esc_html_e( 'Anticipated timeline for nationwide implementation is set for Q4.', 'publication-theme' ); ?></li>
	</ul>
	<!-- /wp:list -->
</div>
<!-- /wp:group -->
