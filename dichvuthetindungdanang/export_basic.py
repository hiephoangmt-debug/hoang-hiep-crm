"""Bản trang HTML tĩnh (LadiPage chế độ 'basic') – giữ nguyên HTML/CSS/JS:
menu dính trên đầu khi cuộn, nút ☰ trên điện thoại, form gửi thẳng về CRM (→ Telegram + email).
Nguồn: các file ladipage/*.html (đã ẩn số/brand, có ảnh minh hoạ và form) + lp-extra/old-home.html.
Chạy: python3 export_ladipage.py && python3 export_basic.py  -> basic/*.html"""
import os, re

HERE = os.path.dirname(os.path.abspath(__file__))
CRM_URL = "https://script.google.com/macros/s/AKfycbzJxDXzFGBt0fZi-18p5ZIYFtMJtRSSidJWFyIL0AHC1RezxptJ2ZbAxfgFb_DColkX/exec"
SITE = "https://www.the-tin-dung-da-nang.com/"
LINKS = [("Trang chủ", ""), ("Đáo hạn thẻ tín dụng", "dao-han-the-tin-dung-da-nang"), ("Rút tiền thẻ tín dụng", "rut-tien-the-tin-dung-da-nang"),
         ("Rút tiền ví trả sau", "rut-tien-vi-tra-sau-da-nang"), ("Bảng phí", "bang-phi"), ("Kiến thức", "kien-thuc"), ("Giới thiệu", "gioi-thieu")]

CSS = """
header.nav{position:relative!important;top:auto;z-index:900}
header.nav.vt-fixed{position:fixed!important;top:0;left:0;right:0;width:100%;box-shadow:0 2px 12px rgba(0,0,0,.18)}
body{overflow-x:clip}
.vt-burger{display:none;align-items:center;justify-content:center;width:44px;height:40px;border:1px solid rgba(255,255,255,.35);border-radius:10px;background:transparent;color:#fff;font-size:22px;line-height:1;cursor:pointer;flex:0 0 auto}
.vt-mnav{display:none;position:absolute;left:0;right:0;top:100%;background:#12264a;padding:6px 16px 12px;box-shadow:0 10px 24px rgba(0,0,0,.25)}
.vt-mnav a{display:block;padding:13px 4px;color:#fff;text-decoration:none;font-weight:600;font-size:16px;border-bottom:1px solid rgba(255,255,255,.12)}
.vt-mnav a:last-child{border-bottom:0}
.vt-mnav.open{display:block}
@media(max-width:900px){.vt-burger{display:flex}}
.lead-form .lf-ok{text-align:center;padding:18px 6px}
.lead-form .lf-ok b{display:block;font-size:1.15rem;margin-bottom:6px}
.lead-form .lf-err{color:#d93036;font-size:.9rem;margin:8px 0 0;text-align:center}
"""

JS = """
(function(){
  var CRM = '%s';
  /* Menu ☰ trên điện thoại */
  var nav = document.querySelector('header.nav .nav-in');
  if (nav) {
    var b = document.createElement('button'); b.type = 'button'; b.className = 'vt-burger'; b.setAttribute('aria-label', 'Mở menu'); b.innerHTML = '&#9776;';
    var m = document.createElement('nav'); m.className = 'vt-mnav'; m.setAttribute('aria-label', 'Menu');
    m.innerHTML = %s;
    nav.appendChild(b); nav.parentNode.appendChild(m);
    b.addEventListener('click', function(e){ e.stopPropagation(); var o = m.classList.toggle('open'); b.innerHTML = o ? '&#10005;' : '&#9776;'; b.setAttribute('aria-expanded', o); });
    document.addEventListener('click', function(e){ if (!m.contains(e.target)) { m.classList.remove('open'); b.innerHTML = '&#9776;'; } });
  }
  /* Menu dính trên đầu khi cuộn (position:fixed – chạy cả Safari/điện thoại) */
  var hd = document.querySelector('header.nav');
  if (hd) {
    var ph = document.createElement('div'); ph.style.display = 'none'; hd.parentNode.insertBefore(ph, hd);
    var fx = false;
    var onS = function(){
      var top = (fx ? ph : hd).getBoundingClientRect().top;
      if (!fx && top < 0) { ph.style.height = hd.offsetHeight + 'px'; ph.style.display = 'block'; hd.classList.add('vt-fixed'); fx = true; }
      else if (fx && top >= 0) { ph.style.display = 'none'; hd.classList.remove('vt-fixed'); fx = false; }
    };
    window.addEventListener('scroll', onS, {passive: true}); window.addEventListener('resize', onS); onS();
  }
  /* Form để lại số -> CRM (lưu Google Sheet + báo Telegram + email) */
  document.querySelectorAll('form.lead-form').forEach(function(f){
    f.addEventListener('submit', function(e){
      e.preventDefault();
      var g = function(n){ var x = f.querySelector('[name="' + n + '"]'); return x ? x.value.trim() : ''; };
      var phone = g('phone').replace(/[^0-9+]/g, '');
      var err = f.querySelector('.lf-err'); if (!err) { err = document.createElement('p'); err.className = 'lf-err'; f.appendChild(err); }
      if (!/^(\\+?84|0)\\d{8,10}$/.test(phone)) { err.textContent = 'Vui lòng nhập đúng số điện thoại để nhân viên gọi lại.'; return; }
      err.textContent = '';
      var p = new URLSearchParams();
      p.append('name', g('name')); p.append('phone', phone); p.append('dich_vu', g('dich_vu')); p.append('ghi_chu', g('ghi_chu'));
      p.append('nguon', location.hostname + location.pathname); p.append('source', location.hostname); p.append('page', location.pathname);
      try { fetch(CRM, {method: 'POST', mode: 'no-cors', keepalive: true, body: p}).catch(function(){}); } catch (x) {}
      try { if (window.gtag) gtag('event', 'generate_lead'); if (window.fbq) fbq('track', 'Lead'); } catch (x) {}
      f.innerHTML = '<div class="lf-ok"><b>✅ Đã nhận thông tin!</b>Nhân viên sẽ gọi lại báo phí cho bạn trong khoảng 5 phút (7h30 – 21h00).</div>';
    });
  });
})();
"""


def convert(s):
    s = s.replace("header.nav{position:relative!important;backdrop-filter:none}", "")
    s = re.sub(r'<script src="https://script\.google\.com/macros/s/AKfycbyMW[^"]*"[^>]*></script>\s*', "", s)  # script cũ cần đăng nhập Google, không chạy
    s = s.replace('<meta name="ladipage-rules" content="v2">\n', "")
    s = s.replace("</style>", CSS + "</style>", 1)
    links = "".join(f'<a href="{SITE}{u}">{t}</a>' for t, u in LINKS)
    s = s.replace("</body>", "<script>" + JS % (CRM_URL, repr(links)) + "</script>\n</body>", 1)
    return s


def main():
    out = os.path.join(HERE, "basic"); os.makedirs(out, exist_ok=True)
    srcs = [(os.path.join(HERE, "ladipage", f), f) for f in sorted(os.listdir(os.path.join(HERE, "ladipage")))]
    srcs.append((os.path.join(HERE, "lp-extra", "old-home.html"), "old-home.html"))
    for path, name in srcs:
        s = convert(open(path, encoding="utf-8").read())
        open(os.path.join(out, name), "w", encoding="utf-8").write(s)
        print(name, len(s) // 1024, "KB")


if __name__ == "__main__":
    main()
