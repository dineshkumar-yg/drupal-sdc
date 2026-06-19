/**
 * Sinter Hydraulics — minimal chrome interactions.
 * Icons are rendered server-side (Twig). This only wires the mobile menu
 * and the desktop dropdown click-toggles. Section content is server-rendered
 * by Drupal paragraphs, so the demo's JS data-builders are not needed.
 */
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    var burger = document.getElementById('burger');
    var header = document.querySelector('.site-header');
    if (burger && header) {
      burger.addEventListener('click', function () {
        var open = header.classList.toggle('mobile-open');
        document.body.style.overflow = open ? 'hidden' : '';
      });
      // On mobile, tapping a parent toggles its submenu open.
      header.querySelectorAll('.has-drop > .navlink, .has-mega > .navlink').forEach(function (a) {
        a.addEventListener('click', function (e) {
          if (header.classList.contains('mobile-open')) {
            e.preventDefault();
            a.parentNode.classList.toggle('mob-open');
          }
        });
      });
    }

    // Mega menu: open/close on hover + category hover swaps the detail panel.
    var productsNav = document.getElementById('productsNav');
    if (productsNav) {
      var timer;
      var open = function () { clearTimeout(timer); productsNav.classList.add('open'); };
      var close = function () { timer = setTimeout(function () { productsNav.classList.remove('open'); }, 140); };
      productsNav.addEventListener('mouseenter', open);
      productsNav.addEventListener('mouseleave', close);

      var cats = productsNav.querySelectorAll('.mega-cat');
      var details = productsNav.querySelectorAll('.mega-detail');
      cats.forEach(function (cat) {
        cat.addEventListener('mouseenter', function () {
          var i = cat.dataset.i;
          cats.forEach(function (c) { c.classList.toggle('active', c.dataset.i === i); });
          details.forEach(function (d) { d.classList.toggle('active', d.dataset.i === i); });
        });
        // Prevent placeholder links from jumping to top.
        cat.addEventListener('click', function (e) { e.preventDefault(); });
      });
    }

    // Press-range horizontal scroller arrows.
    var scroller = document.querySelector('.range-scroller');
    if (scroller) {
      document.querySelectorAll('.rscroll').forEach(function (btn) {
        btn.addEventListener('click', function () {
          scroller.scrollBy({ left: 320 * (+btn.dataset.dir || 1), behavior: 'smooth' });
        });
      });
    }
  });
})();
