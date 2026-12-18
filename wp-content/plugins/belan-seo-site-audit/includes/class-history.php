<?php
/**
 * History Manager Class for Past Audit Scans.
 * Saves scan records and full report payloads in WordPress options for instant reporting.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class History
 */
class History {

	/**
	 * Option key name.
	 */
	const OPTION_KEY = 'sitemetra_history';

	/**
	 * Maximum history items to retain.
	 */
	const MAX_ITEMS = 20;

	/**
	 * Save scan results to history.
	 *
	 * @param string $scan_id       Scan ID.
	 * @param string $root_url      Root domain URL.
	 * @param array  $scanned_pages Scanned pages audit list.
	 * @param array  $site_score    Overall site score calculation data.
	 * @return bool True if saved.
	 */
	public static function save_scan( $scan_id, $root_url, $scanned_pages, $site_score ) {
		$history = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $history ) ) {
			$history = array();
		}

		$item = array(
			'scan_id'        => $scan_id,
			'root_url'       => $root_url,
			'website_score'  => $site_score['website_score'],
			'label'          => $site_score['label'],
			'badge'          => $site_score['badge'],
			'total_scanned'  => count( $scanned_pages ),
			'passed'         => $site_score['total_passed'],
			'warnings'       => $site_score['total_warnings'],
			'errors'         => $site_score['total_errors'],
			'timestamp'      => time(),
			'date_formatted' => current_time( 'Y-m-d H:i' ),
			'report_payload' => array(
				'root_url'      => $root_url,
				'scan_date'     => current_time( 'F j, Y, g:i a' ),
				'site_score'    => $site_score,
				'scanned_pages' => $scanned_pages,
			),
		);

		// Prepend new scan item.
		array_unshift( $history, $item );

		// Cap max history count.
		if ( count( $history ) > self::MAX_ITEMS ) {
			$history = array_slice( $history, 0, self::MAX_ITEMS );
		}

		return update_option( self::OPTION_KEY, $history );
	}

	/**
	 * Get all scan history items.
	 *
	 * @return array Array of history items.
	 */
	public static function get_history() {
		$history = get_option( self::OPTION_KEY, array() );
		return is_array( $history ) ? $history : array();
	}

	/**
	 * Get a specific scan history item by scan ID.
	 *
	 * @param string $scan_id Scan session ID.
	 * @return array|false History item array or false if not found.
	 */
	public static function get_scan( $scan_id ) {
		$history = self::get_history();
		foreach ( $history as $item ) {
			if ( isset( $item['scan_id'] ) && $item['scan_id'] === $scan_id ) {
				return $item;
			}
		}
		return false;
	}

	/**
	 * Delete a scan history record by scan ID.
	 *
	 * @param string $scan_id Scan session ID.
	 * @return bool True if deleted, false if not found.
	 */
	public static function delete_scan( $scan_id ) {
		$history = self::get_history();
		$updated = array();
		$found   = false;

		foreach ( $history as $item ) {
			if ( isset( $item['scan_id'] ) && $item['scan_id'] === $scan_id ) {
				$found = true;
				continue;
			}
			$updated[] = $item;
		}

		if ( $found ) {
			update_option( self::OPTION_KEY, $updated );
			return true;
		}

		return false;
	}
}
