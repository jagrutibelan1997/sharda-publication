<?php
/**
 * Uninstall Belan SEO Site Audit Plugin.
 * Removes options, transients, and stored history upon plugin deletion.
 *
 * @package Belan_SEO_Site_Audit
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete options.
delete_option( 'belan_seo_site_audit_history' );
delete_option( 'belan_seo_site_audit_version' );
delete_option( 'sitemetra_history' );
delete_option( 'sitemetra_version' );

// Delete transient scan caches.
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_belan_seo_scan_%' OR option_name LIKE '_transient_timeout_belan_seo_scan_%' OR option_name LIKE '_transient_sitemetra_scan_%' OR option_name LIKE '_transient_timeout_sitemetra_scan_%'" );
