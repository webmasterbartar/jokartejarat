/**
 * Single product gallery — swap hero image from thumbnails.
 */
(function () {
  'use strict';

  document.querySelectorAll('[data-product-gallery]').forEach(function (root) {
    var hero = root.querySelector('[data-product-gallery-hero]');
    var thumbs = root.querySelectorAll('[data-product-gallery-thumb]');

    if (!hero || !thumbs.length) {
      return;
    }

    thumbs.forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        var fullSrc = thumb.getAttribute('data-full-src');
        var fullAlt = thumb.getAttribute('data-full-alt');

        if (fullSrc) {
          hero.src = fullSrc;
        }
        if (fullAlt) {
          hero.alt = fullAlt;
        }

        thumbs.forEach(function (item) {
          item.removeAttribute('aria-current');
        });
        thumb.setAttribute('aria-current', 'true');
      });
    });
  });
})();
