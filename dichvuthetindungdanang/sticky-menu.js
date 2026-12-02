<script>
(function(){
  if (window.__stickyNav) return; window.__stickyNav = 1;
  function find(){
    var c = document.querySelectorAll('.ladi-section, header.nav');
    for (var i = 0; i < c.length && i < 5; i++) {
      var t = c[i].textContent || '';
      if (/Bảng phí/.test(t) && /Kiến thức/.test(t) && /Trang chủ/.test(t)) return c[i];
    }
    return null;
  }
  function init(){
    var s = find(); if (!s) return false;
    var ph = document.createElement('div'); ph.style.display = 'none';
    s.parentNode.insertBefore(ph, s);
    var fixed = false;
    function on(){
      var ref = fixed ? ph : s;
      var top = ref.getBoundingClientRect().top;
      if (!fixed && top < 0) {
        ph.style.height = s.offsetHeight + 'px'; ph.style.display = 'block';
        s.style.position = 'fixed'; s.style.top = '0'; s.style.left = '0'; s.style.right = '0';
        s.style.width = '100%'; s.style.zIndex = '9000'; s.style.boxShadow = '0 2px 10px rgba(0,0,0,.12)';
        fixed = true;
      } else if (fixed && top >= 0) {
        ph.style.display = 'none';
        s.style.position = ''; s.style.top = ''; s.style.left = ''; s.style.right = '';
        s.style.width = ''; s.style.zIndex = ''; s.style.boxShadow = '';
        fixed = false;
      }
    }
    window.addEventListener('scroll', on, { passive: true }); on();
    return true;
  }
  var n = 0;
  (function tryInit(){ if (!init() && n++ < 40) setTimeout(tryInit, 250); })();
})();
</script>
