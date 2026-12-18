<?php
/**
 * Template part for the accessible search modal dialog.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div id="search-modal" class="search-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search the site', 'publication-theme' ); ?>" hidden>
	<div class="search-modal-backdrop" data-action="close-search"></div>
	<div class="search-modal-dialog">
		<div class="search-modal-header">
			<span class="search-modal-title"><?php esc_html_e( 'Search Publication', 'publication-theme' ); ?></span>
			<button type="button" class="search-modal-close" data-action="close-search" aria-label="<?php esc_attr_e( 'Close search dialog', 'publication-theme' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
			</button>
		</div>
		<div class="search-modal-body">
			<?php get_search_form(); ?>
			<p class="search-modal-hint"><?php esc_html_e( 'Press ESC to close or Enter to search articles, opinions, and archives.', 'publication-theme' ); ?></p>
		</div>
	</div>
</div>
