<?php
/**
 * Multi-stage URL Discovery Crawler Class.
 * Discovers internal pages via XML Sitemaps, robots.txt directives, and DOM HTML internal links.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class URL_Discovery
 */
class URL_Discovery {

	/**
	 * Base website URL.
	 *
	 * @var string
	 */
	private $base_url;

	/**
	 * Max crawl URL limit.
	 *
	 * @var int
	 */
	private $max_urls;

	/**
	 * Array of discovered URLs.
	 *
	 * @var array
	 */
	private $discovered = array();

	/**
	 * Array of visited sitemap URLs (prevents infinite loop).
	 *
	 * @var array
	 */
	private $visited_sitemaps = array();

	/**
	 * Constructor.
	 *
	 * @param string $base_url Target domain URL.
	 * @param int    $max_urls Max URL limit.
	 */
	public function __construct( $base_url, $max_urls = 100 ) {
		$this->base_url = Security::normalize_url( $base_url );
		$this->max_urls = (int) $max_urls;

		// Always include root homepage.
		$this->add_url( $this->base_url );
	}

	/**
	 * Add a URL to discovered queue with normalization and domain validation.
	 *
	 * @param string $url Candidate URL.
	 * @return bool True if added, false if rejected.
	 */
	public function add_url( $url ) {
		if ( count( $this->discovered ) >= $this->max_urls ) {
			return false;
		}

		$normalized = Security::normalize_url( $url );

		if ( ! Security::is_same_domain( $normalized, $this->base_url ) ) {
			return false;
		}

		if ( ! Security::is_safe_url( $normalized ) ) {
			return false;
		}

		// Avoid non-HTML static file assets.
		if ( preg_match( '/\.(jpg|jpeg|png|gif|svg|webp|css|js|pdf|zip|tar|gz|mp3|mp4|avi|woff|woff2|ttf|eot)$/i', $normalized ) ) {
			return false;
		}

		if ( ! isset( $this->discovered[ $normalized ] ) ) {
			$this->discovered[ $normalized ] = $normalized;
			return true;
		}

		return false;
	}

	/**
	 * Run initial discovery phase (robots.txt + XML Sitemaps).
	 *
	 * @return array Array of discovered URLs.
	 */
	public function discover_initial_urls() {
		// 1. Discover from robots.txt.
		$sitemaps = $this->discover_sitemaps_from_robots();

		// Default fallback sitemaps if none found in robots.txt.
		if ( empty( $sitemaps ) ) {
			$sitemaps = array(
				rtrim( $this->base_url, '/' ) . '/sitemap.xml',
				rtrim( $this->base_url, '/' ) . '/wp-sitemap.xml',
				rtrim( $this->base_url, '/' ) . '/sitemap_index.xml',
			);
		}

		// 2. Parse each sitemap for URLs.
		foreach ( $sitemaps as $sitemap_url ) {
			if ( count( $this->discovered ) >= $this->max_urls ) {
				break;
			}
			$this->parse_sitemap( $sitemap_url );
		}

		return array_values( $this->discovered );
	}

	/**
	 * Discover sitemap URLs from robots.txt.
	 *
	 * @return array List of sitemap URLs.
	 */
	public function discover_sitemaps_from_robots() {
		$robots_url = rtrim( $this->base_url, '/' ) . '/robots.txt';
		$response   = Crawler::fetch_page( $robots_url );

		$sitemaps = array();

		if ( 200 === $response['status_code'] && ! empty( $response['body'] ) ) {
			$lines = explode( "\n", $response['body'] );
			foreach ( $lines as $line ) {
				$line = trim( $line );
				if ( preg_match( '/^Sitemap:\s*(.+)$/i', $line, $matches ) ) {
					$sitemap_target = trim( $matches[1] );
					if ( Security::is_same_domain( $sitemap_target, $this->base_url ) ) {
						$sitemaps[] = $sitemap_target;
					}
				}
			}
		}

		return array_unique( $sitemaps );
	}

	/**
	 * Parse XML Sitemap or Sitemap Index recursively.
	 *
	 * @param string $sitemap_url Sitemap XML URL.
	 */
	private function parse_sitemap( $sitemap_url ) {
		if ( in_array( $sitemap_url, $this->visited_sitemaps, true ) ) {
			return;
		}

		$this->visited_sitemaps[] = $sitemap_url;
		$response                 = Crawler::fetch_page( $sitemap_url );

		if ( 200 !== $response['status_code'] || empty( $response['body'] ) ) {
			return;
		}

		// Suppress XML errors for robust parsing.
		libxml_use_internal_errors( true );
		$xml = simplexml_load_string( $response['body'] );

		if ( false === $xml ) {
			libxml_clear_errors();
			return;
		}

		// Check if Sitemap Index.
		if ( isset( $xml->sitemap ) ) {
			foreach ( $xml->sitemap as $sub_sitemap ) {
				if ( count( $this->discovered ) >= $this->max_urls ) {
					break;
				}
				$loc = trim( (string) $sub_sitemap->loc );
				if ( ! empty( $loc ) ) {
					$this->parse_sitemap( $loc );
				}
			}
		}

		// Parse standard <urlset><url><loc>.
		if ( isset( $xml->url ) ) {
			foreach ( $xml->url as $url_entry ) {
				if ( count( $this->discovered ) >= $this->max_urls ) {
					break;
				}
				$loc = trim( (string) $url_entry->loc );
				if ( ! empty( $loc ) ) {
					$this->add_url( $loc );
				}
			}
		}

		libxml_clear_errors();
	}

	/**
	 * Extract internal link href attributes from HTML page body.
	 *
	 * @param string $html     HTML content of page.
	 * @param string $page_url Current page URL for relative path resolution.
	 * @return array Newly discovered URLs.
	 */
	public function extract_internal_links( $html, $page_url ) {
		if ( empty( $html ) || count( $this->discovered ) >= $this->max_urls ) {
			return array();
		}

		$new_links = array();
		$dom       = new \DOMDocument();
		libxml_use_internal_errors( true );
		$dom->loadHTML( '<?xml encoding="utf-8" ?>' . $html );
		libxml_clear_errors();

		$anchors = $dom->getElementsByTagName( 'a' );
		foreach ( $anchors as $anchor ) {
			if ( count( $this->discovered ) >= $this->max_urls ) {
				break;
			}

			$href = $anchor->getAttribute( 'href' );
			if ( empty( $href ) || 0 === strpos( $href, 'javascript:' ) || 0 === strpos( $href, 'mailto:' ) || 0 === strpos( $href, 'tel:' ) ) {
				continue;
			}

			$absolute_url = $this->resolve_relative_url( $href, $page_url );
			if ( $absolute_url && $this->add_url( $absolute_url ) ) {
				$new_links[] = $absolute_url;
			}
		}

		return $new_links;
	}

	/**
	 * Resolve relative URL path into absolute URL based on current page URL.
	 *
	 * @param string $relative Relative href.
	 * @param string $base     Base URL.
	 * @return string|false Absolute URL or false on failure.
	 */
	private function resolve_relative_url( $relative, $base ) {
		if ( parse_url( $relative, PHP_URL_SCHEME ) != '' ) {
			return $relative;
		}

		$base_parsed = wp_parse_url( $base );
		if ( ! $base_parsed || empty( $base_parsed['host'] ) ) {
			return false;
		}

		$scheme = ! empty( $base_parsed['scheme'] ) ? $base_parsed['scheme'] : 'http';
		$host   = $base_parsed['host'];
		$port   = ! empty( $base_parsed['port'] ) ? ':' . $base_parsed['port'] : '';

		// Protocol relative (//example.com/page)
		if ( 0 === strpos( $relative, '//' ) ) {
			return $scheme . ':' . $relative;
		}

		// Root relative (/page)
		if ( '/' === $relative[0] ) {
			return $scheme . '://' . $host . $port . $relative;
		}

		// Path relative (page or ../page)
		$base_path = ! empty( $base_parsed['path'] ) ? $base_parsed['path'] : '/';
		$dir       = dirname( $base_path );
		if ( '.' === $dir ) {
			$dir = '';
		}

		return $scheme . '://' . $host . $port . rtrim( $dir, '/' ) . '/' . $relative;
	}

	/**
	 * Get current list of discovered URLs.
	 *
	 * @return array Discovered URLs array.
	 */
	public function get_discovered_urls() {
		return array_values( $this->discovered );
	}
}
