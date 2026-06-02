/**
 * Customs calculator — inline hero + live recalc on abzar page.
 */
(function () {
  'use strict';

  if (typeof window.jokarCalc === 'undefined') {
    return;
  }

  var rates = window.jokarCalc.rates || {};
  var dutyMap = window.jokarCalc.dutyByYear || {};
  var i18n = window.jokarCalc.i18n || {};

  function formatEuro(num) {
    var n = Math.max(0, Math.round(num));
    return '€ ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  function formatIrr(num) {
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') + ' ' + (i18n.irrSuffix || 'تومان');
  }

  function parsePrice(raw) {
    if (!raw) {
      return 0;
    }
    var s = String(raw).replace(/[^\d.]/g, '');
    return s ? parseFloat(s) : 0;
  }

  function dutyForYear(y) {
    var key = String(y);
    if (dutyMap[key]) {
      return dutyMap[key];
    }
    if (y >= 2025) {
      return 0.24;
    }
    if (y <= 2018) {
      return 0.4;
    }
    return 0.34;
  }

  function modelLabelFromSelect(select) {
    if (!select || select.selectedIndex < 0) {
      return '';
    }
    var opt = select.options[select.selectedIndex];
    if (!opt || !opt.value) {
      return '';
    }
    return opt.textContent.trim();
  }

  function initPanel(panel) {
    var form = panel.querySelector('[data-jokar-calc-form]');
    if (!form) {
      return;
    }

    var brand = form.querySelector('[data-jokar-calc-brand]');
    var year = form.querySelector('[data-jokar-calc-year]');
    var price = form.querySelector('[data-jokar-calc-price]');
    var resultsRoot = panel.querySelector('[data-jokar-calc-results]');
    var submitBtn = form.querySelector('[data-jokar-calc-submit]');
    var isInline = form.hasAttribute('data-jokar-calc-inline');
    var metaEl = resultsRoot ? resultsRoot.querySelector('[data-jokar-calc-meta]') : null;
    var totalEurEl = resultsRoot ? resultsRoot.querySelector('[data-jokar-calc-total-eur]') : null;
    var totalIrrEl = resultsRoot ? resultsRoot.querySelector('[data-jokar-calc-total-irr]') : null;
    var hasCalculated = false;

    function fillPriceFromBrand() {
      if (!brand || !price) {
        return;
      }
      var opt = brand.options[brand.selectedIndex];
      if (!opt || !opt.getAttribute('data-price')) {
        return;
      }
      if (parsePrice(price.value) > 0) {
        return;
      }
      price.value = opt.getAttribute('data-price');
    }

    function resetEmpty() {
      if (!resultsRoot || !isInline) {
        return;
      }
      hasCalculated = false;
      resultsRoot.classList.add('is-empty');
      if (metaEl) {
        metaEl.hidden = true;
        metaEl.textContent = '';
      }
      if (totalEurEl) {
        totalEurEl.textContent = '—';
      }
      if (totalIrrEl) {
        totalIrrEl.textContent = '';
      }
    }

    function showFilled() {
      if (!resultsRoot) {
        return;
      }
      if (isInline) {
        resultsRoot.classList.remove('is-empty');
      } else {
        resultsRoot.hidden = false;
      }
    }

    function renderLive() {
      if (!resultsRoot) {
        return false;
      }

      var purchase = parsePrice(price && price.value);
      if (purchase <= 0) {
        return false;
      }

      var y = year ? parseInt(year.value, 10) : new Date().getFullYear();
      var freight = purchase * (rates.freight_pct || 0.045);
      var insurance = purchase * (rates.insurance_pct || 0.01);
      var cif = purchase + freight + insurance;
      var dutyPct = dutyForYear(y);
      var duty = cif * dutyPct;
      var vat = (cif + duty) * (rates.vat_pct || 0.09);
      var clearance = Math.max(rates.clearance_min || 1200, cif * (rates.clearance_pct || 0.025));
      var broker = rates.broker_flat || 1800;
      var registration = rates.registration_flat || 650;
      var total = cif + duty + vat + clearance + broker + registration;
      var irr = total * (rates.eur_to_irr || 75000000);

      var modelName = modelLabelFromSelect(brand);
      if (metaEl) {
        metaEl.hidden = false;
        if (modelName) {
          metaEl.textContent = modelName + ' — ' + (i18n.modelYearPrefix || 'مدل') + ' ' + y;
        } else {
          metaEl.textContent = (i18n.modelYearPrefix || 'مدل') + ' ' + y;
        }
      }

      var rows = resultsRoot.querySelectorAll('.results-row__value');
      if (rows.length >= 6) {
        rows[0].textContent = formatEuro(purchase);
        rows[1].textContent = formatEuro(freight + insurance);
        rows[2].textContent = formatEuro(cif);
        rows[3].textContent = formatEuro(duty);
        rows[4].textContent = formatEuro(vat);
        rows[5].textContent = formatEuro(clearance + broker + registration);
      }

      if (totalEurEl) {
        totalEurEl.textContent = formatEuro(total);
      }
      if (totalIrrEl) {
        totalIrrEl.textContent = formatIrr(irr);
      }

      var empty = resultsRoot.querySelector('.results-card__empty');
      if (empty) {
        empty.remove();
      }

      showFilled();
      return true;
    }

    function runCalculate() {
      if (!brand || !brand.value) {
        resetEmpty();
        return;
      }

      fillPriceFromBrand();

      var purchase = parsePrice(price && price.value);
      if (purchase <= 0) {
        resetEmpty();
        return;
      }

      hasCalculated = true;
      renderLive();
    }

    brand &&
      brand.addEventListener('change', function () {
        if (!brand.value) {
          resetEmpty();
          return;
        }

        fillPriceFromBrand();

        if (hasCalculated) {
          renderLive();
        }
      });

    if (year) {
      year.addEventListener('change', function () {
        if (hasCalculated && brand && brand.value) {
          renderLive();
        }
      });
    }

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (isInline) {
        runCalculate();
      } else {
        renderLive();
      }
    });

    if (submitBtn) {
      submitBtn.addEventListener('click', function (event) {
        event.preventDefault();
        if (isInline) {
          runCalculate();
        } else {
          renderLive();
        }
      });
    }

    if (!isInline) {
      form.addEventListener('input', renderLive);
      form.addEventListener('change', function () {
        fillPriceFromBrand();
        renderLive();
      });
    } else if (price) {
      price.addEventListener('input', function () {
        if (hasCalculated && brand && brand.value) {
          renderLive();
        }
      });
    }
  }

  document.querySelectorAll('[data-jokar-calculator]').forEach(initPanel);
})();
