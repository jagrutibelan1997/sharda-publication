<?php
/**
 * The header for our theme
 *
 * Displays all of the <head> section and everything up until <div id="content">
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
		/* Immediately set data-theme to prevent flash of wrong theme (VIP Performance Best Practice) */
		(function() {
			try {
				var savedTheme = localStorage.getItem('publication_theme_preference');
				var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
				var theme = savedTheme ? savedTheme : (prefersDark ? 'dark' : 'light');
				document.documentElement.setAttribute('data-theme', theme);
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site-wrapper">
	<a class="skip-link screen-reader-text" href="#primary">
		<?php esc_html_e( 'Skip to content', 'publication-theme' ); ?>
	</a>

	<!-- Top Header Bar for Publication Metadata & Secondary Links -->
	<div class="site-topbar">
		<div class="site-container topbar-container">
			<div class="topbar-date">
				<span class="topbar-date-icon" aria-hidden="true">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
				</span>
				<time datetime="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>">
					<?php echo esc_html( date_i18n( get_option( 'date_format' ) ) ); ?>
				</time>
			</div>

			<!-- Advertising & Announcements Rotating Taglines -->
			<div class="topbar-center">
				<?php get_template_part( 'template-parts/header/topbar-ticker' ); ?>
			</div>
			
			<div class="topbar-right">
				<?php
				if ( has_nav_menu( 'secondary' ) ) :
					wp_nav_menu(
						array(
							'theme_location' => 'secondary',
							'menu_class'     => 'secondary-nav-list',
							'container'      => 'nav',
							'container_class'=> 'secondary-navigation',
							'depth'          => 1,
						)
					);
				else :
					?>
					<span class="publication-edition"><?php esc_html_e( 'Enterprise Edition', 'publication-theme' ); ?></span>
					<?php
				endif;
				?>
			</div>
		</div>
	</div>

	<!-- Main Site Header -->
	<header id="masthead" class="site-header" role="banner">
		<div class="site-container header-container">
			
			<!-- Mobile Hamburger Toggle -->
			<button type="button" class="menu-toggle mobile-only" aria-controls="mobile-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open Menu', 'publication-theme' ); ?>">
				<span class="hamburger-box" aria-hidden="true">
					<span class="hamburger-inner"></span>
				</span>
				<span class="menu-toggle-text screen-reader-text"><?php esc_html_e( 'Menu', 'publication-theme' ); ?></span>
			</button>

			<!-- Site Branding / Masthead Logo -->
			<?php get_template_part( 'template-parts/header/site-branding' ); ?>

			<!-- Desktop Primary Navigation -->
			<div class="desktop-navigation-wrapper desktop-only">
				<?php get_template_part( 'template-parts/header/site-navigation' ); ?>
			</div>

			<!-- Header Utilities (Search Button & CTA) -->
			<div class="header-actions">
				<button type="button" class="header-search-btn" data-action="open-search" aria-label="<?php esc_attr_e( 'Open Search', 'publication-theme' ); ?>" aria-controls="search-modal">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
					<span class="search-btn-label desktop-only"><?php esc_html_e( 'Search', 'publication-theme' ); ?></span>
				</button>

				<a href="#newsletter" class="header-subscribe-btn">
					<?php esc_html_e( 'Subscribe', 'publication-theme' ); ?>
				</a>

				<!-- Dark / White Theme Toggle Button -->
				<button type="button" class="header-theme-toggle" id="theme-toggle" aria-label="<?php esc_attr_e( 'Switch between dark and light mode', 'publication-theme' ); ?>" title="<?php esc_attr_e( 'Switch to Dark Mode', 'publication-theme' ); ?>" aria-pressed="false">
					<svg class="theme-icon theme-icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="12" cy="12" r="5"></circle>
						<line x1="12" y1="1" x2="12" y2="3"></line>
						<line x1="12" y1="21" x2="12" y2="23"></line>
						<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
						<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
						<line x1="1" y1="12" x2="3" y2="12"></line>
						<line x1="21" y1="12" x2="23" y2="12"></line>
						<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
						<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
					</svg>
					<svg class="theme-icon theme-icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
					</svg>
					<span class="screen-reader-text theme-toggle-text"><?php esc_html_e( 'Toggle dark mode', 'publication-theme' ); ?></span>
				</button>
			</div>

		</div>

		<!-- Mobile Navigation Drawer -->
		<div id="mobile-navigation" class="mobile-navigation-drawer" aria-hidden="true">
			<div class="mobile-nav-header">
				<span class="mobile-nav-title"><?php esc_html_e( 'Menu', 'publication-theme' ); ?></span>
				<div class="mobile-nav-header-actions">
					<button type="button" class="header-theme-toggle mobile-theme-toggle" aria-label="<?php esc_attr_e( 'Switch between dark and light mode', 'publication-theme' ); ?>" title="<?php esc_attr_e( 'Switch to Dark Mode', 'publication-theme' ); ?>" aria-pressed="false">
						<svg class="theme-icon theme-icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="12" r="5"></circle>
							<line x1="12" y1="1" x2="12" y2="3"></line>
							<line x1="12" y1="21" x2="12" y2="23"></line>
							<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
							<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
							<line x1="1" y1="12" x2="3" y2="12"></line>
							<line x1="21" y1="12" x2="23" y2="12"></line>
							<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
							<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
						</svg>
						<svg class="theme-icon theme-icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
						</svg>
						<span class="screen-reader-text theme-toggle-text"><?php esc_html_e( 'Toggle dark mode', 'publication-theme' ); ?></span>
					</button>
					<button type="button" class="mobile-nav-close" aria-label="<?php esc_attr_e( 'Close Menu', 'publication-theme' ); ?>">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
					</button>
				</div>
			</div>
			<div class="mobile-nav-body">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'mobile-primary-menu',
						'menu_class'     => 'mobile-menu-list',
						'container'      => 'nav',
						'container_class'=> 'mobile-nav-container',
						'fallback_cb'    => 'publication_theme_category_menu_fallback',
					)
				);
				?>
			</div>
		</div>
		<div class="mobile-nav-backdrop" data-action="close-mobile-menu"></div>
	</header>

	<!-- Search Modal Dialog Component -->
	<?php get_template_part( 'template-parts/header/search-modal' ); ?>

	<div id="content" class="site-content">
