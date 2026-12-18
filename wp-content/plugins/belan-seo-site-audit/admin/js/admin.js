/**
 * Belan SEO Site Audit Admin JavaScript
 *
 * @package Belan_SEO_Site_Audit
 */

(function($) {
	'use strict';

	var vars = window.belanSeoVars || window.sitemetraVars || {};
	var currentScanId = null;
	var isScanning = false;

	$(document).ready(function() {
		initEventHandlers();
	});

	function initEventHandlers() {
		// Start Scan Form Submit
		$('#sitemetra-start-form').on('submit', function(e) {
			e.preventDefault();
			var targetUrl = $('#sitemetra-target-url').val().trim();
			var maxUrls = $('#sitemetra-max-urls').val();

			if (!targetUrl) {
				showFormError('Please enter a valid website domain URL.');
				return;
			}

			hideFormError();
			startScan(targetUrl, maxUrls);
		});

		// Cancel Active Scan
		$(document).on('click', '#sitemetra-btn-cancel-scan', function(e) {
			e.preventDefault();
			var confirmMsg = (vars.i18n && vars.i18n.confirm_cancel) ? vars.i18n.confirm_cancel : 'Are you sure you want to cancel the current scan?';
			if (confirm(confirmMsg)) {
				cancelScan();
			}
		});

		// New Scan Button
		$(document).on('click', '#sitemetra-btn-new-scan', function(e) {
			e.preventDefault();
			resetToInitialForm();
		});

		// History View Report Button
		$(document).on('click', '.btn-view-history', function(e) {
			e.preventDefault();
			var scanId = $(this).data('id');
			if (scanId) {
				loadHistoryReport(scanId);
			}
		});

		// History Re-scan Button
		$(document).on('click', '.btn-rescan-history', function(e) {
			e.preventDefault();
			var url = $(this).data('url');
			if (url) {
				$('#sitemetra-target-url').val(url);
				resetToInitialForm();
				$('#sitemetra-start-form').submit();
			}
		});

		// History Delete Button
		$(document).on('click', '.btn-delete-history', function(e) {
			e.preventDefault();
			var $btn = $(this);
			var scanId = $btn.data('id');
			var confirmMsg = (vars.i18n && vars.i18n.confirm_delete) ? vars.i18n.confirm_delete : 'Are you sure you want to delete this scan record?';
			if (scanId && confirm(confirmMsg)) {
				deleteHistory(scanId, $btn.closest('tr'));
			}
		});

		// Toggle Affected URLs in Recommendations
		$(document).on('click', '.btn-toggle-rec', function(e) {
			e.preventDefault();
			var targetId = $(this).data('target');
			$('#' + targetId).slideToggle(200);
		});

		// Toggle Expandable Page Details Row
		$(document).on('click', '.btn-view-page-details', function(e) {
			e.preventDefault();
			var targetId = $(this).data('target');
			var $targetRow = $('#' + targetId);
			$targetRow.toggle();

			var hideLabel = (vars.i18n && vars.i18n.hide_details) ? vars.i18n.hide_details : 'Hide Details';
			var viewLabel = (vars.i18n && vars.i18n.view_details) ? vars.i18n.view_details : 'View Details';

			if ($targetRow.is(':visible')) {
				$(this).text(hideLabel);
			} else {
				$(this).text(viewLabel);
			}
		});

		// Page Results Table Live Search & Filter
		$(document).on('keyup', '#sitemetra-table-search', filterPageResultsTable);
		$(document).on('change', '#sitemetra-table-status-filter', filterPageResultsTable);
	}

	function startScan(targetUrl, maxUrls) {
		$('#sitemetra-btn-scan').prop('disabled', true);
		$('#sitemetra-scan-form-card').slideUp(200);
		$('#sitemetra-results-container').hide();
		$('#sitemetra-scanning-card').slideDown(200);

		var discoveringMsg = (vars.i18n && vars.i18n.discovering) ? vars.i18n.discovering : 'Discovering website pages...';
		var analyzingMsg   = (vars.i18n && vars.i18n.analyzing) ? vars.i18n.analyzing : 'Scanning and auditing SEO checks...';
		var errorOccurred  = (vars.i18n && vars.i18n.error_occurred) ? vars.i18n.error_occurred : 'An error occurred during scanning. Please check target URL.';

		updateScanProgress(0, 0, 0, targetUrl, discoveringMsg);

		$.ajax({
			url: vars.ajax_url,
			type: 'POST',
			data: {
				action: 'belan_seo_site_audit_start_scan',
				nonce: vars.nonce,
				target_url: targetUrl,
				max_urls: maxUrls
			},
			success: function(response) {
				if (response.success) {
					currentScanId = response.data.scan_id;
					isScanning = true;
					updateScanProgress(
						response.data.progress,
						response.data.total_discovered,
						response.data.total_scanned,
						response.data.current_url,
						analyzingMsg
					);
					// Start batch scanning loop
					runBatchLoop();
				} else {
					showFormError(response.data.message || errorOccurred);
					resetToInitialForm();
				}
			},
			error: function() {
				showFormError(errorOccurred);
				resetToInitialForm();
			}
		});
	}

	function runBatchLoop() {
		if (!isScanning || !currentScanId) {
			return;
		}

		var analyzingMsg  = (vars.i18n && vars.i18n.analyzing) ? vars.i18n.analyzing : 'Scanning and auditing SEO checks...';
		var completedMsg  = (vars.i18n && vars.i18n.completed) ? vars.i18n.completed : 'Website scan completed!';
		var errorOccurred = (vars.i18n && vars.i18n.error_occurred) ? vars.i18n.error_occurred : 'An error occurred during scanning. Please check target URL.';

		$.ajax({
			url: vars.ajax_url,
			type: 'POST',
			data: {
				action: 'belan_seo_site_audit_scan_batch',
				nonce: vars.nonce,
				scan_id: currentScanId
			},
			success: function(response) {
				if (!isScanning) {
					return;
				}

				if (response.success) {
					var data = response.data;
					if (data.status === 'completed') {
						isScanning = false;
						updateScanProgress(100, data.total_discovered, data.total_scanned, data.current_url, completedMsg);
						setTimeout(function() {
							renderCompletedReport(data.report, data.scan_id, data.root_url, data.total_discovered);
						}, 400);
					} else if (data.status === 'cancelled') {
						isScanning = false;
						resetToInitialForm();
					} else {
						updateScanProgress(data.progress, data.total_discovered, data.total_scanned, data.current_url, analyzingMsg);
						// Schedule next batch step after small pause
						setTimeout(runBatchLoop, 250);
					}
				} else {
					isScanning = false;
					showFormError(response.data.message || errorOccurred);
					resetToInitialForm();
				}
			},
			error: function() {
				isScanning = false;
				showFormError(errorOccurred);
				resetToInitialForm();
			}
		});
	}

	function loadHistoryReport(scanId) {
		hideFormError();
		$('#sitemetra-scan-form-card').slideUp(200);
		$('#sitemetra-scanning-card').hide();

		var errorOccurred = (vars.i18n && vars.i18n.error_occurred) ? vars.i18n.error_occurred : 'An error occurred during scanning. Please check target URL.';

		$.ajax({
			url: vars.ajax_url,
			type: 'POST',
			data: {
				action: 'belan_seo_site_audit_get_history_report',
				nonce: vars.nonce,
				scan_id: scanId
			},
			success: function(response) {
				if (response.success) {
					var data = response.data;
					renderCompletedReport(data.report, data.scan_id, data.root_url, data.report.scanned_pages.length);
				} else {
					showFormError(response.data.message || errorOccurred);
					resetToInitialForm();
				}
			},
			error: function() {
				showFormError(errorOccurred);
				resetToInitialForm();
			}
		});
	}

	function cancelScan() {
		if (!currentScanId) {
			resetToInitialForm();
			return;
		}

		isScanning = false;
		$.ajax({
			url: vars.ajax_url,
			type: 'POST',
			data: {
				action: 'belan_seo_site_audit_cancel_scan',
				nonce: vars.nonce,
				scan_id: currentScanId
			},
			complete: function() {
				resetToInitialForm();
			}
		});
	}

	function updateScanProgress(percent, discovered, scanned, currentUrl, statusText) {
		$('#sitemetra-progress-bar-fill').css('width', percent + '%');
		$('#sitemetra-progress-percent').text(percent + '%');
		$('#sitemetra-stat-discovered').text(discovered);
		$('#sitemetra-stat-scanned').text(scanned);
		$('#sitemetra-current-url').text(currentUrl);
		if (statusText) {
			$('#sitemetra-scan-status-title').text(statusText);
		}
	}

	function renderCompletedReport(report, scanId, rootUrl, totalDiscovered) {
		$('#sitemetra-scanning-card').slideUp(200);

		// Render results template dynamically
		var reportHtml = buildReportHtml(report, scanId, rootUrl, totalDiscovered);
		$('#sitemetra-results-container').html(reportHtml).slideDown(300);

		$('html, body').animate({
			scrollTop: $('#sitemetra-results-container').offset().top - 40
		}, 300);
	}

	function buildReportHtml(report, scanId, rootUrl, totalDiscovered) {
		var siteScore = report.site_score;
		var scannedPages = report.scanned_pages;
		var scanDate = report.scan_date;
		var totalScanned = scannedPages.length;
		var discoveredCount = totalDiscovered || totalScanned;

		var pdfUrl = 'admin-post.php?action=belan_seo_site_audit_export_pdf&scan_id=' + scanId + '&_wpnonce=' + vars.nonce;
		var csvUrl = 'admin-post.php?action=belan_seo_site_audit_export_csv&scan_id=' + scanId + '&_wpnonce=' + vars.nonce;

		var strokeOffset = Math.round(377 - (377 * siteScore.website_score / 100));

		var iconPassed = '<span class="sitemetra-circle-status circle-passed"><svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#10B981"/><path d="M4 7L6 9L10 5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
		var iconWarning = '<span class="sitemetra-circle-status circle-warning"><svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#F59E0B"/><path d="M7 4V8M7 10H7.01" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg></span>';
		var iconFix = '<span class="sitemetra-circle-status circle-error"><svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="7" fill="#EF4444"/><path d="M4.5 4.5L9.5 9.5M9.5 4.5L4.5 9.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg></span>';

		// Top Actions
		var html = '<div class="sitemetra-report-topbar">';
		html += '<div class="sitemetra-report-url-info">';
		html += '<h2><span class="dashicons dashicons-admin-site-alt3"></span> <a href="' + escapeHtml(rootUrl) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(rootUrl) + '</a></h2>';
		html += '<span class="sitemetra-scan-timestamp">' + escapeHtml(scanDate) + '</span>';
		html += '</div>';
		html += '<div class="sitemetra-report-actions">';
		html += '<a href="' + pdfUrl + '" target="_blank" class="button button-secondary"><span class="dashicons dashicons-pdf"></span> Download PDF</a> ';
		html += '<a href="' + csvUrl + '" class="button button-secondary"><span class="dashicons dashicons-download"></span> Download CSV</a> ';
		html += '<a href="' + pdfUrl + '" target="_blank" class="button button-secondary"><span class="dashicons dashicons-printer"></span> Print Report</a> ';
		html += '<button id="sitemetra-btn-new-scan" class="button button-primary"><span class="dashicons dashicons-plus-alt"></span> New Scan</button>';
		html += '</div></div>';

		// Hero Score Card with Circular SVG Donut
		html += '<div class="sitemetra-card sitemetra-score-hero-card">';
		html += '<div class="sitemetra-hero-score-layout">';
		html += '<div class="sitemetra-circle-score-graphic badge-' + siteScore.badge + '">';
		html += '<svg class="sitemetra-score-svg" width="150" height="150" viewBox="0 0 150 150">';
		html += '<circle class="score-circle-bg" cx="75" cy="75" r="60" stroke="rgba(255, 255, 255, 0.1)" stroke-width="10" fill="none"></circle>';
		html += '<circle class="score-circle-progress stroke-' + siteScore.badge + '" cx="75" cy="75" r="60" stroke-width="10" stroke-linecap="round" fill="none" stroke-dasharray="377" stroke-dashoffset="' + strokeOffset + '" transform="rotate(-90 75 75)"></circle>';
		html += '</svg>';
		html += '<div class="sitemetra-score-circle-inner">';
		html += '<div class="sitemetra-score-number">' + siteScore.website_score + '</div>';
		html += '<div class="sitemetra-score-max">/ 100</div>';
		html += '<div class="sitemetra-score-rating-pill badge-' + siteScore.badge + '">' + escapeHtml(siteScore.label) + '</div>';
		html += '</div></div>';

		html += '<div class="sitemetra-kpi-summary-grid">';
		html += '<div class="sitemetra-kpi-card"><span class="kpi-number">' + totalScanned + '</span><span class="kpi-label">Pages Scanned</span></div>';
		html += '<div class="sitemetra-kpi-card kpi-passed"><span class="kpi-number">' + iconPassed + ' ' + siteScore.total_passed + '</span><span class="kpi-label">Passed Checks</span></div>';
		html += '<div class="sitemetra-kpi-card kpi-warning"><span class="kpi-number">' + iconWarning + ' ' + siteScore.total_warnings + '</span><span class="kpi-label">Warnings</span></div>';
		html += '<div class="sitemetra-kpi-card kpi-fix"><span class="kpi-number">' + iconFix + ' ' + siteScore.total_errors + '</span><span class="kpi-label">Errors</span></div>';
		html += '</div></div>';

		// Score Disclaimer & Crawl Limit Note
		html += '<div class="sitemetra-hero-footer-notes">';
		html += '<p class="sitemetra-disclaimer-note"><span class="dashicons dashicons-info"></span> Belan SEO Site Audit Score: This score is based on common SEO best practices. It is not a Google ranking score.</p>';
		if (discoveredCount > totalScanned) {
			html += '<p class="sitemetra-limit-note"><span class="dashicons dashicons-warning"></span> ' + totalScanned + ' pages scanned out of ' + discoveredCount + ' discovered. Additional pages were discovered but not scanned because the crawl limit was reached.</p>';
		}
		html += '</div>';

		// Categories
		html += '<div class="sitemetra-category-scores-section"><h4>Category Performance Breakdown</h4><div class="sitemetra-cat-grid">';
		$.each(siteScore.category_scores, function(key, info) {
			html += '<div class="sitemetra-cat-item"><div class="sitemetra-cat-header"><span>' + escapeHtml(info.label) + '</span><strong>' + info.percentage + '%</strong></div>';
			html += '<div class="sitemetra-cat-bar"><div class="sitemetra-cat-fill" style="width:' + info.percentage + '%;"></div></div></div>';
		});
		html += '</div></div></div>';

		// Recommendations
		if (siteScore.recommendations && siteScore.recommendations.length > 0) {
			html += '<div class="sitemetra-card sitemetra-recommendations-card"><div class="sitemetra-card-header"><h3><span class="dashicons dashicons-lightbulb"></span> Recommendations</h3></div>';
			html += '<div class="sitemetra-recommendations-list">';
			$.each(siteScore.recommendations, function(idx, rec) {
				var recIcon = rec.status === 'error' ? 
					'<span class="sitemetra-circle-status circle-error"><svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="9" fill="#EF4444"/><path d="M5.5 5.5L12.5 12.5M12.5 5.5L5.5 12.5" stroke="white" stroke-width="2" stroke-linecap="round"/></svg></span>' : 
					'<span class="sitemetra-circle-status circle-warning"><svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="9" fill="#F59E0B"/><path d="M9 5V10M9 13H9.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg></span>';

				html += '<div class="sitemetra-recommendation-item status-' + rec.status + '">';
				html += '<div class="sitemetra-rec-header"><div class="sitemetra-rec-title">' + recIcon;
				html += '<strong>' + rec.affected_urls.length + ' pages: ' + escapeHtml(rec.title) + '</strong></div>';
				html += '<button class="button button-small btn-toggle-rec" data-target="rec-dyn-' + idx + '">View Affected URLs</button></div>';
				html += '<div class="sitemetra-rec-desc">' + escapeHtml(rec.recommendation) + '</div>';
				html += '<div id="rec-dyn-' + idx + '" class="sitemetra-affected-urls-box"><ul class="sitemetra-urls-list">';
				$.each(rec.affected_urls, function(uIdx, affUrl) {
					html += '<li><a href="' + escapeHtml(affUrl) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(affUrl) + '</a></li>';
				});
				html += '</ul></div></div>';
			});
			html += '</div></div>';
		}

		// Page Results Table
		html += '<div class="sitemetra-card sitemetra-pages-card"><div class="sitemetra-card-header sitemetra-table-header-controls">';
		html += '<h3><span class="dashicons dashicons-admin-page"></span> Page Results</h3>';
		html += '<div class="sitemetra-table-filters">';
		html += '<input type="text" id="sitemetra-table-search" placeholder="Search URLs..." class="sitemetra-search-input" /> ';
		html += '<select id="sitemetra-table-status-filter"><option value="all">All Statuses</option><option value="good">✓ Good / Excellent</option><option value="improve">⚠ Needs Improvement</option><option value="fix">✕ Critical Fix</option></select>';
		html += '</div></div>';

		html += '<div class="sitemetra-table-wrapper"><table id="sitemetra-pages-table" class="wp-list-table widefat fixed striped">';
		html += '<thead><tr><th class="col-url">Page URL</th><th class="col-score">Score</th><th class="col-status">Status</th><th class="col-wordcount">Words</th><th class="col-actions">Details</th></tr></thead><tbody>';

		$.each(scannedPages, function(idx, page) {
			var pScore = page.score_data;
			var badge = pScore.badge;

			html += '<tr class="sitemetra-page-row" data-badge="' + badge + '" data-url="' + escapeHtml(page.url.toLowerCase()) + '">';
			html += '<td class="col-url"><a href="' + escapeHtml(page.url) + '" target="_blank" class="page-url-link">' + escapeHtml(page.url) + '</a>';
			if (page.page_title) {
				html += '<div class="page-title-sub">' + escapeHtml(page.page_title) + '</div>';
			}
			html += '</td>';
			html += '<td class="col-score"><span class="sitemetra-score-badge badge-' + badge + '">' + pScore.score + ' / 100</span></td>';
			html += '<td class="col-status">';
			if (badge === 'good') {
				html += '<span class="sitemetra-status-tag passed">' + iconPassed + ' Good</span>';
			} else if (badge === 'improve') {
				html += '<span class="sitemetra-status-tag warning">' + iconWarning + ' Improve</span>';
			} else {
				html += '<span class="sitemetra-status-tag fix">' + iconFix + ' Fix</span>';
			}
			html += '</td>';
			html += '<td class="col-wordcount">' + page.word_count + '</td>';
			html += '<td class="col-actions"><button class="button button-small btn-view-page-details" data-target="p-dyn-row-' + idx + '">View Details</button></td>';
			html += '</tr>';

			// Expandable detail row
			html += '<tr id="p-dyn-row-' + idx + '" class="sitemetra-detail-expand-row"><td colspan="5">';
			html += '<div class="sitemetra-page-detail-card"><div class="sitemetra-detail-header"><h4>Detailed SEO Audit Checks for: <code>' + escapeHtml(page.url) + '</code></h4></div>';
			html += '<div class="sitemetra-checks-grid">';
			$.each(page.checks, function(cIdx, chk) {
				var checkIconSvg = chk.status === 'passed' ? 
					'<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="8" fill="#10B981"/><path d="M4.5 8L6.8 10.3L11.5 5.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>' : 
					(chk.status === 'warning' ? 
						'<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="8" fill="#F59E0B"/><path d="M8 4.5V9M8 11.5H8.01" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>' : 
						'<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="8" fill="#EF4444"/><path d="M5 5L11 11M11 5L5 11" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>');

				html += '<div class="sitemetra-check-card status-' + chk.status + '"><div class="check-top">';
				html += '<span class="check-icon">' + checkIconSvg + '</span>';
				html += '<strong class="check-title">' + escapeHtml(chk.title) + '</strong>';
				html += '<span class="check-value-tag">' + escapeHtml(chk.value) + '</span></div>';
				html += '<div class="check-details-text">' + escapeHtml(chk.details) + '</div>';
				if (chk.recommendation) {
					html += '<div class="check-rec-text"><strong>Recommendation:</strong> ' + escapeHtml(chk.recommendation) + '</div>';
				}
				html += '</div>';
			});
			html += '</div></div></td></tr>';
		});

		html += '</tbody></table></div></div>';

		return html;
	}

	function filterPageResultsTable() {
		var searchQuery = $('#sitemetra-table-search').val().toLowerCase().trim();
		var statusFilter = $('#sitemetra-table-status-filter').val();

		$('.sitemetra-page-row').each(function() {
			var $row = $(this);
			var urlText = $row.data('url') || '';
			var badge = $row.data('badge') || '';
			var detailRowId = $row.find('.btn-view-page-details').data('target');

			var matchesSearch = (!searchQuery || urlText.indexOf(searchQuery) !== -1);
			var matchesStatus = (statusFilter === 'all' || badge === statusFilter);

			if (matchesSearch && matchesStatus) {
				$row.show();
			} else {
				$row.hide();
				$('#' + detailRowId).hide();
			}
		});
	}

	function resetToInitialForm() {
		isScanning = false;
		currentScanId = null;
		$('#sitemetra-btn-scan').prop('disabled', false);
		$('#sitemetra-scanning-card').slideUp(200);
		$('#sitemetra-results-container').slideUp(200);
		$('#sitemetra-scan-form-card').slideDown(200);
	}

	function deleteHistory(scanId, $tr) {
		$.ajax({
			url: vars.ajax_url,
			type: 'POST',
			data: {
				action: 'belan_seo_site_audit_delete_history',
				nonce: vars.nonce,
				scan_id: scanId
			},
			success: function(response) {
				if (response.success) {
					$tr.fadeOut(300, function() {
						$(this).remove();
					});
				}
			}
		});
	}

	function showFormError(msg) {
		$('#sitemetra-scan-error').html(escapeHtml(msg)).slideDown(200);
	}

	function hideFormError() {
		$('#sitemetra-scan-error').hide().empty();
	}

	function escapeHtml(text) {
		if (!text) return '';
		return String(text)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#039;');
	}

})(jQuery);
