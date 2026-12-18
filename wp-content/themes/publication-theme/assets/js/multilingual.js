/**
 * Publication Theme - Multilingual Language Switcher Controller
 * 
 * Supports English (en), Hindi (hi), and Marathi (mr).
 * Vanilla ES6, accessible, with Google Neural Translation integration.
 */
(function() {
  'use strict';

  var LANGS = {
    'en': { code: 'en', name: 'English', native: 'English', label: 'English' },
    'hi': { code: 'hi', name: 'Hindi', native: 'हिन्दी', label: 'हिन्दी' },
    'mr': { code: 'mr', name: 'Marathi', native: 'मराठी', label: 'मराठी' }
  };

  function getSavedLang() {
    try {
      // Check URL query parameter first (?lang=hi or ?lang=mr)
      var urlParams = new URLSearchParams(window.location.search);
      var urlLang = urlParams.get('lang');
      if (urlLang && LANGS[urlLang]) {
        return urlLang;
      }

      var saved = localStorage.getItem('publication_site_lang');
      if (saved && LANGS[saved]) {
        return saved;
      }
      // Check googtrans cookie: format "/en/hi" or "/en/mr"
      var match = document.cookie.match(/(?:^|;\s*)googtrans=\/en\/([a-z]{2})/);
      if (match && match[1] && LANGS[match[1]]) {
        return match[1];
      }
    } catch (e) {}
    return 'en';
  }

  function setLanguageCookie(lang) {
    var domain = window.location.hostname;
    var cookieVal = '/en/' + lang;
    var expires = new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toUTCString();

    document.cookie = 'googtrans=' + cookieVal + '; expires=' + expires + '; path=/; SameSite=Lax';
    if (domain && domain.indexOf('.') !== -1) {
      document.cookie = 'googtrans=' + cookieVal + '; expires=' + expires + '; domain=.' + domain + '; path=/; SameSite=Lax';
    }
  }

  function applyLanguage(lang, triggerTranslate) {
    if (!LANGS[lang]) lang = 'en';

    try {
      localStorage.setItem('publication_site_lang', lang);
    } catch (e) {}

    setLanguageCookie(lang);

    // Update document HTML lang attribute
    document.documentElement.lang = lang;
    document.documentElement.setAttribute('data-current-lang', lang);

    // Update UI Active states
    var widget = document.getElementById('pub-lang-widget');
    if (widget) {
      var activeLabel = widget.querySelector('.pub-lang-active-label');
      if (activeLabel) {
        activeLabel.textContent = LANGS[lang].native;
      }

      var optionBtns = widget.querySelectorAll('.pub-lang-option-btn');
      optionBtns.forEach(function(btn) {
        if (btn.getAttribute('data-lang') === lang) {
          btn.classList.add('is-active');
          btn.setAttribute('aria-selected', 'true');
        } else {
          btn.classList.remove('is-active');
          btn.setAttribute('aria-selected', 'false');
        }
      });
    }

    // Trigger Google Translate engine
    if (triggerTranslate !== false) {
      var select = document.querySelector('.goog-te-combo');
      if (select) {
        select.value = lang;
        select.dispatchEvent(new Event('change'));
      } else if (lang !== 'en') {
        // If Google combo element hasn't finished loading yet, reload page with cookie
        if (!window.location.hash.includes('googtrans')) {
          window.location.reload();
        }
      } else {
        // If resetting to English and combo not available
        var iframe = document.querySelector('iframe.goog-te-banner-frame');
        if (iframe) {
          window.location.reload();
        }
      }
    }
  }

  // Global Google Translate Init Callback
  window.googleTranslateElementInit = function() {
    if (window.google && window.google.translate) {
      new window.google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,hi,mr',
        autoDisplay: false
      }, 'google_translate_element');

      // Re-apply saved language once Google combo is available
      var savedLang = getSavedLang();
      if (savedLang && savedLang !== 'en') {
        setTimeout(function() {
          var select = document.querySelector('.goog-te-combo');
          if (select) {
            select.value = savedLang;
            select.dispatchEvent(new Event('change'));
          }
        }, 300);
      }
    }
  };

  function initMultilingualWidget() {
    var widget = document.getElementById('pub-lang-widget');
    if (!widget) return;

    var triggerBtn = widget.querySelector('.pub-lang-trigger');
    var optionBtns = widget.querySelectorAll('.pub-lang-option-btn');

    var currentLang = getSavedLang();
    applyLanguage(currentLang, false);

    // Toggle dropdown open / close
    if (triggerBtn) {
      triggerBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        var isOpen = widget.classList.contains('is-open');
        if (isOpen) {
          widget.classList.remove('is-open');
          triggerBtn.setAttribute('aria-expanded', 'false');
        } else {
          widget.classList.add('is-open');
          triggerBtn.setAttribute('aria-expanded', 'true');
        }
      });
    }

    // Click outside to close
    document.addEventListener('click', function(e) {
      if (!widget.contains(e.target)) {
        widget.classList.remove('is-open');
        if (triggerBtn) {
          triggerBtn.setAttribute('aria-expanded', 'false');
        }
      }
    });

    // Press Escape to close
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && widget.classList.contains('is-open')) {
        widget.classList.remove('is-open');
        if (triggerBtn) {
          triggerBtn.setAttribute('aria-expanded', 'false');
          triggerBtn.focus();
        }
      }
    });

    // Language Option Clicks
    optionBtns.forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        var targetLang = btn.getAttribute('data-lang');
        if (targetLang && LANGS[targetLang]) {
          applyLanguage(targetLang, true);
        }
        widget.classList.remove('is-open');
        if (triggerBtn) {
          triggerBtn.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMultilingualWidget);
  } else {
    initMultilingualWidget();
  }
})();
