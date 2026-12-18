<?php
/**
 * Non-blocking AJAX Batch Queue Scanner Manager.
 * Prevents PHP execution timeouts on large sites by processing scans in batch steps.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Scanner
 */
class Scanner {

	/**
	 * Number of pages to scan per batch step.
	 */
	const BATCH_SIZE = 1;

	/**
	 * Transient expiration time in seconds (2 hours).
	 */
	const TRANSIENT_EXPIRATION = 7200;

	/**
	 * Start a new scanning job session.
	 *
	 * @param string $target_url Root domain URL.
	 * @param int    $max_urls Crawl URL limit.
	 * @return array State array containing scan_id, status, progress, total_discovered, total_scanned.
	 */
	public static function start_scan( $target_url, $max_urls = 100 ) {
		$scan_id = 'scan_' . md5( $target_url . '_' . microtime( true ) );

		// Run initial URL discovery.
		$discovery  = new URL_Discovery( $target_url, $max_urls );
		$discovered = $discovery->discover_initial_urls();

		$state = array(
			'scan_id'          => $scan_id,
			'root_url'         => Security::normalize_url( $target_url ),
			'max_urls'         => (int) $max_urls,
			'status'           => 'running',
			'discovered_queue' => $discovered,
			'total_discovered' => count( $discovered ),
			'scanned_urls'     => array(),
			'scanned_pages'    => array(),
			'current_url'      => ! empty( $discovered[0] ) ? $discovered[0] : $target_url,
			'created_at'       => current_time( 'mysql' ),
		);

		set_transient( 'belan_seo_scan_' . $scan_id, $state, self::TRANSIENT_EXPIRATION );
		set_transient( 'sitemetra_scan_' . $scan_id, $state, self::TRANSIENT_EXPIRATION );

		return array(
			'scan_id'          => $scan_id,
			'status'           => 'running',
			'progress'         => 5,
			'total_discovered' => count( $discovered ),
			'total_scanned'    => 0,
			'current_url'      => $state['current_url'],
		);
	}

	/**
	 * Process next batch step for an active scan session.
	 *
	 * @param string $scan_id Scan session ID.
	 * @return array Updated scan state.
	 */
	public static function process_batch( $scan_id ) {
		$state = get_transient( 'belan_seo_scan_' . $scan_id );
		if ( ! $state ) {
			$state = get_transient( 'sitemetra_scan_' . $scan_id );
		}

		if ( ! $state || 'running' !== $state['status'] ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Invalid or expired scan session ID.', 'belan-seo-site-audit' ),
			);
		}

		$queue     = $state['discovered_queue'];
		$scanned   = $state['scanned_urls'];
		$pages     = $state['scanned_pages'];
		$root_url  = $state['root_url'];
		$max_urls  = $state['max_urls'];
		$processed = 0;

		$discovery = new URL_Discovery( $root_url, $max_urls );
		foreach ( $queue as $q_url ) {
			$discovery->add_url( $q_url );
		}

		while ( ! empty( $queue ) && $processed < self::BATCH_SIZE ) {
			$current_url = array_shift( $queue );

			if ( in_array( $current_url, $scanned, true ) ) {
				continue;
			}

			// Fetch and analyze page.
			$fetch_result = Crawler::fetch_page( $current_url );
			$page_audit   = SEO_Checks::analyze( $fetch_result, $root_url );

			// Calculate individual page score.
			$page_audit['score_data'] = Score::calculate_page_score( $page_audit['checks'] );

			$pages[]   = $page_audit;
			$scanned[] = $current_url;
			$processed++;

			// Discover new internal links from scanned HTML body.
			if ( ! empty( $fetch_result['body'] ) && count( $queue ) + count( $scanned ) < $max_urls ) {
				$new_links = $discovery->extract_internal_links( $fetch_result['body'], $current_url );
				foreach ( $new_links as $new_link ) {
					if ( ! in_array( $new_link, $scanned, true ) && ! in_array( $new_link, $queue, true ) ) {
						$queue[] = $new_link;
					}
				}
			}
		}

		$state['discovered_queue'] = $queue;
		$state['total_discovered'] = count( $queue ) + count( $scanned );
		$state['scanned_urls']     = $scanned;
		$state['scanned_pages']    = $pages;
		$state['current_url']      = ! empty( $queue[0] ) ? $queue[0] : ( ! empty( $scanned ) ? end( $scanned ) : $root_url );

		$total_count  = max( 1, $state['total_discovered'] );
		$scanned_cnt  = count( $scanned );
		$progress_pct = (int) round( ( $scanned_cnt / $total_count ) * 100 );
		$progress_pct = min( 99, max( 5, $progress_pct ) );

		// Check if scan completed.
		if ( empty( $queue ) || $scanned_cnt >= $max_urls ) {
			$state['status']     = 'completed';
			$state['progress']   = 100;
			$site_score          = Score::calculate_website_score( $pages );
			$state['site_score'] = $site_score;

			// Save to scan history storage.
			History::save_scan( $scan_id, $root_url, $pages, $site_score );

			delete_transient( 'belan_seo_scan_' . $scan_id );
			delete_transient( 'sitemetra_scan_' . $scan_id );

			return array(
				'status'           => 'completed',
				'progress'         => 100,
				'total_discovered' => $state['total_discovered'],
				'total_scanned'    => $scanned_cnt,
				'current_url'      => $state['current_url'],
				'scan_id'          => $scan_id,
				'root_url'         => $root_url,
				'report'           => array(
					'root_url'         => $root_url,
					'scan_date'        => current_time( 'F j, Y, g:i a' ),
					'site_score'       => $site_score,
					'scanned_pages'    => $pages,
					'total_discovered' => $state['total_discovered'],
				),
			);
		}

		set_transient( 'belan_seo_scan_' . $scan_id, $state, self::TRANSIENT_EXPIRATION );
		set_transient( 'sitemetra_scan_' . $scan_id, $state, self::TRANSIENT_EXPIRATION );

		return array(
			'status'           => 'running',
			'progress'         => $progress_pct,
			'total_discovered' => $state['total_discovered'],
			'total_scanned'    => $scanned_cnt,
			'current_url'      => $state['current_url'],
			'scan_id'          => $scan_id,
		);
	}

	/**
	 * Cancel an active scan session.
	 *
	 * @param string $scan_id Scan session ID.
	 * @return bool True if cancelled.
	 */
	public static function cancel_scan( $scan_id ) {
		delete_transient( 'belan_seo_scan_' . $scan_id );
		delete_transient( 'sitemetra_scan_' . $scan_id );
		return true;
	}
}
