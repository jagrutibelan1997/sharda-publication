<?php
/**
 * SEO Checks Analysis Class.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SEO_Checks
 */
class SEO_Checks {

	/**
	 * Analyze HTML document content and return structured audit results.
	 *
	 * @param array  $fetch_result Response from Crawler::fetch_page().
	 * @param string $base_domain Root domain URL.
	 * @return array Scanned page audit data.
	 */
	public static function analyze( $fetch_result, $base_domain ) {
		$url          = $fetch_result['url'];
		$status_code  = $fetch_result['status_code'];
		$content_type = $fetch_result['content_type'];
		$html         = $fetch_result['body'];
		$headers      = $fetch_result['headers'];
		$error        = $fetch_result['error'];

		$checks = array();

		// If HTTP error or non-200.
		if ( 200 !== $status_code || ! empty( $error ) ) {
			$checks[] = array(
				'id'             => 'http_status',
				'category'       => 'technical',
				'title'          => __( 'HTTP Response Status', 'belan-seo-site-audit' ),
				'status'         => 'error',
				'value'          => sprintf( __( 'HTTP %d', 'belan-seo-site-audit' ), $status_code ),
				'recommendation' => __( 'Ensure the page returns a clean 200 OK HTTP status code.', 'belan-seo-site-audit' ),
				'details'        => ! empty( $error ) ? $error : sprintf( __( 'Page returned error status code %d', 'belan-seo-site-audit' ), $status_code ),
			);

			return array(
				'url'            => $url,
				'status_code'    => $status_code,
				'page_title'     => '',
				'checks'         => $checks,
				'word_count'     => 0,
				'image_count'    => 0,
				'internal_links' => 0,
				'external_links' => 0,
			);
		}

		// Initialize DOMDocument parser.
		$dom = new \DOMDocument();
		libxml_use_internal_errors( true );
		$dom->loadHTML( '<?xml encoding="utf-8" ?>' . $html );
		libxml_clear_errors();

		$xpath = new \DOMXPath( $dom );

		// ==========================================
		// 1. BASIC META CHECKS (Title, Description, Canonical)
		// ==========================================

		// Title tag check.
		$title_nodes = $xpath->query( '//title' );
		$page_title  = $title_nodes->length > 0 ? trim( $title_nodes->item( 0 )->nodeValue ) : '';
		$title_len   = mb_strlen( $page_title );

		if ( empty( $page_title ) ) {
			$checks[] = array(
				'id'             => 'title_missing',
				'category'       => 'basic',
				'title'          => __( 'Meta Title Tag', 'belan-seo-site-audit' ),
				'status'         => 'error',
				'value'          => __( 'Missing', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add a unique <title> tag between 30 and 60 characters.', 'belan-seo-site-audit' ),
				'details'        => __( 'No title tag was found on the page.', 'belan-seo-site-audit' ),
			);
		} elseif ( $title_len < 30 ) {
			$checks[] = array(
				'id'             => 'title_short',
				'category'       => 'basic',
				'title'          => __( 'Meta Title Tag', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d chars (Too short)', 'belan-seo-site-audit' ), $title_len ),
				'recommendation' => __( 'Expand your title tag to at least 30 characters to include relevant target keywords.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Current title: "%s"', 'belan-seo-site-audit' ), $page_title ),
			);
		} elseif ( $title_len > 60 ) {
			$checks[] = array(
				'id'             => 'title_long',
				'category'       => 'basic',
				'title'          => __( 'Meta Title Tag', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d chars (Too long)', 'belan-seo-site-audit' ), $title_len ),
				'recommendation' => __( 'Shorten your title tag to under 60 characters to prevent SERP truncation.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Current title: "%s"', 'belan-seo-site-audit' ), $page_title ),
			);
		} else {
			$checks[] = array(
				'id'             => 'title_good',
				'category'       => 'basic',
				'title'          => __( 'Meta Title Tag', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( '%d chars (Optimal)', 'belan-seo-site-audit' ), $title_len ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Title: "%s"', 'belan-seo-site-audit' ), $page_title ),
			);
		}

		// Meta Description check.
		$desc_nodes = $xpath->query( '//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="description"]/@content' );
		$meta_desc  = $desc_nodes->length > 0 ? trim( $desc_nodes->item( 0 )->nodeValue ) : '';
		$desc_len   = mb_strlen( $meta_desc );

		if ( empty( $meta_desc ) ) {
			$checks[] = array(
				'id'             => 'desc_missing',
				'category'       => 'basic',
				'title'          => __( 'Meta Description', 'belan-seo-site-audit' ),
				'status'         => 'error',
				'value'          => __( 'Missing', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add a meta description tag between 120 and 160 characters.', 'belan-seo-site-audit' ),
				'details'        => __( 'No meta description tag found.', 'belan-seo-site-audit' ),
			);
		} elseif ( $desc_len < 120 ) {
			$checks[] = array(
				'id'             => 'desc_short',
				'category'       => 'basic',
				'title'          => __( 'Meta Description', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d chars (Short)', 'belan-seo-site-audit' ), $desc_len ),
				'recommendation' => __( 'Expand meta description to at least 120 characters with a clear call-to-action.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Current description: "%s"', 'belan-seo-site-audit' ), $meta_desc ),
			);
		} elseif ( $desc_len > 160 ) {
			$checks[] = array(
				'id'             => 'desc_long',
				'category'       => 'basic',
				'title'          => __( 'Meta Description', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d chars (Long)', 'belan-seo-site-audit' ), $desc_len ),
				'recommendation' => __( 'Shorten meta description under 160 characters to avoid search result snippet clipping.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Current description: "%s"', 'belan-seo-site-audit' ), $meta_desc ),
			);
		} else {
			$checks[] = array(
				'id'             => 'desc_good',
				'category'       => 'basic',
				'title'          => __( 'Meta Description', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( '%d chars (Optimal)', 'belan-seo-site-audit' ), $desc_len ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Meta Description: "%s"', 'belan-seo-site-audit' ), $meta_desc ),
			);
		}

		// Canonical Link Tag check.
		$canonical_nodes = $xpath->query( '//link[translate(@rel, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="canonical"]/@href' );
		$canonical_url   = $canonical_nodes->length > 0 ? trim( $canonical_nodes->item( 0 )->nodeValue ) : '';

		if ( empty( $canonical_url ) ) {
			$checks[] = array(
				'id'             => 'canonical_missing',
				'category'       => 'basic',
				'title'          => __( 'Canonical URL Tag', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( 'Missing', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add a rel="canonical" link tag pointing to the preferred page URL.', 'belan-seo-site-audit' ),
				'details'        => __( 'No canonical tag detected on this page.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'canonical_good',
				'category'       => 'basic',
				'title'          => __( 'Canonical URL Tag', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( 'Present', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Canonical points to: %s', 'belan-seo-site-audit' ), $canonical_url ),
			);
		}

		// ==========================================
		// 2. HEADING STRUCTURE CHECKS (H1, H2, H3)
		// ==========================================

		$h1_nodes = $xpath->query( '//h1' );
		$h1_count = $h1_nodes->length;

		if ( 0 === $h1_count ) {
			$checks[] = array(
				'id'             => 'h1_missing',
				'category'       => 'headings',
				'title'          => __( 'H1 Heading Tag', 'belan-seo-site-audit' ),
				'status'         => 'error',
				'value'          => __( '0 H1 tags', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add exactly one clear, main H1 heading to define page content hierarchy.', 'belan-seo-site-audit' ),
				'details'        => __( 'Page contains no <h1> heading element.', 'belan-seo-site-audit' ),
			);
		} elseif ( $h1_count > 1 ) {
			$checks[] = array(
				'id'             => 'h1_multiple',
				'category'       => 'headings',
				'title'          => __( 'H1 Heading Tag', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d H1 tags', 'belan-seo-site-audit' ), $h1_count ),
				'recommendation' => __( 'Use only 1 primary H1 tag per page. Convert additional H1 tags to H2 or H3.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Found %d <h1> tags on page.', 'belan-seo-site-audit' ), $h1_count ),
			);
		} else {
			$h1_text = trim( $h1_nodes->item( 0 )->nodeValue );
			$checks[] = array(
				'id'             => 'h1_good',
				'category'       => 'headings',
				'title'          => __( 'H1 Heading Tag', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( '1 Clear H1', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => sprintf( __( 'H1: "%s"', 'belan-seo-site-audit' ), $h1_text ),
			);
		}

		// H2 & H3 count structure checks.
		$h2_nodes = $xpath->query( '//h2' );
		$h3_nodes = $xpath->query( '//h3' );

		if ( 0 === $h2_nodes->length && 0 === $h3_nodes->length ) {
			$checks[] = array(
				'id'             => 'subheadings_missing',
				'category'       => 'headings',
				'title'          => __( 'Subheading Structure (H2/H3)', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( 'No H2/H3 tags', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Structure body text using H2 and H3 subheadings for better readability and SEO.', 'belan-seo-site-audit' ),
				'details'        => __( 'No H2 or H3 subheadings found on page.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'subheadings_good',
				'category'       => 'headings',
				'title'          => __( 'Subheading Structure (H2/H3)', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( '%d H2s, %d H3s', 'belan-seo-site-audit' ), $h2_nodes->length, $h3_nodes->length ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Found %d H2 and %d H3 section subheadings.', 'belan-seo-site-audit' ), $h2_nodes->length, $h3_nodes->length ),
			);
		}

		// ==========================================
		// 3. CONTENT ANALYSIS CHECKS (Word Count)
		// ==========================================

		// Strip scripts, styles, navigation, footer tags for accurate body word count.
		$body_node = $xpath->query( '//body' );
		$body_text = '';
		if ( $body_node->length > 0 ) {
			$clean_dom = clone $dom;
			$clean_xp  = new \DOMXPath( $clean_dom );

			$removals = $clean_xp->query( '//script | //style | //nav | //header | //footer | //noscript' );
			foreach ( $removals as $node ) {
				$node->parentNode->removeChild( $node );
			}

			$clean_body = $clean_xp->query( '//body' );
			if ( $clean_body->length > 0 ) {
				$body_text = $clean_body->item( 0 )->nodeValue;
			}
		}

		$clean_words = preg_split( '/\s+/', trim( preg_replace( '/[^\p{L}\p{N}\s]/u', ' ', $body_text ) ) );
		$word_count  = ! empty( $clean_words[0] ) ? count( $clean_words ) : 0;

		if ( $word_count < 300 ) {
			$checks[] = array(
				'id'             => 'content_thin',
				'category'       => 'content',
				'title'          => __( 'Page Word Count', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d words (Thin)', 'belan-seo-site-audit' ), $word_count ),
				'recommendation' => __( 'Aim for at least 300+ words of rich, comprehensive content to satisfy user search intent.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Page contains only %d words of main body text.', 'belan-seo-site-audit' ), $word_count ),
			);
		} else {
			$checks[] = array(
				'id'             => 'content_good',
				'category'       => 'content',
				'title'          => __( 'Page Word Count', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( '%d words', 'belan-seo-site-audit' ), $word_count ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Good content depth with %d words.', 'belan-seo-site-audit' ), $word_count ),
			);
		}

		// ==========================================
		// 4. IMAGE ACCESSIBILITY & ALT CHECKS
		// ==========================================

		$img_nodes   = $xpath->query( '//img' );
		$image_count = $img_nodes->length;
		$missing_alt = 0;

		foreach ( $img_nodes as $img ) {
			if ( ! $img->hasAttribute( 'alt' ) || '' === trim( $img->getAttribute( 'alt' ) ) ) {
				$missing_alt++;
			}
		}

		if ( 0 === $image_count ) {
			$checks[] = array(
				'id'             => 'img_none',
				'category'       => 'images',
				'title'          => __( 'Image Alt Attributes', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( 'No images', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => __( 'Page contains no <img> elements.', 'belan-seo-site-audit' ),
			);
		} elseif ( $missing_alt > 0 ) {
			$checks[] = array(
				'id'             => 'img_alt_missing',
				'category'       => 'images',
				'title'          => __( 'Image Alt Attributes', 'belan-seo-site-audit' ),
				'status'         => 'error',
				'value'          => sprintf( __( '%d of %d missing ALT', 'belan-seo-site-audit' ), $missing_alt, $image_count ),
				'recommendation' => __( 'Add descriptive alt text to all informative images for screen readers and image search.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( '%d out of %d images are missing alt text attributes.', 'belan-seo-site-audit' ), $missing_alt, $image_count ),
			);
		} else {
			$checks[] = array(
				'id'             => 'img_alt_good',
				'category'       => 'images',
				'title'          => __( 'Image Alt Attributes', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( 'All %d have ALT text', 'belan-seo-site-audit' ), $image_count ),
				'recommendation' => '',
				'details'        => sprintf( __( 'All %d images contain non-empty alt tags.', 'belan-seo-site-audit' ), $image_count ),
			);
		}

		// ==========================================
		// 5. INTERNAL & EXTERNAL LINKS CHECKS
		// ==========================================

		$anchor_nodes   = $xpath->query( '//a[@href]' );
		$internal_links = 0;
		$external_links = 0;
		$empty_anchors  = 0;

		foreach ( $anchor_nodes as $anchor ) {
			$href  = trim( $anchor->getAttribute( 'href' ) );
			$text  = trim( $anchor->nodeValue );
			$aria  = trim( $anchor->getAttribute( 'aria-label' ) );
			$title = trim( $anchor->getAttribute( 'title' ) );

			if ( empty( $text ) && empty( $aria ) && empty( $title ) && 0 === $anchor->getElementsByTagName( 'img' )->length ) {
				$empty_anchors++;
			}

			if ( Security::is_same_domain( $href, $base_domain ) || 0 === strpos( $href, '/' ) ) {
				$internal_links++;
			} else {
				$external_links++;
			}
		}

		if ( 0 === $internal_links ) {
			$checks[] = array(
				'id'             => 'links_internal_none',
				'category'       => 'links',
				'title'          => __( 'Internal Links', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( '0 internal links', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add contextual internal links to help users and search bots discover related content.', 'belan-seo-site-audit' ),
				'details'        => __( 'Page contains no internal links to other site pages.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'links_internal_good',
				'category'       => 'links',
				'title'          => __( 'Internal Links', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( '%d internal links', 'belan-seo-site-audit' ), $internal_links ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Found %d internal links pointing to site pages.', 'belan-seo-site-audit' ), $internal_links ),
			);
		}

		// Empty anchor text warning.
		if ( $empty_anchors > 0 ) {
			$checks[] = array(
				'id'             => 'links_empty_anchor',
				'category'       => 'links',
				'title'          => __( 'Anchor Text Quality', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => sprintf( __( '%d empty link texts', 'belan-seo-site-audit' ), $empty_anchors ),
				'recommendation' => __( 'Ensure all links contain descriptive anchor text or accessible aria-labels.', 'belan-seo-site-audit' ),
				'details'        => sprintf( __( 'Found %d links without visible anchor text or image alt text.', 'belan-seo-site-audit' ), $empty_anchors ),
			);
		}

		// ==========================================
		// 6. SOCIAL META CHECKS (Open Graph & Twitter)
		// ==========================================

		$og_title = $xpath->query( '//meta[translate(@property, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="og:title"]/@content' );
		$og_desc  = $xpath->query( '//meta[translate(@property, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="og:description"]/@content' );
		$og_img   = $xpath->query( '//meta[translate(@property, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="og:image"]/@content' );

		if ( $og_title->length > 0 && $og_desc->length > 0 && $og_img->length > 0 ) {
			$checks[] = array(
				'id'             => 'og_good',
				'category'       => 'social',
				'title'          => __( 'Open Graph Social Tags', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( 'Complete (Title, Desc, Image)', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => __( 'Page has complete og:title, og:description, and og:image tags.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'og_missing',
				'category'       => 'social',
				'title'          => __( 'Open Graph Social Tags', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( 'Incomplete', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add Open Graph tags (og:title, og:description, og:image) to optimize social sharing previews.', 'belan-seo-site-audit' ),
				'details'        => __( 'Missing one or more essential Open Graph social sharing meta tags.', 'belan-seo-site-audit' ),
			);
		}

		// ==========================================
		// 7. TECHNICAL SEO CHECKS (Viewport, Charset, Lang, HTTPS, Robots)
		// ==========================================

		// Viewport tag check (Mobile responsiveness).
		$viewport = $xpath->query( '//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="viewport"]/@content' );
		if ( 0 === $viewport->length ) {
			$checks[] = array(
				'id'             => 'viewport_missing',
				'category'       => 'technical',
				'title'          => __( 'Mobile Viewport Tag', 'belan-seo-site-audit' ),
				'status'         => 'error',
				'value'          => __( 'Missing', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add <meta name="viewport" content="width=device-width, initial-scale=1.0"> for mobile responsiveness.', 'belan-seo-site-audit' ),
				'details'        => __( 'No mobile viewport meta tag found on page.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'viewport_good',
				'category'       => 'technical',
				'title'          => __( 'Mobile Viewport Tag', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( 'Present', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Viewport content: "%s"', 'belan-seo-site-audit' ), trim( $viewport->item( 0 )->nodeValue ) ),
			);
		}

		// HTML Lang Attribute check.
		$html_lang = $xpath->query( '//html/@lang' );
		if ( 0 === $html_lang->length || '' === trim( $html_lang->item( 0 )->nodeValue ) ) {
			$checks[] = array(
				'id'             => 'lang_missing',
				'category'       => 'technical',
				'title'          => __( 'HTML Language Attribute', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( 'Missing', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Add a lang attribute to the <html> tag (e.g. <html lang="en">) to declare page language.', 'belan-seo-site-audit' ),
				'details'        => __( 'HTML root tag lacks a declared lang attribute.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'lang_good',
				'category'       => 'technical',
				'title'          => __( 'HTML Language Attribute', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => sprintf( __( 'Lang: %s', 'belan-seo-site-audit' ), trim( $html_lang->item( 0 )->nodeValue ) ),
				'recommendation' => '',
				'details'        => sprintf( __( 'Declared HTML language: "%s"', 'belan-seo-site-audit' ), trim( $html_lang->item( 0 )->nodeValue ) ),
			);
		}

		// HTTPS check.
		if ( 0 !== strpos( strtolower( $url ), 'https://' ) ) {
			$checks[] = array(
				'id'             => 'https_missing',
				'category'       => 'technical',
				'title'          => __( 'HTTPS Security', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( 'HTTP (Insecure)', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Migrate site to HTTPS to secure user data and satisfy search engine security standards.', 'belan-seo-site-audit' ),
				'details'        => __( 'Page is served over plain unencrypted HTTP.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'https_good',
				'category'       => 'technical',
				'title'          => __( 'HTTPS Security', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( 'HTTPS (Secure)', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => __( 'Page is encrypted with HTTPS.', 'belan-seo-site-audit' ),
			);
		}

		// Robots Meta (Indexability).
		$robots_nodes = $xpath->query( '//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="robots"]/@content' );
		$robots_val   = $robots_nodes->length > 0 ? strtolower( trim( $robots_nodes->item( 0 )->nodeValue ) ) : '';

		if ( false !== strpos( $robots_val, 'noindex' ) ) {
			$checks[] = array(
				'id'             => 'robots_noindex',
				'category'       => 'technical',
				'title'          => __( 'Robots Directive', 'belan-seo-site-audit' ),
				'status'         => 'warning',
				'value'          => __( 'noindex', 'belan-seo-site-audit' ),
				'recommendation' => __( 'Verify if this page is intended to be hidden from search engines.', 'belan-seo-site-audit' ),
				'details'        => __( 'Meta robots tag contains "noindex". Search engines will not index this page.', 'belan-seo-site-audit' ),
			);
		} else {
			$checks[] = array(
				'id'             => 'robots_good',
				'category'       => 'technical',
				'title'          => __( 'Robots Indexability', 'belan-seo-site-audit' ),
				'status'         => 'passed',
				'value'          => __( 'Indexable', 'belan-seo-site-audit' ),
				'recommendation' => '',
				'details'        => __( 'Page is indexable by search engine crawlers.', 'belan-seo-site-audit' ),
			);
		}

		return array(
			'url'            => $url,
			'status_code'    => $status_code,
			'page_title'     => $page_title,
			'checks'         => $checks,
			'word_count'     => $word_count,
			'image_count'    => $image_count,
			'internal_links' => $internal_links,
			'external_links' => $external_links,
		);
	}
}
