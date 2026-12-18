<?php
/**
 * SEO, Social Metadata, and Schema.org JSON-LD Structured Data.
 *
 * Implements high-performance, native metadata output compliant with
 * WordPress VIP recommendations and WCAG/schema standards. Gracefully
 * yields if dedicated third-party SEO plugins are active.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check whether a dedicated SEO plugin is currently active.
 *
 * @return bool True if a third-party SEO plugin is handling metadata.
 */
function publication_theme_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'All_in_One_SEO_Pack' );
}

/**
 * Output Open Graph, Twitter Card, and Canonical meta tags in wp_head.
 */
function publication_theme_social_meta_tags() {
	if ( publication_theme_has_seo_plugin() ) {
		return;
	}

	$site_name   = get_bloginfo( 'name' );
	$title       = wp_get_document_title();
	$tagline     = get_bloginfo( 'description', 'display' );
	$description = '';
	$url         = home_url( '/' );
	$type        = 'website';
	$image_url   = '';

	if ( is_front_page() || is_home() ) {
		$url         = home_url( '/' );
		$type        = 'website';
		$description = ( $tagline && mb_strlen( $tagline ) >= 120 && mb_strlen( $tagline ) <= 160 )
			? $tagline
			: esc_html__( 'Authoritative journalism, breaking investigations, technology coverage, and independent editorial perspectives from Publication.', 'publication-theme' );

		if ( has_custom_logo() ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			$logo    = wp_get_attachment_image_src( $logo_id, 'full' );
			if ( $logo ) {
				$image_url = $logo[0];
			}
		}
		if ( empty( $image_url ) ) {
			$site_icon = get_site_icon_url( 512 );
			if ( $site_icon ) {
				$image_url = $site_icon;
			} elseif ( file_exists( PUBLICATION_THEME_DIR . '/screenshot.png' ) ) {
				$image_url = get_theme_file_uri( 'screenshot.png' );
			}
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post ) {
			$url   = get_permalink( $post );
			$title = get_the_title( $post );
			$type  = is_single() ? 'article' : 'website';

			if ( has_excerpt( $post ) ) {
				$raw_desc = wp_strip_all_tags( get_the_excerpt( $post ) );
			} else {
				$raw_desc = wp_strip_all_tags( $post->post_content );
			}
			$raw_desc = preg_replace( '/\s+/', ' ', trim( $raw_desc ) );

			if ( mb_strlen( $raw_desc ) > 155 ) {
				$description = mb_substr( $raw_desc, 0, 152 ) . '...';
			} elseif ( mb_strlen( $raw_desc ) < 120 && ! empty( $raw_desc ) ) {
				$padded      = $raw_desc . ' - Read the full story, analysis, and investigation on Publication.';
				$description = ( mb_strlen( $padded ) > 155 ) ? ( mb_substr( $padded, 0, 152 ) . '...' ) : $padded;
			} else {
				$description = $raw_desc;
			}

			if ( has_post_thumbnail( $post ) ) {
				$thumb = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'publication-lead' );
				if ( $thumb ) {
					$image_url = $thumb[0];
				}
			}
		}
	} elseif ( is_category() ) {
		$term = get_queried_object();
		if ( $term ) {
			$url      = get_term_link( $term );
			$type     = 'website';
			$raw_term = term_description( $term->term_id ) ? wp_strip_all_tags( term_description( $term->term_id ) ) : '';
			if ( ! empty( $raw_term ) && mb_strlen( $raw_term ) >= 120 && mb_strlen( $raw_term ) <= 160 ) {
				$description = $raw_term;
			} else {
				$cat_name    = single_cat_title( '', false );
				$description = sprintf( esc_html__( 'Read the latest %s news, in-depth reports, investigations, and editorial analysis from the journalists at Publication.', 'publication-theme' ), $cat_name );
			}
		}
	} elseif ( is_tag() ) {
		$term = get_queried_object();
		if ( $term ) {
			$url      = get_term_link( $term );
			$type     = 'website';
			$raw_term = term_description( $term->term_id ) ? wp_strip_all_tags( term_description( $term->term_id ) ) : '';
			if ( ! empty( $raw_term ) && mb_strlen( $raw_term ) >= 120 && mb_strlen( $raw_term ) <= 160 ) {
				$description = $raw_term;
			} else {
				$tag_name    = single_tag_title( '', false );
				$description = sprintf( esc_html__( 'Explore comprehensive news coverage, expert analysis, and featured editorial stories tagged under %s on Publication.', 'publication-theme' ), $tag_name );
			}
		}
	} elseif ( is_author() ) {
		$author = get_queried_object();
		if ( $author ) {
			$url         = get_author_posts_url( $author->ID );
			$type        = 'profile';
			$author_name = ! empty( $author->display_name ) ? $author->display_name : 'the author';
			$raw_bio     = ! empty( $author->user_description ) ? wp_strip_all_tags( $author->user_description ) : '';
			if ( ! empty( $raw_bio ) && mb_strlen( $raw_bio ) >= 120 && mb_strlen( $raw_bio ) <= 160 ) {
				$description = $raw_bio;
			} else {
				$description = sprintf( esc_html__( 'Browse the comprehensive archive of news articles, investigative reports, and journalistic commentary written by %s for Publication.', 'publication-theme' ), $author_name );
			}
		}
	} elseif ( is_search() ) {
		$query       = get_search_query();
		$url         = home_url( '/?s=' . rawurlencode( $query ) );
		$type        = 'website';
		$description = sprintf( esc_html__( 'Explore search results and matching news stories for %s. Read timely reports, analysis, and coverage on Publication.', 'publication-theme' ), $query );
	} else {
		global $wp;
		$url         = home_url( add_query_arg( array(), isset( $wp->request ) ? $wp->request : '' ) );
		$type        = 'website';
		$description = esc_html__( 'Authoritative journalism, breaking investigations, technology coverage, and independent editorial perspectives from Publication.', 'publication-theme' );
	}

	echo "\n<!-- Publication Theme SEO & Social Metadata -->\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";

	if ( $image_url ) {
		echo '<meta property="og:image" content="' . esc_url( $image_url ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image_url ) . '">' . "\n";
	} else {
		echo '<meta name="twitter:card" content="summary">' . "\n";
	}

	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
remove_action( 'wp_head', 'rel_canonical' );
add_action( 'wp_head', 'publication_theme_social_meta_tags', 1 );

/**
 * Filter document title parts for optimal SEO length (30-60 characters).
 *
 * @param array $parts Document title parts.
 * @return array Filtered title parts.
 */
function publication_theme_document_title_parts( $parts ) {
	if ( publication_theme_has_seo_plugin() ) {
		return $parts;
	}

	if ( is_front_page() && empty( $parts['tagline'] ) ) {
		$parts['tagline'] = esc_html__( 'News, Investigations & Editorial Perspectives', 'publication-theme' );
	} elseif ( is_author() && isset( $parts['title'] ) ) {
		$parts['title'] = sprintf( esc_html__( 'Articles by %s', 'publication-theme' ), $parts['title'] );
	} elseif ( is_category() && isset( $parts['title'] ) && mb_strlen( $parts['title'] ) < 20 ) {
		$parts['title'] = sprintf( esc_html__( '%s News & Reports', 'publication-theme' ), $parts['title'] );
	} elseif ( is_tag() && isset( $parts['title'] ) && mb_strlen( $parts['title'] ) < 20 ) {
		$parts['title'] = sprintf( esc_html__( '%s Coverage & Stories', 'publication-theme' ), $parts['title'] );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'publication_theme_document_title_parts' );

/**
 * Output Schema.org JSON-LD Structured Data in wp_head.
 */
function publication_theme_schema_json_ld() {
	if ( publication_theme_has_seo_plugin() ) {
		return;
	}

	$schemas = array();

	// 1. WebSite Schema with SearchAction
	if ( is_front_page() || is_home() ) {
		$site_schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'WebSite',
			'name'     => get_bloginfo( 'name' ),
			'url'      => home_url( '/' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
		$schemas[] = $site_schema;
	}

	// 2. NewsArticle Schema for Single Posts
	if ( is_single() ) {
		$post = get_queried_object();
		if ( $post && 'post' === $post->post_type ) {
			$author_id = (int) $post->post_author;
			$article_schema = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'NewsArticle',
				'mainEntityOfPage' => array(
					'@type' => 'WebPage',
					'@id'   => get_permalink( $post ),
				),
				'headline'         => get_the_title( $post ),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', $author_id ),
					'url'   => get_author_posts_url( $author_id ),
				),
				'publisher'        => array(
					'@type' => 'Organization',
					'name'  => get_bloginfo( 'name' ),
					'url'   => home_url( '/' ),
				),
			);

			if ( has_excerpt( $post ) ) {
				$article_schema['description'] = wp_strip_all_tags( get_the_excerpt( $post ) );
			}

			if ( has_post_thumbnail( $post ) ) {
				$thumb_id  = get_post_thumbnail_id( $post );
				$thumb_src = wp_get_attachment_image_src( $thumb_id, 'publication-lead' );
				if ( $thumb_src ) {
					$article_schema['image'] = array(
						'@type'  => 'ImageObject',
						'url'    => $thumb_src[0],
						'width'  => $thumb_src[1],
						'height' => $thumb_src[2],
					);
				}
			}

			$schemas[] = $article_schema;

			// BreadcrumbList for Single Article
			$categories = get_the_category( $post->ID );
			$breadcrumbs = array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => esc_html__( 'Home', 'publication-theme' ),
						'item'     => home_url( '/' ),
					),
				),
			);

			$pos = 2;
			if ( ! empty( $categories ) ) {
				$primary_cat = $categories[0];
				$breadcrumbs['itemListElement'][] = array(
					'@type'    => 'ListItem',
					'position' => $pos,
					'name'     => $primary_cat->name,
					'item'     => get_category_link( $primary_cat->term_id ),
				);
				$pos++;
			}

			$breadcrumbs['itemListElement'][] = array(
				'@type'    => 'ListItem',
				'position' => $pos,
				'name'     => get_the_title( $post ),
				'item'     => get_permalink( $post ),
			);

			$schemas[] = $breadcrumbs;
		}
	}

	if ( ! empty( $schemas ) ) {
		foreach ( $schemas as $schema_data ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $schema_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	}
}
add_action( 'wp_head', 'publication_theme_schema_json_ld', 2 );
