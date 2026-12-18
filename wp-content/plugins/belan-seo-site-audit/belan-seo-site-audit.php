<?php
/**
 * Plugin Name: Belan SEO Site Audit
 * Description: Website SEO auditing and checklist tool. Scans public HTML, automatically discovers internal URLs via XML sitemaps, robots.txt, and link crawler, calculates overall website SEO score, and generates downloadable client reports.
 * Version:     1.0.0
 * Author:      JagrutiBelan
 * Text Domain: belan-seo-site-audit
 * Domain Path: /languages
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package Belan_SEO_Site_Audit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define Plugin Constants.
define( 'BELAN_SEO_SITE_AUDIT_VERSION', '1.0.0' );
define( 'BELAN_SEO_SITE_AUDIT_FILE', __FILE__ );
define( 'BELAN_SEO_SITE_AUDIT_PATH', plugin_dir_path( __FILE__ ) );
define( 'BELAN_SEO_SITE_AUDIT_URL', plugin_dir_url( __FILE__ ) );

// Backward-compatible constant aliases.
if ( ! defined( 'SITEMETRA_VERSION' ) ) {
	define( 'SITEMETRA_VERSION', BELAN_SEO_SITE_AUDIT_VERSION );
}
if ( ! defined( 'SITEMETRA_FILE' ) ) {
	define( 'SITEMETRA_FILE', BELAN_SEO_SITE_AUDIT_FILE );
}
if ( ! defined( 'SITEMETRA_PATH' ) ) {
	define( 'SITEMETRA_PATH', BELAN_SEO_SITE_AUDIT_PATH );
}
if ( ! defined( 'SITEMETRA_URL' ) ) {
	define( 'SITEMETRA_URL', BELAN_SEO_SITE_AUDIT_URL );
}

// Autoload plugin classes.
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-security.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-url-discovery.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-crawler.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-seo-checks.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-score.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-history.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-report.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-scanner.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-admin.php';
require_once BELAN_SEO_SITE_AUDIT_PATH . 'includes/class-plugin.php';

// Register activation and deactivation hooks.
register_activation_hook( __FILE__, array( 'JagrutiBelan\Sitemetra\Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'JagrutiBelan\Sitemetra\Plugin', 'deactivate' ) );

/**
 * Initialize Belan SEO Site Audit plugin.
 */
function belan_seo_site_audit_init() {
	return JagrutiBelan\Sitemetra\Plugin::instance();
}

add_action( 'plugins_loaded', 'belan_seo_site_audit_init' );

/**
 * Backward compatibility alias for plugin initializer.
 */
if ( ! function_exists( 'sitemetra_init' ) ) {
	function sitemetra_init() {
		return belan_seo_site_audit_init();
	}
}
