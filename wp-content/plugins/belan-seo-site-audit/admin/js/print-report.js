/**
 * Belan SEO Site Audit Printable Report JavaScript.
 *
 * @package Belan_SEO_Site_Audit
 */

(function() {
	'use strict';

	window.addEventListener('DOMContentLoaded', function() {
		var printBtn = document.getElementById('belan-seo-print-btn');
		if (printBtn) {
			printBtn.addEventListener('click', function() {
				window.print();
			});
		}
		window.print();
	});
})();
