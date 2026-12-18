<?php
/**
 * Theme setup and core feature support.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'publication_theme_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function publication_theme_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain( 'publication-theme', PUBLICATION_THEME_DIR . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// Image sizes optimized for high-traffic publication grids.
		// Cropped aspect ratios ensure consistent layout without layout shifts.
		add_image_size( 'publication-lead', 1280, 720, true );    // 16:9 for hero/lead editorial stories
		add_image_size( 'publication-card', 720, 480, true );     // 3:2 for homepage & archive grid cards
		add_image_size( 'publication-thumb', 360, 240, true );    // Compact thumbnail for sidebars & trending
		add_image_size( 'publication-avatar', 120, 120, true );   // Author profile avatar

		// Register theme navigation menus.
		register_nav_menus(
			array(
				'primary'   => esc_html__( 'Primary Header Navigation', 'publication-theme' ),
				'secondary' => esc_html__( 'Secondary Top Bar Navigation', 'publication-theme' ),
				'footer'    => esc_html__( 'Footer Navigation', 'publication-theme' ),
				'legal'     => esc_html__( 'Footer Legal Links', 'publication-theme' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		// Set up the WordPress core custom logo feature.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		// Add support for full and wide align images in Gutenberg blocks.
		add_theme_support( 'align-wide' );

		// Add support for responsive embedded content (e.g. YouTube, Vimeo).
		add_theme_support( 'responsive-embeds' );

		// Gutenberg block editor custom styles.
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor-style.css' );

		// Register block pattern category.
		if ( function_exists( 'register_block_pattern_category' ) ) {
			register_block_pattern_category(
				'publication-editorial',
				array( 'label' => esc_html__( 'Publication Editorial', 'publication-theme' ) )
			);
		}

		// Register custom core block styles.
		if ( function_exists( 'register_block_style' ) ) {
			register_block_style(
				'core/paragraph',
				array(
					'name'  => 'editorial-lead',
					'label' => esc_html__( 'Editorial Lead Paragraph', 'publication-theme' ),
				)
			);

			register_block_style(
				'core/group',
				array(
					'name'  => 'key-takeaways-card',
					'label' => esc_html__( 'Key Takeaways Box', 'publication-theme' ),
				)
			);

			register_block_style(
				'core/quote',
				array(
					'name'  => 'editorial-minimal',
					'label' => esc_html__( 'Minimal Editorial Quote', 'publication-theme' ),
				)
			);
		}
	}
endif;
add_action( 'after_setup_theme', 'publication_theme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function publication_theme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'publication_theme_content_width', 800 );
}
add_action( 'after_setup_theme', 'publication_theme_content_width', 0 );
