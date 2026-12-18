<?php
/**
 * Custom filters, actions, and WordPress core hooks.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter the except length to 26 words for tight editorial cards.
 *
 * @param int $length Excerpt length.
 * @return int Modified excerpt length.
 */
function publication_theme_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 24;
}
add_filter( 'excerpt_length', 'publication_theme_excerpt_length', 999 );

/**
 * Filter the excerpt "read more" string with an accessible ellipsis.
 *
 * @param string $more "Read more" excerpt string.
 * @return string Modified read more string.
 */
function publication_theme_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '&hellip;';
}
add_filter( 'excerpt_more', 'publication_theme_excerpt_more' );

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array Filtered body classes.
 */
function publication_theme_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Add publication layout classes.
	if ( is_front_page() || is_home() ) {
		$classes[] = 'publication-homepage';
	} elseif ( is_single() ) {
		$classes[] = 'publication-single-article';
	} elseif ( is_archive() ) {
		$classes[] = 'publication-archive-view';
	}

	// Accessibility helper class.
	$classes[] = 'has-accessible-focus-ring';

	return $classes;
}
add_filter( 'body_class', 'publication_theme_body_classes' );

/**
 * Custom document title separator.
 *
 * @param string $sep Title separator.
 * @return string
 */
function publication_theme_document_title_separator( $sep ) {
	return '—';
}
add_filter( 'document_title_separator', 'publication_theme_document_title_separator' );

/**
 * Optimize responsive image sizes attribute for theme custom breakpoints.
 *
 * @param string       $sizes         A source size value for use in a 'sizes' attribute.
 * @param array|string $size          Requested image size.
 * @param string|null  $image_src     The URL to the image file or null.
 * @param array|null   $image_meta    The image meta data as returned by 'wp_get_attachment_metadata()'.
 * @param int          $attachment_id Image attachment ID.
 * @return string Modified sizes attribute.
 */
function publication_theme_image_sizes_attr( $sizes, $size, $image_src, $image_meta, $attachment_id ) {
	if ( is_admin() ) {
		return $sizes;
	}

	if ( 'publication-lead' === $size ) {
		return '(max-width: 640px) 100vw, (max-width: 1024px) 92vw, 1280px';
	} elseif ( 'publication-card' === $size ) {
		return '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, (max-width: 1280px) 33vw, 420px';
	} elseif ( 'publication-thumb' === $size ) {
		return '(max-width: 640px) 100px, 240px';
	}

	return $sizes;
}
add_filter( 'wp_calculate_image_sizes', 'publication_theme_image_sizes_attr', 10, 5 );

/**
 * Preload hero image on single article to optimize Largest Contentful Paint (LCP).
 */
function publication_theme_preload_hero_image() {
	if ( is_singular() ) {
		$post_id = get_the_ID();
		if ( has_post_thumbnail( $post_id ) ) {
			$thumb_id = get_post_thumbnail_id( $post_id );
			$img_src  = wp_get_attachment_image_src( $thumb_id, 'publication-lead' );
			if ( ! empty( $img_src[0] ) ) {
				echo '<link rel="preload" as="image" href="' . esc_url( $img_src[0] ) . '" fetchpriority="high">' . "\n";
			}
		}
	}
}
add_action( 'wp_head', 'publication_theme_preload_hero_image', 2 );

