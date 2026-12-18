<?php
/**
 * Audit Report Dashboard View Template for Belan SEO Site Audit.
 *
 * @package Belan_SEO_Site_Audit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stroke_dashoffset = (int) round( 377 - ( 377 * (int) $site_score_data['website_score'] / 100 ) );
$total_discovered  = isset( $total_discovered ) ? (int) $total_discovered : count( $scanned_pages );
$total_scanned     = count( $scanned_pages );
?>
<!-- TOP ACTIONS BAR -->
<div class="sitemetra-report-topbar">
	<div class="sitemetra-report-url-info">
		<h2>
			<span class="dashicons dashicons-admin-site-alt3"></span>
			<a href="<?php echo esc_url( $root_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( $root_url ); ?>
			</a>
		</h2>
		<span class="sitemetra-scan-timestamp"><?php echo esc_html( $scan_date ); ?></span>
	</div>
	<div class="sitemetra-report-actions">
		<a href="<?php echo esc_url( admin_url( 'admin-post.php?action=belan_seo_site_audit_export_pdf&scan_id=' . esc_attr( $scan_id ) . '&_wpnonce=' . wp_create_nonce( 'belan_seo_site_audit_export_' . $scan_id ) ) ); ?>" target="_blank" class="button button-secondary">
			<span class="dashicons dashicons-pdf"></span>
			<?php esc_html_e( 'Download PDF', 'belan-seo-site-audit' ); ?>
		</a>
		<a href="<?php echo esc_url( admin_url( 'admin-post.php?action=belan_seo_site_audit_export_csv&scan_id=' . esc_attr( $scan_id ) . '&_wpnonce=' . wp_create_nonce( 'belan_seo_site_audit_export_' . $scan_id ) ) ); ?>" class="button button-secondary">
			<span class="dashicons dashicons-download"></span>
			<?php esc_html_e( 'Download CSV', 'belan-seo-site-audit' ); ?>
		</a>
		<a href="<?php echo esc_url( admin_url( 'admin-post.php?action=belan_seo_site_audit_export_pdf&scan_id=' . esc_attr( $scan_id ) . '&_wpnonce=' . wp_create_nonce( 'belan_seo_site_audit_export_' . $scan_id ) ) ); ?>" target="_blank" class="button button-secondary">
			<span class="dashicons dashicons-printer"></span>
			<?php esc_html_e( 'Print Report', 'belan-seo-site-audit' ); ?>
		</a>
		<button id="sitemetra-btn-new-scan" class="button button-primary">
			<span class="dashicons dashicons-plus-alt"></span>
			<?php esc_html_e( 'New Scan', 'belan-seo-site-audit' ); ?>
		</button>
	</div>
</div>

<!-- OVERALL WEBSITE SCORE HERO CARD WITH CIRCULAR GRAPHIC -->
<div class="sitemetra-card sitemetra-score-hero-card">
	<div class="sitemetra-hero-score-layout">
		
		<!-- SVG CIRCULAR PROGRESS SCORE GRAPHIC -->
		<div class="sitemetra-circle-score-graphic badge-<?php echo esc_attr( $site_score_data['badge'] ); ?>">
			<svg class="sitemetra-score-svg" width="150" height="150" viewBox="0 0 150 150">
				<circle class="score-circle-bg" cx="75" cy="75" r="60" stroke="rgba(255, 255, 255, 0.1)" stroke-width="10" fill="none"></circle>
				<circle 
					class="score-circle-progress stroke-<?php echo esc_attr( $site_score_data['badge'] ); ?>" 
					cx="75" 
					cy="75" 
					r="60" 
					stroke-width="10" 
					stroke-linecap="round" 
					fill="none" 
					stroke-dasharray="377" 
					stroke-dashoffset="<?php echo esc_attr( $stroke_dashoffset ); ?>"
					transform="rotate(-90 75 75)"
				></circle>
			</svg>
			<div class="sitemetra-score-circle-inner">
				<div class="sitemetra-score-number"><?php echo esc_html( $site_score_data['website_score'] ); ?></div>
				<div class="sitemetra-score-max">/ 100</div>
				<div class="sitemetra-score-rating-pill badge-<?php echo esc_attr( $site_score_data['badge'] ); ?>">
					<?php echo esc_html( $site_score_data['label'] ); ?>
				</div>
			</div>
		</div>

		<div class="sitemetra-kpi-summary-grid">
			<div class="sitemetra-kpi-card">
				<span class="kpi-number"><?php echo esc_html( $total_scanned ); ?></span>
				<span class="kpi-label"><?php esc_html_e( 'Pages Scanned', 'belan-seo-site-audit' ); ?></span>
			</div>
			<div class="sitemetra-kpi-card kpi-passed">
				<span class="kpi-number">
					<span class="sitemetra-circle-status circle-passed">
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#10B981"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
					<?php echo esc_html( $site_score_data['total_passed'] ); ?>
				</span>
				<span class="kpi-label"><?php esc_html_e( 'Passed Checks', 'belan-seo-site-audit' ); ?></span>
			</div>
			<div class="sitemetra-kpi-card kpi-warning">
				<span class="kpi-number">
					<span class="sitemetra-circle-status circle-warning">
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#F59E0B"/><path d="M7 4V8M7 10H7.01" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
					</span>
					<?php echo esc_html( $site_score_data['total_warnings'] ); ?>
				</span>
				<span class="kpi-label"><?php esc_html_e( 'Warnings', 'belan-seo-site-audit' ); ?></span>
			</div>
			<div class="sitemetra-kpi-card kpi-fix">
				<span class="kpi-number">
					<span class="sitemetra-circle-status circle-error">
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#EF4444"/><path d="M4.5 4.5L9.5 9.5M9.5 4.5L4.5 9.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
					</span>
					<?php echo esc_html( $site_score_data['total_errors'] ); ?>
				</span>
				<span class="kpi-label"><?php esc_html_e( 'Errors', 'belan-seo-site-audit' ); ?></span>
			</div>
		</div>
	</div>

	<!-- SCORE DISCLAIMER & CRAWL LIMIT NOTICES -->
	<div class="sitemetra-hero-footer-notes">
		<p class="sitemetra-disclaimer-note">
			<span class="dashicons dashicons-info"></span>
			<?php esc_html_e( 'Belan SEO Site Audit Score: This score is based on common SEO best practices. It is not a Google ranking score.', 'belan-seo-site-audit' ); ?>
		</p>
		<?php if ( $total_discovered > $total_scanned ) : ?>
			<p class="sitemetra-limit-note">
				<span class="dashicons dashicons-warning"></span>
				<?php
				printf(
					/* translators: 1: Scanned pages count, 2: Discovered pages count */
					esc_html__( '%1$d pages scanned out of %2$d discovered. Additional pages were discovered but not scanned because the crawl limit was reached.', 'belan-seo-site-audit' ),
					(int) $total_scanned,
					(int) $total_discovered
				);
				?>
			</p>
		<?php endif; ?>
	</div>

	<!-- CATEGORY BREAKDOWN -->
	<div class="sitemetra-category-scores-section">
		<h4><?php esc_html_e( 'Category Performance Breakdown', 'belan-seo-site-audit' ); ?></h4>
		<div class="sitemetra-cat-grid">
			<?php foreach ( $site_score_data['category_scores'] as $cat_key => $cat_info ) : ?>
				<div class="sitemetra-cat-item">
					<div class="sitemetra-cat-header">
						<span><?php echo esc_html( $cat_info['label'] ); ?></span>
						<strong><?php echo esc_html( $cat_info['percentage'] ); ?>%</strong>
					</div>
					<div class="sitemetra-cat-bar">
						<div class="sitemetra-cat-fill" style="width: <?php echo esc_attr( $cat_info['percentage'] ); ?>%;"></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- WEBSITE RECOMMENDATIONS SECTION -->
<?php if ( ! empty( $site_score_data['recommendations'] ) ) : ?>
	<div class="sitemetra-card sitemetra-recommendations-card">
		<div class="sitemetra-card-header">
			<h3>
				<span class="dashicons dashicons-lightbulb"></span>
				<?php esc_html_e( 'Website Recommendations', 'belan-seo-site-audit' ); ?>
			</h3>
		</div>
		<div class="sitemetra-recommendations-list">
			<?php foreach ( $site_score_data['recommendations'] as $rec_idx => $rec ) : ?>
				<div class="sitemetra-recommendation-item status-<?php echo esc_attr( $rec['status'] ); ?>">
					<div class="sitemetra-rec-header">
						<div class="sitemetra-rec-title">
							<span class="sitemetra-circle-status <?php echo 'error' === $rec['status'] ? 'circle-error' : 'circle-warning'; ?>">
								<?php if ( 'error' === $rec['status'] ) : ?>
									<svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="9" fill="#EF4444"/><path d="M5.5 5.5L12.5 12.5M12.5 5.5L5.5 12.5" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
								<?php else : ?>
									<svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="9" fill="#F59E0B"/><path d="M9 5V10M9 13H9.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
								<?php endif; ?>
							</span>
							<strong>
								<?php
								printf(
									/* translators: 1: Affected count, 2: Recommendation title */
									esc_html__( '%1$d pages: %2$s', 'belan-seo-site-audit' ),
									count( $rec['affected_urls'] ),
									esc_html( $rec['title'] )
								);
								?>
							</strong>
						</div>
						<button class="button button-small btn-toggle-rec" data-target="rec-details-<?php echo esc_attr( $rec_idx ); ?>">
							<?php esc_html_e( 'View Affected URLs', 'belan-seo-site-audit' ); ?>
						</button>
					</div>
					<div class="sitemetra-rec-desc">
						<?php echo esc_html( $rec['recommendation'] ); ?>
					</div>
					<div id="rec-details-<?php echo esc_attr( $rec_idx ); ?>" class="sitemetra-affected-urls-box">
						<ul class="sitemetra-urls-list">
							<?php foreach ( $rec['affected_urls'] as $aff_url ) : ?>
								<li>
									<a href="<?php echo esc_url( $aff_url ); ?>" target="_blank" rel="noopener noreferrer">
										<?php echo esc_html( $aff_url ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
<?php endif; ?>

<!-- PAGE RESULTS TABLE CARD -->
<div class="sitemetra-card sitemetra-pages-card">
	<div class="sitemetra-card-header sitemetra-table-header-controls">
		<h3>
			<span class="dashicons dashicons-admin-page"></span>
			<?php esc_html_e( 'Page Results', 'belan-seo-site-audit' ); ?>
		</h3>
		
		<div class="sitemetra-table-filters">
			<input type="text" id="sitemetra-table-search" placeholder="<?php esc_attr_e( 'Search URLs...', 'belan-seo-site-audit' ); ?>" class="sitemetra-search-input" />
			<select id="sitemetra-table-status-filter">
				<option value="all"><?php esc_html_e( 'All Statuses', 'belan-seo-site-audit' ); ?></option>
				<option value="good"><?php esc_html_e( '✓ Good / Excellent', 'belan-seo-site-audit' ); ?></option>
				<option value="improve"><?php esc_html_e( '⚠ Needs Improvement', 'belan-seo-site-audit' ); ?></option>
				<option value="fix"><?php esc_html_e( '✕ Critical Fix', 'belan-seo-site-audit' ); ?></option>
			</select>
		</div>
	</div>

	<div class="sitemetra-table-wrapper">
		<table id="sitemetra-pages-table" class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th class="col-url"><?php esc_html_e( 'Page URL', 'belan-seo-site-audit' ); ?></th>
					<th class="col-score"><?php esc_html_e( 'Score', 'belan-seo-site-audit' ); ?></th>
					<th class="col-status"><?php esc_html_e( 'Status', 'belan-seo-site-audit' ); ?></th>
					<th class="col-wordcount"><?php esc_html_e( 'Words', 'belan-seo-site-audit' ); ?></th>
					<th class="col-actions"><?php esc_html_e( 'Details', 'belan-seo-site-audit' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $scanned_pages as $p_idx => $page ) : 
					$p_score = $page['score_data'];
					$badge   = $p_score['badge'];
				?>
					<tr class="sitemetra-page-row" data-badge="<?php echo esc_attr( $badge ); ?>" data-url="<?php echo esc_attr( strtolower( $page['url'] ) ); ?>">
						<td class="col-url">
							<a href="<?php echo esc_url( $page['url'] ); ?>" target="_blank" class="page-url-link" rel="noopener noreferrer">
								<?php echo esc_html( $page['url'] ); ?>
							</a>
							<?php if ( ! empty( $page['page_title'] ) ) : ?>
								<div class="page-title-sub"><?php echo esc_html( $page['page_title'] ); ?></div>
							<?php endif; ?>
						</td>
						<td class="col-score">
							<span class="sitemetra-score-badge badge-<?php echo esc_attr( $badge ); ?>">
								<?php echo esc_html( $p_score['score'] ); ?> / 100
							</span>
						</td>
						<td class="col-status">
							<?php if ( 'good' === $badge ) : ?>
								<span class="sitemetra-status-tag passed">
									<svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#16A34A"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<?php esc_html_e( 'Good', 'belan-seo-site-audit' ); ?>
								</span>
							<?php elseif ( 'improve' === $badge ) : ?>
								<span class="sitemetra-status-tag warning">
									<svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#D97706"/><path d="M7 4V8M7 10H7.01" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
									<?php esc_html_e( 'Improve', 'belan-seo-site-audit' ); ?>
								</span>
							<?php else : ?>
								<span class="sitemetra-status-tag fix">
									<svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#DC2626"/><path d="M4.5 4.5L9.5 9.5M9.5 4.5L4.5 9.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
									<?php esc_html_e( 'Fix', 'belan-seo-site-audit' ); ?>
								</span>
							<?php endif; ?>
						</td>
						<td class="col-wordcount">
							<?php echo esc_html( $page['word_count'] ); ?>
						</td>
						<td class="col-actions">
							<button class="button button-small btn-view-page-details" data-target="page-detail-row-<?php echo esc_attr( $p_idx ); ?>">
								<?php esc_html_e( 'View Details', 'belan-seo-site-audit' ); ?>
							</button>
						</td>
					</tr>
					<!-- EXPANDABLE PAGE DETAIL ROW -->
					<tr id="page-detail-row-<?php echo esc_attr( $p_idx ); ?>" class="sitemetra-detail-expand-row">
						<td colspan="5">
							<div class="sitemetra-page-detail-card">
								<div class="sitemetra-detail-header">
									<h4><?php esc_html_e( 'Detailed SEO Audit Checks for:', 'belan-seo-site-audit' ); ?> <code><?php echo esc_html( $page['url'] ); ?></code></h4>
								</div>
								
								<div class="sitemetra-checks-grid">
									<?php foreach ( $page['checks'] as $chk ) : ?>
										<div class="sitemetra-check-card status-<?php echo esc_attr( $chk['status'] ); ?>">
											<div class="check-top">
												<span class="check-icon">
													<?php if ( 'passed' === $chk['status'] ) : ?>
														<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="8" fill="#10B981"/><path d="M4.5 8L6.8 10.3L11.5 5.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
													<?php elseif ( 'warning' === $chk['status'] ) : ?>
														<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="8" fill="#F59E0B"/><path d="M8 4.5V9M8 11.5H8.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
													<?php else : ?>
														<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="8" fill="#EF4444"/><path d="M5 5L11 11M11 5L5 11" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
													<?php endif; ?>
												</span>
												<strong class="check-title"><?php echo esc_html( $chk['title'] ); ?></strong>
												<span class="check-value-tag"><?php echo esc_html( $chk['value'] ); ?></span>
											</div>
											<div class="check-details-text">
												<?php echo esc_html( $chk['details'] ); ?>
											</div>
											<?php if ( ! empty( $chk['recommendation'] ) ) : ?>
												<div class="check-rec-text">
													<strong><?php esc_html_e( 'Recommendation:', 'belan-seo-site-audit' ); ?></strong> <?php echo esc_html( $chk['recommendation'] ); ?>
												</div>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
