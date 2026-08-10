(function () {
  'use strict';

  function initMobileNav() {
    var toggle = document.querySelector('[data-tft-mobile-toggle]');
    var panel = document.getElementById('tft-mobile-nav');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', function () {
      var open = panel.hasAttribute('hidden') || panel.classList.contains('hidden');
      if (open) {
        panel.hidden = false;
        panel.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
      } else {
        panel.hidden = true;
        panel.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', initMobileNav);
})();
