<?php
/**
 * Publication Theme functions and definitions
 *
 * Designed for high-traffic environments, WordPress VIP compliance,
 * accessibility (WCAG 2.1 AA), and modern Gutenberg integration.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define theme constants.
 */
define( 'PUBLICATION_THEME_VERSION', '1.0.0' );
define( 'PUBLICATION_THEME_DIR', get_template_directory() );
define( 'PUBLICATION_THEME_URI', get_template_directory_uri() );

/**
 * Load modular theme components.
 */
require_once PUBLICATION_THEME_DIR . '/inc/setup.php';
require_once PUBLICATION_THEME_DIR . '/inc/enqueue.php';
require_once PUBLICATION_THEME_DIR . '/inc/template-functions.php';
require_once PUBLICATION_THEME_DIR . '/inc/hooks.php';
require_once PUBLICATION_THEME_DIR . '/inc/security.php';
require_once PUBLICATION_THEME_DIR . '/inc/cache.php';
require_once PUBLICATION_THEME_DIR . '/inc/seo.php';
require_once PUBLICATION_THEME_DIR . '/inc/ads.php';
require_once PUBLICATION_THEME_DIR . '/inc/multilingual.php';
