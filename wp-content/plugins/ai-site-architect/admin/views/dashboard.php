<?php
/**
 * AI Site Architect - Main Admin Studio View
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="aisa-app-root" class="aisa-app">
	<!-- Top App Header -->
	<header class="aisa-header">
		<div class="aisa-header-left">
			<div class="aisa-brand">
				<div class="aisa-brand-icon">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
					</svg>
				</div>
				<div class="aisa-brand-text">
					<div class="aisa-brand-title-wrap">
						<span class="aisa-brand-title">AI Site Architect</span>
						<span class="aisa-brand-tag">v2.0 PRO</span>
					</div>
					<span class="aisa-brand-subtitle"><?php esc_html_e( 'Autonomous Block Theme Studio', 'ai-site-architect' ); ?></span>
				</div>
			</div>

			<!-- Project Switcher -->
			<div class="aisa-project-dropdown-wrap">
				<div class="aisa-project-select-container">
					<svg class="aisa-select-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
					<select id="aisa-project-select" class="aisa-select-project" title="<?php esc_attr_e( 'Select Project', 'ai-site-architect' ); ?>">
						<option value=""><?php esc_html_e( '-- Select or Create Website --', 'ai-site-architect' ); ?></option>
					</select>
				</div>
				<button type="button" id="aisa-btn-new-project" class="aisa-btn aisa-btn-ghost aisa-btn-sm" title="<?php esc_attr_e( 'Start New Website', 'ai-site-architect' ); ?>">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
					<span><?php esc_html_e( 'New Site', 'ai-site-architect' ); ?></span>
				</button>
			</div>
		</div>

		<!-- Main Navigation Tabs -->
		<nav class="aisa-nav-tabs">
			<button type="button" class="aisa-tab-btn active" data-tab="workspace">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M14 9h5"/><path d="M14 15h5"/></svg>
				<span><?php esc_html_e( 'Workspace', 'ai-site-architect' ); ?></span>
			</button>
			<button type="button" class="aisa-tab-btn" data-tab="themes">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
				<span><?php esc_html_e( 'Themes', 'ai-site-architect' ); ?></span>
			</button>
			<button type="button" class="aisa-tab-btn" data-tab="pages">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
				<span><?php esc_html_e( 'Pages', 'ai-site-architect' ); ?></span>
			</button>
			<button type="button" class="aisa-tab-btn" data-tab="revisions">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
				<span><?php esc_html_e( 'Revisions', 'ai-site-architect' ); ?></span>
				<span id="aisa-revisions-count-badge" class="aisa-badge-pill" style="display:none;">0</span>
			</button>
			<button type="button" class="aisa-tab-btn" data-tab="settings">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
				<span><?php esc_html_e( 'Settings', 'ai-site-architect' ); ?></span>
			</button>
		</nav>

		<!-- Header Actions -->
		<div class="aisa-header-right">
			<div id="aisa-theme-status-indicator" class="aisa-status-pill aisa-status-draft" title="<?php esc_attr_e( 'Staging status of current active project', 'ai-site-architect' ); ?>">
				<span class="aisa-pulse-dot"></span>
				<span id="aisa-theme-status-text"><?php esc_html_e( 'No Theme Selected', 'ai-site-architect' ); ?></span>
			</div>
			<button type="button" id="aisa-btn-export-zip" class="aisa-btn aisa-btn-outline" disabled title="<?php esc_attr_e( 'Download installable theme ZIP', 'ai-site-architect' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
				<span><?php esc_html_e( 'Export ZIP', 'ai-site-architect' ); ?></span>
			</button>
			<button type="button" id="aisa-btn-publish" class="aisa-btn aisa-btn-success" disabled title="<?php esc_attr_e( 'Activate this theme on your live WordPress site', 'ai-site-architect' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"/></svg>
				<span><?php esc_html_e( 'Publish Live', 'ai-site-architect' ); ?></span>
			</button>
		</div>
	</header>

	<!-- Main Body Layout -->
	<main class="aisa-main">
		<!-- TAB 1: AI WORKSPACE -->
		<section id="aisa-tab-workspace" class="aisa-tab-content active">
			<div class="aisa-workspace-layout">
				<!-- Left Sidebar: AI Copilot & Generation Panel -->
				<aside class="aisa-copilot-panel">
					<!-- Active AI Engine Header Bar -->
					<div class="aisa-copilot-header">
						<div class="aisa-engine-indicator" id="aisa-active-engine-badge" title="<?php esc_attr_e( 'Active AI intelligence provider', 'ai-site-architect' ); ?>">
							<span class="aisa-engine-dot"></span>
							<span class="aisa-engine-label"><?php esc_html_e( 'Engine: Built-in Intelligent Rules (Offline)', 'ai-site-architect' ); ?></span>
						</div>
						<button type="button" class="aisa-btn-text-link" onclick="document.querySelector('[data-tab=settings]').click();" title="<?php esc_attr_e( 'Configure AI providers', 'ai-site-architect' ); ?>">
							<?php esc_html_e( 'Configure', 'ai-site-architect' ); ?> &rarr;
						</button>
					</div>

					<!-- Active Section Context Bar (when user selects element in preview) -->
					<div id="aisa-selection-banner" class="aisa-selection-banner" style="display:none;">
						<div class="aisa-selection-info">
							<span class="aisa-target-crosshair">🎯</span>
							<div class="aisa-target-meta">
								<span class="aisa-target-label"><?php esc_html_e( 'Targeted Section:', 'ai-site-architect' ); ?></span>
								<strong id="aisa-selected-section-name">Hero</strong>
							</div>
						</div>
						<div class="aisa-selection-actions">
							<button type="button" id="aisa-btn-clear-selection" class="aisa-btn-icon-sm" title="<?php esc_attr_e( 'Deselect section', 'ai-site-architect' ); ?>">&times; <?php esc_html_e( 'Clear', 'ai-site-architect' ); ?></button>
						</div>
					</div>

					<!-- Chat & Event History -->
					<div class="aisa-chat-container">
						<div id="aisa-chat-messages" class="aisa-messages-list">
							<!-- Welcome Empty State -->
							<div class="aisa-message aisa-message-assistant aisa-welcome-card">
								<div class="aisa-welcome-header">
									<div class="aisa-welcome-icon">⚡</div>
									<div>
										<h3><?php esc_html_e( 'Welcome to AI Site Architect', 'ai-site-architect' ); ?></h3>
										<p><?php esc_html_e( 'Describe your dream website in plain English. I will generate a complete WordPress Block Theme, configure design tokens, and stage it in a live isolated sandbox.', 'ai-site-architect' ); ?></p>
									</div>
								</div>
								
								<div class="aisa-starter-templates-header">
									<span><?php esc_html_e( 'Quick Starter Templates', 'ai-site-architect' ); ?></span>
								</div>

								<div class="aisa-quick-prompts">
									<button type="button" class="aisa-quick-prompt" data-prompt="Create a modern, premium website for a digital marketing agency with a dark theme, animated hero section, services, portfolio, testimonials, pricing, and contact form.">
										<div class="aisa-qp-icon">🚀</div>
										<div class="aisa-qp-content">
											<strong><?php esc_html_e( 'Digital Agency', 'ai-site-architect' ); ?></strong>
											<span><?php esc_html_e( 'Dark aesthetic, services, pricing, client testimonials, portfolio', 'ai-site-architect' ); ?></span>
										</div>
									</button>
									<button type="button" class="aisa-quick-prompt" data-prompt="Build an elegant luxury restaurant & culinary bistro website with an opulent gold and dark aesthetic, interactive food menu, reservations section, chef story, and testimonials.">
										<div class="aisa-qp-icon">🍷</div>
										<div class="aisa-qp-content">
											<strong><?php esc_html_e( 'Luxury Restaurant', 'ai-site-architect' ); ?></strong>
											<span><?php esc_html_e( 'Gold & noir theme, seasonal menu, chef bio, reservations', 'ai-site-architect' ); ?></span>
										</div>
									</button>
									<button type="button" class="aisa-quick-prompt" data-prompt="Design a high-converting SaaS tech startup landing page with cyan glow accents, live product metrics, features grid, pricing tier comparisons, and testimonials.">
										<div class="aisa-qp-icon">💻</div>
										<div class="aisa-qp-content">
											<strong><?php esc_html_e( 'Modern SaaS Platform', 'ai-site-architect' ); ?></strong>
											<span><?php esc_html_e( 'Cyan accents, interactive metrics, feature cards, pricing table', 'ai-site-architect' ); ?></span>
										</div>
									</button>
									<button type="button" class="aisa-quick-prompt" data-prompt="Craft a minimal creative design studio portfolio with clean typography, full-width case study grid, client logos, about section, and contact call-to-action.">
										<div class="aisa-qp-icon">🎨</div>
										<div class="aisa-qp-content">
											<strong><?php esc_html_e( 'Creative Portfolio', 'ai-site-architect' ); ?></strong>
											<span><?php esc_html_e( 'Minimalist grid, work showcase, case studies, contact form', 'ai-site-architect' ); ?></span>
										</div>
									</button>
								</div>
							</div>
						</div>

						<!-- Progress & Staged Generation Indicator -->
						<div id="aisa-generation-progress" class="aisa-progress-box" style="display:none;">
							<div class="aisa-progress-header">
								<div class="aisa-progress-title-wrap">
									<div class="aisa-spinner aisa-spinner-sm"></div>
									<span id="aisa-progress-status"><?php esc_html_e( 'Analyzing Prompt & Planning Architecture...', 'ai-site-architect' ); ?></span>
								</div>
								<span id="aisa-progress-pct">0%</span>
							</div>
							<div class="aisa-progress-bar-bg">
								<div id="aisa-progress-bar-fill" class="aisa-progress-bar-fill" style="width: 0%;"></div>
							</div>
							<div id="aisa-progress-steps" class="aisa-progress-steps">
								<div class="aisa-step" data-step="plan">
									<span class="aisa-step-icon">1</span>
									<span><?php esc_html_e( 'Site Architecture & Palette Plan', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-step" data-step="theme">
									<span class="aisa-step-icon">2</span>
									<span><?php esc_html_e( 'theme.json & FSE Design Tokens', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-step" data-step="patterns">
									<span class="aisa-step-icon">3</span>
									<span><?php esc_html_e( 'Gutenberg Patterns & Templates', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-step" data-step="preview">
									<span class="aisa-step-icon">4</span>
									<span><?php esc_html_e( 'Live Staging Sandbox Synthesis', 'ai-site-architect' ); ?></span>
								</div>
							</div>
						</div>
					</div>

					<!-- Quick Suggestions Bar -->
					<div class="aisa-quick-suggestions-bar">
						<div class="aisa-suggestions-label"><?php esc_html_e( 'Quick edits:', 'ai-site-architect' ); ?></div>
						<div class="aisa-suggestion-chips" id="aisa-prompt-suggestions">
							<button type="button" class="aisa-chip" data-insert="Change color palette to vibrant purple and dark slate">+ Purple Accent</button>
							<button type="button" class="aisa-chip" data-insert="Add a modern pricing comparison table with 3 tiers">+ Pricing Table</button>
							<button type="button" class="aisa-chip" data-insert="Make hero section full-screen height with bold headline">+ Hero Height</button>
							<button type="button" class="aisa-chip" data-insert="Add customer reviews with star ratings and photos">+ Reviews</button>
							<button type="button" class="aisa-chip" data-insert="Add an interactive FAQ accordion section">+ FAQ Accordion</button>
						</div>
					</div>

					<!-- Prompt Input Box -->
					<div class="aisa-prompt-bar">
						<form id="aisa-prompt-form" class="aisa-prompt-form">
							<div class="aisa-input-wrapper">
								<textarea id="aisa-prompt-input" class="aisa-textarea" rows="2" placeholder="<?php esc_attr_e( 'Describe your website, or request an edit (e.g. "Add pricing section", "Make background darker", "Add contact form")...', 'ai-site-architect' ); ?>"></textarea>
								<div class="aisa-prompt-tools">
									<div class="aisa-prompt-hints">
										<span class="aisa-kbd">Enter</span> <?php esc_html_e( 'to send', 'ai-site-architect' ); ?> &bull; <span class="aisa-kbd">Shift + Enter</span> <?php esc_html_e( 'for newline', 'ai-site-architect' ); ?>
									</div>
									<div class="aisa-prompt-buttons">
										<button type="button" id="aisa-btn-undo" class="aisa-btn aisa-btn-ghost aisa-btn-sm" title="<?php esc_attr_e( 'Undo last modification', 'ai-site-architect' ); ?>">
											<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
											<span><?php esc_html_e( 'Undo', 'ai-site-architect' ); ?></span>
										</button>
										<button type="submit" id="aisa-btn-submit" class="aisa-btn aisa-btn-primary">
											<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
											<span><?php esc_html_e( 'Generate / Apply', 'ai-site-architect' ); ?></span>
										</button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</aside>

				<!-- Right Panel: Live Sandboxed Website Preview -->
				<main class="aisa-preview-panel">
					<!-- Preview Viewport Controls -->
					<div class="aisa-preview-toolbar">
						<div class="aisa-toolbar-group">
							<!-- Devices -->
							<div class="aisa-preview-devices">
								<button type="button" class="aisa-device-btn active" data-device="desktop" title="<?php esc_attr_e( 'Desktop View (100% Fluid)', 'ai-site-architect' ); ?>">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
									<span><?php esc_html_e( 'Desktop', 'ai-site-architect' ); ?></span>
								</button>
								<button type="button" class="aisa-device-btn" data-device="tablet" title="<?php esc_attr_e( 'Tablet View (768px iPad)', 'ai-site-architect' ); ?>">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
									<span><?php esc_html_e( 'Tablet', 'ai-site-architect' ); ?></span>
								</button>
								<button type="button" class="aisa-device-btn" data-device="mobile" title="<?php esc_attr_e( 'Mobile View (375px iPhone)', 'ai-site-architect' ); ?>">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
									<span><?php esc_html_e( 'Mobile', 'ai-site-architect' ); ?></span>
								</button>
							</div>

							<!-- Zoom Scale Dropdown -->
							<div class="aisa-zoom-wrap">
								<select id="aisa-preview-zoom-select" class="aisa-select-zoom" title="<?php esc_attr_e( 'Preview Zoom Scale', 'ai-site-architect' ); ?>">
									<option value="100">100%</option>
									<option value="75">75%</option>
									<option value="50">50%</option>
									<option value="fit"><?php esc_html_e( 'Fit to Screen', 'ai-site-architect' ); ?></option>
								</select>
							</div>

							<!-- Visual Inspector Mode Toggle -->
							<button type="button" id="aisa-btn-toggle-inspect" class="aisa-btn-toolbar-toggle" title="<?php esc_attr_e( 'Click any section in the preview to target it in the AI chat', 'ai-site-architect' ); ?>">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="22" y1="12" x2="18" y2="12"/><line x1="6" y1="12" x2="2" y2="12"/><line x1="12" y1="6" x2="12" y2="2"/><line x1="12" y1="22" x2="12" y2="18"/></svg>
								<span><?php esc_html_e( 'Select Section', 'ai-site-architect' ); ?></span>
							</button>

							<!-- Color Palette & Hex Customizer Toggle -->
							<button type="button" id="aisa-btn-toggle-colors" class="aisa-btn-toolbar-toggle" title="<?php esc_attr_e( 'Customize theme color palette with live hex pickers', 'ai-site-architect' ); ?>">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.563-2.512 5.563-5.563C21.999 6.22 17.5 2 12 2z"/></svg>
								<span><?php esc_html_e( 'Palette', 'ai-site-architect' ); ?></span>
								<span class="aisa-color-dot-indicator" id="aisa-toolbar-accent-dot"></span>
							</button>
						</div>

						<div class="aisa-toolbar-group">
							<!-- Sandbox Safety Shield Badge -->
							<div class="aisa-sandbox-safety-badge" title="<?php esc_attr_e( 'Preview runs inside an isolated staging environment. Your live website remains completely untouched.', 'ai-site-architect' ); ?>">
								<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
								<span><?php esc_html_e( 'Sandbox Staging Safe', 'ai-site-architect' ); ?></span>
							</div>

							<!-- Page Selector for Preview -->
							<div class="aisa-preview-nav">
								<label for="aisa-preview-page-select" class="screen-reader-text"><?php esc_html_e( 'Preview Page', 'ai-site-architect' ); ?></label>
								<select id="aisa-preview-page-select" class="aisa-select-page">
									<option value="front-page"><?php esc_html_e( 'Homepage (front-page.html)', 'ai-site-architect' ); ?></option>
									<option value="single"><?php esc_html_e( 'Single Article (single.html)', 'ai-site-architect' ); ?></option>
									<option value="index"><?php esc_html_e( 'Articles Archive (index.html)', 'ai-site-architect' ); ?></option>
								</select>
							</div>

							<!-- Refresh, Copy URL & External Preview -->
							<div class="aisa-preview-actions">
								<button type="button" id="aisa-btn-copy-preview" class="aisa-btn-icon" title="<?php esc_attr_e( 'Copy sandbox preview link', 'ai-site-architect' ); ?>">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
								</button>
								<button type="button" id="aisa-btn-refresh-preview" class="aisa-btn-icon" title="<?php esc_attr_e( 'Refresh Preview', 'ai-site-architect' ); ?>">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
								</button>
								<a id="aisa-btn-open-preview" href="#" target="_blank" rel="noopener noreferrer" class="aisa-btn-icon" title="<?php esc_attr_e( 'Open preview in new tab', 'ai-site-architect' ); ?>">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
								</a>
							</div>
						</div>
					</div>

					<!-- Live Color Customizer Flyout Panel -->
					<div id="aisa-color-customizer-panel" class="aisa-color-flyout" style="display:none;">
						<div class="aisa-color-flyout-header">
							<div class="aisa-color-flyout-title">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.563-2.512 5.563-5.563C21.999 6.22 17.5 2 12 2z"/></svg>
								<strong><?php esc_html_e( 'Theme Color Studio', 'ai-site-architect' ); ?></strong>
								<span class="aisa-badge-tag"><?php esc_html_e( 'Live Hex Editor', 'ai-site-architect' ); ?></span>
							</div>
							<div class="aisa-color-flyout-actions">
								<button type="button" id="aisa-btn-close-colors" class="aisa-btn-icon-sm" title="<?php esc_attr_e( 'Close', 'ai-site-architect' ); ?>">&times;</button>
							</div>
						</div>

						<!-- Quick Preset Themes -->
						<div class="aisa-color-presets-row">
							<span class="aisa-color-presets-label"><?php esc_html_e( 'Curated Presets:', 'ai-site-architect' ); ?></span>
							<div class="aisa-color-preset-pills">
								<button type="button" class="aisa-preset-pill active" data-preset="indigo" title="<?php esc_attr_e( 'Cyberpunk Indigo & Slate Dark', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#6366f1"></span><span style="background:#0f172a"></span></span>
									<span>Indigo</span>
								</button>
								<button type="button" class="aisa-preset-pill" data-preset="emerald" title="<?php esc_attr_e( 'Neon Emerald & Forest Dark', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#10b981"></span><span style="background:#022c22"></span></span>
									<span>Emerald</span>
								</button>
								<button type="button" class="aisa-preset-pill" data-preset="amber" title="<?php esc_attr_e( 'Sunset Amber & Obsidian Dark', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#f97316"></span><span style="background:#18181b"></span></span>
									<span>Sunset</span>
								</button>
								<button type="button" class="aisa-preset-pill" data-preset="purple" title="<?php esc_attr_e( 'Royal Violet & Midnight Dark', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#a855f7"></span><span style="background:#1e1b4b"></span></span>
									<span>Violet</span>
								</button>
								<button type="button" class="aisa-preset-pill" data-preset="rose" title="<?php esc_attr_e( 'Velvet Rose & Deep Slate', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#f43f5e"></span><span style="background:#1c1917"></span></span>
									<span>Rose</span>
								</button>
								<button type="button" class="aisa-preset-pill" data-preset="cyan" title="<?php esc_attr_e( 'Electric Cyan & Deep Navy', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#06b6d4"></span><span style="background:#082f49"></span></span>
									<span>Cyan</span>
								</button>
								<button type="button" class="aisa-preset-pill" data-preset="light" title="<?php esc_attr_e( 'Clean Minimalist White', 'ai-site-architect' ); ?>">
									<span class="aisa-swatch-pair"><span style="background:#2563eb"></span><span style="background:#ffffff"></span></span>
									<span>Clean Light</span>
								</button>
							</div>
						</div>

						<!-- Color Tokens Grid -->
						<div class="aisa-color-grid">
							<!-- Accent -->
							<div class="aisa-color-item" data-token="accent">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-accent"><?php esc_html_e( 'Accent Color', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Buttons, links, highlights', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-accent" class="aisa-color-picker" value="#6366f1" title="<?php esc_attr_e( 'Pick accent color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-accent" class="aisa-hex-input" maxlength="7" value="#6366F1" placeholder="#6366F1" spellcheck="false">
								</div>
							</div>

							<!-- Primary -->
							<div class="aisa-color-item" data-token="primary">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-primary"><?php esc_html_e( 'Primary / Brand', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Headings & brand marks', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-primary" class="aisa-color-picker" value="#f8fafc" title="<?php esc_attr_e( 'Pick primary color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-primary" class="aisa-hex-input" maxlength="7" value="#F8FAFC" placeholder="#F8FAFC" spellcheck="false">
								</div>
							</div>

							<!-- Background -->
							<div class="aisa-color-item" data-token="background">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-background"><?php esc_html_e( 'Background', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Main canvas body background', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-background" class="aisa-color-picker" value="#0f172a" title="<?php esc_attr_e( 'Pick background color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-background" class="aisa-hex-input" maxlength="7" value="#0F172A" placeholder="#0F172A" spellcheck="false">
								</div>
							</div>

							<!-- Surface -->
							<div class="aisa-color-item" data-token="surface">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-surface"><?php esc_html_e( 'Surface Cards', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Cards, navigation, footers', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-surface" class="aisa-color-picker" value="#1e293b" title="<?php esc_attr_e( 'Pick surface color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-surface" class="aisa-hex-input" maxlength="7" value="#1E293B" placeholder="#1E293B" spellcheck="false">
								</div>
							</div>

							<!-- Text -->
							<div class="aisa-color-item" data-token="text">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-text"><?php esc_html_e( 'Body Text', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Main body paragraphs', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-text" class="aisa-color-picker" value="#f8fafc" title="<?php esc_attr_e( 'Pick text color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-text" class="aisa-hex-input" maxlength="7" value="#F8FAFC" placeholder="#F8FAFC" spellcheck="false">
								</div>
							</div>

							<!-- Muted -->
							<div class="aisa-color-item" data-token="muted">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-muted"><?php esc_html_e( 'Muted Text', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Dates, captions, bylines', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-muted" class="aisa-color-picker" value="#94a3b8" title="<?php esc_attr_e( 'Pick muted color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-muted" class="aisa-hex-input" maxlength="7" value="#94A3B8" placeholder="#94A3B8" spellcheck="false">
								</div>
							</div>

							<!-- Border -->
							<div class="aisa-color-item" data-token="border">
								<div class="aisa-color-item-meta">
									<label for="aisa-hex-border"><?php esc_html_e( 'Border Lines', 'ai-site-architect' ); ?></label>
									<span class="aisa-token-hint"><?php esc_html_e( 'Strokes & section dividers', 'ai-site-architect' ); ?></span>
								</div>
								<div class="aisa-color-item-inputs">
									<input type="color" id="aisa-picker-border" class="aisa-color-picker" value="#334155" title="<?php esc_attr_e( 'Pick border color', 'ai-site-architect' ); ?>">
									<input type="text" id="aisa-hex-border" class="aisa-hex-input" maxlength="7" value="#334155" placeholder="#334155" spellcheck="false">
								</div>
							</div>
						</div>

						<!-- Footer Actions -->
						<div class="aisa-color-flyout-footer">
							<div class="aisa-color-status">
								<span class="aisa-live-pulse-dot"></span>
								<span><?php esc_html_e( 'Live sandbox sync &bull; 0ms latency', 'ai-site-architect' ); ?></span>
							</div>
							<div class="aisa-color-footer-buttons">
								<button type="button" id="aisa-btn-reset-colors" class="aisa-btn aisa-btn-ghost aisa-btn-sm" title="<?php esc_attr_e( 'Reset to original theme colors', 'ai-site-architect' ); ?>">
									<?php esc_html_e( 'Reset', 'ai-site-architect' ); ?>
								</button>
								<button type="button" id="aisa-btn-copy-css-vars" class="aisa-btn aisa-btn-secondary aisa-btn-sm" title="<?php esc_attr_e( 'Copy CSS :root variables', 'ai-site-architect' ); ?>">
									<?php esc_html_e( 'Copy CSS', 'ai-site-architect' ); ?>
								</button>
								<button type="button" id="aisa-btn-save-colors" class="aisa-btn aisa-btn-primary aisa-btn-sm">
									<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
									<span><?php esc_html_e( 'Save to Theme', 'ai-site-architect' ); ?></span>
								</button>
							</div>
						</div>
					</div>
					<div class="aisa-preview-stage">
						<div id="aisa-preview-frame-wrapper" class="aisa-frame-wrapper device-desktop zoom-100">
							<!-- Notch element for realistic mobile simulation -->
							<div class="aisa-device-notch" style="display:none;"></div>
							<iframe id="aisa-preview-iframe" class="aisa-preview-iframe" src="about:blank" title="<?php esc_attr_e( 'Isolated Theme Preview Sandbox', 'ai-site-architect' ); ?>"></iframe>
							
							<!-- Sandbox Loading Overlay -->
							<div id="aisa-preview-loader" class="aisa-preview-loader" style="display:none;">
								<div class="aisa-spinner"></div>
								<p><?php esc_html_e( 'Rendering Sandboxed Preview...', 'ai-site-architect' ); ?></p>
								<span class="aisa-muted" style="font-size:12px;"><?php esc_html_e( 'Compiling Gutenberg templates & theme.json variables', 'ai-site-architect' ); ?></span>
							</div>
						</div>
					</div>
				</main>
			</div>
		</section>

		<!-- TAB 2: THEME MANAGER -->
		<section id="aisa-tab-themes" class="aisa-tab-content">
			<div class="aisa-tab-inner">
				<div class="aisa-section-header">
					<div>
						<h2><?php esc_html_e( 'Theme Manager', 'ai-site-architect' ); ?></h2>
						<p><?php esc_html_e( 'Inspect, validate, activate, duplicate, and export AI-generated WordPress block themes.', 'ai-site-architect' ); ?></p>
					</div>
					<div class="aisa-section-actions">
						<button type="button" class="aisa-btn aisa-btn-primary" onclick="document.querySelector('[data-tab=workspace]').click();">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
							<span><?php esc_html_e( 'Generate New Theme', 'ai-site-architect' ); ?></span>
						</button>
					</div>
				</div>

				<!-- Search & Filter Controls -->
				<div class="aisa-filter-bar">
					<div class="aisa-search-input-wrap">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
						<input type="text" id="aisa-theme-search-input" class="aisa-search-input" placeholder="<?php esc_attr_e( 'Search themes by name or slug...', 'ai-site-architect' ); ?>">
					</div>
					<div class="aisa-filter-pills" id="aisa-theme-filters">
						<button type="button" class="aisa-filter-pill active" data-filter="all"><?php esc_html_e( 'All Themes', 'ai-site-architect' ); ?></button>
						<button type="button" class="aisa-filter-pill" data-filter="active"><?php esc_html_e( 'Active on Live Site', 'ai-site-architect' ); ?></button>
						<button type="button" class="aisa-filter-pill" data-filter="aisa"><?php esc_html_e( 'AI Generated (FSE)', 'ai-site-architect' ); ?></button>
					</div>
				</div>

				<!-- Themes Grid -->
				<div id="aisa-themes-grid" class="aisa-themes-grid">
					<!-- Dynamically rendered via app.js -->
				</div>
			</div>
		</section>

		<!-- TAB 3: PAGE MANAGER -->
		<section id="aisa-tab-pages" class="aisa-tab-content">
			<div class="aisa-tab-inner">
				<div class="aisa-section-header">
					<div>
						<h2><?php esc_html_e( 'Page Manager', 'ai-site-architect' ); ?></h2>
						<p><?php esc_html_e( 'Manage site pages, generate custom templates using AI prompts, and sync with WordPress.', 'ai-site-architect' ); ?></p>
					</div>
					<div class="aisa-section-actions">
						<button type="button" id="aisa-btn-publish-all-pages" class="aisa-btn aisa-btn-outline">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
							<span><?php esc_html_e( 'Sync All Pages to WordPress', 'ai-site-architect' ); ?></span>
						</button>
						<button type="button" id="aisa-btn-open-create-page-modal" class="aisa-btn aisa-btn-primary">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
							<span><?php esc_html_e( 'Add Page via Prompt', 'ai-site-architect' ); ?></span>
						</button>
					</div>
				</div>

				<!-- Metrics Overview Cards -->
				<div class="aisa-stats-row">
					<div class="aisa-stat-card">
						<div class="aisa-stat-num" id="aisa-stat-total-pages">0</div>
						<div class="aisa-stat-label"><?php esc_html_e( 'Total Site Pages', 'ai-site-architect' ); ?></div>
					</div>
					<div class="aisa-stat-card">
						<div class="aisa-stat-num text-success" id="aisa-stat-synced-pages">0</div>
						<div class="aisa-stat-label"><?php esc_html_e( 'Published to WordPress', 'ai-site-architect' ); ?></div>
					</div>
					<div class="aisa-stat-card">
						<div class="aisa-stat-num text-warning" id="aisa-stat-draft-pages">0</div>
						<div class="aisa-stat-label"><?php esc_html_e( 'Staged Block Templates', 'ai-site-architect' ); ?></div>
					</div>
				</div>

				<!-- Pages Table Card -->
				<div class="aisa-card">
					<div class="aisa-card-header">
						<h3><?php esc_html_e( 'Pages & Templates Directory', 'ai-site-architect' ); ?></h3>
						<div class="aisa-card-search">
							<input type="text" id="aisa-page-search-input" class="aisa-input-sm" placeholder="<?php esc_attr_e( 'Filter pages...', 'ai-site-architect' ); ?>">
						</div>
					</div>
					<div class="aisa-table-responsive">
						<table class="aisa-table" id="aisa-pages-table">
							<thead>
								<tr>
									<th><?php esc_html_e( 'Page Title', 'ai-site-architect' ); ?></th>
									<th><?php esc_html_e( 'Template File', 'ai-site-architect' ); ?></th>
									<th><?php esc_html_e( 'File Size', 'ai-site-architect' ); ?></th>
									<th><?php esc_html_e( 'WordPress Status', 'ai-site-architect' ); ?></th>
									<th><?php esc_html_e( 'Last Modified', 'ai-site-architect' ); ?></th>
									<th style="text-align:right;"><?php esc_html_e( 'Actions', 'ai-site-architect' ); ?></th>
								</tr>
							</thead>
							<tbody id="aisa-pages-tbody">
								<!-- Populated dynamically -->
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</section>

		<!-- TAB 4: REVISION HISTORY -->
		<section id="aisa-tab-revisions" class="aisa-tab-content">
			<div class="aisa-tab-inner">
				<div class="aisa-section-header">
					<div>
						<h2><?php esc_html_e( 'Revision History & Rollbacks', 'ai-site-architect' ); ?></h2>
						<p><?php esc_html_e( 'Every prompt modification is version-controlled. Inspect file diffs and restore any prior snapshot safely.', 'ai-site-architect' ); ?></p>
					</div>
				</div>

				<div class="aisa-revisions-layout">
					<div class="aisa-revisions-timeline-pane">
						<div class="aisa-pane-title">
							<span><?php esc_html_e( 'Snapshot Timeline', 'ai-site-architect' ); ?></span>
						</div>
						<div class="aisa-revisions-timeline" id="aisa-revisions-list">
							<!-- Timeline cards dynamically populated -->
						</div>
					</div>

					<div class="aisa-revisions-diff-panel">
						<div class="aisa-card">
							<div class="aisa-card-header">
								<h3 id="aisa-diff-title"><?php esc_html_e( 'Revision Inspector', 'ai-site-architect' ); ?></h3>
							</div>
							<div class="aisa-card-body" id="aisa-diff-body">
								<p class="aisa-muted"><?php esc_html_e( 'Select a revision from the timeline to inspect changed files and diff details.', 'ai-site-architect' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- TAB 5: SETTINGS -->
		<section id="aisa-tab-settings" class="aisa-tab-content">
			<div class="aisa-tab-inner">
				<div class="aisa-section-header">
					<div>
						<h2><?php esc_html_e( 'Studio Settings & AI Providers', 'ai-site-architect' ); ?></h2>
						<p><?php esc_html_e( 'Configure AI engines, API keys, local models (Ollama), and system preferences. Credentials are stored securely on your server.', 'ai-site-architect' ); ?></p>
					</div>
					<button type="button" id="aisa-btn-save-settings" class="aisa-btn aisa-btn-primary">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
						<span><?php esc_html_e( 'Save Configuration', 'ai-site-architect' ); ?></span>
					</button>
				</div>

				<form id="aisa-settings-form" class="aisa-settings-grid">
					<!-- AI Engine Provider Selection -->
					<div class="aisa-card">
						<div class="aisa-card-header">
							<h3><?php esc_html_e( 'Primary AI Intelligence Engine', 'ai-site-architect' ); ?></h3>
						</div>
						<div class="aisa-card-body">
							<!-- Hidden select for form value binding -->
							<select id="aisa-setting-provider" name="ai_provider" class="aisa-input" style="display:none;">
								<option value="builtin">builtin</option>
								<option value="openai">openai</option>
								<option value="anthropic">anthropic</option>
								<option value="gemini">gemini</option>
								<option value="ollama">ollama</option>
							</select>

							<!-- Visual Provider Selection Grid -->
							<div class="aisa-provider-cards-grid" id="aisa-provider-cards-grid">
								<div class="aisa-provider-card active" data-provider="builtin">
									<div class="aisa-pc-badge"><?php esc_html_e( 'Zero Config', 'ai-site-architect' ); ?></div>
									<div class="aisa-pc-icon">⚡</div>
									<h4><?php esc_html_e( 'Built-in Engine', 'ai-site-architect' ); ?></h4>
									<p><?php esc_html_e( 'Instant offline architecture generator. No keys needed.', 'ai-site-architect' ); ?></p>
								</div>
								<div class="aisa-provider-card" data-provider="openai">
									<div class="aisa-pc-badge">GPT-4o</div>
									<div class="aisa-pc-icon">🟢</div>
									<h4><?php esc_html_e( 'OpenAI', 'ai-site-architect' ); ?></h4>
									<p><?php esc_html_e( 'GPT-4o & GPT-4 Turbo advanced reasoning model.', 'ai-site-architect' ); ?></p>
								</div>
								<div class="aisa-provider-card" data-provider="anthropic">
									<div class="aisa-pc-badge">Claude 3.5</div>
									<div class="aisa-pc-icon">🟣</div>
									<h4><?php esc_html_e( 'Anthropic', 'ai-site-architect' ); ?></h4>
									<p><?php esc_html_e( 'Claude 3.5 Sonnet high precision coding and design.', 'ai-site-architect' ); ?></p>
								</div>
								<div class="aisa-provider-card" data-provider="gemini">
									<div class="aisa-pc-badge">Gemini 2.5</div>
									<div class="aisa-pc-icon">🔵</div>
									<h4><?php esc_html_e( 'Google Gemini', 'ai-site-architect' ); ?></h4>
									<p><?php esc_html_e( 'Gemini 2.5 Flash / Pro ultra fast context reasoning.', 'ai-site-architect' ); ?></p>
								</div>
								<div class="aisa-provider-card" data-provider="ollama">
									<div class="aisa-pc-badge">Local Offline</div>
									<div class="aisa-pc-icon">🦙</div>
									<h4><?php esc_html_e( 'Ollama Local', 'ai-site-architect' ); ?></h4>
									<p><?php esc_html_e( 'Runs completely local via Llama 3, Mistral, or CodeLlama.', 'ai-site-architect' ); ?></p>
								</div>
							</div>

							<!-- OpenAI Settings -->
							<div class="aisa-provider-section" data-provider="openai" style="display:none;">
								<div class="aisa-form-group">
									<label for="aisa-setting-openai-key"><?php esc_html_e( 'OpenAI API Key', 'ai-site-architect' ); ?></label>
									<div class="aisa-input-with-btn">
										<div class="aisa-pwd-wrapper">
											<input type="password" id="aisa-setting-openai-key" name="openai_api_key" class="aisa-input" placeholder="sk-..." autocomplete="off">
											<button type="button" class="aisa-btn-toggle-pwd" title="<?php esc_attr_e( 'Show/Hide Key', 'ai-site-architect' ); ?>">👁</button>
										</div>
										<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-test-key" data-provider="openai"><?php esc_html_e( 'Test Connection', 'ai-site-architect' ); ?></button>
									</div>
								</div>
								<div class="aisa-form-group">
									<label for="aisa-setting-openai-model"><?php esc_html_e( 'Model', 'ai-site-architect' ); ?></label>
									<select id="aisa-setting-openai-model" name="openai_model" class="aisa-input">
										<option value="gpt-4o">GPT-4o (Recommended)</option>
										<option value="gpt-4-turbo">GPT-4 Turbo</option>
										<option value="gpt-4o-mini">GPT-4o Mini</option>
									</select>
								</div>
							</div>

							<!-- Anthropic Settings -->
							<div class="aisa-provider-section" data-provider="anthropic" style="display:none;">
								<div class="aisa-form-group">
									<label for="aisa-setting-anthropic-key"><?php esc_html_e( 'Anthropic API Key', 'ai-site-architect' ); ?></label>
									<div class="aisa-input-with-btn">
										<div class="aisa-pwd-wrapper">
											<input type="password" id="aisa-setting-anthropic-key" name="anthropic_api_key" class="aisa-input" placeholder="sk-ant-..." autocomplete="off">
											<button type="button" class="aisa-btn-toggle-pwd" title="<?php esc_attr_e( 'Show/Hide Key', 'ai-site-architect' ); ?>">👁</button>
										</div>
										<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-test-key" data-provider="anthropic"><?php esc_html_e( 'Test Connection', 'ai-site-architect' ); ?></button>
									</div>
								</div>
								<div class="aisa-form-group">
									<label for="aisa-setting-anthropic-model"><?php esc_html_e( 'Model', 'ai-site-architect' ); ?></label>
									<select id="aisa-setting-anthropic-model" name="anthropic_model" class="aisa-input">
										<option value="claude-3-5-sonnet-20241022">Claude 3.5 Sonnet (Recommended)</option>
										<option value="claude-3-haiku-20240307">Claude 3 Haiku</option>
									</select>
								</div>
							</div>

							<!-- Gemini Settings -->
							<div class="aisa-provider-section" data-provider="gemini" style="display:none;">
								<div class="aisa-form-group">
									<label for="aisa-setting-gemini-key"><?php esc_html_e( 'Google Gemini API Key', 'ai-site-architect' ); ?></label>
									<div class="aisa-input-with-btn">
										<div class="aisa-pwd-wrapper">
											<input type="password" id="aisa-setting-gemini-key" name="gemini_api_key" class="aisa-input" placeholder="AIzaSy..." autocomplete="off">
											<button type="button" class="aisa-btn-toggle-pwd" title="<?php esc_attr_e( 'Show/Hide Key', 'ai-site-architect' ); ?>">👁</button>
										</div>
										<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-test-key" data-provider="gemini"><?php esc_html_e( 'Test Connection', 'ai-site-architect' ); ?></button>
									</div>
								</div>
								<div class="aisa-form-group">
									<label for="aisa-setting-gemini-model"><?php esc_html_e( 'Model', 'ai-site-architect' ); ?></label>
									<select id="aisa-setting-gemini-model" name="gemini_model" class="aisa-input">
										<option value="gemini-2.5-flash">Gemini 2.5 Flash (Ultra Fast)</option>
										<option value="gemini-2.5-pro">Gemini 2.5 Pro (Deep Reasoning)</option>
									</select>
								</div>
							</div>

							<!-- Ollama Settings -->
							<div class="aisa-provider-section" data-provider="ollama" style="display:none;">
								<div class="aisa-form-group">
									<label for="aisa-setting-ollama-endpoint"><?php esc_html_e( 'Ollama Server Endpoint', 'ai-site-architect' ); ?></label>
									<div class="aisa-input-with-btn">
										<input type="text" id="aisa-setting-ollama-endpoint" name="ollama_endpoint" class="aisa-input" value="http://localhost:11434" placeholder="http://localhost:11434">
										<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-test-key" data-provider="ollama"><?php esc_html_e( 'Test Server', 'ai-site-architect' ); ?></button>
									</div>
								</div>
								<div class="aisa-form-group">
									<label for="aisa-setting-ollama-model"><?php esc_html_e( 'Model Name', 'ai-site-architect' ); ?></label>
									<input type="text" id="aisa-setting-ollama-model" name="ollama_model" class="aisa-input" value="llama3" placeholder="llama3, mistral, codellama">
								</div>
							</div>
						</div>
					</div>

					<!-- Safety & Generation Limits -->
					<div class="aisa-card">
						<div class="aisa-card-header">
							<h3><?php esc_html_e( 'Staging & Architecture Safety', 'ai-site-architect' ); ?></h3>
						</div>
						<div class="aisa-card-body">
							<div class="aisa-form-group">
								<label><strong><?php esc_html_e( 'Production Protection Mode', 'ai-site-architect' ); ?></strong></label>
								<div class="aisa-toggle-pill active">
									<span class="aisa-pulse-dot"></span>
									<span><?php esc_html_e( 'Always Sandboxed (Never overwrites active theme without explicit approval)', 'ai-site-architect' ); ?></span>
								</div>
								<p class="aisa-field-desc"><?php esc_html_e( 'Your active public visitors will always see your live theme until you explicitly click Publish to Live Site.', 'ai-site-architect' ); ?></p>
							</div>
							<div class="aisa-form-group">
								<label for="aisa-setting-timeout"><?php esc_html_e( 'Generation HTTP Timeout (Seconds)', 'ai-site-architect' ); ?></label>
								<input type="number" id="aisa-setting-timeout" name="generation_timeout" class="aisa-input" value="120" min="30" max="300">
								<p class="aisa-field-desc"><?php esc_html_e( 'Allows complex multi-page and pattern generation pipelines to complete without timeout.', 'ai-site-architect' ); ?></p>
							</div>

							<!-- System Activity Logs -->
							<div class="aisa-form-group" style="margin-top:24px;">
								<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
									<label><strong><?php esc_html_e( 'System Activity Logs', 'ai-site-architect' ); ?></strong></label>
									<button type="button" id="aisa-btn-refresh-logs" class="aisa-btn-ghost aisa-btn-sm"><?php esc_html_e( 'Refresh Logs', 'ai-site-architect' ); ?></button>
								</div>
								<div id="aisa-system-logs" class="aisa-logs-terminal">
									<div class="aisa-log-line info"><?php esc_html_e( '[READY] AI Site Architect Studio initialized successfully.', 'ai-site-architect' ); ?></div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</section>
	</main>

	<!-- MODAL: Add Page via Prompt -->
	<div id="aisa-modal-create-page" class="aisa-modal" style="display:none;">
		<div class="aisa-modal-backdrop"></div>
		<div class="aisa-modal-dialog">
			<div class="aisa-modal-header">
				<div style="display:flex;align-items:center;gap:10px;">
					<span style="font-size:20px;">📄</span>
					<h3><?php esc_html_e( 'Add New Page via Prompt', 'ai-site-architect' ); ?></h3>
				</div>
				<button type="button" class="aisa-modal-close" data-close-modal="aisa-modal-create-page">&times;</button>
			</div>
			<form id="aisa-form-create-page" class="aisa-modal-body">
				<div class="aisa-form-group">
					<label for="aisa-input-page-title"><?php esc_html_e( 'Page Title', 'ai-site-architect' ); ?></label>
					<input type="text" id="aisa-input-page-title" class="aisa-input" placeholder="<?php esc_attr_e( 'e.g., Services, Case Studies, Pricing, About Us', 'ai-site-architect' ); ?>" required>
				</div>
				<div class="aisa-form-group">
					<label for="aisa-input-page-prompt"><?php esc_html_e( 'Content & Layout Description', 'ai-site-architect' ); ?></label>
					<textarea id="aisa-input-page-prompt" class="aisa-textarea" rows="4" placeholder="<?php esc_attr_e( 'Describe what sections, copy, and layout to include on this page...', 'ai-site-architect' ); ?>"></textarea>
				</div>
				<div class="aisa-modal-footer">
					<button type="button" class="aisa-btn aisa-btn-ghost" data-close-modal="aisa-modal-create-page"><?php esc_html_e( 'Cancel', 'ai-site-architect' ); ?></button>
					<button type="submit" id="aisa-btn-submit-create-page" class="aisa-btn aisa-btn-primary"><?php esc_html_e( 'Generate Page', 'ai-site-architect' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<!-- MODAL: Theme Plan Review & Approval -->
	<div id="aisa-modal-plan" class="aisa-modal" style="display:none;">
		<div class="aisa-modal-backdrop"></div>
		<div class="aisa-modal-dialog aisa-modal-lg">
			<div class="aisa-modal-header">
				<div style="display:flex;align-items:center;gap:12px;">
					<span style="font-size:24px;">📐</span>
					<div>
						<h3 id="aisa-plan-modal-title"><?php esc_html_e( 'Architecture Plan Generated', 'ai-site-architect' ); ?></h3>
						<p id="aisa-plan-modal-niche" class="aisa-muted" style="margin:0;font-size:12px;"></p>
					</div>
				</div>
				<button type="button" class="aisa-modal-close" data-close-modal="aisa-modal-plan">&times;</button>
			</div>
			<div class="aisa-modal-body" id="aisa-plan-modal-body">
				<!-- Dynamic plan details -->
			</div>
			<div class="aisa-modal-footer">
				<button type="button" class="aisa-btn aisa-btn-ghost" data-close-modal="aisa-modal-plan"><?php esc_html_e( 'Cancel', 'ai-site-architect' ); ?></button>
				<button type="button" id="aisa-btn-confirm-generate" class="aisa-btn aisa-btn-primary">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
					<span><?php esc_html_e( 'Approve & Build Theme Now', 'ai-site-architect' ); ?></span>
				</button>
			</div>
		</div>
	</div>

	<!-- Toast Container -->
	<div id="aisa-toast-container" class="aisa-toast-container"></div>
</div>
