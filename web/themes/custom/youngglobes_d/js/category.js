/**
 * Category landing page — tonnage filter + read-more (progressive enhancement).
 * Cards are server-rendered; this only hides/shows by tonnage and toggles copy.
 */
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    // Read more / less.
    document.querySelectorAll('[data-cdesc-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var wrap = btn.parentNode.querySelector('[data-cdesc]');
        if (!wrap) { return; }
        var collapsed = wrap.classList.toggle('is-collapsed');
        btn.firstChild.textContent = collapsed ? 'Read more ' : 'Read less ';
      });
    });

    // Tonnage filter.
    var grid = document.querySelector('[data-grid]');
    var toolbar = document.querySelector('[data-toolbar]');
    if (!grid || !toolbar) { return; }
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.prd-card'));
    var countEl = toolbar.querySelector('.ct-count b');
    var total = cards.length;

    var test = {
      all: function () { return true; },
      l315: function (t) { return t <= 315; },
      l630: function (t) { return t <= 630; },
      l1250: function (t) { return t <= 1250; },
      h1600: function (t) { return t >= 1600; },
    };

    toolbar.querySelectorAll('.ct-chip').forEach(function (chip) {
      chip.addEventListener('click', function () {
        toolbar.querySelectorAll('.ct-chip').forEach(function (c) { c.classList.remove('active'); });
        chip.classList.add('active');
        var fn = test[chip.dataset.f] || test.all;
        var shown = 0;
        cards.forEach(function (card) {
          var ok = fn(parseInt(card.dataset.ton, 10));
          card.style.display = ok ? '' : 'none';
          if (ok) { shown++; }
        });
        if (countEl) { countEl.textContent = shown; }
      });
    });
  });
})();
