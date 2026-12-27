(function () {
  'use strict';

  var header = document.querySelector('.site-header');
  var floatCta = document.querySelector('.float-cta');
  var concierge = document.getElementById('reserve');

  function onScroll() {
    var y = window.scrollY;
    if (header) header.classList.toggle('is-solid', y > 40);
    if (floatCta) {
      var hide = y < window.innerHeight * 0.8;
      if (concierge) {
        var r = concierge.getBoundingClientRect();
        hide = hide || (r.top < window.innerHeight && r.bottom > 0);
      }
      floatCta.classList.toggle('is-on', !hide);
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu
  var toggle = document.querySelector('.menu-toggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var open = document.body.classList.toggle('menu-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.querySelectorAll('.nav a').forEach(function (a) {
      a.addEventListener('click', function () { document.body.classList.remove('menu-open'); });
    });
  }

  // Language menu
  var lang = document.querySelector('.lang');
  if (lang) {
    var btn = lang.querySelector('.lang__btn');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = lang.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function () {
      lang.classList.remove('is-open');
      btn.setAttribute('aria-expanded', 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') lang.classList.remove('is-open');
    });
  }

  // Reveal on scroll
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-in'); });
  }

  // Comparison tables: label each cell with its column so stacked rows still read on phones
  document.querySelectorAll('table.compare').forEach(function (t) {
    var heads = Array.prototype.map.call(t.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
    t.querySelectorAll('tbody tr').forEach(function (tr) {
      Array.prototype.forEach.call(tr.children, function (td, i) { if (heads[i]) td.setAttribute('data-label', heads[i]); });
    });
  });

  // Booking form
  var form = document.getElementById('stayForm');
  if (!form) return;

  var cfg = window.DSTAY || {};
  var inEl = form.querySelector('[name=checkin]');
  var outEl = form.querySelector('[name=checkout]');
  var today = new Date();
  var iso = function (d) { return d.toISOString().slice(0, 10); };
  inEl.min = iso(today);
  outEl.min = iso(today);
  inEl.addEventListener('change', function () {
    if (!inEl.value) return;
    var next = new Date(inEl.value);
    next.setDate(next.getDate() + 1);
    outEl.min = iso(next);
    if (!outEl.value || outEl.value <= inEl.value) outEl.value = iso(next);
  });

  function nights() {
    if (!inEl.value || !outEl.value) return '';
    var n = Math.round((new Date(outEl.value) - new Date(inEl.value)) / 86400000);
    return n > 0 ? String(n) : '';
  }

  function val(name) {
    var el = form.querySelector('[name="' + name + '"]:checked') || form.querySelector('[name="' + name + '"]');
    return el ? (el.value || '').trim() : '';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var err = form.querySelector('.form__error');
    err.textContent = '';
    var contact = val('contact');
    if (!val('name') || !contact) {
      err.textContent = cfg.i18n && cfg.i18n.required || 'Please fill in your name and contact.';
      return;
    }
    var isEmail = /@/.test(contact) && /\./.test(contact);
    var digits = contact.replace(/\D/g, '');
    var area = val('area');
    var notes = val('msg');
    var payload = {
      name: val('name'),
      phone: digits.length >= 6 && !isEmail ? contact : '',
      email: isEmail ? contact : '',
      contact_id: contact,
      via: val('via'),
      checkin: inEl.value,
      checkout: outEl.value,
      nights: nights(),
      guests: val('guests'),
      rooms: val('rooms'),
      budget: val('budget'),
      area: area,
      msg: notes,
      lang: document.documentElement.lang || '',
      source: 'Website concierge',
      page: location.pathname,
      utm: location.search.slice(1, 300),
      website: val('website')
    };
    var btn = form.querySelector('button[type=submit]');
    btn.disabled = true;
    fetch(cfg.endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    }).then(function (r) {
      if (!r.ok) throw new Error(String(r.status));
      return r.json();
    }).then(function () {
      form.hidden = true;
      var done = document.getElementById('stayDone');
      done.hidden = false;
      done.scrollIntoView({ behavior: 'smooth', block: 'center' });
      if (window.gtag) window.gtag('event', 'generate_lead');
      if (window.fbq) window.fbq('track', 'Lead');
    }).catch(function () {
      err.textContent = cfg.i18n && cfg.i18n.failed || 'Something went wrong. Please message us directly.';
    }).then(function () { btn.disabled = false; });
  });
})();

// Header guard: if the menu does not fit (long translations, browser auto-translate, zoom), use the menu button
(function () {
  var bar = document.querySelector('.site-header__bar');
  var nav = document.querySelector('.nav');
  var tools = document.querySelector('.header-tools');
  if (!bar || !nav || !tools) return;
  function fit() {
    document.body.classList.remove('nav-compact');
    if (getComputedStyle(nav).display === 'none') return;
    var n = nav.getBoundingClientRect();
    var t = tools.getBoundingClientRect();
    var tooTall = Array.prototype.some.call(nav.children, function (a) { return a.offsetParent && a.getClientRects().length > 1; });
    var last = 0; Array.prototype.forEach.call(nav.children, function (a) { last = Math.max(last, a.getBoundingClientRect().right); });
    // dropdowns (.nav__sub) are absolutely positioned and must not count as overflow
    if (n.right > t.left - 8 || last > t.left - 8 || tooTall) document.body.classList.add('nav-compact');
  }
  fit();
  window.addEventListener('resize', fit);
  if ('MutationObserver' in window) new MutationObserver(fit).observe(nav, { subtree: true, characterData: true, childList: true });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
})();

// Suggest the visitor's own language when we have it
(function () {
  var langs = { en: 'English', ja: '日本語', ko: '한국어', zh: '中文', ru: 'Русский', vi: 'Tiếng Việt', fr: 'Français', de: 'Deutsch' };
  var msg = { en: 'This page is available in', ja: 'このページは日本語でもご覧いただけます', ko: '이 페이지는 한국어로도 볼 수 있습니다', zh: '本页面有中文版本', ru: 'Эта страница есть на русском', vi: 'Trang này có bản', fr: 'Cette page existe en', de: 'Diese Seite gibt es auch auf' };
  var page = (document.documentElement.lang || 'en').slice(0, 2).toLowerCase();
  var want = ((navigator.languages && navigator.languages[0]) || navigator.language || '').slice(0, 2).toLowerCase();
  try { if (sessionStorage.getItem('dsLangHint')) return; } catch (e) {}
  if (!langs[want] || want === page) return;
  var link = document.querySelector('.lang__menu a[hreflang^="' + want + '"]');
  if (!link) return;
  var bar = document.createElement('div');
  bar.className = 'lang-hint';
  bar.setAttribute('translate', 'no');
  var text = want === 'en' || want === 'vi' || want === 'fr' || want === 'de' ? msg[want] + ' ' + langs[want] : msg[want];
  bar.innerHTML = '<span></span><a></a><button type="button" aria-label="×">×</button>';
  bar.querySelector('span').textContent = text;
  bar.querySelector('a').textContent = langs[want] + ' →';
  bar.querySelector('a').href = link.href;
  bar.querySelector('button').addEventListener('click', function () {
    bar.remove();
    try { sessionStorage.setItem('dsLangHint', '1'); } catch (e) {}
  });
  document.body.appendChild(bar);
})();

// Dropdowns: tap to open on touch screens
(function () {
  document.querySelectorAll('.nav__group > .nav__parent').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (document.body.classList.contains('menu-open')) return;
      if (window.matchMedia('(hover: none)').matches) {
        var g = a.parentNode;
        if (!g.classList.contains('is-open')) { e.preventDefault(); g.classList.add('is-open'); }
      }
    });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.nav__group')) document.querySelectorAll('.nav__group.is-open').forEach(function (g) { g.classList.remove('is-open'); });
  });
})();

// "Phu Quoc right now": local time and live weather (Open-Meteo, no key needed)
(function () {
  var box = document.getElementById('dsNow');
  if (!box) return;
  var lang = box.dataset.lang || 'en';
  var loc = { en: 'en-GB', ja: 'ja-JP', ko: 'ko-KR', zh: 'zh-CN', ru: 'ru-RU', vi: 'vi-VN', fr: 'fr-FR', de: 'de-DE' }[lang] || 'en-GB';
  var t = box.querySelector('[data-now=time]');
  function tick() { t.textContent = new Date().toLocaleTimeString(loc, { timeZone: 'Asia/Ho_Chi_Minh', hour: '2-digit', minute: '2-digit' }); }
  tick(); setInterval(tick, 30000);
  var icons = { 0: '☀️', 1: '🌤', 2: '⛅', 3: '☁️', 45: '🌫', 48: '🌫', 51: '🌦', 53: '🌦', 55: '🌦', 61: '🌧', 63: '🌧', 65: '🌧', 80: '🌦', 81: '🌧', 82: '⛈', 95: '⛈', 96: '⛈', 99: '⛈' };
  fetch('https://api.open-meteo.com/v1/forecast?latitude=10.22&longitude=103.96&current=temperature_2m,weather_code&timezone=Asia%2FHo_Chi_Minh')
    .then(function (r) { return r.json(); })
    .then(function (d) {
      var c = d.current || {};
      box.querySelector('[data-now=weather]').textContent = (icons[c.weather_code] || '') + ' ' + Math.round(c.temperature_2m) + '°C';
    }).catch(function () {});
})();

// Events: filter by city
(function () {
  var tabs = document.getElementById('evTabs');
  if (!tabs) return;
  tabs.addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) return;
    tabs.querySelectorAll('button').forEach(function (x) { x.classList.toggle('is-on', x === b); });
    document.querySelectorAll('.ev').forEach(function (ev) { ev.hidden = !!b.dataset.city && ev.dataset.city !== b.dataset.city; });
    document.querySelectorAll('.ev-month').forEach(function (m) { m.hidden = !m.querySelector('.ev:not([hidden])'); });
  });
})();

/* Label table cells so tables can stack as cards on phones */
(function () {
  document.querySelectorAll('.prose table').forEach(function (t) {
    var heads = [].map.call(t.querySelectorAll('thead th, tr:first-child th'), function (th) { return th.textContent.trim(); });
    if (!heads.length) return;
    t.classList.add('t-stack');
    // Long cells wrap; wide tables get balanced columns instead of overflowing
    t.querySelectorAll('td').forEach(function (td) { if (td.textContent.trim().length > 26) td.classList.add('t-long'); });
    if (heads.length >= 4) t.classList.add('t-wide');
    t.querySelectorAll('tbody tr').forEach(function (tr) {
      [].forEach.call(tr.children, function (td, i) { if (heads[i]) td.setAttribute('data-label', heads[i]); });
    });
  });
})();

/* Source lines are mostly links: keep them left-aligned so justify doesn't open wide gaps */
(function () {
  document.querySelectorAll('.prose p').forEach(function (p) {
    if (/^\s*(Nguồn|Sources?|출처|Источник|Источники|来源)\s*[:：]/i.test(p.textContent)) p.classList.add('is-src');
  });
})();

/* Keep the active category tab in view */
(function () {
  var a = document.querySelector('.filter a[aria-current]');
  if (a && a.parentNode.scrollWidth > a.parentNode.clientWidth) a.parentNode.scrollLeft = Math.max(0, a.offsetLeft - 16);
})();

/* Brand badge on every photo inside the page content */
(function () {
  var skip = '.hx-slides, .hx-cards, .brand, .site-header, .site-footer, .map, .promo, .pqt-chat, [class*="chat"], .stay__logo, svg';
  document.querySelectorAll('#main img').forEach(function (img) {
    if (img.closest(skip) || img.dataset.wm) return;
    var w = img.getAttribute('width'); if (w && +w < 160) return;
    img.dataset.wm = '1';
    var host = img.parentElement;
    var abs = getComputedStyle(img).position === 'absolute' || getComputedStyle(img).position === 'fixed';
    if (!abs && (host.tagName === 'FIGURE' || host.tagName === 'P' || (host.tagName === 'A' && host.children.length > 1))) {
      var wrap = document.createElement('span'); wrap.className = 'wm-wrap';
      img.parentNode.insertBefore(wrap, img); wrap.appendChild(img); host = wrap;
    } else if (getComputedStyle(host).position === 'static') host.style.position = 'relative';
    var b = document.createElement('span'); b.className = 'wm-badge'; b.setAttribute('aria-hidden', 'true');
    host.appendChild(b);
    if (!host.closest('.pmap__thumb')) {
      var mid = document.createElement('span'); mid.className = 'wm-mid'; mid.setAttribute('aria-hidden', 'true');
      host.appendChild(mid);
    }
  });
})();

/* Faster page changes: prefetch an internal link when the visitor hovers or touches it */
(function () {
  if (!('IntersectionObserver' in window) || navigator.connection && (navigator.connection.saveData || /2g/.test(navigator.connection.effectiveType || ''))) return;
  var done = {}, host = location.host;
  function pf(a) {
    if (!a || !a.href || a.host !== host || a.target === '_blank' || a.hasAttribute('download')) return;
    var u = a.href.split('#')[0];
    if (done[u] || u === location.href.split('#')[0] || /wp-admin|wp-login|\.(jpg|png|pdf|zip)$/i.test(u)) return;
    done[u] = 1;
    var l = document.createElement('link'); l.rel = 'prefetch'; l.href = u; document.head.appendChild(l);
  }
  var t;
  document.addEventListener('mouseover', function (e) { var a = e.target.closest && e.target.closest('a'); clearTimeout(t); if (a) t = setTimeout(function () { pf(a); }, 65); }, { passive: true });
  document.addEventListener('touchstart', function (e) { pf(e.target.closest && e.target.closest('a')); }, { passive: true });
})();
