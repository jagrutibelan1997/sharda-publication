/**
 * Publication Theme Navigation & Interaction
 *
 * Lightweight, vanilla JavaScript for accessible mobile navigation,
 * modal dialogs, and keyboard accessibility (WCAG 2.1 AA).
 *
 * @package Publication_Theme
 */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initMobileNav();
    initDropdownNav();
    initSearchModal();
    initTopbarTicker();
    initCategoryCarousels();
    initFlipCards();
  });

  /**
   * Accessible Dropdown Navigation (Desktop & Mobile Drawer Accordion)
   */
  function initDropdownNav() {
    // 1. Mobile Navigation Sub-Menu Toggles (Accordion)
    var mobileToggles = document.querySelectorAll('.mobile-menu-list .sub-menu-toggle');
    mobileToggles.forEach(function (toggle) {
      toggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var parentLi = toggle.closest('.menu-item-has-children');
        if (!parentLi) {
          return;
        }

        var subMenu = parentLi.querySelector('.sub-menu');
        if (!subMenu) {
          return;
        }

        var isExpanded = toggle.getAttribute('aria-expanded') === 'true';
        if (isExpanded) {
          toggle.setAttribute('aria-expanded', 'false');
          subMenu.classList.remove('is-open');
        } else {
          toggle.setAttribute('aria-expanded', 'true');
          subMenu.classList.add('is-open');
        }
      });
    });

    // Also allow tapping the text link if href is '#' or empty in mobile menu
    var mobilePlaceholderLinks = document.querySelectorAll('.mobile-menu-list .menu-item-has-children > a');
    mobilePlaceholderLinks.forEach(function (link) {
      link.addEventListener('click', function (e) {
        var href = link.getAttribute('href');
        if (!href || href === '#' || href === '#!') {
          e.preventDefault();
          var toggle = link.parentElement.querySelector('.sub-menu-toggle');
          if (toggle) {
            toggle.click();
          }
        }
      });
    });

    // 2. Desktop Navigation Keyboard, Touch & Click Accessibility
    var desktopItems = document.querySelectorAll('.nav-menu .menu-item-has-children');
    desktopItems.forEach(function (item) {
      var parentLink = item.querySelector(':scope > a');
      var subMenu = item.querySelector(':scope > .sub-menu');

      if (!parentLink || !subMenu) {
        return;
      }

      // Synchronize ARIA state on hover
      item.addEventListener('mouseenter', function () {
        parentLink.setAttribute('aria-expanded', 'true');
      });

      item.addEventListener('mouseleave', function () {
        parentLink.setAttribute('aria-expanded', 'false');
        item.classList.remove('is-active');
      });

      // Synchronize ARIA state on focus
      item.addEventListener('focusin', function () {
        parentLink.setAttribute('aria-expanded', 'true');
      });

      item.addEventListener('focusout', function (e) {
        if (!item.contains(e.relatedTarget)) {
          parentLink.setAttribute('aria-expanded', 'false');
          item.classList.remove('is-active');
        }
      });

      // Click handling for placeholder parent links (e.g. href="#" like "More")
      parentLink.addEventListener('click', function (e) {
        var href = parentLink.getAttribute('href');
        if (!href || href === '#' || href === '#!' || parentLink.getAttribute('role') === 'button') {
          e.preventDefault();
          var isExpanded = parentLink.getAttribute('aria-expanded') === 'true';
          parentLink.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
          item.classList.toggle('is-active', !isExpanded);
        }
      });

      // Close dropdown on Escape key
      item.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          item.classList.remove('is-active');
          parentLink.setAttribute('aria-expanded', 'false');
          parentLink.focus();
        }
      });
    });
  }

  /**
   * Accessible Mobile Navigation Drawer
   */
  function initMobileNav() {
    var toggleBtn = document.querySelector('.menu-toggle');
    var drawer = document.getElementById('mobile-navigation');
    var backdrop = document.querySelector('.mobile-nav-backdrop');
    var closeBtn = drawer ? drawer.querySelector('.mobile-nav-close') : null;
    var masthead = document.getElementById('masthead');

    if (!toggleBtn || !drawer) {
      return;
    }

    function openMenu() {
      drawer.classList.add('is-active');
      if (backdrop) {
        backdrop.classList.add('is-active');
      }
      if (masthead) {
        masthead.classList.add('is-menu-open');
      }
      toggleBtn.setAttribute('aria-expanded', 'true');
      drawer.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';

      // Focus first actionable element inside drawer
      if (closeBtn) {
        closeBtn.focus();
      }
    }

    function closeMenu() {
      drawer.classList.remove('is-active');
      if (backdrop) {
        backdrop.classList.remove('is-active');
      }
      if (masthead) {
        masthead.classList.remove('is-menu-open');
      }
      toggleBtn.setAttribute('aria-expanded', 'false');
      drawer.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      toggleBtn.focus();
    }

    toggleBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      if (expanded) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        closeMenu();
      });
    }

    if (backdrop) {
      backdrop.addEventListener('click', function () {
        closeMenu();
      });
    }

    // Keyboard support: Close on ESC and trap Tab focus
    document.addEventListener('keydown', function (e) {
      if (!drawer.classList.contains('is-active')) {
        return;
      }
      if (e.key === 'Escape') {
        closeMenu();
      } else if (e.key === 'Tab') {
        var focusables = drawer.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])');
        if (focusables.length) {
          var firstEl = focusables[0];
          var lastEl = focusables[focusables.length - 1];
          if (e.shiftKey && document.activeElement === firstEl) {
            lastEl.focus();
            e.preventDefault();
          } else if (!e.shiftKey && document.activeElement === lastEl) {
            firstEl.focus();
            e.preventDefault();
          }
        }
      }
    });
  }

  /**
   * Accessible Search Modal Dialog
   */
  function initSearchModal() {
    var modal = document.getElementById('search-modal');
    var openBtns = document.querySelectorAll('[data-action="open-search"]');
    var closeTriggers = document.querySelectorAll('[data-action="close-search"]');
    var activeTrigger = null;

    if (!modal) {
      return;
    }

    var searchInput = modal.querySelector('.search-field');

    function openSearch(trigger) {
      activeTrigger = trigger;
      modal.removeAttribute('hidden');
      document.body.style.overflow = 'hidden';

      if (searchInput) {
        setTimeout(function () {
          searchInput.focus();
        }, 50);
      }
    }

    function closeSearch() {
      modal.setAttribute('hidden', '');
      document.body.style.overflow = '';
      if (activeTrigger) {
        activeTrigger.focus();
      }
    }

    openBtns.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        openSearch(btn);
      });
    });

    closeTriggers.forEach(function (trigger) {
      trigger.addEventListener('click', function (e) {
        e.preventDefault();
        closeSearch();
      });
    });

    // Keyboard support: Close on ESC and trap Tab focus
    document.addEventListener('keydown', function (e) {
      if (modal.hasAttribute('hidden')) {
        return;
      }
      if (e.key === 'Escape') {
        closeSearch();
      } else if (e.key === 'Tab') {
        var focusables = modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])');
        if (focusables.length) {
          var firstEl = focusables[0];
          var lastEl = focusables[focusables.length - 1];
          if (e.shiftKey && document.activeElement === firstEl) {
            lastEl.focus();
            e.preventDefault();
          } else if (!e.shiftKey && document.activeElement === lastEl) {
            firstEl.focus();
            e.preventDefault();
          }
        }
      }
    });
  }

  /**
   * Accessible Rotating Topbar Advertising Ticker
   */
  function initTopbarTicker() {
    var wrapper = document.querySelector('.topbar-ticker-wrapper');
    if (!wrapper) {
      return;
    }

    var slides = wrapper.querySelectorAll('.ticker-slide');
    if (slides.length <= 1) {
      return;
    }

    var currentIndex = 0;
    var timer = null;
    var intervalMs = 4000;
    var isPaused = false;

    function showSlide(index) {
      slides.forEach(function (slide, i) {
        if (i === currentIndex && i !== index) {
          slide.classList.remove('is-active');
          slide.classList.add('is-exiting');
          setTimeout(function () {
            slide.classList.remove('is-exiting');
          }, 350);
        } else if (i === index) {
          slide.classList.remove('is-exiting');
          slide.classList.add('is-active');
        } else {
          slide.classList.remove('is-active');
          slide.classList.remove('is-exiting');
        }
      });
      currentIndex = index;
    }

    function nextSlide() {
      var next = (currentIndex + 1) % slides.length;
      showSlide(next);
    }

    function prevSlide() {
      var prev = (currentIndex - 1 + slides.length) % slides.length;
      showSlide(prev);
    }

    function startTimer() {
      stopTimer();
      timer = setInterval(function () {
        if (!isPaused) {
          nextSlide();
        }
      }, intervalMs);
    }

    function stopTimer() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    // Controls
    var nextBtn = wrapper.querySelector('[data-ticker-action="next"]');
    var prevBtn = wrapper.querySelector('[data-ticker-action="prev"]');

    if (nextBtn) {
      nextBtn.addEventListener('click', function (e) {
        e.preventDefault();
        nextSlide();
        startTimer();
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function (e) {
        e.preventDefault();
        prevSlide();
        startTimer();
      });
    }

    // Accessible pause on hover & focus
    wrapper.addEventListener('mouseenter', function () {
      isPaused = true;
    });

    wrapper.addEventListener('mouseleave', function () {
      isPaused = false;
    });

    wrapper.addEventListener('focusin', function () {
      isPaused = true;
    });

    wrapper.addEventListener('focusout', function () {
      isPaused = false;
    });

    startTimer();
  }

  /**
   * Accessible Auto-Rotating Category Carousel
   */
  function initCategoryCarousels() {
    var sections = document.querySelectorAll('.category-carousel-section');
    if (!sections.length) {
      return;
    }

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    sections.forEach(function (section) {
      var slides = section.querySelectorAll('.category-carousel-slide');
      if (slides.length <= 1) {
        return;
      }

      var dots = section.querySelectorAll('.carousel-dot');
      var prevBtn = section.querySelector('[data-action="carousel-prev"]');
      var nextBtn = section.querySelector('[data-action="carousel-next"]');
      var viewport = section.querySelector('.category-carousel-viewport');
      var shouldAutoRotate = viewport && viewport.getAttribute('data-auto-rotate') === 'true' && !prefersReducedMotion;

      var currentIndex = 0;
      var timer = null;
      var customInterval = viewport ? parseInt(viewport.getAttribute('data-interval'), 10) : NaN;
      var intervalMs = !isNaN(customInterval) && customInterval > 0 ? customInterval : 6000;
      var isPaused = false;

      function goToSlide(newIndex) {
        if (newIndex < 0) {
          newIndex = slides.length - 1;
        } else if (newIndex >= slides.length) {
          newIndex = 0;
        }

        slides.forEach(function (slide, idx) {
          if (idx === newIndex) {
            slide.classList.add('is-active');
            slide.setAttribute('aria-hidden', 'false');
          } else {
            slide.classList.remove('is-active');
            slide.setAttribute('aria-hidden', 'true');
          }
        });

        dots.forEach(function (dot, idx) {
          if (idx === newIndex) {
            dot.classList.add('is-active');
            dot.setAttribute('aria-selected', 'true');
          } else {
            dot.classList.remove('is-active');
            dot.setAttribute('aria-selected', 'false');
          }
        });

        currentIndex = newIndex;
      }

      function nextSlide() {
        goToSlide(currentIndex + 1);
      }

      function prevSlide() {
        goToSlide(currentIndex - 1);
      }

      function startTimer() {
        if (!shouldAutoRotate) {
          return;
        }
        stopTimer();
        timer = setInterval(function () {
          if (!isPaused) {
            nextSlide();
          }
        }, intervalMs);
      }

      function stopTimer() {
        if (timer) {
          clearInterval(timer);
          timer = null;
        }
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', function (e) {
          e.preventDefault();
          prevSlide();
          startTimer();
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', function (e) {
          e.preventDefault();
          nextSlide();
          startTimer();
        });
      }

      dots.forEach(function (dot) {
        dot.addEventListener('click', function (e) {
          e.preventDefault();
          var targetIndex = parseInt(dot.getAttribute('data-slide-target'), 10);
          if (!isNaN(targetIndex)) {
            goToSlide(targetIndex);
            startTimer();
          }
        });
      });

      // Pause auto-rotation on hover & focus for accessibility
      section.addEventListener('mouseenter', function () {
        isPaused = true;
      });

      section.addEventListener('mouseleave', function () {
        isPaused = false;
      });

      section.addEventListener('focusin', function () {
        isPaused = true;
      });

      section.addEventListener('focusout', function () {
        isPaused = false;
      });

      // Initialize
      goToSlide(0);
      startTimer();
    });
  }

  /**
   * Interactive 3D Flip Card Handler
   */
  function initFlipCards() {
    var cards = document.querySelectorAll('.is-flip-card');
    if (!cards.length) {
      return;
    }

    cards.forEach(function (card) {
      var frontFace = card.querySelector('.card-front');
      var backFace = card.querySelector('.card-back');
      var toggleBtn = card.querySelector('.card-flip-toggle-btn');
      var backBtn = card.querySelector('.card-flip-back-btn');

      function flipToBack() {
        card.classList.add('is-flipped');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        if (frontFace) frontFace.setAttribute('aria-hidden', 'true');
        if (backFace) backFace.setAttribute('aria-hidden', 'false');
      }

      function flipToFront() {
        card.classList.remove('is-flipped');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        if (frontFace) frontFace.setAttribute('aria-hidden', 'false');
        if (backFace) backFace.setAttribute('aria-hidden', 'true');
      }

      if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          if (card.classList.contains('is-flipped')) {
            flipToFront();
          } else {
            flipToBack();
          }
        });
      }

      if (backBtn) {
        backBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          flipToFront();
        });
      }
    });

    // Close flipped cards on ESC
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        var flippedCards = document.querySelectorAll('.is-flip-card.is-flipped');
        flippedCards.forEach(function (c) {
          c.classList.remove('is-flipped');
          var toggle = c.querySelector('.card-flip-toggle-btn');
          if (toggle) toggle.setAttribute('aria-expanded', 'false');
          var front = c.querySelector('.card-front');
          var back = c.querySelector('.card-back');
          if (front) front.setAttribute('aria-hidden', 'false');
          if (back) back.setAttribute('aria-hidden', 'true');
        });
      }
    });
  }

  /**
   * Accessible Dark / Light Theme Mode Switcher
   */
  function initThemeToggle() {
    var toggleButtons = document.querySelectorAll('.header-theme-toggle');
    if (!toggleButtons.length) {
      return;
    }

    var STORAGE_KEY = 'publication_theme_preference';

    function getActiveTheme() {
      var attrTheme = document.documentElement.getAttribute('data-theme');
      if (attrTheme === 'dark' || attrTheme === 'light') {
        return attrTheme;
      }
      try {
        var stored = localStorage.getItem(STORAGE_KEY);
        if (stored === 'dark' || stored === 'light') {
          return stored;
        }
      } catch (e) {}
      if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        return 'dark';
      }
      return 'light';
    }

    function setTheme(theme) {
      var isDark = theme === 'dark';
      document.documentElement.setAttribute('data-theme', theme);

      try {
        localStorage.setItem(STORAGE_KEY, theme);
      } catch (e) {}

      var nextModeLabel = isDark ? 'Switch to light mode' : 'Switch to dark mode';
      var tooltipTitle = isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode';

      toggleButtons.forEach(function (btn) {
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        btn.setAttribute('aria-label', nextModeLabel);
        btn.setAttribute('title', tooltipTitle);
        var srText = btn.querySelector('.theme-toggle-text');
        if (srText) {
          srText.textContent = nextModeLabel;
        }
      });
    }

    // Synchronize UI state on load
    var currentTheme = getActiveTheme();
    setTheme(currentTheme);

    // Click handler for toggle buttons
    toggleButtons.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var active = getActiveTheme();
        var targetTheme = active === 'dark' ? 'light' : 'dark';
        setTheme(targetTheme);
      });
    });

    // Listen for OS system theme changes if user hasn't set an explicit preference
    if (window.matchMedia) {
      try {
        var mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        var onMediaChange = function (e) {
          var hasUserPref = false;
          try {
            hasUserPref = !!localStorage.getItem(STORAGE_KEY);
          } catch (err) {}
          if (!hasUserPref) {
            setTheme(e.matches ? 'dark' : 'light');
          }
        };
        if (mediaQuery.addEventListener) {
          mediaQuery.addEventListener('change', onMediaChange);
        } else if (mediaQuery.addListener) {
          mediaQuery.addListener(onMediaChange);
        }
      } catch (e) {}
    }
  }
})();
