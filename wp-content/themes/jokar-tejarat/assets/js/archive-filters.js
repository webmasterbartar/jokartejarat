/**
 * Live inventory archive filtering (no full page reload).
 */
(function () {
  'use strict';

  var cfg = window.jokarArchive || {};
  var form = document.querySelector('.archive-filters__sheet');
  var live = document.getElementById('archive-live');
  var drawer = document.getElementById('archive-filter-drawer');

  if (!form || !live || !cfg.restUrl) {
    return;
  }

  var debounceTimer = null;
  var activeController = null;
  var DEBOUNCE_MS = 280;

  function buildParams(page) {
    var params = new URLSearchParams();
    var typeInput = form.querySelector('input[name="type"]');

    if (typeInput && typeInput.value) {
      params.set('type', typeInput.value);
    }

    form.querySelectorAll('input[type="checkbox"][name$="[]"]').forEach(function (input) {
      if (!input.checked) {
        return;
      }

      var name = input.name.replace(/\[\]$/, '');
      var current = params.get(name);

      if (current) {
        params.set(name, current + ',' + input.value);
      } else {
        params.set(name, input.value);
      }
    });

    if (page && page > 1) {
      params.set('paged', String(page));
    }

    return params;
  }

  function buildBrowserUrl(params) {
    var url = new URL(cfg.baseUrl || window.location.href);

    url.search = '';
    params.forEach(function (value, key) {
      url.searchParams.set(key, value);
    });

    return url.pathname + url.search + url.hash;
  }

  function setLoading(isLoading) {
    live.classList.toggle('archive-live--loading', isLoading);
    live.setAttribute('aria-busy', isLoading ? 'true' : 'false');
  }

  function closeDrawer() {
    if (drawer) {
      drawer.checked = false;
    }
  }

  function applyHtml(html) {
    live.innerHTML = html;
  }

  function pageFromUrl(href) {
    var url = href ? new URL(href, window.location.origin) : new URL(window.location.href);
    return parseInt(url.searchParams.get('paged') || url.searchParams.get('page') || '1', 10) || 1;
  }

  function fetchResults(page, pushHistory) {
    var params = buildParams(page);
    var apiUrl = new URL(cfg.restUrl, window.location.origin);

    params.forEach(function (value, key) {
      apiUrl.searchParams.set(key, value);
    });

    if (activeController) {
      activeController.abort();
    }

    activeController = new AbortController();
    setLoading(true);

    fetch(apiUrl.toString(), {
      method: 'GET',
      credentials: 'same-origin',
      signal: activeController.signal,
      headers: {
        Accept: 'application/json',
      },
    })
      .then(function (response) {
        if (!response.ok) {
          throw new Error('filter request failed');
        }
        return response.json();
      })
      .then(function (data) {
        if (!data || !data.html) {
          throw new Error('invalid filter payload');
        }

        applyHtml(data.html);

        if (pushHistory) {
          var browserUrl = data.url || buildBrowserUrl(params);
          window.history.pushState({ archiveFilter: true }, '', browserUrl);
        }

        closeDrawer();
      })
      .catch(function (error) {
        if (error && error.name === 'AbortError') {
          return;
        }
        form.submit();
      })
      .finally(function () {
        setLoading(false);
        activeController = null;
      });
  }

  function scheduleFetch(page, pushHistory) {
    window.clearTimeout(debounceTimer);
    debounceTimer = window.setTimeout(function () {
      fetchResults(page || 1, pushHistory !== false);
    }, DEBOUNCE_MS);
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    scheduleFetch(1, true);
  });

  form.addEventListener('change', function (event) {
    if (!(event.target instanceof HTMLInputElement) || event.target.type !== 'checkbox') {
      return;
    }

    scheduleFetch(1, true);
  });

  live.addEventListener('click', function (event) {
    var link = event.target.closest('a');

    if (!link || !live.contains(link)) {
      return;
    }

    var pagination = link.closest('.archive-pagination');
    var tag = link.closest('.archive-tag');

    if (!pagination && !tag) {
      return;
    }

    if (link.hostname !== window.location.hostname) {
      return;
    }

    event.preventDefault();

    var targetUrl = new URL(link.href);
    var page = parseInt(targetUrl.searchParams.get('paged') || targetUrl.searchParams.get('page') || '1', 10);

    syncFormFromUrl(targetUrl);
    fetchResults(page, true);
  });

  function syncFormFromUrl(url) {
    var params = url.searchParams;

    form.querySelectorAll('input[type="checkbox"][name$="[]"]').forEach(function (input) {
      var name = input.name.replace(/\[\]$/, '');
      var raw = params.get(name);
      var values = raw ? raw.split(',').map(function (v) { return v.trim(); }) : [];
      input.checked = values.indexOf(input.value) !== -1;
    });
  }

  window.addEventListener('popstate', function () {
    syncFormFromUrl(new URL(window.location.href));
    fetchResults(pageFromUrl(), false);
  });
})();
