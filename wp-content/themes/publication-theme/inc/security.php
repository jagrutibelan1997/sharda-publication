<?php
/**
 * Security and hardening enhancements for high-traffic and VIP environments.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove generator and unnecessary metadata from header.
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );

/**
 * Remove pingback header to mitigate DDoS and pingback amplification vulnerabilities.
 *
 * @param array $headers HTTP headers.
 * @return array Sanitized headers.
 */
function publication_theme_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'publication_theme_remove_pingback_header' );

/**
 * Disable XML-RPC pingback methods while keeping XML-RPC operational if strictly required.
 *
 * @param array $methods Pingback methods.
 * @return array Filtered methods.
 */
function publication_theme_disable_xmlrpc_pingback( $methods ) {
	unset( $methods['pingback.ping'] );
	unset( $methods['pingback.extensions.getPingbacks'] );
	return $methods;
}
add_filter( 'xmlrpc_methods', 'publication_theme_disable_xmlrpc_pingback' );

/**
 * Enforce strict HTTP security headers where appropriate.
 *
 * @param array $headers HTTP response headers.
 * @return array Modified response headers.
 */
function publication_theme_security_headers( $headers ) {
	if ( ! is_admin() ) {
		$headers['X-Content-Type-Options'] = 'nosniff';
		$headers['X-Frame-Options']        = 'SAMEORIGIN';
		$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
	}
	return $headers;
}
add_filter( 'wp_headers', 'publication_theme_security_headers' );
