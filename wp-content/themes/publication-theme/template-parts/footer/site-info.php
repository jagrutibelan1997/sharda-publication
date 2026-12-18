<?php
/**
 * Template part for displaying site info and copyright in the footer.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="site-info-wrapper">
	<div class="site-container site-info-container">
		<div class="site-copyright">
			<p>
				&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>.
				<?php esc_html_e( 'All rights reserved.', 'publication-theme' ); ?>
			</p>
		</div>

		<?php if ( has_nav_menu( 'legal' ) ) : ?>
			<nav class="legal-navigation" aria-label="<?php esc_attr_e( 'Legal and Policies', 'publication-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'menu_class'     => 'legal-menu-list',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="back-to-top-wrapper">
			<a href="#page" class="back-to-top-btn" aria-label="<?php esc_attr_e( 'Back to top', 'publication-theme' ); ?>">
				<span class="back-to-top-label"><?php esc_html_e( 'Back to Top', 'publication-theme' ); ?></span>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"></polyline></svg>
			</a>
		</div>
	</div>
</div>
