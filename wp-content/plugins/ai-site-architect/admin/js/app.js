/**
 * AI Site Architect - Studio SPA Controller v2.0
 *
 * Implements conversational generation, live sandbox previewing,
 * theme management, page generation, revision control, and settings.
 */

(function () {
	'use strict';

	// Global Application State
	var state = {
		config: window.aisaConfig || {},
		projects: [],
		activeProject: null,
		activeTab: 'workspace',
		currentDevice: 'desktop',
		currentZoom: '100',
		selectedSection: null,
		pendingPlan: null,
		isGenerating: false,
		themes: [],
		pages: [],
		revisions: [],
		settings: {},
		messages: [],
		colors: {
			accent: '#6366f1',
			primary: '#f8fafc',
			background: '#0f172a',
			surface: '#1e293b',
			text: '#f8fafc',
			muted: '#94a3b8',
			border: '#334155'
		},
		initialColors: null
	};

	// DOM Elements Cache
	var dom = {};

	function init() {
		cacheDom();
		loadInitialData();
		bindEvents();
		handleRouting();
		updateHeaderControls();
	}

	function cacheDom() {
		dom.app = document.getElementById('aisa-app-root');
		dom.tabs = document.querySelectorAll('.aisa-tab-btn');
		dom.tabContents = document.querySelectorAll('.aisa-tab-content');
		dom.projectSelect = document.getElementById('aisa-project-select');
		dom.btnNewProject = document.getElementById('aisa-btn-new-project');
		dom.btnPublish = document.getElementById('aisa-btn-publish');
		dom.btnExportZip = document.getElementById('aisa-btn-export-zip');
		dom.themeStatusText = document.getElementById('aisa-theme-status-text');
		dom.themeStatusIndicator = document.getElementById('aisa-theme-status-indicator');

		// Workspace
		dom.activeEngineBadge = document.getElementById('aisa-active-engine-badge');
		dom.selectionBanner = document.getElementById('aisa-selection-banner');
		dom.selectedSectionName = document.getElementById('aisa-selected-section-name');
		dom.btnClearSelection = document.getElementById('aisa-btn-clear-selection');
		dom.chatMessages = document.getElementById('aisa-chat-messages');
		dom.promptForm = document.getElementById('aisa-prompt-form');
		dom.promptInput = document.getElementById('aisa-prompt-input');
		dom.btnSubmitPrompt = document.getElementById('aisa-btn-submit');
		dom.btnUndo = document.getElementById('aisa-btn-undo');
		dom.progressBox = document.getElementById('aisa-generation-progress');
		dom.progressStatus = document.getElementById('aisa-progress-status');
		dom.progressPct = document.getElementById('aisa-progress-pct');
		dom.progressBarFill = document.getElementById('aisa-progress-bar-fill');
		dom.progressSteps = document.getElementById('aisa-progress-steps');

		// Preview
		dom.deviceButtons = document.querySelectorAll('.aisa-device-btn');
		dom.zoomSelect = document.getElementById('aisa-preview-zoom-select');
		dom.btnToggleInspect = document.getElementById('aisa-btn-toggle-inspect');
		dom.frameWrapper = document.getElementById('aisa-preview-frame-wrapper');
		dom.previewIframe = document.getElementById('aisa-preview-iframe');
		dom.previewLoader = document.getElementById('aisa-preview-loader');
		dom.previewPageSelect = document.getElementById('aisa-preview-page-select');
		dom.btnRefreshPreview = document.getElementById('aisa-btn-refresh-preview');
		dom.btnOpenPreview = document.getElementById('aisa-btn-open-preview');
		dom.btnCopyPreview = document.getElementById('aisa-btn-copy-preview');

		// Color Studio
		dom.btnToggleColors = document.getElementById('aisa-btn-toggle-colors');
		dom.colorPanel = document.getElementById('aisa-color-customizer-panel');
		dom.btnCloseColors = document.getElementById('aisa-btn-close-colors');
		dom.btnResetColors = document.getElementById('aisa-btn-reset-colors');
		dom.btnCopyCssVars = document.getElementById('aisa-btn-copy-css-vars');
		dom.btnSaveColors = document.getElementById('aisa-btn-save-colors');
		dom.toolbarAccentDot = document.getElementById('aisa-toolbar-accent-dot');
		dom.colorPresetPills = document.querySelectorAll('.aisa-preset-pill');
		dom.colorItems = document.querySelectorAll('.aisa-color-item');

		// Theme Manager
		dom.themesGrid = document.getElementById('aisa-themes-grid');
		dom.themeSearchInput = document.getElementById('aisa-theme-search-input');
		dom.themeFilterPills = document.querySelectorAll('#aisa-theme-filters .aisa-filter-pill');

		// Page Manager
		dom.pagesTbody = document.getElementById('aisa-pages-tbody');
		dom.pageSearchInput = document.getElementById('aisa-page-search-input');
		dom.btnOpenCreatePageModal = document.getElementById('aisa-btn-open-create-page-modal');
		dom.btnPublishAllPages = document.getElementById('aisa-btn-publish-all-pages');
		dom.statTotalPages = document.getElementById('aisa-stat-total-pages');
		dom.statSyncedPages = document.getElementById('aisa-stat-synced-pages');
		dom.statDraftPages = document.getElementById('aisa-stat-draft-pages');
		dom.modalCreatePage = document.getElementById('aisa-modal-create-page');
		dom.formCreatePage = document.getElementById('aisa-form-create-page');
		dom.inputPageTitle = document.getElementById('aisa-input-page-title');
		dom.inputPagePrompt = document.getElementById('aisa-input-page-prompt');

		// Revision History
		dom.revisionsList = document.getElementById('aisa-revisions-list');
		dom.revisionsCountBadge = document.getElementById('aisa-revisions-count-badge');
		dom.diffTitle = document.getElementById('aisa-diff-title');
		dom.diffBody = document.getElementById('aisa-diff-body');

		// Settings
		dom.settingsForm = document.getElementById('aisa-settings-form');
		dom.settingProvider = document.getElementById('aisa-setting-provider');
		dom.providerCards = document.querySelectorAll('.aisa-provider-card');
		dom.btnSaveSettings = document.getElementById('aisa-btn-save-settings');
		dom.btnRefreshLogs = document.getElementById('aisa-btn-refresh-logs');
		dom.systemLogs = document.getElementById('aisa-system-logs');

		// Plan Modal
		dom.modalPlan = document.getElementById('aisa-modal-plan');
		dom.planModalTitle = document.getElementById('aisa-plan-modal-title');
		dom.planModalNiche = document.getElementById('aisa-plan-modal-niche');
		dom.planModalBody = document.getElementById('aisa-plan-modal-body');
		dom.btnConfirmGenerate = document.getElementById('aisa-btn-confirm-generate');

		// Toasts
		dom.toastContainer = document.getElementById('aisa-toast-container');
	}

	function loadInitialData() {
		var init = state.config.initialState || {};
		state.projects = init.projects || [];
		state.activeProject = init.activeProject || null;
		state.themes = init.themes || [];
		state.settings = init.settings || {};
		state.messages = init.messages || [];
		state.pages = init.pages || [];
		state.revisions = init.revisions || [];

		// Populate project dropdown
		renderProjectDropdown();
		renderThemesGrid();
		renderPagesTable();
		renderRevisionsList();

		// If active project, load its chat and preview
		if (state.activeProject) {
			renderChatMessages();
			renderPageSelectOptions();
			updateRevisionsBadge();
			updateHeaderControls();
			if (state.activeProject.theme_slug) {
				fetchThemeColors(state.activeProject.theme_slug);
			}
			var previewUrl = state.activeProject.preview_url || (state.config.siteUrl + '?aisa_preview=1&theme=' + state.activeProject.theme_slug);
			if (previewUrl) {
				loadPreviewUrl(previewUrl);
			}
		} else if (state.themes && state.themes.length > 0) {
			fetchThemeColors(state.themes[0].slug);
		}

		// Pre-populate settings form
		populateSettingsForm();
	}

	function bindEvents() {
		// Tab Switching
		dom.tabs.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var tab = btn.getAttribute('data-tab');
				switchTab(tab);
			});
		});

		window.addEventListener('hashchange', handleRouting);

		// Project selection
		dom.projectSelect.addEventListener('change', function () {
			var id = parseInt(this.value, 10);
			if (id) {
				selectProject(id);
			} else {
				startNewProject();
			}
		});

		dom.btnNewProject.addEventListener('click', startNewProject);

		// Quick Prompts in Welcome Card
		dom.app.addEventListener('click', function (e) {
			var qp = e.target.closest('.aisa-quick-prompt');
			if (qp) {
				var prompt = qp.getAttribute('data-prompt');
				dom.promptInput.value = prompt;
				dom.promptForm.dispatchEvent(new Event('submit'));
			}
		});

		// Quick Suggestion Chips
		document.querySelectorAll('.aisa-chip').forEach(function (chip) {
			chip.addEventListener('click', function () {
				var insertText = chip.getAttribute('data-insert');
				if (!insertText) return;
				if (dom.promptInput.value.trim().length > 0) {
					dom.promptInput.value += ' ' + insertText;
				} else {
					dom.promptInput.value = insertText;
				}
				dom.promptInput.focus();
			});
		});

		// Prompt Submission
		dom.promptForm.addEventListener('submit', function (e) {
			e.preventDefault();
			handlePromptSubmit();
		});

		dom.promptInput.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' && !e.shiftKey) {
				e.preventDefault();
				dom.promptForm.dispatchEvent(new Event('submit'));
			}
		});

		// Undo button
		dom.btnUndo.addEventListener('click', function () {
			if (!state.activeProject) return;
			dom.promptInput.value = 'Undo last change';
			handlePromptSubmit();
		});

		// Clear section targeting
		dom.btnClearSelection.addEventListener('click', clearSelectedSection);

		// Device Switcher
		dom.deviceButtons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				dom.deviceButtons.forEach(function (b) { b.classList.remove('active'); });
				btn.classList.add('active');
				var device = btn.getAttribute('data-device');
				setDevice(device);
			});
		});

		// Zoom Scale Switcher
		if (dom.zoomSelect) {
			dom.zoomSelect.addEventListener('change', function () {
				var zoomVal = this.value;
				state.currentZoom = zoomVal;
				dom.frameWrapper.classList.remove('zoom-100', 'zoom-75', 'zoom-50', 'zoom-fit');
				dom.frameWrapper.classList.add('zoom-' + zoomVal);
			});
		}

		// Inspector Mode Toggle
		if (dom.btnToggleInspect) {
			dom.btnToggleInspect.addEventListener('click', function () {
				this.classList.toggle('active');
				var active = this.classList.contains('active');
				if (active) {
					showToast('Visual inspector active. Hover and click any section in the preview to target it.', 'info');
				}
			});
		}

		// Copy Preview Link
		if (dom.btnCopyPreview) {
			dom.btnCopyPreview.addEventListener('click', function () {
				var url = dom.previewIframe.src;
				if (!url || url === 'about:blank') {
					showToast('No active preview sandbox available to copy.', 'warning');
					return;
				}
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(url).then(function () {
						showToast('Sandbox preview URL copied to clipboard!', 'success');
					}).catch(function () {
						prompt('Sandbox Preview URL:', url);
					});
				} else {
					prompt('Sandbox Preview URL:', url);
				}
			});
		}

		// Preview Page Select
		dom.previewPageSelect.addEventListener('change', function () {
			loadPreviewForPage(this.value);
		});

		// Color Studio Toggle & Event Bindings
		if (dom.btnToggleColors) {
			dom.btnToggleColors.addEventListener('click', function () {
				toggleColorPanel();
			});
		}

		if (dom.btnCloseColors) {
			dom.btnCloseColors.addEventListener('click', function () {
				toggleColorPanel(false);
			});
		}

		if (dom.colorItems) {
			dom.colorItems.forEach(function (item) {
				var token = item.getAttribute('data-token');
				var picker = item.querySelector('.aisa-color-picker');
				var hexInput = item.querySelector('.aisa-hex-input');

				if (picker && hexInput) {
					picker.addEventListener('input', function () {
						hexInput.value = picker.value.toUpperCase();
						handleColorChanged(token, picker.value);
					});

					hexInput.addEventListener('input', function () {
						var val = hexInput.value.trim();
						if (val.length > 0 && val.charAt(0) !== '#') {
							val = '#' + val;
						}
						if (/^#([a-f0-9]{3}|[a-f0-9]{6})$/i.test(val)) {
							picker.value = val;
							handleColorChanged(token, val);
						}
					});
				}
			});
		}

		if (dom.colorPresetPills) {
			dom.colorPresetPills.forEach(function (pill) {
				pill.addEventListener('click', function () {
					var presetKey = pill.getAttribute('data-preset');
					applyColorPreset(presetKey);
				});
			});
		}

		if (dom.btnSaveColors) {
			dom.btnSaveColors.addEventListener('click', handleSaveColors);
		}

		if (dom.btnResetColors) {
			dom.btnResetColors.addEventListener('click', handleResetColors);
		}

		if (dom.btnCopyCssVars) {
			dom.btnCopyCssVars.addEventListener('click', handleCopyCssVars);
		}

		// Preview Refresh & Open
		dom.btnRefreshPreview.addEventListener('click', refreshPreview);

		// Header Actions
		dom.btnPublish.addEventListener('click', publishActiveTheme);
		dom.btnExportZip.addEventListener('click', exportActiveThemeZip);

		// Theme Search & Filter Bar
		if (dom.themeSearchInput) {
			dom.themeSearchInput.addEventListener('input', filterThemes);
		}
		if (dom.themeFilterPills) {
			dom.themeFilterPills.forEach(function (pill) {
				pill.addEventListener('click', function () {
					dom.themeFilterPills.forEach(function (p) { p.classList.remove('active'); });
					pill.classList.add('active');
					filterThemes();
				});
			});
		}

		// Page Search
		if (dom.pageSearchInput) {
			dom.pageSearchInput.addEventListener('input', filterPages);
		}

		// Modals Close
		document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var targetModalId = btn.getAttribute('data-close-modal');
				var m = document.getElementById(targetModalId);
				if (m) m.style.display = 'none';
			});
		});

		// Plan Modal Confirmation
		dom.btnConfirmGenerate.addEventListener('click', confirmAndGenerateTheme);

		// Page Creation Modal
		dom.btnOpenCreatePageModal.addEventListener('click', function () {
			if (!state.activeProject) {
				showToast('Please generate or select a website first.', 'warning');
				return;
			}
			dom.modalCreatePage.style.display = 'flex';
			dom.inputPageTitle.focus();
		});

		dom.formCreatePage.addEventListener('submit', handleCreatePage);
		dom.btnPublishAllPages.addEventListener('click', handlePublishAllPages);

		// Settings Provider Cards Grid Click
		if (dom.providerCards) {
			dom.providerCards.forEach(function (card) {
				card.addEventListener('click', function () {
					var p = card.getAttribute('data-provider');
					selectProvider(p);
				});
			});
		}

		// Settings Provider Switch Dropdown (legacy compatibility)
		if (dom.settingProvider) {
			dom.settingProvider.addEventListener('change', function () {
				selectProvider(this.value);
			});
		}

		// Password Toggle Eye Buttons
		document.querySelectorAll('.aisa-btn-toggle-pwd').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var wrapper = btn.closest('.aisa-pwd-wrapper');
				if (!wrapper) return;
				var input = wrapper.querySelector('input');
				if (!input) return;
				if (input.type === 'password') {
					input.type = 'text';
					btn.textContent = '🔒';
				} else {
					input.type = 'password';
					btn.textContent = '👁';
				}
			});
		});

		// Test Connection Buttons
		document.querySelectorAll('.aisa-btn-test-key').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var provider = btn.getAttribute('data-provider');
				testConnection(provider, btn);
			});
		});

		dom.btnSaveSettings.addEventListener('click', handleSaveSettings);
		dom.btnRefreshLogs.addEventListener('click', fetchSystemLogs);

		// PostMessage communication with Sandbox iframe
		window.addEventListener('message', function (e) {
			var data = e.data;
			if (!data || typeof data !== 'object') return;

			if (data.type === 'aisa_section_selected') {
				handleSectionSelected(data);
			} else if (data.type === 'aisa_sandbox_ready') {
				dom.previewLoader.style.display = 'none';
				if (state.colors) {
					broadcastColorsToIframe(state.colors);
				}
			} else if (data.type === 'aisa_sandbox_navigation') {
				handleSandboxLink(data.href);
			}
		});
	}

	function handleRouting() {
		var hash = window.location.hash.replace('#', '') || 'workspace';
		switchTab(hash);
	}

	function switchTab(tabId) {
		state.activeTab = tabId;
		dom.tabs.forEach(function (btn) {
			btn.classList.toggle('active', btn.getAttribute('data-tab') === tabId);
		});
		dom.tabContents.forEach(function (sec) {
			sec.classList.toggle('active', sec.id === 'aisa-tab-' + tabId);
		});
		window.location.hash = tabId;

		if (tabId === 'themes') {
			fetchThemes();
		} else if (tabId === 'pages') {
			fetchPages();
		} else if (tabId === 'revisions') {
			fetchRevisions();
		} else if (tabId === 'settings') {
			fetchSystemLogs();
		}
	}

	function setDevice(device) {
		state.currentDevice = device;
		dom.frameWrapper.className = 'aisa-frame-wrapper device-' + device + ' zoom-' + (state.currentZoom || '100');
	}

	function renderProjectDropdown() {
		dom.projectSelect.innerHTML = '<option value="">-- Start New Website --</option>';
		state.projects.forEach(function (p) {
			var opt = document.createElement('option');
			opt.value = p.id;
			opt.textContent = p.name + ' (' + p.theme_slug + ')';
			if (state.activeProject && state.activeProject.id === p.id) {
				opt.selected = true;
			}
			dom.projectSelect.appendChild(opt);
		});
	}

	function startNewProject() {
		state.activeProject = null;
		state.selectedSection = null;
		state.messages = [];
		dom.projectSelect.value = '';
		dom.selectionBanner.style.display = 'none';

		// Reset chat view to welcome card
		dom.chatMessages.innerHTML = '';
		renderWelcomeCard();

		// Blank preview iframe
		dom.previewIframe.src = 'about:blank';
		dom.btnOpenPreview.href = '#';
		dom.previewPageSelect.innerHTML = '<option value="front-page">Homepage (front-page.html)</option><option value="single">Single Article (single.html)</option><option value="index">Articles Archive (index.html)</option>';

		updateHeaderControls();
		switchTab('workspace');
	}

	function selectProject(id) {
		apiGet('/projects/' + id, function (err, res) {
			if (err || !res.success) {
				showToast('Failed to load project details.', 'error');
				return;
			}

			state.activeProject = res.project;
			state.messages = res.messages || [];
			state.pages = res.pages || [];
			state.revisions = res.revisions || [];

			renderChatMessages();
			renderPageSelectOptions();
			updateRevisionsBadge();
			updateHeaderControls();

			// Load preview URL
			if (res.preview_url) {
				loadPreviewUrl(res.preview_url);
			}

			if (res.project && res.project.theme_slug) {
				fetchThemeColors(res.project.theme_slug);
			}
		});
	}

	function renderWelcomeCard() {
		var welcome = document.createElement('div');
		welcome.className = 'aisa-message aisa-message-assistant aisa-welcome-card';
		welcome.innerHTML = '<div class="aisa-welcome-header">' +
			'<div class="aisa-welcome-icon">⚡</div>' +
			'<div>' +
			'  <h3>Welcome to AI Site Architect</h3>' +
			'  <p>Describe your dream website in plain English. I will generate a complete WordPress Block Theme, configure design tokens, and stage it in a live isolated sandbox.</p>' +
			'</div></div>' +
			'<div class="aisa-starter-templates-header"><span>Quick Starter Templates</span></div>' +
			'<div class="aisa-quick-prompts">' +
			'  <button type="button" class="aisa-quick-prompt" data-prompt="Create a modern, premium website for a digital marketing agency with a dark theme, animated hero section, services, portfolio, testimonials, pricing, and contact form.">' +
			'    <div class="aisa-qp-icon">🚀</div>' +
			'    <div class="aisa-qp-content"><strong>Digital Agency</strong><span>Dark aesthetic, services, pricing, client testimonials, portfolio</span></div>' +
			'  </button>' +
			'  <button type="button" class="aisa-quick-prompt" data-prompt="Build an elegant luxury restaurant & culinary bistro website with an opulent gold and dark aesthetic, interactive food menu, reservations section, chef story, and testimonials.">' +
			'    <div class="aisa-qp-icon">🍷</div>' +
			'    <div class="aisa-qp-content"><strong>Luxury Restaurant</strong><span>Gold & noir theme, seasonal menu, chef bio, reservations</span></div>' +
			'  </button>' +
			'  <button type="button" class="aisa-quick-prompt" data-prompt="Design a high-converting SaaS tech startup landing page with cyan glow accents, live product metrics, features grid, pricing tier comparisons, and testimonials.">' +
			'    <div class="aisa-qp-icon">💻</div>' +
			'    <div class="aisa-qp-content"><strong>Modern SaaS Platform</strong><span>Cyan accents, interactive metrics, feature cards, pricing table</span></div>' +
			'  </button>' +
			'  <button type="button" class="aisa-quick-prompt" data-prompt="Craft a minimal creative design studio portfolio with clean typography, full-width case study grid, client logos, about section, and contact call-to-action.">' +
			'    <div class="aisa-qp-icon">🎨</div>' +
			'    <div class="aisa-qp-content"><strong>Creative Portfolio</strong><span>Minimalist grid, work showcase, case studies, contact form</span></div>' +
			'  </button>' +
			'</div>';
		dom.chatMessages.appendChild(welcome);
	}

	function renderChatMessages() {
		dom.chatMessages.innerHTML = '';
		if (state.messages.length === 0) {
			renderWelcomeCard();
			return;
		}

		state.messages.forEach(function (m) {
			appendMessageBubble(m.role, m.content);
		});

		scrollChatToBottom();
	}

	function appendMessageBubble(role, content) {
		var wrap = document.createElement('div');
		wrap.className = 'aisa-message aisa-message-' + role;

		var inner = document.createElement('div');
		inner.className = 'aisa-message-content';

		// Markdown formatting: bold, italics, code
		var formatted = escapeHtml(content)
			.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
			.replace(/\*(.*?)\*/g, '<em>$1</em>')
			.replace(/`(.*?)`/g, '<code>$1</code>')
			.replace(/\n/g, '<br>');

		inner.innerHTML = formatted;
		wrap.appendChild(inner);
		dom.chatMessages.appendChild(wrap);
		scrollChatToBottom();
	}

	function scrollChatToBottom() {
		dom.chatMessages.scrollTop = dom.chatMessages.scrollHeight;
	}

	function updateHeaderControls() {
		if (state.activeProject) {
			var isCurrentTheme = (state.activeProject.theme_slug === state.config.activeTheme);

			if (isCurrentTheme) {
				dom.themeStatusIndicator.className = 'aisa-status-pill aisa-status-active';
				dom.themeStatusIndicator.title = 'Live production theme: ' + state.activeProject.theme_slug;
				dom.themeStatusText.textContent = 'Live on Site';
				dom.btnPublish.disabled = true;
				dom.btnPublish.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> <span>Live on Site</span>';
			} else {
				dom.themeStatusIndicator.className = 'aisa-status-pill aisa-status-draft';
				dom.themeStatusIndicator.title = 'Isolated staging theme: ' + state.activeProject.theme_slug;
				dom.themeStatusText.textContent = 'Sandboxed Draft';
				dom.btnPublish.disabled = false;
				dom.btnPublish.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"/></svg> <span>Publish Live</span>';
			}

			dom.btnExportZip.disabled = false;
		} else {
			dom.themeStatusIndicator.className = 'aisa-status-pill aisa-status-draft';
			dom.themeStatusIndicator.title = 'No theme selected';
			dom.themeStatusText.textContent = 'No Theme Selected';
			dom.btnPublish.disabled = true;
			dom.btnExportZip.disabled = true;
		}
	}

	// Prompt handling
	function handlePromptSubmit() {
		var prompt = dom.promptInput.value.trim();
		if (!prompt || state.isGenerating) return;

		dom.promptInput.value = '';
		appendMessageBubble('user', prompt);

		// CASE 1: Brand new website generation
		if (!state.activeProject) {
			startGenerationPipeline(prompt);
		} else {
			// CASE 2: Conversational targeted editing
			startConversationalEdit(prompt);
		}
	}

	function startGenerationPipeline(prompt) {
		setGeneratingState(true);
		showProgress(15, 'Analyzing prompt & crafting architecture plan...');
		activateProgressStep('plan');

		apiPost('/plan', { prompt: prompt }, function (err, res) {
			if (err || !res.success) {
				setGeneratingState(false);
				hideProgress();
				showToast('Planning failed: ' + (res.message || err), 'error');
				return;
			}

			state.pendingPlan = res.plan;
			showPlanModal(res.plan);
		});
	}

	function showPlanModal(plan) {
		setGeneratingState(false);
		hideProgress();

		dom.planModalTitle.textContent = plan.site_name || 'AI Website Architecture';
		dom.planModalNiche.textContent = 'Detected Archetype: ' + (plan.niche ? plan.niche.toUpperCase() : 'GENERAL');

		var html = '<div style="margin-bottom:20px;">' +
			'<h4 style="color:#fff;margin:0 0 10px 0;font-size:14px;">Color Palette & Style Tokens</h4>' +
			'<div style="display:flex;gap:12px;align-items:center;margin-bottom:12px;flex-wrap:wrap;">' +
			'  <div style="display:flex;align-items:center;gap:6px;font-size:12px;"><span style="display:inline-block;width:20px;height:20px;border-radius:6px;background:' + plan.palette.primary + ';box-shadow:0 0 8px ' + plan.palette.primary + ';"></span> Primary: ' + plan.palette.primary + '</div>' +
			'  <div style="display:flex;align-items:center;gap:6px;font-size:12px;"><span style="display:inline-block;width:20px;height:20px;border-radius:6px;background:' + plan.palette.accent + ';box-shadow:0 0 8px ' + plan.palette.accent + ';"></span> Accent: ' + plan.palette.accent + '</div>' +
			'  <div style="display:flex;align-items:center;gap:6px;font-size:12px;"><span style="display:inline-block;width:20px;height:20px;border-radius:6px;background:' + plan.palette.background + ';border:1px solid #475569;"></span> Canvas: ' + plan.palette.background + '</div>' +
			'</div>' +
			'<p style="font-size:13px;color:#94a3b8;margin:0;">Theme slug: <code>' + plan.theme_slug + '</code> &bull; Mode: <strong>Full Site Editing (FSE) Block Theme</strong></p>' +
			'</div>';

		// Planned Sections & Patterns
		html += '<div style="margin-bottom:20px;">' +
			'<h4 style="color:#fff;margin:0 0 10px 0;font-size:14px;">Gutenberg Block Patterns & Layouts to Create (' + plan.patterns.length + ')</h4>' +
			'<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;">';

		plan.patterns.forEach(function (p) {
			html += '<div style="background:#161f33;border:1px solid #232f48;border-radius:8px;padding:10px 14px;font-size:12.5px;color:#f8fafc;">' +
				'<strong>' + p.name + '</strong>' +
				'<div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">' + p.description + '</div>' +
				'</div>';
		});
		html += '</div></div>';

		// Site Map Pages
		html += '<div>' +
			'<h4 style="color:#fff;margin:0 0 10px 0;font-size:14px;">Website Pages (' + plan.site_map.length + ')</h4>' +
			'<div style="display:flex;gap:8px;flex-wrap:wrap;">';
		plan.site_map.forEach(function (page) {
			html += '<span style="background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);color:#818cf8;padding:4px 10px;border-radius:9999px;font-size:12px;">' + page.title + '</span>';
		});
		html += '</div></div>';

		dom.planModalBody.innerHTML = html;
		dom.modalPlan.style.display = 'flex';
	}

	function confirmAndGenerateTheme() {
		dom.modalPlan.style.display = 'none';
		if (!state.pendingPlan) return;

		setGeneratingState(true);
		showProgress(35, 'Generating theme directory and theme.json design tokens...');
		activateProgressStep('theme');

		setTimeout(function () {
			showProgress(65, 'Assembling responsive Gutenberg block patterns...');
			activateProgressStep('patterns');
		}, 600);

		apiPost('/generate', { plan: state.pendingPlan }, function (err, res) {
			if (err || !res.success) {
				setGeneratingState(false);
				hideProgress();
				showToast('Theme generation failed: ' + (res.message || err), 'error');
				return;
			}

			showProgress(90, 'Configuring sandboxed preview environment...');
			activateProgressStep('preview');

			setTimeout(function () {
				showProgress(100, 'Website ready in staging sandbox!');

				state.activeProject = {
					id: res.project_id,
					name: state.pendingPlan.site_name,
					theme_slug: res.theme_slug,
					preview_url: res.preview_url
				};

				state.projects.unshift(state.activeProject);
				renderProjectDropdown();
				selectProject(res.project_id);

				setGeneratingState(false);
				hideProgress();
				showToast('Theme created successfully!', 'success');
			}, 700);
		});
	}

	function startConversationalEdit(prompt) {
		setGeneratingState(true);
		dom.previewLoader.style.display = 'flex';

		var payload = {
			project_id: state.activeProject.id,
			prompt: prompt,
			context: state.selectedSection ? { section_id: state.selectedSection.id } : {}
		};

		apiPost('/chat', payload, function (err, res) {
			setGeneratingState(false);

			if (err || !res.success) {
				appendMessageBubble('assistant', 'Sorry, I encountered an issue applying your changes: ' + (res.message || err));
				dom.previewLoader.style.display = 'none';
				return;
			}

			// Add assistant reply
			appendMessageBubble('assistant', res.response || res.message);

			// Clear targeted selection
			clearSelectedSection();

			// Reload preview iframe
			if (res.preview_url) {
				loadPreviewUrl(res.preview_url);
			} else {
				refreshPreview();
			}

			// Fetch latest revisions
			apiGet('/revisions?project_id=' + state.activeProject.id, function (rErr, rRes) {
				if (!rErr && rRes.revisions) {
					state.revisions = rRes.revisions;
					updateRevisionsBadge();
				}
			});

			showToast(res.message || 'Theme updated.', 'success');
		});
	}

	function setGeneratingState(isGen) {
		state.isGenerating = isGen;
		dom.btnSubmitPrompt.disabled = isGen;
		dom.btnSubmitPrompt.innerHTML = isGen ?
			'<div class="aisa-spinner aisa-spinner-sm"></div> <span>Processing...</span>' :
			'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg> <span>Generate / Apply</span>';
	}

	function showProgress(pct, statusText) {
		dom.progressBox.style.display = 'block';
		dom.progressPct.textContent = pct + '%';
		dom.progressBarFill.style.width = pct + '%';
		if (statusText) dom.progressStatus.textContent = statusText;
	}

	function hideProgress() {
		dom.progressBox.style.display = 'none';
		document.querySelectorAll('.aisa-step').forEach(function (s) {
			s.className = 'aisa-step';
		});
	}

	function activateProgressStep(stepName) {
		var steps = ['plan', 'theme', 'patterns', 'preview'];
		var currentIndex = steps.indexOf(stepName);

		steps.forEach(function (s, idx) {
			var el = dom.progressSteps.querySelector('[data-step="' + s + '"]');
			if (!el) return;
			if (idx < currentIndex) {
				el.className = 'aisa-step done';
			} else if (idx === currentIndex) {
				el.className = 'aisa-step active';
			} else {
				el.className = 'aisa-step';
			}
		});
	}

	// Preview Controls
	function loadPreviewUrl(url) {
		dom.previewLoader.style.display = 'flex';
		dom.previewIframe.src = url;
		dom.btnOpenPreview.href = url;
	}

	function refreshPreview() {
		if (!state.activeProject) return;
		dom.previewLoader.style.display = 'flex';
		var currentSrc = dom.previewIframe.src;
		if (!currentSrc || currentSrc === 'about:blank') {
			var previewUrl = state.activeProject.preview_url || (state.config.siteUrl + '?aisa_preview=1&theme=' + state.activeProject.theme_slug);
			if (previewUrl) {
				loadPreviewUrl(previewUrl);
			}
			return;
		}
		var baseUrl = currentSrc.split('&t=')[0];
		dom.previewIframe.src = baseUrl + '&t=' + Date.now();
	}

	function loadPreviewForPage(pageSlug) {
		if (!state.activeProject) return;
		var currentSrc = dom.previewIframe.src;
		var base = (currentSrc && currentSrc !== 'about:blank') ? currentSrc : (state.activeProject.preview_url || (state.config.siteUrl + '?aisa_preview=1&theme=' + state.activeProject.theme_slug));
		if (!base) return;
		try {
			var url = new URL(base, window.location.origin);
			url.searchParams.set('template', pageSlug);
			url.searchParams.set('t', Date.now());
			loadPreviewUrl(url.toString());
		} catch (e) {
			loadPreviewUrl(base + '&template=' + encodeURIComponent(pageSlug) + '&t=' + Date.now());
		}
	}

	function renderPageSelectOptions() {
		var currentVal = dom.previewPageSelect.value || 'front-page';
		dom.previewPageSelect.innerHTML = 
			'<option value="front-page">Homepage (front-page.html)</option>' +
			'<option value="single">Single Article (single.html)</option>' +
			'<option value="index">Articles Archive (index.html)</option>';
		if (state.pages && state.pages.length > 0) {
			state.pages.forEach(function (p) {
				if (p.slug !== 'front-page' && p.slug !== 'single' && p.slug !== 'index') {
					var opt = document.createElement('option');
					opt.value = p.slug;
					opt.textContent = p.title + ' (' + p.template + ')';
					dom.previewPageSelect.appendChild(opt);
				}
			});
		}
		dom.previewPageSelect.value = currentVal;
	}

	function handleSectionSelected(data) {
		state.selectedSection = { id: data.sectionId, label: data.label };
		dom.selectedSectionName.textContent = data.label || data.sectionId;
		dom.selectionBanner.style.display = 'flex';
		dom.promptInput.placeholder = 'How should I modify the ' + (data.label || 'selected') + ' section?';
		dom.promptInput.focus();
	}

	function clearSelectedSection() {
		state.selectedSection = null;
		dom.selectionBanner.style.display = 'none';
		dom.promptInput.placeholder = 'Describe your website, or request an edit (e.g. "Add pricing section", "Make background darker", "Add contact form")...';

		if (dom.previewIframe.contentWindow) {
			dom.previewIframe.contentWindow.postMessage({ type: 'aisa_clear_selection' }, '*');
		}
	}

	function handleSandboxLink(href) {
		showToast('Navigation intercepted: Isolated sandbox mode active.', 'info');
	}

	// =========================================================================
	// Theme Color Studio & Live Hex Customizer
	// =========================================================================
	var colorPresets = {
		indigo: {
			accent: '#6366f1',
			primary: '#f8fafc',
			background: '#0f172a',
			surface: '#1e293b',
			text: '#f8fafc',
			muted: '#94a3b8',
			border: '#334155'
		},
		emerald: {
			accent: '#10b981',
			primary: '#f0fdf4',
			background: '#022c22',
			surface: '#064e3b',
			text: '#f0fdf4',
			muted: '#6ee7b7',
			border: '#047857'
		},
		amber: {
			accent: '#f97316',
			primary: '#fff7ed',
			background: '#18181b',
			surface: '#27272a',
			text: '#fafafa',
			muted: '#a1a1aa',
			border: '#3f3f46'
		},
		purple: {
			accent: '#a855f7',
			primary: '#faf5ff',
			background: '#1e1b4b',
			surface: '#2e1065',
			text: '#f3e8ff',
			muted: '#c084fc',
			border: '#4c1d95'
		},
		rose: {
			accent: '#f43f5e',
			primary: '#fff1f2',
			background: '#1c1917',
			surface: '#292524',
			text: '#fafaf9',
			muted: '#a8a29e',
			border: '#44403c'
		},
		cyan: {
			accent: '#06b6d4',
			primary: '#ecfeff',
			background: '#082f49',
			surface: '#0c4a6e',
			text: '#f0fdfa',
			muted: '#67e8f9',
			border: '#0369a1'
		},
		light: {
			accent: '#2563eb',
			primary: '#0f172a',
			background: '#ffffff',
			surface: '#f8fafc',
			text: '#0f172a',
			muted: '#64748b',
			border: '#e2e8f0'
		}
	};

	function toggleColorPanel(forceState) {
		if (!dom.colorPanel) return;
		var isOpen = dom.colorPanel.style.display !== 'none';
		var shouldOpen = (typeof forceState === 'boolean') ? forceState : !isOpen;
		dom.colorPanel.style.display = shouldOpen ? 'flex' : 'none';
		if (dom.btnToggleColors) {
			dom.btnToggleColors.classList.toggle('active', shouldOpen);
		}
	}

	function handleColorChanged(token, hexValue) {
		if (!state.colors) state.colors = {};
		state.colors[token] = hexValue;
		if (dom.toolbarAccentDot && token === 'accent') {
			dom.toolbarAccentDot.style.backgroundColor = hexValue;
			dom.toolbarAccentDot.style.boxShadow = '0 0 8px ' + hexValue;
		}
		broadcastColorsToIframe(state.colors);
	}

	function broadcastColorsToIframe(colors) {
		if (!dom.previewIframe || !dom.previewIframe.contentWindow) return;
		dom.previewIframe.contentWindow.postMessage({
			type: 'aisa_update_colors',
			colors: colors
		}, '*');
	}

	function syncColorsToUI(colors) {
		if (!colors) return;
		for (var token in colors) {
			var val = colors[token];
			var item = document.querySelector('.aisa-color-item[data-token="' + token + '"]');
			if (item) {
				var picker = item.querySelector('.aisa-color-picker');
				var hexInput = item.querySelector('.aisa-hex-input');
				if (picker) picker.value = val;
				if (hexInput) hexInput.value = val.toUpperCase();
			}
		}
		if (dom.toolbarAccentDot && colors.accent) {
			dom.toolbarAccentDot.style.backgroundColor = colors.accent;
			dom.toolbarAccentDot.style.boxShadow = '0 0 8px ' + colors.accent;
		}
	}

	function applyColorPreset(presetKey) {
		if (!colorPresets[presetKey]) return;
		state.colors = Object.assign({}, colorPresets[presetKey]);
		if (dom.colorPresetPills) {
			dom.colorPresetPills.forEach(function (pill) {
				pill.classList.toggle('active', pill.getAttribute('data-preset') === presetKey);
			});
		}
		syncColorsToUI(state.colors);
		broadcastColorsToIframe(state.colors);
		showToast('Preset applied: ' + presetKey.toUpperCase() + '. Live preview updated!', 'info');
	}

	function handleSaveColors() {
		if (!state.activeProject && (!state.colors || !state.themes || state.themes.length === 0)) {
			showToast('Please select or generate a theme project first.', 'warning');
			return;
		}
		var slug = state.activeProject ? state.activeProject.theme_slug : (state.themes[0] ? state.themes[0].slug : '');
		var projectId = state.activeProject ? state.activeProject.id : null;

		if (!slug) {
			showToast('No active theme found to save colors.', 'warning');
			return;
		}

		if (dom.btnSaveColors) {
			dom.btnSaveColors.disabled = true;
			dom.btnSaveColors.textContent = 'Saving...';
		}

		apiPost('/themes/colors', {
			theme_slug: slug,
			project_id: projectId,
			colors: state.colors
		}, function (err, res) {
			if (dom.btnSaveColors) {
				dom.btnSaveColors.disabled = false;
				dom.btnSaveColors.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> <span>Save to Theme</span>';
			}

			if (err || !res.success) {
				showToast(res && res.message ? res.message : 'Failed to save theme colors.', 'error');
				return;
			}

			state.initialColors = Object.assign({}, state.colors);
			showToast('Theme colors saved to theme.json, style.css & project snapshot!', 'success');
		});
	}

	function handleResetColors() {
		if (!state.initialColors) {
			state.initialColors = Object.assign({}, colorPresets.indigo);
		}
		state.colors = Object.assign({}, state.initialColors);
		syncColorsToUI(state.colors);
		broadcastColorsToIframe(state.colors);
		showToast('Reverted colors to original values.', 'info');
	}

	function handleCopyCssVars() {
		if (!state.colors) return;
		var cssLines = [':root {'];
		for (var k in state.colors) {
			cssLines.push('  --aisa-' + k + ': ' + state.colors[k] + ';');
		}
		cssLines.push('}');
		var cssText = cssLines.join('\n');

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(cssText).then(function () {
				showToast('CSS variables copied to clipboard!', 'success');
			}).catch(function () {
				prompt('CSS Variables:', cssText);
			});
		} else {
			prompt('CSS Variables:', cssText);
		}
	}

	function fetchThemeColors(slug) {
		if (!slug) return;
		apiGet('/themes/colors?slug=' + encodeURIComponent(slug), function (err, res) {
			if (!err && res.success && res.colors) {
				state.colors = Object.assign({}, res.colors);
				state.initialColors = Object.assign({}, res.colors);
				syncColorsToUI(state.colors);
				broadcastColorsToIframe(state.colors);
			}
		});
	}

	// Publish Active Theme
	function publishActiveTheme() {
		if (!state.activeProject) return;

		var confirmPublish = confirm(
			'Are you sure you want to activate "' + state.activeProject.name + '" (' + state.activeProject.theme_slug + ') as your live production website?\n\n' +
			'This will switch the active theme for all public visitors.'
		);

		if (!confirmPublish) return;

		dom.btnPublish.disabled = true;
		dom.btnPublish.innerHTML = '<div class="aisa-spinner aisa-spinner-sm"></div> <span>Activating...</span>';

		apiPost('/themes/activate', { slug: state.activeProject.theme_slug }, function (err, res) {
			if (err || !res.success) {
				showToast('Activation failed: ' + (res.message || err), 'error');
				updateHeaderControls();
				return;
			}

			state.config.activeTheme = state.activeProject.theme_slug;
			updateHeaderControls();
			showToast('Theme published to live site successfully!', 'success');
		});
	}

	function exportActiveThemeZip() {
		if (!state.activeProject) return;
		var slug = state.activeProject.theme_slug;
		var downloadUrl = state.config.restUrl + '/themes/export?slug=' + encodeURIComponent(slug) + '&_wpnonce=' + encodeURIComponent(state.config.nonce);
		window.location.href = downloadUrl;
	}

	// Theme Manager Screen
	function fetchThemes() {
		if (state.themes && state.themes.length > 0) {
			renderThemesGrid();
		}
		apiGet('/themes', function (err, res) {
			if (err || !res.success) return;
			state.themes = res.themes || [];
			renderThemesGrid();
		});
	}

	function filterThemes() {
		var query = dom.themeSearchInput ? dom.themeSearchInput.value.toLowerCase().trim() : '';
		var activeFilterPill = document.querySelector('#aisa-theme-filters .aisa-filter-pill.active');
		var filter = activeFilterPill ? activeFilterPill.getAttribute('data-filter') : 'all';

		var cards = dom.themesGrid.querySelectorAll('.aisa-theme-card');
		cards.forEach(function (card) {
			var name = (card.getAttribute('data-theme-name') || '').toLowerCase();
			var slug = (card.getAttribute('data-theme-slug') || '').toLowerCase();
			var isActive = card.classList.contains('active-theme');
			var isAisa = card.getAttribute('data-is-aisa') === '1';

			var matchesQuery = !query || name.indexOf(query) !== -1 || slug.indexOf(query) !== -1;
			var matchesFilter = (filter === 'all') ||
				(filter === 'active' && isActive) ||
				(filter === 'aisa' && isAisa);

			if (matchesQuery && matchesFilter) {
				card.style.display = 'flex';
			} else {
				card.style.display = 'none';
			}
		});
	}

	function renderThemesGrid() {
		dom.themesGrid.innerHTML = '';

		state.themes.forEach(function (t) {
			var card = document.createElement('div');
			card.className = 'aisa-theme-card' + (t.is_active ? ' active-theme' : '');
			card.setAttribute('data-theme-name', t.name || '');
			card.setAttribute('data-theme-slug', t.slug || '');
			card.setAttribute('data-is-aisa', t.is_aisa ? '1' : '0');

			var screenshotHtml = t.screenshot ?
				'<div class="aisa-theme-screenshot"><img src="' + escapeHtml(t.screenshot) + '" alt="' + escapeHtml(t.name) + '"></div>' :
				'<div class="aisa-theme-screenshot"><div class="aisa-theme-screenshot-placeholder"><span style="font-size:36px;">🎨</span><span style="font-size:12px;font-weight:600;letter-spacing:0.04em;">FULL SITE EDITING</span></div></div>';

			var activeTag = t.is_active ? '<div class="aisa-theme-active-tag">LIVE ON SITE</div>' : '';

			var actionsHtml = '<div class="aisa-theme-actions">';
			actionsHtml += '<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-sm aisa-btn-studio-preview" data-slug="' + t.slug + '" data-name="' + escapeHtml(t.name) + '">Open in Studio</button>';

			if (!t.is_active) {
				actionsHtml += '<button type="button" class="aisa-btn aisa-btn-primary aisa-btn-sm aisa-btn-act" data-slug="' + t.slug + '">Activate</button>';
			}
			actionsHtml += '<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-sm aisa-btn-dup" data-slug="' + t.slug + '">Duplicate</button>';
			actionsHtml += '<button type="button" class="aisa-btn aisa-btn-outline aisa-btn-sm aisa-btn-exp" data-slug="' + t.slug + '">Export ZIP</button>';
			if (!t.is_active && t.is_aisa) {
				actionsHtml += '<button type="button" class="aisa-btn aisa-btn-danger aisa-btn-sm aisa-btn-del" data-slug="' + t.slug + '">Delete</button>';
			}
			actionsHtml += '</div>';

			card.innerHTML = screenshotHtml + activeTag +
				'<div class="aisa-theme-card-body">' +
				'  <h3 class="aisa-theme-title">' + escapeHtml(t.name) + '</h3>' +
				'  <p class="aisa-theme-desc">' + escapeHtml(t.description || 'Custom WordPress block theme created with AI Site Architect.') + '</p>' +
				'  <div class="aisa-theme-meta">' +
				'    <span>Templates: ' + t.templates_count + '</span> &bull; ' +
				'    <span>Patterns: ' + t.patterns_count + '</span> &bull; ' +
				'    <span>' + (t.is_block_theme ? 'FSE Block Theme' : 'Classic') + '</span>' +
				'  </div>' +
				actionsHtml +
				'</div>';

			dom.themesGrid.appendChild(card);
		});

		// Bind Open in Studio buttons
		dom.themesGrid.querySelectorAll('.aisa-btn-studio-preview').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var slug = btn.getAttribute('data-slug');
				var name = btn.getAttribute('data-name');
				openThemeInStudio(slug, name);
			});
		});

		// Bind card action buttons
		dom.themesGrid.querySelectorAll('.aisa-btn-act').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var slug = btn.getAttribute('data-slug');
				activateTheme(slug);
			});
		});

		dom.themesGrid.querySelectorAll('.aisa-btn-dup').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var slug = btn.getAttribute('data-slug');
				var newName = prompt('Enter a name for the duplicated theme:', slug + ' Copy');
				if (newName) duplicateTheme(slug, newName);
			});
		});

		dom.themesGrid.querySelectorAll('.aisa-btn-exp').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var slug = btn.getAttribute('data-slug');
				var downloadUrl = state.config.restUrl + '/themes/export?slug=' + encodeURIComponent(slug) + '&_wpnonce=' + encodeURIComponent(state.config.nonce);
				window.location.href = downloadUrl;
			});
		});

		dom.themesGrid.querySelectorAll('.aisa-btn-del').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var slug = btn.getAttribute('data-slug');
				if (confirm('Are you sure you want to delete theme "' + slug + '"? This action cannot be undone.')) {
					deleteTheme(slug);
				}
			});
		});
	}

	function openThemeInStudio(slug, name) {
		// Switch project or load preview
		var matched = state.projects.find(function (p) { return p.theme_slug === slug; });
		if (matched) {
			selectProject(matched.id);
		} else {
			state.activeProject = {
				id: 0,
				name: name,
				theme_slug: slug,
				preview_url: state.config.siteUrl + '?aisa_preview=1&theme=' + encodeURIComponent(slug)
			};
			loadPreviewUrl(state.activeProject.preview_url);
			updateHeaderControls();
			fetchThemeColors(slug);
		}
		switchTab('workspace');
		showToast('Loaded "' + name + '" in Studio Workspace.', 'info');
	}

	function activateTheme(slug) {
		apiPost('/themes/activate', { slug: slug }, function (err, res) {
			if (err || !res.success) {
				showToast('Activation failed: ' + (res.message || err), 'error');
				return;
			}
			state.config.activeTheme = slug;
			fetchThemes();
			updateHeaderControls();
			showToast(res.message, 'success');
		});
	}

	function duplicateTheme(slug, newName) {
		apiPost('/themes/duplicate', { slug: slug, new_name: newName }, function (err, res) {
			if (err || !res.success) {
				showToast('Duplication failed: ' + (res.message || err), 'error');
				return;
			}
			fetchThemes();
			showToast(res.message, 'success');
		});
	}

	function deleteTheme(slug) {
		apiPost('/themes/delete', { slug: slug }, function (err, res) {
			if (err || !res.success) {
				showToast('Deletion failed: ' + (res.message || err), 'error');
				return;
			}
			fetchThemes();
			showToast(res.message, 'success');
		});
	}

	// Page Manager Screen
	function fetchPages() {
		if (state.pages && state.pages.length > 0) {
			renderPagesTable();
		}
		if (!state.activeProject) {
			if (!state.pages || state.pages.length === 0) {
				dom.pagesTbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">Please select or create a website first.</td></tr>';
			}
			return;
		}

		apiGet('/pages?project_id=' + state.activeProject.id, function (err, res) {
			if (err || !res.success) return;
			state.pages = res.pages || [];
			renderPagesTable();
		});
	}

	function filterPages() {
		var q = dom.pageSearchInput ? dom.pageSearchInput.value.toLowerCase().trim() : '';
		var rows = dom.pagesTbody.querySelectorAll('tr');
		rows.forEach(function (r) {
			var text = r.innerText.toLowerCase();
			r.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
		});
	}

	function renderPagesTable() {
		dom.pagesTbody.innerHTML = '';

		var total = state.pages.length;
		var synced = 0;
		var draft = 0;

		if (total === 0) {
			dom.pagesTbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">No pages created yet.</td></tr>';
			if (dom.statTotalPages) dom.statTotalPages.textContent = '0';
			if (dom.statSyncedPages) dom.statSyncedPages.textContent = '0';
			if (dom.statDraftPages) dom.statDraftPages.textContent = '0';
			return;
		}

		state.pages.forEach(function (p) {
			if (p.is_wp_synced) synced++; else draft++;

			var tr = document.createElement('tr');
			var statusPill = p.is_wp_synced ?
				'<span class="aisa-badge-pill" style="background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);">Synced to WP (' + p.status + ')</span>' :
				'<span class="aisa-badge-pill" style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);">Staged Template</span>';

			tr.innerHTML = '<td><strong>' + escapeHtml(p.title) + '</strong></td>' +
				'<td><code>' + escapeHtml(p.template) + '</code></td>' +
				'<td>' + p.file_size + '</td>' +
				'<td>' + statusPill + '</td>' +
				'<td>' + p.modified + '</td>' +
				'<td style="text-align:right;">' +
				'  <button type="button" class="aisa-btn aisa-btn-outline aisa-btn-sm aisa-btn-preview-page" data-template="' + p.slug + '">Preview</button>' +
				'</td>';

			dom.pagesTbody.appendChild(tr);
		});

		if (dom.statTotalPages) dom.statTotalPages.textContent = total;
		if (dom.statSyncedPages) dom.statSyncedPages.textContent = synced;
		if (dom.statDraftPages) dom.statDraftPages.textContent = draft;

		dom.pagesTbody.querySelectorAll('.aisa-btn-preview-page').forEach(function (b) {
			b.addEventListener('click', function () {
				var slug = b.getAttribute('data-template');
				switchTab('workspace');
				dom.previewPageSelect.value = slug;
				loadPreviewForPage(slug);
			});
		});
	}

	function handleCreatePage(e) {
		e.preventDefault();
		var title = dom.inputPageTitle.value.trim();
		var prompt = dom.inputPagePrompt.value.trim();
		if (!title) return;

		var btn = document.getElementById('aisa-btn-submit-create-page');
		btn.disabled = true;
		btn.textContent = 'Generating Page...';

		apiPost('/pages/create', { project_id: state.activeProject.id, title: title, prompt: prompt }, function (err, res) {
			btn.disabled = false;
			btn.textContent = 'Generate Page';

			if (err || !res.success) {
				showToast('Failed to create page: ' + (res.message || err), 'error');
				return;
			}

			dom.modalCreatePage.style.display = 'none';
			dom.inputPageTitle.value = '';
			dom.inputPagePrompt.value = '';

			fetchPages();
			renderPageSelectOptions();
			showToast(res.message, 'success');
		});
	}

	function handlePublishAllPages() {
		if (!state.activeProject) return;

		dom.btnPublishAllPages.disabled = true;
		dom.btnPublishAllPages.textContent = 'Syncing...';

		apiPost('/pages/publish-wp', { project_id: state.activeProject.id }, function (err, res) {
			dom.btnPublishAllPages.disabled = false;
			dom.btnPublishAllPages.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg> <span>Sync All Pages to WordPress</span>';

			if (err || !res.success) {
				showToast('Sync failed: ' + (res.message || err), 'error');
				return;
			}

			fetchPages();
			showToast(res.message, 'success');
		});
	}

	// Revision History Screen
	function fetchRevisions() {
		if (state.revisions && state.revisions.length > 0) {
			renderRevisionsList();
		}
		if (!state.activeProject) {
			if (!state.revisions || state.revisions.length === 0) {
				dom.revisionsList.innerHTML = '<div style="padding:40px;color:#94a3b8;text-align:center;">Select or generate a website first to inspect revisions.</div>';
			}
			return;
		}

		apiGet('/revisions?project_id=' + state.activeProject.id, function (err, res) {
			if (err || !res.success) return;
			state.revisions = res.revisions || [];
			renderRevisionsList();
		});
	}

	function renderRevisionsList() {
		dom.revisionsList.innerHTML = '';
		if (state.revisions.length === 0) {
			dom.revisionsList.innerHTML = '<div style="padding:40px;color:#94a3b8;text-align:center;">No revisions recorded yet.</div>';
			return;
		}

		state.revisions.forEach(function (r, idx) {
			var item = document.createElement('div');
			item.className = 'aisa-revision-item' + (idx === 0 ? ' selected' : '');
			item.setAttribute('data-rev-id', r.id);

			item.innerHTML = '<div class="aisa-revision-header">' +
				'  <span class="aisa-revision-num">Revision #' + r.revision_number + '</span>' +
				'  <span class="aisa-revision-time">' + r.created_at + '</span>' +
				'</div>' +
				'<p class="aisa-revision-prompt">' + escapeHtml(r.diff_summary || r.prompt || 'Snapshot') + '</p>';

			item.addEventListener('click', function () {
				dom.revisionsList.querySelectorAll('.aisa-revision-item').forEach(function (i) { i.classList.remove('selected'); });
				item.classList.add('selected');
				inspectRevision(r.id, r.revision_number);
			});

			dom.revisionsList.appendChild(item);
		});

		// Inspect first revision by default
		if (state.revisions[0]) {
			inspectRevision(state.revisions[0].id, state.revisions[0].revision_number);
		}
	}

	function inspectRevision(revId, revNum) {
		dom.diffTitle.textContent = 'Inspecting Revision #' + revNum;
		dom.diffBody.innerHTML = '<div class="aisa-spinner" style="margin:20px auto;"></div>';

		apiGet('/revisions/diff?revision_id=' + revId, function (err, res) {
			if (err || !res.success) {
				dom.diffBody.innerHTML = '<p class="aisa-muted">Failed to load diff.</p>';
				return;
			}

			var html = '<div style="margin-bottom:16px;">' +
				'  <strong style="color:#fff;">Summary:</strong> ' + escapeHtml(res.diff_summary || 'N/A') +
				'</div>';

			if (res.changed_files && res.changed_files.length > 0) {
				html += '<h4 style="color:#fff;margin:0 0 10px 0;font-size:13.5px;">Changed Theme Files (' + res.changed_files.length + ')</h4>' +
					'<div style="display:flex;flex-direction:column;gap:6px;margin-bottom:20px;">';
				res.changed_files.forEach(function (f) {
					html += '<div style="display:flex;justify-content:space-between;background:#090d16;padding:8px 12px;border-radius:6px;font-size:12px;font-family:var(--aisa-mono);">' +
						'  <span>' + escapeHtml(f.file) + '</span>' +
						'  <span style="color:#818cf8;">' + f.status + '</span>' +
						'</div>';
				});
				html += '</div>';
			} else {
				html += '<p style="color:#94a3b8;font-size:13px;">Files match the current state (identical snapshot).</p>';
			}

			html += '<button type="button" id="aisa-btn-restore-rev" class="aisa-btn aisa-btn-primary" data-rev-id="' + revId + '">' +
				'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg> ' +
				'Restore Website to This Revision' +
				'</button>';

			dom.diffBody.innerHTML = html;

			var restoreBtn = document.getElementById('aisa-btn-restore-rev');
			if (restoreBtn) {
				restoreBtn.addEventListener('click', function () {
					restoreRevision(revId);
				});
			}
		});
	}

	function restoreRevision(revId) {
		if (!confirm('Are you sure you want to restore the theme to this revision? A backup snapshot of your current state will be created first.')) {
			return;
		}

		apiPost('/revisions/restore', { revision_id: revId }, function (err, res) {
			if (err || !res.success) {
				showToast('Restore failed: ' + (res.message || err), 'error');
				return;
			}

			refreshPreview();
			fetchRevisions();
			showToast(res.message, 'success');
		});
	}

	function updateRevisionsBadge() {
		var count = state.revisions.length;
		if (count > 0) {
			dom.revisionsCountBadge.textContent = count;
			dom.revisionsCountBadge.style.display = 'inline-block';
		} else {
			dom.revisionsCountBadge.style.display = 'none';
		}
	}

	// Settings Screen & Provider Switching
	function selectProvider(provider) {
		if (dom.settingProvider) dom.settingProvider.value = provider;
		if (dom.providerCards) {
			dom.providerCards.forEach(function (card) {
				card.classList.toggle('active', card.getAttribute('data-provider') === provider);
			});
		}
		updateProviderVisibility(provider);
	}

	function populateSettingsForm() {
		var s = state.settings || {};
		var p = s.ai_provider || 'builtin';
		selectProvider(p);

		['openai', 'anthropic', 'gemini'].forEach(function (prov) {
			var keyInput = document.getElementById('aisa-setting-' + prov + '-key');
			var modelSelect = document.getElementById('aisa-setting-' + prov + '-model');
			if (keyInput && s[prov + '_api_key']) keyInput.value = s[prov + '_api_key'];
			if (modelSelect && s[prov + '_model']) modelSelect.value = s[prov + '_model'];
		});

		var ollamaEndpoint = document.getElementById('aisa-setting-ollama-endpoint');
		var ollamaModel = document.getElementById('aisa-setting-ollama-model');
		if (ollamaEndpoint && s.ollama_endpoint) ollamaEndpoint.value = s.ollama_endpoint;
		if (ollamaModel && s.ollama_model) ollamaModel.value = s.ollama_model;

		var timeoutInput = document.getElementById('aisa-setting-timeout');
		if (timeoutInput && s.generation_timeout) timeoutInput.value = s.generation_timeout;
	}

	function updateProviderVisibility(provider) {
		document.querySelectorAll('.aisa-provider-section').forEach(function (sec) {
			var p = sec.getAttribute('data-provider');
			sec.style.display = (p === provider) ? 'block' : 'none';
		});

		// Update Copilot indicator label
		if (dom.activeEngineBadge) {
			var label = 'Engine: Built-in Intelligent Rules (Offline)';
			if (provider === 'openai') label = 'Engine: OpenAI (GPT-4o)';
			else if (provider === 'anthropic') label = 'Engine: Anthropic (Claude 3.5)';
			else if (provider === 'gemini') label = 'Engine: Google Gemini (2.5 Flash)';
			else if (provider === 'ollama') label = 'Engine: Ollama Local LLM';

			var lblEl = dom.activeEngineBadge.querySelector('.aisa-engine-label');
			if (lblEl) lblEl.textContent = label;
		}
	}

	function testConnection(provider, btn) {
		var keyInput = document.getElementById('aisa-setting-' + provider + '-key');
		var key = keyInput ? keyInput.value.trim() : '';

		btn.disabled = true;
		btn.textContent = 'Testing...';

		apiPost('/settings/test-connection', { provider: provider, api_key: key }, function (err, res) {
			btn.disabled = false;
			btn.textContent = 'Test Connection';

			if (err || !res.success) {
				showToast('Connection failed: ' + (res.message || err), 'error');
			} else {
				showToast(res.message, 'success');
			}
		});
	}

	function handleSaveSettings(e) {
		e.preventDefault();
		var provider = dom.settingProvider.value;

		var payload = {
			ai_provider: provider,
			generation_timeout: parseInt(document.getElementById('aisa-setting-timeout').value, 10) || 120
		};

		['openai', 'anthropic', 'gemini'].forEach(function (p) {
			var keyInput = document.getElementById('aisa-setting-' + p + '-key');
			var modelSelect = document.getElementById('aisa-setting-' + p + '-model');
			if (keyInput && keyInput.value) payload[p + '_api_key'] = keyInput.value.trim();
			if (modelSelect) payload[p + '_model'] = modelSelect.value;
		});

		var ollamaEndpoint = document.getElementById('aisa-setting-ollama-endpoint');
		var ollamaModel = document.getElementById('aisa-setting-ollama-model');
		if (ollamaEndpoint) payload.ollama_endpoint = ollamaEndpoint.value.trim();
		if (ollamaModel) payload.ollama_model = ollamaModel.value.trim();

		dom.btnSaveSettings.disabled = true;
		dom.btnSaveSettings.textContent = 'Saving...';

		apiPost('/settings', payload, function (err, res) {
			dom.btnSaveSettings.disabled = false;
			dom.btnSaveSettings.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> <span>Save Configuration</span>';

			if (err || !res.success) {
				showToast('Failed to save settings: ' + (res.message || err), 'error');
				return;
			}

			showToast(res.message || 'Settings updated successfully.', 'success');
		});
	}

	function fetchSystemLogs() {
		apiGet('/logs?limit=40', function (err, res) {
			if (err || !res.success) return;
			var logs = res.logs || [];
			dom.systemLogs.innerHTML = '';
			if (logs.length === 0) {
				dom.systemLogs.innerHTML = '<div class="aisa-log-line info">[READY] No events recorded yet.</div>';
				return;
			}
			logs.forEach(function (l) {
				var div = document.createElement('div');
				div.className = 'aisa-log-line ' + (l.level || 'info');
				div.textContent = '[' + l.created_at + '] [' + l.level.toUpperCase() + '] ' + l.message;
				dom.systemLogs.appendChild(div);
			});
		});
	}

	// Toast System
	function showToast(message, type) {
		type = type || 'info';
		var toast = document.createElement('div');
		toast.className = 'aisa-toast ' + type;

		var icon = (type === 'success') ? '&#10003;' : (type === 'error' ? '&#9888;' : '&#8505;');
		toast.innerHTML = '<span style="font-weight:700;">' + icon + '</span><span>' + escapeHtml(message) + '</span>';

		dom.toastContainer.appendChild(toast);

		setTimeout(function () {
			toast.style.opacity = '0';
			toast.style.transform = 'translateX(20px)';
			toast.style.transition = 'all 0.3s ease';
			setTimeout(function () {
				if (toast.parentNode) toast.parentNode.removeChild(toast);
			}, 300);
		}, 4000);
	}

	// HTTP Helpers (REST API)
	function apiGet(endpoint, callback) {
		var url = state.config.restUrl + endpoint;
		fetch(url, {
			headers: { 'X-WP-Nonce': state.config.nonce }
		})
		.then(function (res) { return res.json(); })
		.then(function (data) { callback(null, data); })
		.catch(function (err) { callback(err, null); });
	}

	function apiPost(endpoint, payload, callback) {
		var url = state.config.restUrl + endpoint;
		fetch(url, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': state.config.nonce
			},
			body: JSON.stringify(payload)
		})
		.then(function (res) { return res.json(); })
		.then(function (data) { callback(null, data); })
		.catch(function (err) { callback(err, null); });
	}

	function escapeHtml(str) {
		if (!str) return '';
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#039;');
	}

	// Bootstrap on DOM ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
