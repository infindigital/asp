/* ASP Editorial — front-end interactions. */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    // Popular / Recent tabs (front page digest).
    var tabs = document.querySelectorAll('[role="tab"]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var targetId = tab.getAttribute('aria-controls');
        tabs.forEach(function (t) {
          var selected = t === tab;
          t.setAttribute('aria-selected', selected ? 'true' : 'false');
          t.setAttribute('tabindex', selected ? '0' : '-1');
          t.classList.toggle('bg-primary', selected);
          t.classList.toggle('text-on-primary', selected);
          t.classList.toggle('text-on-surface-variant', !selected);
        });
        document.querySelectorAll('[role="tabpanel"]').forEach(function (panel) {
          if (panel.id === targetId) panel.removeAttribute('hidden');
          else panel.setAttribute('hidden', '');
        });
      });
    });

    // Mobile nav toggle.
    var navToggle = document.getElementById('asp-nav-toggle');
    var mobileNav = document.getElementById('asp-mobile-nav');
    if (navToggle && mobileNav) {
      navToggle.addEventListener('click', function () {
        var open = mobileNav.hasAttribute('hidden');
        if (open) mobileNav.removeAttribute('hidden');
        else mobileNav.setAttribute('hidden', '');
        navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    // Search drawer toggle.
    var searchToggle = document.getElementById('asp-search-toggle');
    var searchDrawer = document.getElementById('asp-search');
    if (searchToggle && searchDrawer) {
      searchToggle.addEventListener('click', function () {
        var open = searchDrawer.hasAttribute('hidden');
        if (open) {
          searchDrawer.removeAttribute('hidden');
          var input = searchDrawer.querySelector('input[type="search"], input[type="text"]');
          if (input) input.focus();
        } else {
          searchDrawer.setAttribute('hidden', '');
        }
        searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    // Load more (front page latest feed).
    var loadMoreBtn = document.getElementById('asp-load-more');
    if (loadMoreBtn) {
      loadMoreBtn.addEventListener('click', function () {
        document.querySelectorAll('[data-extra-post]').forEach(function (el) {
          el.classList.remove('hidden');
          el.classList.add('flex');
        });
        var countEl = document.getElementById('asp-visible-count');
        if (countEl) countEl.textContent = countEl.getAttribute('data-total') || countEl.textContent;
        loadMoreBtn.setAttribute('disabled', 'true');
        loadMoreBtn.classList.add('opacity-60', 'cursor-not-allowed');
        var label = loadMoreBtn.querySelector('span');
        if (label) label.textContent = loadMoreBtn.getAttribute('data-done-label') || 'All loaded';
      });
    }

    // Language filter pills (archive page).
    var filterBtns = document.querySelectorAll('[data-filter]');
    if (filterBtns.length) {
      var articles = document.querySelectorAll('#asp-category-feed > [data-lang]');
      var countEl = document.getElementById('asp-article-count');
      var noResults = document.getElementById('asp-no-results');
      var activeOn = ['bg-primary', 'text-on-primary'];
      var activeOff = ['bg-surface-container-lowest', 'border', 'border-outline-variant', 'text-on-surface-variant'];
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var lang = btn.getAttribute('data-filter');
          filterBtns.forEach(function (b) {
            var isActive = b === btn;
            activeOn.forEach(function (c) { b.classList.toggle(c, isActive); });
            activeOff.forEach(function (c) { b.classList.toggle(c, !isActive); });
            b.setAttribute('aria-pressed', isActive ? 'true' : 'false');
          });
          var visible = 0;
          articles.forEach(function (card) {
            var show = lang === 'all' || card.getAttribute('data-lang') === lang;
            card.classList.toggle('hidden', !show);
            card.classList.toggle('flex', show);
            if (show) visible++;
          });
          if (countEl) countEl.textContent = String(visible);
          if (noResults) noResults.toggleAttribute('hidden', visible !== 0);
        });
      });
    }

    // Graceful image fallback.
    document.querySelectorAll('img').forEach(function (img) {
      img.addEventListener('error', function () {
        if (img.dataset.fallbackApplied) return;
        img.dataset.fallbackApplied = '1';
        img.classList.add('img-broken');
        img.removeAttribute('src');
      }, { once: true });
    });
  });
})();
