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
  function init() {
    var s = find(); if (!s) return false;
    var ph = document.createElement('div'); ph.style.display = 'none';
    s.parentNode.insertBefore(ph, s);
    var fixed = false;
    function on() {
      var top = (fixed ? ph : s).getBoundingClientRect().top;
      if (!fixed && top < 0) {
        ph.style.height = s.offsetHeight + 'px'; ph.style.display = 'block';
        s.style.cssText += ';position:fixed;top:0;left:0;right:0;width:100%;z-index:9000;box-shadow:0 2px 10px rgba(0,0,0,.15)';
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
