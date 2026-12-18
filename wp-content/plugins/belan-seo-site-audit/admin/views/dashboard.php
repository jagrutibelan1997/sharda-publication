<?php
/**
 * Admin Dashboard View for Belan SEO Site Audit.
 *
 * @package Belan_SEO_Site_Audit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$site_default_url = home_url();
?>
<div class="wrap sitemetra-wrap">
	<!-- Plugin Header -->
	<header class="sitemetra-header">
		<div class="sitemetra-header-content">
			<div class="sitemetra-brand">
				<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
					<rect width="44" height="44" rx="12" fill="url(#brandGrad)" />
					<path d="M14 15H30M14 21H30M14 27H22" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
					<circle cx="28" cy="27" r="7" fill="#10B981"/>
					<path d="M25.5 27L27.2 28.7L30.5 25.4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					<defs>
						<linearGradient id="brandGrad" x1="0" y1="0" x2="44" y2="44" gradientUnits="userSpaceOnUse">
							<stop stop-color="#2563EB"/>
							<stop offset="1" stop-color="#1D4ED8"/>
						</linearGradient>
					</defs>
				</svg>
				<div>
					<h1><?php esc_html_e( 'Belan SEO Site Audit', 'belan-seo-site-audit' ); ?></h1>
					<p class="sitemetra-subtitle"><?php esc_html_e( 'Website SEO Audit & Checklist', 'belan-seo-site-audit' ); ?></p>
				</div>
			</div>
			<div class="sitemetra-header-badge">
				<span><?php esc_html_e( 'v1.0.0', 'belan-seo-site-audit' ); ?></span>
			</div>
		</div>
	</header>

	<!-- Main Container -->
	<div class="sitemetra-container">
		
		<!-- INITIAL HERO SCAN FORM -->
		<div id="sitemetra-scan-form-card" class="sitemetra-card sitemetra-hero-card">
			<div class="sitemetra-hero-inner">
				<h2><?php esc_html_e( 'Analyze your website\'s SEO health from a single URL', 'belan-seo-site-audit' ); ?></h2>
				<p class="sitemetra-hero-desc">
					<?php esc_html_e( 'Enter your website domain URL below. Belan SEO Site Audit automatically discovers internal pages via XML sitemaps, robots.txt directives, and link crawlers.', 'belan-seo-site-audit' ); ?>
				</p>

				<form id="sitemetra-start-form" method="post" action="">
					<div class="sitemetra-input-group">
						<div class="sitemetra-url-input-wrapper">
							<span class="dashicons dashicons-admin-links sitemetra-input-icon"></span>
							<input 
								type="url" 
								id="sitemetra-target-url" 
								name="target_url" 
								class="sitemetra-url-input" 
								value="<?php echo esc_url( $site_default_url ); ?>" 
								placeholder="https://example.com" 
								required 
							/>
						</div>
						<button type="submit" id="sitemetra-btn-scan" class="button button-primary button-hero sitemetra-submit-btn">
							<span class="dashicons dashicons-search"></span>
							<span class="btn-text"><?php esc_html_e( 'Scan Website', 'belan-seo-site-audit' ); ?></span>
						</button>
					</div>
					
					<div class="sitemetra-options-row">
						<label for="sitemetra-max-urls">
							<?php esc_html_e( 'Crawl limit:', 'belan-seo-site-audit' ); ?>
							<select id="sitemetra-max-urls" name="max_urls">
								<option value="25">25 <?php esc_html_e( 'pages (Fast)', 'belan-seo-site-audit' ); ?></option>
								<option value="50">50 <?php esc_html_e( 'pages', 'belan-seo-site-audit' ); ?></option>
								<option value="100" selected>100 <?php esc_html_e( 'pages (Standard Recommended)', 'belan-seo-site-audit' ); ?></option>
							</select>
						</label>
					</div>
				</form>

				<div class="sitemetra-features-grid">
					<div class="sitemetra-feature-item">
						<span class="sitemetra-circle-status circle-passed">
							<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#10B981"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
						<span><?php esc_html_e( 'Automatic URL discovery (Sitemaps & Robots.txt)', 'belan-seo-site-audit' ); ?></span>
					</div>
					<div class="sitemetra-feature-item">
						<span class="sitemetra-circle-status circle-passed">
							<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#10B981"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
						<span><?php esc_html_e( 'Website-wide SEO Checklist analysis', 'belan-seo-site-audit' ); ?></span>
					</div>
					<div class="sitemetra-feature-item">
						<span class="sitemetra-circle-status circle-passed">
							<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#10B981"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
						<span><?php esc_html_e( 'Downloadable PDF & CSV Client Reports', 'belan-seo-site-audit' ); ?></span>
					</div>
				</div>

				<div id="sitemetra-scan-error" class="sitemetra-notice sitemetra-notice-error"></div>
			</div>
		</div>

		<!-- LIVE SCANNING PROGRESS CARD -->
		<div id="sitemetra-scanning-card" class="sitemetra-card sitemetra-scanning-card">
			<div class="sitemetra-scanning-header">
				<div class="sitemetra-spinner-wrap">
					<span class="spinner is-active"></span>
					<h3 id="sitemetra-scan-status-title"><?php esc_html_e( 'Scanning website...', 'belan-seo-site-audit' ); ?></h3>
				</div>
				<button id="sitemetra-btn-cancel-scan" class="button button-secondary">
					<span class="dashicons dashicons-no"></span>
					<?php esc_html_e( 'Cancel Scan', 'belan-seo-site-audit' ); ?>
				</button>
			</div>

			<div class="sitemetra-progress-bar-container">
				<div id="sitemetra-progress-bar-fill" class="sitemetra-progress-bar-fill"></div>
			</div>
			<div class="sitemetra-progress-percentage-label">
				<span id="sitemetra-progress-percent">5%</span>
			</div>

			<div class="sitemetra-scan-stats-grid">
				<div class="sitemetra-stat-box">
					<span class="stat-label"><?php esc_html_e( 'Pages Discovered', 'belan-seo-site-audit' ); ?></span>
					<span id="sitemetra-stat-discovered" class="stat-value">0</span>
				</div>
				<div class="sitemetra-stat-box">
					<span class="stat-label"><?php esc_html_e( 'Pages Scanned', 'belan-seo-site-audit' ); ?></span>
					<span id="sitemetra-stat-scanned" class="stat-value">0</span>
				</div>
			</div>

			<div class="sitemetra-current-url-box">
				<span class="current-label"><?php esc_html_e( 'Current page being analyzed:', 'belan-seo-site-audit' ); ?></span>
				<code id="sitemetra-current-url">https://example.com</code>
			</div>
		</div>

		<!-- SCAN RESULTS DASHBOARD CONTAINER -->
		<div id="sitemetra-results-container" class="sitemetra-results-wrapper"></div>

		<!-- PAST SCAN HISTORY CARD -->
		<?php if ( ! empty( $history ) ) : ?>
			<div id="sitemetra-history-card" class="sitemetra-card sitemetra-history-card">
				<div class="sitemetra-card-header">
					<h3>
						<span class="dashicons dashicons-backup"></span>
						<?php esc_html_e( 'Recent Scan History', 'belan-seo-site-audit' ); ?>
					</h3>
				</div>
				<div class="sitemetra-history-table-responsive">
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Website Domain', 'belan-seo-site-audit' ); ?></th>
								<th><?php esc_html_e( 'SEO Score', 'belan-seo-site-audit' ); ?></th>
								<th><?php esc_html_e( 'Pages Scanned', 'belan-seo-site-audit' ); ?></th>
								<th><?php esc_html_e( 'Passed / Warnings / Errors', 'belan-seo-site-audit' ); ?></th>
								<th><?php esc_html_e( 'Scan Date', 'belan-seo-site-audit' ); ?></th>
								<th class="column-actions-wide"><?php esc_html_e( 'Actions', 'belan-seo-site-audit' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $history as $item ) : 
								$scan_nonce = wp_create_nonce( 'belan_seo_site_audit_export_' . $item['scan_id'] );
								$pdf_url    = admin_url( 'admin-post.php?action=belan_seo_site_audit_export_pdf&scan_id=' . esc_attr( $item['scan_id'] ) . '&_wpnonce=' . $scan_nonce );
								$csv_url    = admin_url( 'admin-post.php?action=belan_seo_site_audit_export_csv&scan_id=' . esc_attr( $item['scan_id'] ) . '&_wpnonce=' . $scan_nonce );
							?>
								<tr id="history-row-<?php echo esc_attr( $item['scan_id'] ); ?>">
									<td class="column-url">
										<strong><?php echo esc_html( $item['root_url'] ); ?></strong>
									</td>
									<td>
										<span class="sitemetra-score-badge badge-<?php echo esc_attr( $item['badge'] ); ?>">
											<?php echo esc_html( $item['website_score'] ); ?> / 100 (<?php echo esc_html( $item['label'] ); ?>)
										</span>
									</td>
									<td><?php echo esc_html( $item['total_scanned'] ); ?></td>
									<td>
										<span class="sitemetra-status-tag passed">
											<svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#16A34A"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<?php echo esc_html( $item['passed'] ); ?>
										</span>
										<span class="sitemetra-status-tag warning">
											<svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#D97706"/><path d="M7 4V8M7 10H7.01" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
											<?php echo esc_html( $item['warnings'] ); ?>
										</span>
										<span class="sitemetra-status-tag fix">
											<svg width="12" height="12" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#DC2626"/><path d="M4.5 4.5L9.5 9.5M9.5 4.5L4.5 9.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
											<?php echo esc_html( $item['errors'] ); ?>
										</span>
									</td>
									<td><?php echo esc_html( $item['date_formatted'] ); ?></td>
									<td class="column-actions-wide">
										<div class="sitemetra-history-actions-wrap">
											<button 
												class="button button-small button-primary btn-view-history" 
												data-id="<?php echo esc_attr( $item['scan_id'] ); ?>"
												title="<?php esc_attr_e( 'View Report', 'belan-seo-site-audit' ); ?>">
												<span class="dashicons dashicons-visibility"></span>
												<?php esc_html_e( 'View', 'belan-seo-site-audit' ); ?>
											</button>
											<a 
												href="<?php echo esc_url( $pdf_url ); ?>" 
												target="_blank" 
												class="button button-small btn-pdf-history"
												title="<?php esc_attr_e( 'Download PDF Report', 'belan-seo-site-audit' ); ?>">
												<span class="dashicons dashicons-pdf"></span>
												<?php esc_html_e( 'PDF', 'belan-seo-site-audit' ); ?>
											</a>
											<a 
												href="<?php echo esc_url( $csv_url ); ?>" 
												class="button button-small btn-csv-history"
												title="<?php esc_attr_e( 'Download CSV Data', 'belan-seo-site-audit' ); ?>">
												<span class="dashicons dashicons-download"></span>
												<?php esc_html_e( 'CSV', 'belan-seo-site-audit' ); ?>
											</a>
											<button 
												class="button button-small btn-rescan-history" 
												data-url="<?php echo esc_url( $item['root_url'] ); ?>"
												title="<?php esc_attr_e( 'Re-scan Website', 'belan-seo-site-audit' ); ?>">
												<span class="dashicons dashicons-update"></span>
												<?php esc_html_e( 'Re-scan', 'belan-seo-site-audit' ); ?>
											</button>
											<button 
												class="button button-small button-link-delete btn-delete-history" 
												data-id="<?php echo esc_attr( $item['scan_id'] ); ?>"
												title="<?php esc_attr_e( 'Delete Scan Record', 'belan-seo-site-audit' ); ?>">
												<span class="dashicons dashicons-trash"></span>
												<?php esc_html_e( 'Delete', 'belan-seo-site-audit' ); ?>
											</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		<?php endif; ?>

	</div>
</div>
