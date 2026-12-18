<?php
/**
 * Security and URL Validation Class.
 * Protects against SSRF, internal IP access, and unauthorized requests.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Security
 */
class Security {

	/**
	 * Private and internal IP ranges for SSRF protection.
	 *
	 * @var array
	 */
	private static $private_ip_ranges = array(
		'10.0.0.0/8',
		'172.16.0.0/12',
		'192.168.0.0/16',
		'127.0.0.0/8',
		'169.254.0.0/16',
		'0.0.0.0/8',
		'100.64.0.0/10',
		'192.0.0.0/24',
		'192.0.2.0/24',
		'198.51.100.0/24',
		'203.0.113.0/24',
		'224.0.0.0/4',
		'240.0.0.0/4',
	);

	/**
	 * Validate if a given URL is safe to crawl (SSRF protection).
	 *
	 * @param string $url URL to validate.
	 * @return bool True if safe, false otherwise.
	 */
	public static function is_safe_url( $url ) {
		if ( empty( $url ) || ! is_string( $url ) ) {
			return false;
		}

		$url = trim( $url );

		// Validate URL format.
		if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
			return false;
		}

		$parsed = wp_parse_url( $url );
		if ( ! $parsed || empty( $parsed['scheme'] ) || empty( $parsed['host'] ) ) {
			return false;
		}

		// Only allow HTTP and HTTPS schemes.
		$scheme = strtolower( $parsed['scheme'] );
		if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
			return false;
		}

		$host = strtolower( $parsed['host'] );

		// Block localhost explicitly.
		if ( 'localhost' === $host || 'localhost.localdomain' === $host ) {
			return false;
		}

		// Resolve host to IP address.
		$ip = gethostbyname( $host );

		// If hostname resolves to itself and isn't a valid IP, fail.
		if ( $ip === $host && ! filter_var( $host, FILTER_VALIDATE_IP ) ) {
			// For testing on local WP environments, check home_url host match.
			$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
			if ( $host === strtolower( $site_host ) ) {
				return true;
			}
			return false;
		}

		// Validate against private IP ranges.
		if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
			if ( self::is_private_ip( $ip ) ) {
				// Allow local WP site self-scanning.
				$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
				if ( $host === strtolower( $site_host ) ) {
					return true;
				}
				return false;
			}
		}

		return true;
	}

	/**
	 * Check if an IP address belongs to a private or reserved range.
	 *
	 * @param string $ip IP address string.
	 * @return bool True if private/reserved, false if public.
	 */
	public static function is_private_ip( $ip ) {
		// Native filter check for private & reserved IP ranges.
		if ( ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
			return true;
		}

		// CIDR range check.
		$ip_long = ip2long( $ip );
		if ( false === $ip_long ) {
			return true;
		}

		foreach ( self::$private_ip_ranges as $range ) {
			list( $subnet, $bits ) = explode( '/', $range );
			$subnet_long            = ip2long( $subnet );
			$mask                   = -1 << ( 32 - (int) $bits );
			$subnet_masked          = $subnet_long & $mask;

			if ( ( $ip_long & $mask ) === $subnet_masked ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Verify if a target URL belongs to the base domain (domain restriction).
	 *
	 * @param string $target_url Target URL to check.
	 * @param string $base_url   Base site domain URL.
	 * @return bool True if same domain, false if external.
	 */
	public static function is_same_domain( $target_url, $base_url ) {
		$target_host = wp_parse_url( $target_url, PHP_URL_HOST );
		$base_host   = wp_parse_url( $base_url, PHP_URL_HOST );

		if ( ! $target_host || ! $base_host ) {
			return false;
		}

		$target_host = preg_replace( '/^www\./i', '', strtolower( $target_host ) );
		$base_host   = preg_replace( '/^www\./i', '', strtolower( $base_host ) );

		return $target_host === $base_host;
	}

	/**
	 * Normalize URL for deduplication and crawling.
	 *
	 * @param string $url URL to normalize.
	 * @return string Normalized URL string.
	 */
	public static function normalize_url( $url ) {
		$url = trim( $url );

		// Remove URL fragment (#anchor).
		if ( false !== strpos( $url, '#' ) ) {
			$url = strtok( $url, '#' );
		}

		$parsed = wp_parse_url( $url );
		if ( ! $parsed || empty( $parsed['host'] ) ) {
			return $url;
		}

		$scheme = ! empty( $parsed['scheme'] ) ? strtolower( $parsed['scheme'] ) : 'http';
		$host   = strtolower( $parsed['host'] );
		$port   = ! empty( $parsed['port'] ) ? ':' . $parsed['port'] : '';
		$path   = ! empty( $parsed['path'] ) ? $parsed['path'] : '/';
		$query  = ! empty( $parsed['query'] ) ? '?' . $parsed['query'] : '';

		// Ensure path trailing slash for directory URLs without extension.
		if ( '/' !== $path && ! pathinfo( $path, PATHINFO_EXTENSION ) ) {
			$path = rtrim( $path, '/' ) . '/';
		}

		return $scheme . '://' . $host . $port . $path . $query;
	}
}
