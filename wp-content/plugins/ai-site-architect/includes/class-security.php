<?php
/**
 * Security and Access Control Class.
 *
 * @package AI_Site_Architect
 */

namespace AISiteArchitect;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Security
 */
class Security {

	/**
	 * Verify that the current user has permission to manage AI Site Architect.
	 *
	 * @return bool
	 */
	public static function check_permission() {
		return current_user_can( 'manage_options' ) && current_user_can( 'edit_theme_options' );
	}

	/**
	 * Validate and sanitize a theme slug.
	 *
	 * @param string $slug Theme slug.
	 * @return string Sanitized alphanumeric slug with hyphens.
	 */
	public static function sanitize_theme_slug( $slug ) {
		$slug = sanitize_title_with_dashes( $slug );
		$slug = preg_replace( '/[^a-z0-9\-_]/i', '', $slug );
		return trim( $slug, '-_' );
	}

	/**
	 * Ensure a file path remains strictly inside the target theme directory.
	 * Prevents Directory Traversal attacks (e.g., ../../../wp-config.php).
	 *
	 * @param string $theme_slug Target theme slug.
	 * @param string $relative_path Relative path within theme.
	 * @return string|false Absolute safe path, or false if traversal attempt detected.
	 */
	public static function get_safe_theme_path( $theme_slug, $relative_path = '' ) {
		$theme_slug = self::sanitize_theme_slug( $theme_slug );
		if ( empty( $theme_slug ) ) {
			return false;
		}

		$theme_root = wp_normalize_path( get_theme_root() );
		$theme_dir  = wp_normalize_path( $theme_root . '/' . $theme_slug );

		if ( empty( $relative_path ) ) {
			return $theme_dir;
		}

		$clean_relative = wp_normalize_path( ltrim( $relative_path, '/\\' ) );
		// Block relative references back up the tree.
		if ( false !== strpos( $clean_relative, '..' ) ) {
			return false;
		}

		$full_path = wp_normalize_path( $theme_dir . '/' . $clean_relative );

		// Validate that the full path starts with the theme directory path.
		if ( 0 !== strpos( $full_path, $theme_dir ) ) {
			return false;
		}

		return $full_path;
	}

	/**
	 * Mask sensitive API keys for display in UI (e.g., "sk-ant...9x4b").
	 *
	 * @param string $key Plaintext API Key.
	 * @return string Masked key.
	 */
	public static function mask_api_key( $key ) {
		if ( empty( $key ) ) {
			return '';
		}

		$len = strlen( $key );
		if ( $len <= 8 ) {
			return str_repeat( '•', $len );
		}

		$prefix = substr( $key, 0, 4 );
		$suffix = substr( $key, -4 );
		return $prefix . '••••••••••••••••' . $suffix;
	}

	/**
	 * Encrypt sensitive credential strings before storage in wp_options.
	 *
	 * @param string $string Raw string.
	 * @return string Encrypted base64 encoded string.
	 */
	public static function encrypt( $string ) {
		if ( empty( $string ) ) {
			return '';
		}

		$key = wp_salt( 'auth' );
		$iv  = substr( wp_salt( 'secure_auth' ), 0, 16 );

		if ( function_exists( 'openssl_encrypt' ) ) {
			$encrypted = openssl_encrypt( $string, 'AES-256-CBC', $key, 0, $iv );
			return 'aisa_enc:' . base64_encode( $encrypted );
		}

		// Fallback simple obfuscation if openssl is unavailable.
		return 'aisa_b64:' . base64_encode( $string );
	}

	/**
	 * Decrypt encrypted credential strings.
	 *
	 * @param string $encrypted_string Encrypted string.
	 * @return string Decrypted plaintext string.
	 */
	public static function decrypt( $encrypted_string ) {
		if ( empty( $encrypted_string ) || ! is_string( $encrypted_string ) ) {
			return '';
		}

		if ( 0 === strpos( $encrypted_string, 'aisa_enc:' ) ) {
			$data = base64_decode( substr( $encrypted_string, 9 ) );
			$key  = wp_salt( 'auth' );
			$iv   = substr( wp_salt( 'secure_auth' ), 0, 16 );
			if ( function_exists( 'openssl_decrypt' ) ) {
				$decrypted = openssl_decrypt( $data, 'AES-256-CBC', $key, 0, $iv );
				return false !== $decrypted ? $decrypted : '';
			}
		}

		if ( 0 === strpos( $encrypted_string, 'aisa_b64:' ) ) {
			return base64_decode( substr( $encrypted_string, 9 ) );
		}

		// Unencrypted legacy key.
		return $encrypted_string;
	}

	/**
	 * Check user capabilities alias.
	 *
	 * @param string $cap Capability to check.
	 * @return bool
	 */
	public static function check_permissions( $cap = 'edit_theme_options' ) {
		return current_user_can( $cap );
	}

	/**
	 * Alias for sanitize_theme_slug.
	 *
	 * @param string $slug
	 * @return string
	 */
	public static function sanitize_slug( $slug ) {
		return self::sanitize_theme_slug( $slug );
	}

	/**
	 * Normalize and sanitize path.
	 *
	 * @param string $path
	 * @return string
	 */
	public static function sanitize_path( $path ) {
		return wp_normalize_path( $path );
	}
}

// Global class alias for cross-compatibility
if ( ! class_exists( 'AISA_Security' ) ) {
	class_alias( 'AISiteArchitect\Security', 'AISA_Security' );
}
