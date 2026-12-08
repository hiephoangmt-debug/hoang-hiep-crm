(function () {
  'use strict';

  var form = document.getElementById('flightForm');
  if (!form) return;
  var cfg = window.DSTAY || {};
  var depart = form.querySelector('[name=depart]');
  var ret = form.querySelector('[name=return]');
  var today = new Date().toISOString().slice(0, 10);
  depart.min = today;
  ret.min = today;
  depart.addEventListener('change', function () { ret.min = depart.value || today; });

  form.querySelectorAll('[name=trip]').forEach(function (r) {
    r.addEventListener('change', function () {
      var oneway = form.querySelector('[name=trip]:checked').value === 'oneway';
      form.querySelector('[data-return]').style.visibility = oneway ? 'hidden' : '';
    });
  });

  function v(name) {
    var el = form.querySelector('[name="' + name + '"]:checked') || form.querySelector('[name="' + name + '"]');
    return el ? (el.value || '').trim() : '';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var err = form.querySelector('.form__error');
    err.textContent = '';
    var contact = v('contact');
    if (!v('name') || !contact || !v('from')) {
      err.textContent = cfg.i18n && cfg.i18n.required || 'Please fill in your name and contact.';
      return;
    }
    var oneway = v('trip') === 'oneway';
    var isEmail = /@/.test(contact) && /\./.test(contact);
    var lines = [
      '✈ ' + v('from') + ' → ' + v('to') + (oneway ? ' (one way)' : ' (return)'),
      'Pax: ' + v('adults') + ' ADT / ' + v('children') + ' CHD / ' + v('infants') + ' INF · ' + v('cabin'),
      form.querySelector('[name=hotel]').checked ? '+ Hotel wanted' : '',
      v('msg')
    ].filter(Boolean);
    var payload = {
      name: v('name'),
      phone: contact.replace(/\D/g, '').length >= 6 && !isEmail ? contact : '',
      email: isEmail ? contact : '',
      contact_id: contact,
      via: '',
      checkin: depart.value,
      checkout: oneway ? '' : ret.value,
      guests: String(parseInt(v('adults'), 10) + parseInt(v('children'), 10) + parseInt(v('infants'), 10)),
      rooms: '',
      budget: '',
      area: '',
      msg: lines.join('\n'),
      lang: document.documentElement.lang || '',
      source: 'Flight ticket',
      page: location.pathname,
      utm: location.search.slice(1, 300),
      website: v('website')
    };
    var btn = form.querySelector('button[type=submit]');
    btn.disabled = true;
    fetch(cfg.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
      .then(function () {
        form.hidden = true;
        document.getElementById('flightDone').hidden = false;
        if (window.gtag) window.gtag('event', 'generate_lead', { lead_type: 'flight' });
      })
      .catch(function () { err.textContent = cfg.i18n && cfg.i18n.failed || 'Something went wrong.'; })
      .then(function () { btn.disabled = false; });
  });
})();
