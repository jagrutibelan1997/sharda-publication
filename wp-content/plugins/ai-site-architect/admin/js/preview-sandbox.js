/**
 * AI Site Architect - In-Iframe Sandbox Interaction Script
 *
 * Runs inside the preview iframe to intercept links, highlight sections on hover,
 * and communicate element selection back to the parent studio interface.
 */

(function () {
	'use strict';

	// Wait for DOM to be ready
	function init() {
		// Prevent accidental parent navigation on link clicks
		document.addEventListener('click', function (e) {
			var link = e.target.closest('a');
			if (!link) return;

			var href = link.getAttribute('href');
			if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
				return;
			}

			// Intercept external links
			e.preventDefault();

			// Notify parent studio
			if (window.parent && window.parent !== window) {
				window.parent.postMessage({
					type: 'aisa_sandbox_navigation',
					href: href
				}, '*');
			}
		}, true);

		// Scan and tag semantic sections
		var sectionCandidates = document.querySelectorAll('header, footer, section, main, [data-aisa-section], .wp-block-group, .wp-block-cover');
		var sectionIndex = 1;

		sectionCandidates.forEach(function (el) {
			// Skip tiny wrappers or badge
			if (el.id === 'aisa-sandbox-badge' || el.closest('#aisa-sandbox-badge')) return;
			if (el.offsetHeight < 40) return;

			var label = el.getAttribute('data-aisa-label') || el.getAttribute('data-aisa-section');
			if (!label) {
				if (el.tagName.toLowerCase() === 'header' || el.classList.contains('site-header')) {
					label = 'Header / Navigation';
				} else if (el.tagName.toLowerCase() === 'footer' || el.classList.contains('site-footer')) {
					label = 'Footer';
				} else if (el.classList.contains('hero-section') || el.classList.contains('aisa-hero-section') || el.id === 'hero') {
					label = 'Hero Section';
				} else if (el.classList.contains('services-section') || el.classList.contains('aisa-services-section') || el.id === 'services') {
					label = 'Services Section';
				} else if (el.classList.contains('portfolio-section') || el.classList.contains('aisa-portfolio-section') || el.id === 'portfolio') {
					label = 'Portfolio Section';
				} else if (el.classList.contains('pricing-section') || el.classList.contains('aisa-pricing-section') || el.id === 'pricing') {
					label = 'Pricing Section';
				} else if (el.classList.contains('testimonials-section') || el.classList.contains('aisa-testimonials-section') || el.id === 'testimonials') {
					label = 'Testimonials Section';
				} else if (el.classList.contains('faq-section') || el.classList.contains('aisa-faq-section') || el.id === 'faq') {
					label = 'FAQ Section';
				} else if (el.classList.contains('cta-section') || el.classList.contains('aisa-cta-section') || el.id === 'cta') {
					label = 'Call to Action';
				} else if (el.classList.contains('contact-section') || el.classList.contains('aisa-contact-section') || el.id === 'contact') {
					label = 'Contact Section';
				} else {
					var heading = el.querySelector('h1, h2, h3');
					label = heading ? heading.innerText.trim().substring(0, 24) : 'Section #' + sectionIndex++;
				}
				el.setAttribute('data-aisa-label', label);
			}

			// Add hover events
			el.addEventListener('mouseenter', function (e) {
				e.stopPropagation();
				clearHover();
				el.classList.add('aisa-section-hover');
			});

			el.addEventListener('mouseleave', function () {
				el.classList.remove('aisa-section-hover');
			});

			// Add click event for targeting
			el.addEventListener('click', function (e) {
				e.stopPropagation();
				clearSelected();
				el.classList.add('aisa-section-selected');

				var sectionId = el.getAttribute('data-aisa-section') || el.id || label.toLowerCase().replace(/[^a-z0-9]/g, '-');

				if (window.parent && window.parent !== window) {
					window.parent.postMessage({
						type: 'aisa_section_selected',
						sectionId: sectionId,
						label: label
					}, '*');
				}
			});
		});

		function clearHover() {
			document.querySelectorAll('.aisa-section-hover').forEach(function (n) {
				n.classList.remove('aisa-section-hover');
			});
		}

		function clearSelected() {
			document.querySelectorAll('.aisa-section-selected').forEach(function (n) {
				n.classList.remove('aisa-section-selected');
			});
		}

		// Listen to messages from parent studio
		window.addEventListener('message', function (event) {
			var data = event.data;
			if (!data || typeof data !== 'object') return;

			if (data.type === 'aisa_clear_selection') {
				clearSelected();
			} else if (data.type === 'aisa_highlight_section' && data.sectionId) {
				clearSelected();
				var target = document.querySelector('[data-aisa-section="' + data.sectionId + '"], #' + data.sectionId);
				if (target) {
					target.classList.add('aisa-section-selected');
					target.scrollIntoView({ behavior: 'smooth', block: 'center' });
				}
			} else if (data.type === 'aisa_update_colors' && data.colors) {
				var root = document.documentElement;
				var colors = data.colors;
				for (var token in colors) {
					if (colors.hasOwnProperty(token)) {
						var val = colors[token];
						root.style.setProperty('--aisa-' + token, val, 'important');
						root.style.setProperty('--wp--preset--color--' + token, val, 'important');
					}
				}
				if (colors.background) {
					document.body.style.backgroundColor = colors.background;
				}
				if (colors.text) {
					document.body.style.color = colors.text;
				}
			}
		});

		// Notify parent that iframe is ready
		if (window.parent && window.parent !== window) {
			window.parent.postMessage({ type: 'aisa_sandbox_ready' }, '*');
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
