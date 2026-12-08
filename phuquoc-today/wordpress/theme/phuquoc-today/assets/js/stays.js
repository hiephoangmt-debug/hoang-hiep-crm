(function () {
  'use strict';

  var cfg = window.DSTAYS || { stays: [] };
  var list = document.getElementById('stayList');
  var form = document.getElementById('stayFilters');
  // Price-guide cards pre-fill the concierge form too
  document.addEventListener('click', function (e) {
    var a = e.target.closest('.gcard__cta');
    if (!a) return;
    e.preventDefault();
    var stay = document.getElementById('stayForm');
    if (stay) {
      var msg = stay.querySelector('[name=msg]');
      var line = (cfg.interested || 'I am interested in') + ': ' + a.dataset.stay;
      if (msg && msg.value.indexOf(line) === -1) msg.value = (msg.value ? msg.value + '\n' : '') + line;
      stay.querySelectorAll('[name=area]').forEach(function (r) { if (r.value === a.dataset.areaLabel) r.checked = true; });
    }
    var t = document.getElementById('reserve');
    if (t) t.scrollIntoView({ behavior: 'smooth' });
  });

  if (!list || !form) return;

  var cards = Array.prototype.slice.call(list.querySelectorAll('.stay'));
  var byId = {};
  cfg.stays.forEach(function (s) { byId[s.id] = s; });

  // Map with price pins
  var map = null;
  var markers = {};
  var mapEl = document.getElementById('stayMap');
  if (window.L && mapEl) {
    map = L.map(mapEl, { scrollWheelZoom: false, zoomControl: true }).setView([10.23, 103.97], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    cfg.stays.forEach(function (s) {
      if (s.lat === null || s.lng === null) return;
      var icon = L.divIcon({ className: 'pin', html: '<span>' + s.pin + '</span>', iconSize: null });
      var m = L.marker([s.lat, s.lng], { icon: icon, title: s.name }).addTo(map);
      m.on('click', function () {
        var card = list.querySelector('.stay[data-id="' + s.id + '"]');
        if (card) {
          card.scrollIntoView({ behavior: 'smooth', block: 'center' });
          flash(card);
        }
      });
      markers[s.id] = m;
    });
  }

  function flash(card) {
    card.classList.add('is-hot');
    setTimeout(function () { card.classList.remove('is-hot'); }, 1600);
  }

  cards.forEach(function (card) {
    var id = card.getAttribute('data-id');
    card.addEventListener('mouseenter', function () {
      var m = markers[id];
      if (m && m._icon) m._icon.classList.add('is-hot');
    });
    card.addEventListener('mouseleave', function () {
      var m = markers[id];
      if (m && m._icon) m._icon.classList.remove('is-hot');
    });
  });

  function apply() {
    var f = {
      area: form.area.value,
      type: form.type.value,
      stars: parseInt(form.stars.value || '0', 10),
      max: parseInt(form.max.value || '0', 10),
      sort: form.sort.value
    };
    var shown = cards.filter(function (c) {
      var ok = (!f.area || c.dataset.area === f.area) &&
        (!f.type || c.dataset.type === f.type) &&
        (!f.stars || parseInt(c.dataset.stars, 10) >= f.stars) &&
        (!f.max || (parseInt(c.dataset.price, 10) > 0 && parseInt(c.dataset.price, 10) <= f.max));
      c.hidden = !ok;
      var m = markers[c.dataset.id];
      if (m && map) {
        if (ok) m.addTo(map); else map.removeLayer(m);
      }
      return ok;
    });
    var key = function (c) { return parseInt(c.dataset.price, 10) || (f.sort === 'low' ? Infinity : -1); };
    shown.sort(function (a, b) {
      if (f.sort === 'low') return key(a) - key(b);
      if (f.sort === 'high') return key(b) - key(a);
      return parseInt(a.dataset.order, 10) - parseInt(b.dataset.order, 10);
    });
    shown.forEach(function (c) { list.insertBefore(c, document.getElementById('stayNone')); });
    document.getElementById('stayCount').textContent = shown.length;
    document.getElementById('stayNone').hidden = shown.length > 0;
    fit(shown);
  }

  function fit(shown) {
    if (!map) return;
    var pts = shown.map(function (c) { return byId[c.dataset.id]; })
      .filter(function (s) { return s && s.lat !== null && s.lng !== null; })
      .map(function (s) { return [s.lat, s.lng]; });
    if (pts.length > 1) map.fitBounds(pts, { padding: [40, 40], maxZoom: 14 });
    else if (pts.length === 1) map.setView(pts[0], 14);
  }

  form.addEventListener('change', apply);
  fit(cards);

  // List / map toggle on small screens
  form.querySelectorAll('[data-view]').forEach(function (b) {
    b.addEventListener('click', function () {
      form.querySelectorAll('[data-view]').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      document.body.classList.toggle('stays-map-view', b.dataset.view === 'map');
      if (map) setTimeout(function () { map.invalidateSize(); fit(cards.filter(function (c) { return !c.hidden; })); }, 50);
    });
  });

  // Type tabs mirror the Type filter
  var tabs = document.getElementById('stayTabs');
  if (tabs) {
    tabs.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b || b.disabled) return;
      form.type.value = b.dataset.type;
      apply();
      syncTabs();
    });
    form.type.addEventListener('change', syncTabs);
  }
  function syncTabs() {
    if (!tabs) return;
    tabs.querySelectorAll('button').forEach(function (b) { b.classList.toggle('is-on', b.dataset.type === form.type.value); });
  }

  // Expand / collapse details
  list.addEventListener('click', function (e) {
    var more = e.target.closest('.stay__more');
    if (more) {
      var card = more.closest('.stay');
      var panel = document.getElementById(more.getAttribute('aria-controls'));
      var open = panel.hidden;
      panel.hidden = !open;
      card.classList.toggle('is-open', open);
      more.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (!more.dataset.show) more.dataset.show = more.textContent;
      more.textContent = open ? more.dataset.hide : more.dataset.show;
      if (open && window.gtag) window.gtag('event', 'view_item', { item_name: card.querySelector('h3').textContent });
      return;
    }
    var q = e.target.closest('.rooms__quote');
    if (q) {
      var cta = q.closest('.stay').querySelector('.stay__cta');
      cta.dataset.room = q.dataset.room;
      cta.click();
    }
  });

  // "Get a quote" pre-fills the concierge form
  list.addEventListener('click', function (e) {
    var a = e.target.closest('.stay__cta');
    if (!a) return;
    e.preventDefault();
    var stay = document.getElementById('stayForm');
    var target = document.getElementById('reserve');
    if (stay) {
      var msg = stay.querySelector('[name=msg]');
      var line = (cfg.interested || 'I am interested in') + ': ' + a.dataset.stay + (a.dataset.room ? ' — ' + a.dataset.room : '');
      delete a.dataset.room;
      if (msg && msg.value.indexOf(line) === -1) msg.value = (msg.value ? msg.value + '\n' : '') + line;
      var label = a.dataset.areaLabel;
      stay.querySelectorAll('[name=area]').forEach(function (r) { if (r.value === label) r.checked = true; });
    }
    if (target) target.scrollIntoView({ behavior: 'smooth' });
  });
})();