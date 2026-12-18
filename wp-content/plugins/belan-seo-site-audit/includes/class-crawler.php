<?php
/**
 * Safe HTTP Page Crawler Fetcher Class.
 * Uses wp_safe_remote_get() with SSRF protection, size caps, and status code handling.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Crawler
 */
class Crawler {

	/**
	 * Timeout limit in seconds for HTTP requests.
	 */
	const TIMEOUT_SECONDS = 12;

	/**
	 * Max response body size cap (2MB).
	 */
	const MAX_BODY_BYTES = 2097152;

	/**
	 * Fetch HTML page content safely.
	 *
	 * @param string $url URL to fetch.
	 * @return array Fetch result containing body, status_code, content_type, headers, and error.
	 */
	public static function fetch_page( $url ) {
		// Verify SSRF safety.
		if ( ! Security::is_safe_url( $url ) ) {
			return array(
				'url'          => $url,
				'status_code'  => 400,
				'content_type' => '',
				'body'         => '',
				'headers'      => array(),
				'error'        => __( 'Blocked invalid or private URL target for SSRF protection.', 'belan-seo-site-audit' ),
			);
		}

		$args = array(
			'timeout'     => self::TIMEOUT_SECONDS,
			'redirection' => 3,
			'user-agent'  => 'Belan-SEO-Site-Audit-Bot/1.0.0 (+https://wordpress.org/plugins/belan-seo-site-audit/)',
			'sslverify'   => apply_filters( 'belan_seo_site_audit_sslverify', apply_filters( 'sitemetra_sslverify', true ) ),
			'headers'     => array(
				'Accept'     => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
				'Connection' => 'close',
			),
		);

		$response = wp_safe_remote_get( $url, $args );

		if ( is_wp_error( $response ) ) {
			return array(
				'url'          => $url,
				'status_code'  => 500,
				'content_type' => '',
				'body'         => '',
				'headers'      => array(),
				'error'        => $response->get_error_message(),
			);
		}

		$status_code  = wp_remote_retrieve_response_code( $response );
		$headers      = wp_remote_retrieve_headers( $response );
		$body         = wp_remote_retrieve_body( $response );
		$content_type = isset( $headers['content-type'] ) ? $headers['content-type'] : '';

		// Cap max response body size to prevent memory exhaustion.
		if ( strlen( $body ) > self::MAX_BODY_BYTES ) {
			$body = substr( $body, 0, self::MAX_BODY_BYTES );
		}

		return array(
			'url'          => $url,
			'status_code'  => (int) $status_code,
			'content_type' => $content_type,
			'body'         => $body,
			'headers'      => $headers,
			'error'        => '',
		);
	}
}
