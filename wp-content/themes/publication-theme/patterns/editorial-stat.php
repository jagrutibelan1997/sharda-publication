<?php
/**
 * Title: Editorial Key Statistic Callout
 * Slug: publication-theme/editorial-stat
 * Categories: publication-editorial, text
 * Description: Bold editorial statistic and data callout for investigative stories and market reports.
 *
 * @package Publication_Theme
 */

?>
<!-- wp:group {"className":"editorial-stat-callout","style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"}}}} -->
<div class="wp-block-group editorial-stat-callout">
	<div class="editorial-stat-wrapper">
		<span class="editorial-stat-figure"><?php esc_html_e( '+145%', 'publication-theme' ); ?></span>
		<div class="editorial-stat-content">
			<!-- wp:heading {"level":4,"className":"editorial-stat-title"} -->
			<h4 class="wp-block-heading editorial-stat-title"><?php esc_html_e( 'Surge in Enterprise Hardware Adoption', 'publication-theme' ); ?></h4>
			<!-- /wp:heading -->
			<p class="editorial-stat-desc"><?php esc_html_e( 'Market data across global tech corridors demonstrates record capital allocation toward next-generation silicon and smart automation.', 'publication-theme' ); ?></p>
			<cite class="editorial-stat-source"><?php esc_html_e( 'Source: Global Technology & Policy Index (2026)', 'publication-theme' ); ?></cite>
		</div>
	</div>
</div>
<!-- /wp:group -->
