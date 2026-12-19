<?php
/**
 * Enqueue scripts and styles.
 *
 * Designed for high performance: no jQuery dependency on frontend,
 * deferred non-blocking JS, optimized asset versioning.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue scripts and styles for frontend.
 */
function publication_theme_scripts() {
	$version = PUBLICATION_THEME_VERSION;

	// Use filemtime in local development if WP_DEBUG is enabled for instant cache-busting.
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		$css_path = PUBLICATION_THEME_DIR . '/assets/css/main.css';
		if ( file_exists( $css_path ) ) {
			$version = (string) filemtime( $css_path );
		}
	}

	// Main theme styles (compiled, modern, responsive CSS).
	wp_enqueue_style(
		'publication-theme-main',
		PUBLICATION_THEME_URI . '/assets/css/main.css',
		array(),
		$version,
		'all'
	);

	// Theme navigation and accessible interactive controls (vanilla JS, zero dependencies).
	$js_version = PUBLICATION_THEME_VERSION;
	$js_path    = PUBLICATION_THEME_DIR . '/assets/js/navigation.js';
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $js_path ) ) {
		$js_version = (string) filemtime( $js_path );
	}

	wp_enqueue_script(
		'publication-theme-navigation',
		PUBLICATION_THEME_URI . '/assets/js/navigation.js',
		array(),
		$js_version,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Localize strings for accessibility and screen readers.
	wp_localize_script(
		'publication-theme-navigation',
		'publicationThemeStrings',
		array(
			'expand'   => esc_html__( 'Expand menu', 'publication-theme' ),
			'collapse' => esc_html__( 'Collapse menu', 'publication-theme' ),
			'search'   => esc_html__( 'Toggle search modal', 'publication-theme' ),
			'close'    => esc_html__( 'Close', 'publication-theme' ),
		)
	);

	// Advertisement banner rotator (vanilla JS, deferred, zero dependencies).
	$ads_js_version = PUBLICATION_THEME_VERSION;
	$ads_js_path    = PUBLICATION_THEME_DIR . '/assets/js/ads-rotator.js';
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $ads_js_path ) ) {
		$ads_js_version = (string) filemtime( $ads_js_path );
	}

	wp_enqueue_script(
		'publication-theme-ads-rotator',
		PUBLICATION_THEME_URI . '/assets/js/ads-rotator.js',
		array(),
		$ads_js_version,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Threaded comment reply script.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'publication_theme_scripts' );

/**
 * Enqueue block editor assets for Gutenberg alignment.
 */
function publication_theme_block_editor_assets() {
	wp_enqueue_style(
		'publication-theme-editor-styles',
		PUBLICATION_THEME_URI . '/assets/css/editor-style.css',
		array(),
		PUBLICATION_THEME_VERSION
	);
}
add_action( 'enqueue_block_editor_assets', 'publication_theme_block_editor_assets' );
