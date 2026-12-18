<?php
/**
 * Accessible Semantic Search Form Template.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$unique_id = wp_unique_id( 'search-form-' );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $unique_id ); ?>" class="screen-reader-text">
		<?php esc_html_e( 'Search articles, news, and editorial archives', 'publication-theme' ); ?>
	</label>
	
	<div class="search-form-input-wrap">
		<input
			type="search"
			id="<?php echo esc_attr( $unique_id ); ?>"
			class="search-field"
			placeholder="<?php esc_attr_e( 'Type keywords and press Enter...', 'publication-theme' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
			required
			autocomplete="off"
		/>

		<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( 'Submit Search', 'publication-theme' ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<circle cx="11" cy="11" r="8"></circle>
				<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
			</svg>
			<span class="search-submit-label screen-reader-text"><?php esc_html_e( 'Search', 'publication-theme' ); ?></span>
		</button>
	</div>
</form>
