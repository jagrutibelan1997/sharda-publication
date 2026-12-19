/**
 * Accessible Advertisement Banner Rotator.
 *
 * Cycles multi-banner ad slots every 2-5 seconds (configured via data-rotation-ms)
 * with smooth opacity transitions, hover/focus pause, tab-visibility pause,
 * clickable indicator dots, and prefers-reduced-motion compliance.
 *
 * @package Publication_Theme
 */
(function () {
	'use strict';

	var MIN_INTERVAL_MS = 2000;
	var MAX_INTERVAL_MS = 5000;
	var DEFAULT_INTERVAL_MS = 4000;

	var prefersReducedMotion =
		window.matchMedia &&
		window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function clampInterval(raw) {
		var parsed = parseInt(raw, 10);
		if (isNaN(parsed)) {
			return DEFAULT_INTERVAL_MS;
		}
		return Math.min(MAX_INTERVAL_MS, Math.max(MIN_INTERVAL_MS, parsed));
	}

	function initRotator(rotator) {
		var slides = rotator.querySelectorAll('.ad-slide');
		if (slides.length < 2) {
			return;
		}

		var dots = rotator.querySelectorAll('.ad-rotator-dot');
		var intervalMs = clampInterval(rotator.getAttribute('data-rotation-ms'));
		var currentIndex = 0;
		var timerId = null;
		var isPaused = false;

		function setActiveSlide(nextIndex) {
			if (nextIndex < 0 || nextIndex >= slides.length) {
				nextIndex = 0;
			}

			for (var i = 0; i < slides.length; i++) {
				var active = i === nextIndex;
				var slide = slides[i];
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', active ? 'false' : 'true');

				var link = slide.querySelector('a');
				if (link) {
					if (active) {
						link.removeAttribute('tabindex');
					} else {
						link.setAttribute('tabindex', '-1');
					}
				}
			}

			for (var j = 0; j < dots.length; j++) {
				var dotActive = j === nextIndex;
				dots[j].classList.toggle('is-active', dotActive);
				if (dotActive) {
					dots[j].setAttribute('aria-current', 'true');
				} else {
					dots[j].removeAttribute('aria-current');
				}
			}

			currentIndex = nextIndex;
		}

		function stopTimer() {
			if (timerId !== null) {
				window.clearInterval(timerId);
				timerId = null;
			}
		}

		function startTimer() {
			stopTimer();
			if (prefersReducedMotion || isPaused || document.hidden) {
				return;
			}
			timerId = window.setInterval(function () {
				setActiveSlide((currentIndex + 1) % slides.length);
			}, intervalMs);
		}

		for (var k = 0; k < dots.length; k++) {
			(function (dotIndex) {
				dots[dotIndex].addEventListener('click', function () {
					setActiveSlide(dotIndex);
					startTimer();
				});
			})(k);
		}

		rotator.addEventListener('mouseenter', function () {
			isPaused = true;
			stopTimer();
		});

		rotator.addEventListener('mouseleave', function () {
			isPaused = false;
			startTimer();
		});

		rotator.addEventListener('focusin', function () {
			isPaused = true;
			stopTimer();
		});

		rotator.addEventListener('focusout', function (event) {
			if (!rotator.contains(event.relatedTarget)) {
				isPaused = false;
				startTimer();
			}
		});

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stopTimer();
			} else {
				startTimer();
			}
		});

		setActiveSlide(0);
		startTimer();
	}

	function initAllRotators() {
		var rotators = document.querySelectorAll('.ad-rotator');
		for (var i = 0; i < rotators.length; i++) {
			initRotator(rotators[i]);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAllRotators);
	} else {
		initAllRotators();
	}
})();
