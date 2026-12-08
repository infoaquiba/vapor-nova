/**
 * Vapor Nova dashboard enhancements.
 * Mirrors the existing server-provided navigation counters; does not make
 * additional requests or change the download manager's polling lifecycle.
 */
(() => {
  'use strict';

  const counterKeys = ['active', 'waiting', 'complete', 'fail', 'ytdl'];

  const syncCounters = () => {
    counterKeys.forEach((key) => {
      const source = document.querySelector(
        '#' + key + '-downloads-counter .number'
      );
      const target = document.getElementById('nova-stat-' + key);
      if (source && target) {
        target.textContent = source.textContent.trim();
      }
    });
  };

  const start = () => {
    syncCounters();
    const navigation = document.getElementById('app-navigation');
    if (!navigation || !window.MutationObserver) return;

    const observer = new MutationObserver(syncCounters);
    observer.observe(navigation, { childList: true, subtree: true, characterData: true });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start, { once: true });
  } else {
    start();
  }
})();
