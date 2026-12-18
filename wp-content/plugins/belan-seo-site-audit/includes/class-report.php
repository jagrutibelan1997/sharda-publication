<?php
/**
 * Report Generator Class for PDF & CSV Exports.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Report
 */
class Report {

	/**
	 * Generate RFC 4180 CSV export file download.
	 *
	 * @param array  $report   Report audit data array.
	 * @param string $filename Suggested download filename.
	 */
	public static function export_csv( $report, $filename = 'belan-seo-site-audit-report.csv' ) {
		// Clear output buffers to ensure clean CSV download.
		if ( ob_get_level() ) {
			ob_end_clean();
		}

		header( 'Content-Type: text/csv; charset=UTF-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $filename ) . '"' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		$output = fopen( 'php://output', 'w' );

		// Output UTF-8 BOM for Excel compatibility.
		fputs( $output, "\xEF\xBB\xBF" );

		// Header Row.
		fputcsv( $output, array(
			__( 'Page URL', 'belan-seo-site-audit' ),
			__( 'Category', 'belan-seo-site-audit' ),
			__( 'Check Name', 'belan-seo-site-audit' ),
			__( 'Status', 'belan-seo-site-audit' ),
			__( 'Result Value', 'belan-seo-site-audit' ),
			__( 'Recommendation', 'belan-seo-site-audit' ),
			__( 'Details', 'belan-seo-site-audit' ),
		) );

		if ( ! empty( $report['scanned_pages'] ) && is_array( $report['scanned_pages'] ) ) {
			foreach ( $report['scanned_pages'] as $page ) {
				$url = isset( $page['url'] ) ? $page['url'] : '';
				if ( ! empty( $page['checks'] ) && is_array( $page['checks'] ) ) {
					foreach ( $page['checks'] as $check ) {
						fputcsv( $output, array(
							$url,
							isset( $check['category'] ) ? strtoupper( $check['category'] ) : '',
							isset( $check['title'] ) ? $check['title'] : '',
							isset( $check['status'] ) ? strtoupper( $check['status'] ) : '',
							isset( $check['value'] ) ? $check['value'] : '',
							isset( $check['recommendation'] ) ? $check['recommendation'] : '',
							isset( $check['details'] ) ? $check['details'] : '',
						) );
					}
				}
			}
		}

		fclose( $output );
		exit;
	}

	/**
	 * Render printable PDF HTML view template.
	 *
	 * @param array $report Report audit data array.
	 */
	public static function render_pdf_view( $report ) {
		$root_url         = isset( $report['root_url'] ) ? $report['root_url'] : home_url();
		$scan_date        = isset( $report['scan_date'] ) ? $report['scan_date'] : current_time( 'F j, Y, g:i a' );
		$site_score_data  = isset( $report['site_score'] ) ? $report['site_score'] : array();
		$scanned_pages    = isset( $report['scanned_pages'] ) ? $report['scanned_pages'] : array();
		$total_discovered = isset( $report['total_discovered'] ) ? (int) $report['total_discovered'] : count( $scanned_pages );

		$plugin_url     = defined( 'BELAN_SEO_SITE_AUDIT_URL' ) ? BELAN_SEO_SITE_AUDIT_URL : ( defined( 'SITEMETRA_URL' ) ? SITEMETRA_URL : plugin_dir_url( dirname( __FILE__ ) ) );
		$plugin_path    = defined( 'BELAN_SEO_SITE_AUDIT_PATH' ) ? BELAN_SEO_SITE_AUDIT_PATH : ( defined( 'SITEMETRA_PATH' ) ? SITEMETRA_PATH : plugin_dir_path( dirname( __FILE__ ) ) );
		$plugin_version = defined( 'BELAN_SEO_SITE_AUDIT_VERSION' ) ? BELAN_SEO_SITE_AUDIT_VERSION : ( defined( 'SITEMETRA_VERSION' ) ? SITEMETRA_VERSION : '1.0.0' );

		wp_enqueue_style(
			'belan-seo-site-audit-print-report',
			$plugin_url . 'admin/css/print-report.css',
			array(),
			$plugin_version
		);

		wp_enqueue_script(
			'belan-seo-site-audit-print-report',
			$plugin_url . 'admin/js/print-report.js',
			array(),
			$plugin_version,
			true
		);

		include $plugin_path . 'admin/views/print-report.php';
		exit;
	}
}
