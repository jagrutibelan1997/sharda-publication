<?php
/**
 * Template part for displaying primary navigation.
 *
 * Shows all categories by default via publication_theme_category_menu_fallback,
 * or the custom menu assigned in Appearance -> Menus where items can be reordered or deleted.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'publication-theme' ); ?>">
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'menu_id'        => 'primary-menu',
			'menu_class'     => 'nav-menu primary-nav-list',
			'container'      => false,
			'fallback_cb'    => 'publication_theme_category_menu_fallback',
			'depth'          => 2,
		)
	);
	?>
</nav>
