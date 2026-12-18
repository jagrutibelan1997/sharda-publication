<?php
/**
 * Template part for the rotating advertising taglines / announcements in the top bar.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$taglines = apply_filters(
	'publication_theme_topbar_taglines',
	array(
		array(
			'badge' => esc_html__( 'SPECIAL REPORT', 'publication-theme' ),
			'title' => esc_html__( '2026 Global Economic Outlook: Download the Full Enterprise Market Intelligence Briefing', 'publication-theme' ),
			'url'   => home_url( '/#newsletter' ),
		),
		array(
			'badge' => esc_html__( 'LIMITED OFFER', 'publication-theme' ),
			'title' => esc_html__( 'Flash Access: Subscribe Annual & Save 40% — Unlock Unlimited Investigations & In-Depth Analysis', 'publication-theme' ),
			'url'   => home_url( '/#newsletter' ),
		),
		array(
			'badge' => esc_html__( 'GLOBAL SUMMIT', 'publication-theme' ),
			'title' => esc_html__( 'World Technology & Policy Forum 2026: Early Delegate Passes Now Available', 'publication-theme' ),
			'url'   => home_url( '/#newsletter' ),
		),
	)
);

if ( empty( $taglines ) ) {
	return;
}
?>

<div class="topbar-ticker-wrapper" role="region" aria-label="<?php esc_attr_e( 'Announcements and Promotions', 'publication-theme' ); ?>">
	<span class="ticker-badge" aria-hidden="true"><?php esc_html_e( 'ADVERTISING', 'publication-theme' ); ?></span>

	<div class="topbar-ticker-track" id="topbar-ticker-track" aria-live="polite">
		<?php foreach ( $taglines as $index => $item ) : ?>
			<div class="ticker-slide <?php echo 0 === $index ? 'is-active' : ''; ?>" data-slide-index="<?php echo esc_attr( $index ); ?>">
				<span class="ticker-slide-badge"><?php echo esc_html( $item['badge'] ); ?>:</span>
				<a href="<?php echo esc_url( $item['url'] ); ?>" class="ticker-slide-link">
					<?php echo esc_html( $item['title'] ); ?>
				</a>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="ticker-controls">
		<button type="button" class="ticker-control-btn prev" data-ticker-action="prev" aria-label="<?php esc_attr_e( 'Previous announcement', 'publication-theme' ); ?>">
			<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
		</button>
		<button type="button" class="ticker-control-btn next" data-ticker-action="next" aria-label="<?php esc_attr_e( 'Next announcement', 'publication-theme' ); ?>">
			<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
		</button>
	</div>
</div>
