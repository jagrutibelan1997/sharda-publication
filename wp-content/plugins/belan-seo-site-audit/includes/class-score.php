<?php
/**
 * Score calculation and website recommendation generator.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Score
 */
class Score {

	/**
	 * Calculate page score based on list of audit checks.
	 *
	 * @param array $checks Array of check items.
	 * @return array Array containing score (int) and status label (string).
	 */
	public static function calculate_page_score( $checks ) {
		if ( empty( $checks ) ) {
			return array(
				'score' => 0,
				'label' => __( 'Poor', 'belan-seo-site-audit' ),
				'badge' => 'fix',
			);
		}

		$total_checks = count( $checks );
		$passed       = 0;
		$warnings     = 0;
		$errors       = 0;

		foreach ( $checks as $check ) {
			if ( 'passed' === $check['status'] ) {
				$passed++;
			} elseif ( 'warning' === $check['status'] ) {
				$warnings++;
			} elseif ( 'error' === $check['status'] ) {
				$errors++;
			}
		}

		// Weightings: Passed = 1.0, Warning = 0.5, Error = 0.0.
		$raw_points = ( $passed * 1.0 ) + ( $warnings * 0.5 );
		$score      = (int) round( ( $raw_points / $total_checks ) * 100 );
		$score      = max( 0, min( 100, $score ) );

		return array(
			'score'    => $score,
			'label'    => self::get_rating_label( $score ),
			'badge'    => self::get_rating_badge( $score ),
			'passed'   => $passed,
			'warnings' => $warnings,
			'errors'   => $errors,
		);
	}

	/**
	 * Calculate overall website SEO score from array of scanned pages.
	 *
	 * @param array $scanned_pages Array of page audit results.
	 * @return array Calculated overall site score data.
	 */
	public static function calculate_website_score( $scanned_pages ) {
		if ( empty( $scanned_pages ) ) {
			return array(
				'website_score'   => 0,
				'label'           => __( 'Critical', 'belan-seo-site-audit' ),
				'badge'           => 'fix',
				'total_scanned'   => 0,
				'total_passed'    => 0,
				'total_warnings'  => 0,
				'total_errors'    => 0,
				'category_scores' => array(),
				'recommendations' => array(),
			);
		}

		$total_pages     = count( $scanned_pages );
		$sum_page_scores = 0;
		$total_passed    = 0;
		$total_warnings  = 0;
		$total_errors    = 0;

		$cat_totals = array(
			'basic'     => array( 'label' => __( 'Basic Meta SEO', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
			'headings'  => array( 'label' => __( 'Headings & Structure', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
			'content'   => array( 'label' => __( 'Content Quality', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
			'images'    => array( 'label' => __( 'Image Accessibility', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
			'links'     => array( 'label' => __( 'Internal Links', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
			'social'    => array( 'label' => __( 'Social Open Graph', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
			'technical' => array( 'label' => __( 'Technical SEO', 'belan-seo-site-audit' ), 'passed' => 0, 'total' => 0 ),
		);

		// Issue aggregation map for website recommendations.
		$issue_map = array();

		foreach ( $scanned_pages as $page ) {
			$sum_page_scores += $page['score_data']['score'];
			$total_passed    += $page['score_data']['passed'];
			$total_warnings  += $page['score_data']['warnings'];
			$total_errors    += $page['score_data']['errors'];

			foreach ( $page['checks'] as $check ) {
				$cat = isset( $check['category'] ) ? $check['category'] : 'basic';
				if ( isset( $cat_totals[ $cat ] ) ) {
					$cat_totals[ $cat ]['total']++;
					if ( 'passed' === $check['status'] ) {
						$cat_totals[ $cat ]['passed']++;
					}
				}

				// Collect non-passed checks for overall recommendations.
				if ( 'passed' !== $check['status'] ) {
					$check_id = $check['id'];
					if ( ! isset( $issue_map[ $check_id ] ) ) {
						$issue_map[ $check_id ] = array(
							'title'          => $check['title'],
							'status'         => $check['status'],
							'recommendation' => $check['recommendation'],
							'affected_urls'  => array(),
						);
					}
					$issue_map[ $check_id ]['affected_urls'][] = $page['url'];
				}
			}
		}

		$website_score = (int) round( $sum_page_scores / $total_pages );
		$website_score = max( 0, min( 100, $website_score ) );

		// Calculate percentage per category.
		$category_scores = array();
		foreach ( $cat_totals as $cat_key => $data ) {
			$percentage                      = $data['total'] > 0 ? (int) round( ( $data['passed'] / $data['total'] ) * 100 ) : 100;
			$category_scores[ $cat_key ]     = $data;
			$category_scores[ $cat_key ]['percentage'] = $percentage;
		}

		// Sort recommendations by status (errors first, then warnings) and affected URL count.
		$recommendations = array_values( $issue_map );
		usort( $recommendations, function( $a, $b ) {
			if ( $a['status'] !== $b['status'] ) {
				return 'error' === $a['status'] ? -1 : 1;
			}
			return count( $b['affected_urls'] ) - count( $a['affected_urls'] );
		} );

		return array(
			'website_score'   => $website_score,
			'label'           => self::get_rating_label( $website_score ),
			'badge'           => self::get_rating_badge( $website_score ),
			'total_scanned'   => $total_pages,
			'total_passed'    => $total_passed,
			'total_warnings'  => $total_warnings,
			'total_errors'    => $total_errors,
			'category_scores' => $category_scores,
			'recommendations' => $recommendations,
		);
	}

	/**
	 * Get rating text label from score.
	 *
	 * @param int $score Score between 0 and 100.
	 * @return string Label text.
	 */
	public static function get_rating_label( $score ) {
		if ( $score >= 90 ) {
			return __( 'Excellent', 'belan-seo-site-audit' );
		} elseif ( $score >= 75 ) {
			return __( 'Good', 'belan-seo-site-audit' );
		} elseif ( $score >= 50 ) {
			return __( 'Needs Improvement', 'belan-seo-site-audit' );
		}
		return __( 'Critical Fix Required', 'belan-seo-site-audit' );
	}

	/**
	 * Get rating badge status key from score.
	 *
	 * @param int $score Score between 0 and 100.
	 * @return string Status key (good|improve|fix).
	 */
	public static function get_rating_badge( $score ) {
		if ( $score >= 75 ) {
			return 'good';
		} elseif ( $score >= 50 ) {
			return 'improve';
		}
		return 'fix';
	}
}
