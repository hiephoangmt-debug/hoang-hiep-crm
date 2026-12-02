/* Giữ thanh menu (logo + Trang chủ · Đáo hạn thẻ · Rút tiền thẻ · Bảng phí · Kiến thức) dính trên đầu khi cuộn */
(function () {
  if (window.__stickyNav) return; window.__stickyNav = 1;
  function find() {
    var c = document.querySelectorAll('.ladi-section, header.nav');
    for (var i = 0; i < c.length && i < 5; i++) {
      var t = c[i].textContent || '';
      if (c[i].offsetHeight > 0 && c[i].offsetHeight < 200 && /Bảng phí/.test(t) && /Kiến thức/.test(t)) return c[i];
    }
    return null;
  }

  var LINKS = [['Trang chủ', ''], ['Đáo hạn thẻ tín dụng', 'dao-han-the-tin-dung-da-nang'], ['Rút tiền thẻ tín dụng', 'rut-tien-the-tin-dung-da-nang'],
    ['Rút tiền ví trả sau', 'rut-tien-vi-tra-sau-da-nang'], ['Bảng phí', 'bang-phi'], ['Kiến thức', 'kien-thuc'], ['Giới thiệu', 'gioi-thieu']];
  function burger(s) {
    if (s.querySelector('.vt-burger')) return;
    var css = document.createElement('style');
    css.textContent = '.vt-burger{display:none;position:absolute;right:14px;top:50%;transform:translateY(-50%);z-index:9001;width:44px;height:40px;border:1px solid rgba(255,255,255,.35);border-radius:10px;background:transparent;color:#fff;font-size:22px;line-height:1;cursor:pointer}' +
      '.vt-mnav{display:none;position:absolute;left:0;right:0;top:100%;z-index:9001;background:#12264a;padding:6px 16px 12px;box-shadow:0 8px 20px rgba(0,0,0,.25)}' +
      '.vt-mnav a{display:block;padding:12px 4px;color:#fff;text-decoration:none;font:600 16px/1.3 "Be Vietnam Pro",sans-serif;border-bottom:1px solid rgba(255,255,255,.12)}.vt-mnav a:last-child{border-bottom:0}' +
      '.vt-mnav.open{display:block}@media(max-width:767px){.vt-burger{display:block}}';
    document.head.appendChild(css);
    var b = document.createElement('button'); b.className = 'vt-burger'; b.type = 'button'; b.setAttribute('aria-label', 'Mở menu'); b.innerHTML = '&#9776;';
    var m = document.createElement('nav'); m.className = 'vt-mnav'; m.setAttribute('aria-label', 'Menu');
    LINKS.forEach(function (l) { var a = document.createElement('a'); a.href = 'https://www.the-tin-dung-da-nang.com/' + l[1]; a.textContent = l[0]; m.appendChild(a); });
    b.addEventListener('click', function (e) { e.stopPropagation(); var o = m.classList.toggle('open'); b.innerHTML = o ? '&#10005;' : '&#9776;'; });
    document.addEventListener('click', function (e) { if (!m.contains(e.target)) { m.classList.remove('open'); b.innerHTML = '&#9776;'; } });
    if (getComputedStyle(s).position === 'static') s.style.position = 'relative';
    s.style.overflow = 'visible';
    s.appendChild(b); s.appendChild(m);
  }
  function init() {
    var s = find(); if (!s) return false;
    burger(s);
    var ph = document.createElement('div'); ph.style.display = 'none';
    s.parentNode.insertBefore(ph, s);
    var fixed = false;
    function on() {
      var top = (fixed ? ph : s).getBoundingClientRect().top;
      if (!fixed && top < 0) {
        ph.style.height = s.offsetHeight + 'px'; ph.style.display = 'block';
        s.style.cssText += ';position:fixed;top:0;left:0;right:0;width:100%;z-index:9000;box-shadow:0 2px 10px rgba(0,0,0,.15);overflow:visible';
        fixed = true;
      } else if (fixed && top >= 0) {
        ph.style.display = 'none';
        ['position', 'top', 'left', 'right', 'width', 'z-index', 'box-shadow'].forEach(function (k) { s.style.removeProperty(k); });
        fixed = false;
      }
    }
    window.addEventListener('scroll', on, { passive: true });
    window.addEventListener('resize', function () { if (fixed) ph.style.height = s.offsetHeight + 'px'; });
    on();
    return true;
  }
  var n = 0;
  (function tryInit() { if (!init() && n++ < 40) setTimeout(tryInit, 250); })();
})();
