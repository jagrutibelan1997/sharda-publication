<?php
/**
 * Main Plugin Singleton Bootstrap Class.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Plugin
 */
class Plugin {

	/**
	 * Instance store.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Admin instance store.
	 *
	 * @var Admin|null
	 */
	public $admin = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->init_components();
	}

	/**
	 * Initialize plugin components.
	 */
	private function init_components() {
		if ( is_admin() ) {
			$this->admin = new Admin();
		}
	}

	/**
	 * Activation hook callback.
	 */
	public static function activate() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$version = defined( 'BELAN_SEO_SITE_AUDIT_VERSION' ) ? BELAN_SEO_SITE_AUDIT_VERSION : ( defined( 'SITEMETRA_VERSION' ) ? SITEMETRA_VERSION : '1.0.0' );

		// Store installed version option.
		update_option( 'belan_seo_site_audit_version', $version );
		update_option( 'sitemetra_version', $version );

		// Initialize empty scan history if not exists (preserves existing historical audits).
		if ( false === get_option( 'sitemetra_history' ) ) {
			update_option( 'sitemetra_history', array() );
		}
	}

	/**
	 * Deactivation hook callback.
	 */
	public static function deactivate() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		// Clear transient caches on deactivation.
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_belan_seo_scan_%' OR option_name LIKE '_transient_timeout_belan_seo_scan_%' OR option_name LIKE '_transient_sitemetra_scan_%' OR option_name LIKE '_transient_timeout_sitemetra_scan_%'" );
	}
}
