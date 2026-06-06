/**
 * Single product gallery — thumbnails, hero navigation, lightbox, swipe.
 */
(function () {
  'use strict';

  var SWIPE_THRESHOLD = 48;

  function parseImages(root) {
    var raw = root.getAttribute('data-gallery-images');

    if (!raw) {
      return [];
    }

    try {
      return JSON.parse(raw);
    } catch (error) {
      return [];
    }
  }

  function formatCounter(current, total) {
    return current + ' از ' + total;
  }

  function ProductGallery(root) {
    this.root = root;
    this.images = parseImages(root);
    this.hero = root.querySelector('[data-product-gallery-hero]');
    this.stage = root.querySelector('[data-gallery-stage]');
    this.thumbs = root.querySelectorAll('[data-product-gallery-thumb]');
    this.counter = root.querySelector('[data-gallery-counter]');
    this.prevBtn = root.querySelector('[data-gallery-prev]');
    this.nextBtn = root.querySelector('[data-gallery-next]');
    this.openBtn = root.querySelector('[data-gallery-open]');
    this.lightbox = root.querySelector('[data-product-lightbox]');
    this.lightboxImg = root.querySelector('[data-gallery-lightbox-img]');
    this.lightboxCounter = root.querySelector('[data-gallery-lightbox-counter]');
    this.lightboxPrev = root.querySelector('[data-gallery-lightbox-prev]');
    this.lightboxNext = root.querySelector('[data-gallery-lightbox-next]');
    this.currentIndex = 0;
    this.touchStartX = 0;
    this.touchStartY = 0;
    this.lastFocus = null;
    this.isAnimating = false;

    if (!this.hero || !this.images.length) {
      return;
    }

    this.bindEvents();
    this.updateUI(false);
  }

  ProductGallery.prototype.bindEvents = function () {
    var self = this;

    this.thumbs.forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        var index = parseInt(thumb.getAttribute('data-index'), 10);

        if (!isNaN(index)) {
          self.goTo(index);
        }
      });
    });

    if (this.prevBtn) {
      this.prevBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        self.prev();
      });
    }

    if (this.nextBtn) {
      this.nextBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        self.next();
      });
    }

    if (this.openBtn) {
      this.openBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        self.openLightbox();
      });
    }

    if (this.stage) {
      this.stage.addEventListener('click', function (event) {
        if (
          event.target === self.stage ||
          event.target === self.hero ||
          event.target.closest('[data-gallery-open]')
        ) {
          if (!event.target.closest('[data-gallery-prev], [data-gallery-next]')) {
            self.openLightbox();
          }
        }
      });

      this.bindSwipe(this.stage);
    }

    if (this.lightbox) {
      this.root.querySelectorAll('[data-gallery-close]').forEach(function (button) {
        button.addEventListener('click', function (event) {
          event.preventDefault();
          self.closeLightbox();
        });
      });

      if (this.lightboxPrev) {
        this.lightboxPrev.addEventListener('click', function (event) {
          event.preventDefault();
          event.stopPropagation();
          self.prev(true);
        });
      }

      if (this.lightboxNext) {
        this.lightboxNext.addEventListener('click', function (event) {
          event.preventDefault();
          event.stopPropagation();
          self.next(true);
        });
      }

      var dialog = this.lightbox.querySelector('.product-single-lightbox__dialog');

      if (dialog) {
        this.bindSwipe(dialog);
      }
    }

    this.onKeydown = function (event) {
      if (!self.lightbox || self.lightbox.hidden) {
        return;
      }

      if (event.key === 'Escape') {
        self.closeLightbox();
      }

      if (event.key === 'ArrowRight') {
        self.prev(true);
      }

      if (event.key === 'ArrowLeft') {
        self.next(true);
      }
    };

    document.addEventListener('keydown', this.onKeydown);
  };

  ProductGallery.prototype.bindSwipe = function (element) {
    var self = this;

    element.addEventListener(
      'touchstart',
      function (event) {
        if (!event.changedTouches || !event.changedTouches.length) {
          return;
        }

        self.touchStartX = event.changedTouches[0].clientX;
        self.touchStartY = event.changedTouches[0].clientY;
      },
      { passive: true }
    );

    element.addEventListener(
      'touchend',
      function (event) {
        if (!event.changedTouches || !event.changedTouches.length || self.images.length < 2) {
          return;
        }

        var deltaX = event.changedTouches[0].clientX - self.touchStartX;
        var deltaY = event.changedTouches[0].clientY - self.touchStartY;

        if (Math.abs(deltaX) < SWIPE_THRESHOLD || Math.abs(deltaX) < Math.abs(deltaY)) {
          return;
        }

        if (deltaX > 0) {
          self.prev(self.lightbox && !self.lightbox.hidden);
        } else {
          self.next(self.lightbox && !self.lightbox.hidden);
        }
      },
      { passive: true }
    );
  };

  ProductGallery.prototype.goTo = function (index, syncLightbox) {
    if (!this.images.length) {
      return;
    }

    var total = this.images.length;
    var nextIndex = ((index % total) + total) % total;

    if (nextIndex === this.currentIndex && syncLightbox !== true) {
      return;
    }

    this.currentIndex = nextIndex;
    this.updateUI(true);

    if (syncLightbox === true && this.lightbox && !this.lightbox.hidden) {
      this.updateLightboxImage();
    }
  };

  ProductGallery.prototype.prev = function (syncLightbox) {
    this.goTo(this.currentIndex - 1, syncLightbox);
  };

  ProductGallery.prototype.next = function (syncLightbox) {
    this.goTo(this.currentIndex + 1, syncLightbox);
  };

  ProductGallery.prototype.updateUI = function (animate) {
    var self = this;
    var image = this.images[this.currentIndex];

    if (!image) {
      return;
    }

    if (animate && !this.isAnimating) {
      this.isAnimating = true;
      this.hero.classList.add('is-changing');

      var self = this;
      window.setTimeout(function () {
        self.hero.src = image.url;
        self.hero.alt = image.alt || '';
        self.hero.classList.remove('is-changing');
        self.isAnimating = false;
      }, 120);
    } else {
      this.hero.src = image.url;
      this.hero.alt = image.alt || '';
    }

    if (this.counter) {
      this.counter.textContent = formatCounter(this.currentIndex + 1, this.images.length);
    }

    var activeThumb = null;

    this.thumbs.forEach(function (thumb) {
      var index = parseInt(thumb.getAttribute('data-index'), 10);
      var isActive = index === self.currentIndex;

      thumb.setAttribute('aria-selected', isActive ? 'true' : 'false');

      if (isActive) {
        thumb.setAttribute('aria-current', 'true');
        activeThumb = thumb;
      } else {
        thumb.removeAttribute('aria-current');
      }
    });

    if (activeThumb) {
      activeThumb.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest',
        inline: 'center',
      });
    }
  };

  ProductGallery.prototype.updateLightboxImage = function () {
    var image = this.images[this.currentIndex];

    if (!image || !this.lightboxImg) {
      return;
    }

    this.lightboxImg.src = image.url;
    this.lightboxImg.alt = image.alt || '';

    if (this.lightboxCounter) {
      this.lightboxCounter.textContent = formatCounter(this.currentIndex + 1, this.images.length);
    }
  };

  ProductGallery.prototype.openLightbox = function () {
    if (!this.lightbox || !this.lightboxImg) {
      return;
    }

    this.lastFocus = document.activeElement;
    this.lightbox.hidden = false;
    document.body.classList.add('product-single-lightbox-open');
    this.updateLightboxImage();

    var closeButton = this.lightbox.querySelector('.product-single-lightbox__close');

    if (closeButton) {
      closeButton.focus();
    }
  };

  ProductGallery.prototype.closeLightbox = function () {
    if (!this.lightbox) {
      return;
    }

    this.lightbox.hidden = true;
    document.body.classList.remove('product-single-lightbox-open');

    if (this.lastFocus && typeof this.lastFocus.focus === 'function') {
      this.lastFocus.focus();
    }
  };

  document.querySelectorAll('[data-product-gallery]').forEach(function (root) {
    new ProductGallery(root);
  });
})();
