"""Bản trang HTML tĩnh (LadiPage chế độ 'basic') – giữ nguyên HTML/CSS/JS:
menu dính trên đầu khi cuộn, nút ☰ trên điện thoại, form gửi thẳng về CRM (→ Telegram + email).
Nguồn: các file ladipage/*.html (đã ẩn số/brand, có ảnh minh hoạ và form) + lp-extra/old-home.html.
Chạy: python3 export_ladipage.py && python3 export_basic.py  -> basic/*.html"""
import os, re, json, html

HERE = os.path.dirname(os.path.abspath(__file__))
CRM_URL = "https://script.google.com/macros/s/AKfycbzJxDXzFGBt0fZi-18p5ZIYFtMJtRSSidJWFyIL0AHC1RezxptJ2ZbAxfgFb_DColkX/exec"
SITE = "https://www.the-tin-dung-da-nang.com/"
LINKS = [("Trang chủ", ""), ("Đáo hạn thẻ tín dụng", "dao-han-the-tin-dung-da-nang"), ("Rút tiền thẻ tín dụng", "rut-tien-the-tin-dung-da-nang"),
         ("Rút tiền ví trả sau", "rut-tien-vi-tra-sau-da-nang"), ("Bảng phí", "bang-phi"), ("Kiến thức", "kien-thuc"), ("Giới thiệu", "gioi-thieu")]

CSS = """
header.nav{position:relative!important;top:auto;z-index:900}
header.nav.vt-fixed{position:fixed!important;top:0;left:0;right:0;width:100%;box-shadow:0 2px 12px rgba(0,0,0,.18)}
body{overflow-x:clip}
html{scroll-padding-top:84px}
.side{position:static!important;top:auto!important}
@media(min-width:901px) and (min-height:980px){.side-card{position:sticky;top:84px}}
.vt-burger{display:none;align-items:center;justify-content:center;width:44px;height:40px;border:1px solid rgba(255,255,255,.35);border-radius:10px;background:transparent;color:#fff;font-size:22px;line-height:1;cursor:pointer;flex:0 0 auto}
.vt-mnav{display:none;position:absolute;left:0;right:0;top:100%;background:#12264a;padding:6px 16px 12px;box-shadow:0 10px 24px rgba(0,0,0,.25)}
.vt-mnav a{display:block;padding:13px 4px;color:#fff;text-decoration:none;font-weight:600;font-size:16px;border-bottom:1px solid rgba(255,255,255,.12)}
.vt-mnav a:last-child{border-bottom:0}
.vt-mnav.open{display:block}
@media(max-width:900px){.vt-burger{display:flex}}
.lead-form .lf-ok{text-align:center;padding:18px 6px}
.lead-form .lf-ok b{display:block;font-size:1.15rem;margin-bottom:6px}
.hero-side{display:none}
.lbx{margin:28px 0 8px;padding-top:24px;border-top:1px solid rgba(255,255,255,.14)}
.lbx-h{font-weight:800;color:#fff;font-size:1.1rem;text-align:center;margin:0 0 18px}
.lbx-g{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.lbx-t{font-weight:700;color:#ffb15c;margin:0 0 10px}
.lbx ul{list-style:none;padding:0;margin:0;display:flex;flex-wrap:wrap;gap:8px}
.lbx a{display:inline-block;padding:6px 12px;border:1px solid rgba(255,255,255,.22);border-radius:999px;color:#dbe4f5;text-decoration:none;font-size:.88rem}
.lbx a:hover{border-color:#ffb15c;color:#fff}
@media(max-width:900px){.lbx-g{grid-template-columns:1fr;gap:20px}}
@media(min-width:1100px){
.phero .container{display:grid;grid-template-columns:minmax(0,1fr) 380px;column-gap:48px}
.phero .container>*{grid-column:1}
.phero .container>.hero-side{display:block;grid-column:2;grid-row:1/span 8;align-self:start;margin-top:34px}
}
.hero-side .hs-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.16);border-radius:16px;padding:18px 20px;margin-bottom:14px;color:#dbe4f5}
.hero-side .hs-t{font-weight:800;color:#fff;font-size:1.05rem;margin:0 0 10px}
.hero-side table{width:100%;border-collapse:collapse;font-size:.95rem}
.hero-side th{font-weight:600;color:#9fb0d4;text-align:right;padding:4px 0 8px;font-size:.85rem}
.hero-side th:first-child,.hero-side td:first-child{text-align:left}
.hero-side td{padding:8px 0;border-top:1px solid rgba(255,255,255,.12);text-align:right}
.hero-side td b{color:#ffb15c}
.hero-side tr.hl td{color:#fff;font-weight:700}
.hero-side .hs-n{font-size:.85rem;color:#9fb0d4;margin:10px 0 0}
.hero-side ol{list-style:none;margin:0;padding:0;counter-reset:hs}
.hero-side ol li{counter-increment:hs;position:relative;padding:0 0 12px 40px;line-height:1.45}
.hero-side ol li:last-child{padding-bottom:0}
.hero-side ol li:before{content:counter(hs);position:absolute;left:0;top:0;width:28px;height:28px;border-radius:50%;background:#ff7a00;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;font-size:.9rem}
.hero-side ol li b{color:#fff}
.hero-side ul.hs-w{margin:0;padding:0 0 0 18px}.hero-side ul.hs-w li{margin:0 0 6px}
.hero-side .hs-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px}
.hero-side .hs-stats div{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.16);border-radius:12px;padding:10px 6px;text-align:center;font-size:.8rem;color:#c9d4ec}
.hero-side .hs-stats b{display:block;color:#ffb15c;font-size:1.15rem}
.hero-side .hs-safe{font-size:.88rem;color:#c9d4ec;margin:0}
/* Máy tính: chia 2 cột, không để 1 cột hẹp giữa trang */
@media(min-width:1100px){
section#thong-tin-nhanh>.container,section#bang-phi>.container,section#rut-tien-la-gi>.container{max-width:1160px!important}
section#thong-tin-nhanh .tlist{display:grid;grid-template-columns:1fr 1fr;gap:12px}
section#thong-tin-nhanh .tlist li{margin:0}
section#bang-phi>.container{display:grid;grid-template-columns:1.25fr 1fr;column-gap:40px;align-items:center}
section#bang-phi>.container>.center:first-child{grid-column:1;grid-row:1/span 2}
section#bang-phi>.container>div:nth-child(2){grid-column:2;grid-row:1;align-self:end}
section#bang-phi>.container>.center:last-child{grid-column:2;grid-row:2;align-self:start;text-align:left}
section#rut-tien-la-gi>.container{display:grid;grid-template-columns:1.1fr 1fr;column-gap:40px;align-items:start}
section#rut-tien-la-gi>.container>*{grid-column:1/-1}
section#rut-tien-la-gi>.container>.eyebrow{justify-self:start}
section#rut-tien-la-gi>.container>img{grid-column:1;margin:8px 0 0!important}
section#rut-tien-la-gi>.container>.tlist{grid-column:2;margin-top:8px}
section#hoi-dap .faq{max-width:1160px;grid-template-columns:1fr 1fr;align-items:start;column-gap:16px}
.scam{max-width:1160px!important}
}
/* Trang con: thẻ "làm ngay" đi theo khi cuộn ở cột phải, lấp chỗ trống dưới menu */
.side-go{display:none}
@media(min-width:901px){
.side{align-self:stretch!important;align-content:start}
.side-go{display:block;position:sticky;top:84px;background:#0b1f44;color:#dbe4f5;border-radius:18px;padding:20px 20px 18px;box-shadow:0 10px 30px rgba(11,31,68,.18)}
.side-go b{display:block;color:#fff;font-size:1.08rem;margin-bottom:10px}
.side-go ul{list-style:none;margin:0 0 14px;padding:0;display:grid;gap:8px;font-size:.92rem}
.side-go li:before{content:"✓ ";color:#ffb15c;font-weight:800}
.side-go .sg-btn{display:block;width:100%;border:0;border-radius:12px;background:#ff7a00;color:#fff;font:inherit;font-weight:700;padding:12px;cursor:pointer;text-align:center;text-decoration:none}
.side-go .sg-btn+.sg-btn{margin-top:8px;background:transparent;border:1px solid rgba(255,255,255,.35)}
}
/* Nút Zalo nổi (trên nút chat) */
#ttdz{position:fixed;right:18px;bottom:calc(90px + env(safe-area-inset-bottom,0px));z-index:2147482999;width:56px;height:56px;border-radius:50%;background:#0068ff;color:#fff;display:flex;align-items:center;justify-content:center;font:800 15px/1 "Be Vietnam Pro",system-ui,sans-serif;text-decoration:none;box-shadow:0 8px 22px rgba(0,104,255,.4)}
#ttdz:hover{filter:brightness(1.08)}
.lead-form .lf-err{color:#d93036;font-size:.9rem;margin:8px 0 0;text-align:center}
"""

JS = """
(function(){
  var CRM = '%s';
  /* Bấm Zalo: mở Zalo + báo CRM/Telegram "Khách bấm Zalo" */
  window.__ttdZalo = function(where){
    var url = 'https://zalo.me/0909669325';
    try { var p = new URLSearchParams(); p.append('loai','zalo'); p.append('dich_vu','Bấm Zalo (' + where + ')'); p.append('nguon', location.hostname + location.pathname); p.append('source', location.hostname); p.append('page', location.pathname);
      if (!(navigator.sendBeacon && navigator.sendBeacon(CRM, p))) fetch(CRM, {method:'POST', mode:'no-cors', keepalive:true, body:p}).catch(function(){}); } catch (x) {}
    try { if (window.gtag) gtag('event', 'contact', {method:'zalo'}); if (window.fbq) fbq('track', 'Contact'); } catch (x) {}
    window.open(url, '_blank');
  };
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


SEO = json.load(open(os.path.join(HERE, "seo-backup", "live-seo-2026-12-02.json"), encoding="utf-8"))
SEO_BY_FILE = {}
for _v in SEO.values():
    _u = _v["url"]
    _f = "index" if _u == SITE else "old-home" if "dichvuthetindungdanang.com" in _u else _u.rsplit("/", 1)[1]
    SEO_BY_FILE[_f + ".html"] = _v

# Trang chưa từng chạy được (không có trong bản lưu SEO) – SEO đặt tại đây
SEO_BY_FILE["ngay-sao-ke-va-ngay-den-han.html"] = {
    "title": "Ngày Sao Kê Và Ngày Đến Hạn Thẻ Tín Dụng: Cách Tính Để Không Bị Phạt",
    "description": "Phân biệt ngày sao kê, ngày đến hạn thanh toán thẻ tín dụng, cách tính 45–55 ngày miễn lãi và mẹo chọn thời điểm chi tiêu thông minh.",
    "keywords": "ngày sao kê thẻ tín dụng, ngày đến hạn thẻ tín dụng, ngày sao kê là gì, cách tính ngày miễn lãi thẻ tín dụng, ngày thanh toán thẻ tín dụng",
    "og_image": "https://w.ladicdn.com/ladisales/20845/dich-vu-the-tin-dung-da-nang-og-20261201234128522-KMVQ6.jpg",
}


def set_seo(s, name):
    """Giữ đúng SEO đang chạy (tiêu đề, mô tả, từ khoá, ảnh chia sẻ) như trước khi chuyển trang."""
    v = SEO_BY_FILE.get(name)
    if not v:
        return s
    e = lambda x: html.escape(x, quote=True)
    head, body = s.split("</head>", 1)
    head = re.sub(r"<title>.*?</title>", "<title>" + e(v["title"]) + "</title>", head, count=1, flags=re.S)
    for attr, key, val in [("name", "description", v["description"]), ("name", "keywords", v["keywords"]),
                           ("property", "og:title", v["title"]), ("property", "og:description", v["description"]),
                           ("property", "og:image", v["og_image"]), ("name", "twitter:title", v["title"]),
                           ("name", "twitter:description", v["description"]), ("name", "twitter:image", v["og_image"])]:
        tag = f'<meta {attr}="{key}" content="{e(val)}">'
        pat = rf'<meta {attr}="{re.escape(key)}" content="[^"]*"\s*/?>'
        if re.search(pat, head):
            head = re.sub(pat, lambda m: tag, head, count=1)
        else:
            head += tag + "\n"
    return head + "</head>" + body


def hero_side(name):
    """Cột phải phần đầu trang (máy tính): biểu phí, 3 bước, cam kết – không để trống khoảng bên phải."""
    if "vi-tra-sau" in name:
        first = ('<div class="hs-card"><p class="hs-t">Ví trả sau hỗ trợ</p><ul class="hs-w">'
                 '<li><b>MoMo</b> Ví Trả Sau</li><li><b>SPayLater</b> (Shopee)</li><li><b>Kredivo</b></li><li><b>Home PayLater</b></li></ul>'
                 '<p class="hs-n">Phí tuỳ ví và hạn mức – báo trước, đồng ý mới làm.</p></div>')
    else:
        hl = 2 if ("sacombank" in name or "vpbank" in name) else 0
        rows = [("Visa", "1,9%", "1,8%"), ("JCB, Mastercard", "2,0%", "1,9%"), ("Sacombank, VPBank", "2,1%", "1,9%")]
        cls = ' class="hl"'
        tr = "".join(f'<tr{cls if i == hl else ""}><td>{a}</td><td><b>{b}</b></td><td><b>{c}</b></td></tr>' for i, (a, b, c) in enumerate(rows))
        first = ('<div class="hs-card"><p class="hs-t">Biểu phí tham khảo 2026</p><table><tr><th>Loại thẻ</th><th>Đáo hạn</th><th>Rút tiền</th></tr>'
                 + tr + '</table><p class="hs-n">Báo phí trước, đồng ý mới làm, có hoá đơn từng giao dịch.</p></div>')
    steps = ('<div class="hs-card"><p class="hs-t">Làm thế nào? 3 bước</p><ol>'
             '<li><b>Để lại số hoặc chat</b> – nhận báo phí trong 5 phút.</li>'
             '<li><b>Chọn làm tại chỗ hoặc tận nơi</b> – nhân viên có mặt sau 20–30 phút.</li>'
             '<li><b>Giao dịch trước mặt bạn</b> – khoảng 15 phút, tiền mặt hoặc chuyển khoản.</li></ol></div>')
    stats = ('<div class="hs-stats"><div><b>15\'</b>mỗi giao dịch</div><div><b>7h30–21h</b>tất cả các ngày</div><div><b>30+</b>ngân hàng</div></div>')
    safe = '<p class="hs-safe">🔒 Không hỏi OTP, CVV, mật khẩu · Không yêu cầu chuyển cọc trước.</p>'
    return '<aside class="hero-side" aria-label="Tóm tắt dịch vụ">' + first + steps + stats + safe + '</aside>'


ZALO_BTN = '<a id="ttdz" href="https://zalo.me/0909669325" target="_blank" rel="noopener" aria-label="Nhắn Zalo tư vấn" title="Nhắn Zalo tư vấn" onclick="if(window.__ttdZalo){window.__ttdZalo(\'nut-noi\');return false;}">Zalo</a>'

SIDE_GO = '<div class="side-go"><b>Thẻ sắp đến hạn?</b><ul><li>Báo phí trước, đồng ý mới làm</li><li>Tận nơi khắp Đà Nẵng, 20–30 phút</li><li>7h30–21h tất cả các ngày</li></ul><button type="button" class="sg-btn" onclick="var c=document.querySelector(\'#ttdc .c-btn\');if(c)c.click()">💬 Chat báo phí ngay</button><a class="sg-btn" href="#lead1">Để lại số điện thoại</a></div>'

CHAT = open(os.path.join(HERE, "chatbox.js"), encoding="utf-8").read()


def convert(s):
    s = s.replace("header.nav{position:relative!important;backdrop-filter:none}", "")
    s = re.sub(r'<script src="https://script\.google\.com/macros/s/AKfycbyMW[^"]*"[^>]*></script>\s*', "", s)  # script cũ cần đăng nhập Google, không chạy
    s = s.replace('<meta name="ladipage-rules" content="v2">\n', "")
    s = s.replace("</style>", CSS + "</style>", 1)
    links = "".join(f'<a href="{SITE}{u}">{t}</a>' for t, u in LINKS)
    s = s.replace("</body>", ZALO_BTN + "\n<script>" + JS % (CRM_URL, repr(links)) + "</script>\n<script>" + CHAT + "</script>\n</body>", 1)
    return s


D2 = "https://www.dichvuthetindungdanang.com/"
LINKBOX_GROUPS = [
    ("Đáo hạn theo ngân hàng", [("Đáo hạn thẻ " + n + " Đà Nẵng", "dao-han-the-" + s + "-da-nang") for n, s in
        [("BIDV", "bidv"), ("Vietcombank", "vietcombank"), ("VietinBank", "vietinbank"), ("Techcombank", "techcombank"), ("VPBank", "vpbank"),
         ("MB Bank", "mb-bank"), ("ACB", "acb"), ("Sacombank", "sacombank"), ("TPBank", "tpbank"), ("VIB", "vib")]]),
    ("Theo khu vực & dịch vụ", [("Đáo hạn thẻ tín dụng Hải Châu", "dao-han-the-tin-dung-hai-chau"), ("Đáo hạn thẻ tín dụng Thanh Khê", "dao-han-the-tin-dung-thanh-khe"),
        ("Đáo hạn thẻ tín dụng Sơn Trà", "dao-han-the-tin-dung-son-tra"), ("Rút tiền thẻ tín dụng tận nơi Đà Nẵng", "rut-tien-the-tin-dung-tan-noi-da-nang"),
        ("Rút tiền thẻ tín dụng phí thấp", "rut-tien-the-tin-dung-phi-thap"), ("Rút tiền ví trả sau Đà Nẵng", "rut-tien-vi-tra-sau-da-nang"),
        ("Đáo hạn thẻ tín dụng Đà Nẵng", "dao-han-the-tin-dung-da-nang"), ("Rút tiền thẻ tín dụng Đà Nẵng", "rut-tien-the-tin-dung-da-nang"), ("Bảng phí dịch vụ", "bang-phi"),
        ("Nộp, chuyển tiền tận nơi Đà Nẵng", D2 + "dich-vu-nop-tien-chuyen-tien-tai-da-nang/"), ("Nộp tiền trả nợ thẻ tín dụng hộ", D2 + "nop-tien-tra-no-the-tin-dung-ho-da-nang/")]),
    ("Cẩm nang thẻ tín dụng", [("Đáo hạn thẻ tín dụng là gì", "dao-han-the-tin-dung-la-gi"), ("Trả chậm thẻ tín dụng bị phạt bao nhiêu", "tra-cham-the-tin-dung-bi-phat-bao-nhieu"),
        ("Ngày sao kê và ngày đến hạn", "ngay-sao-ke-va-ngay-den-han"),
        ("Mở thẻ tín dụng tại Đà Nẵng cần giấy tờ gì", D2 + "mo-the-tin-dung-tai-da-nang-can-gi/"),
        ("Trễ hạn thẻ tín dụng bao nhiêu ngày bị nợ xấu", D2 + "tre-han-the-tin-dung-1-ngay-co-sao-khong/"),
        ("Cách kiểm tra CIC online miễn phí", D2 + "cach-kiem-tra-cic-online/"),
        ("Thanh toán tối thiểu thẻ tín dụng là bao nhiêu", D2 + "thanh-toan-toi-thieu-the-tin-dung-la-gi/"),
        ("Cách tính ngày miễn lãi thẻ tín dụng", D2 + "cach-tinh-ngay-mien-lai-the-tin-dung/"),
        ("Mở thẻ tín dụng không chứng minh thu nhập", D2 + "mo-the-tin-dung-khong-chung-minh-thu-nhap/")]),
]


def linkbox(name):
    """Khối link nội bộ + link sang dichvuthetindungdanang.com ở chân mọi trang (bỏ link tới chính trang đang xem)."""
    me = "" if name == "index.html" else name[:-5]
    cols = []
    for title, items in LINKBOX_GROUPS:
        li = "".join('<li><a href="%s">%s</a></li>' % (u if u.startswith("http") else SITE + u, html.escape(t))
                     for t, u in items if u != me)
        cols.append('<div><p class="lbx-t">%s</p><ul>%s</ul></div>' % (title, li))
    return '<nav class="lbx" aria-label="Tìm nhanh dịch vụ thẻ tín dụng"><p class="lbx-h">Tìm nhanh dịch vụ thẻ tín dụng tại Đà Nẵng</p><div class="lbx-g">' + "".join(cols) + '</div></nav>'



VI_CARD_END = 'class="more">Xem chi tiết rút ví trả sau →</a>\n      </article>'
_ICO = '<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">%s</svg></div>'
MONEY_CARDS = (
    '\n      <article class="card">' + _ICO % '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9v.01M18 15v.01"/>'
    + '<h3><a href="https://www.dichvuthetindungdanang.com/nop-tien-tra-no-the-tin-dung-ho-da-nang/">Nộp tiền trả nợ thẻ tín dụng hộ</a></h3>'
    + '<p>Bận không kịp ra ngân hàng ngày đến hạn? Bạn đưa tiền mặt, bên mình nộp vào thẻ ngay tại chỗ, bạn kiểm tra trên app rồi mới xong.</p>'
    + '<ul><li>Không cần mã PIN, CVV, OTP</li><li>Đếm tiền trước mặt, có biên nhận</li><li>Phí báo trước khi làm</li></ul>'
    + '<a href="https://www.dichvuthetindungdanang.com/nop-tien-tra-no-the-tin-dung-ho-da-nang/" class="more">Xem chi tiết nộp tiền thẻ →</a>\n      </article>'
    + '\n      <article class="card">' + _ICO % '<path d="M4 8h13l-3-3"/><path d="M20 16H7l3 3"/>'
    + '<h3><a href="https://www.dichvuthetindungdanang.com/dich-vu-nop-tien-chuyen-tien-tai-da-nang/">Nộp, chuyển tiền tận nơi Đà Nẵng</a></h3>'
    + '<p>Nộp tiền mặt vào tài khoản hoặc nhận tiền mặt giao tận nơi khi bạn chuyển khoản. Làm 7h30 – 21h00 tất cả các ngày.</p>'
    + '<ul><li>Tiểu thương nộp tiền cuối ngày</li><li>Cần tiền mặt khi ATM xa, hết tiền</li><li>Phí báo trước khi làm</li></ul>'
    + '<a href="https://www.dichvuthetindungdanang.com/dich-vu-nop-tien-chuyen-tien-tai-da-nang/" class="more">Xem chi tiết nộp, chuyển tiền →</a>\n      </article>')

# Thẻ xác minh Google Search Console của www.the-tin-dung-da-nang.com – không xoá, Google kiểm tra lại định kỳ
GSC_TAG = '<meta name="google-site-verification" content="niab1SzGggrGcyes6Zl039iIvBbj1AKueAwvAeBoJYI"/>'


def main():
    out = os.path.join(HERE, "basic"); os.makedirs(out, exist_ok=True)
    srcs = [(os.path.join(HERE, "ladipage", f), f) for f in sorted(os.listdir(os.path.join(HERE, "ladipage")))]
    srcs.append((os.path.join(HERE, "lp-extra", "old-home.html"), "old-home.html"))
    for path, name in srcs:
        s = set_seo(convert(open(path, encoding="utf-8").read()), name)
        s = s.replace("<option>Rút tiền ví trả sau</option>", "<option>Rút tiền ví trả sau</option><option>Nộp, chuyển tiền</option>")
        if name == "index.html":
            s = s.replace(VI_CARD_END, VI_CARD_END + MONEY_CARDS, 1)
            s = s.replace('<meta charset="utf-8">', '<meta charset="utf-8">\n' + GSC_TAG, 1)
        s = s.replace("</aside>", SIDE_GO + "</aside>", 1) if '<aside class="side"' in s else s
        s = re.sub(r'(<section class="phero">\s*<div class="container">)', lambda m: m.group(1) + hero_side(name), s, count=1)
        if name != "old-home.html" and '<p class="disclaimer">' in s:
            s = s.replace('<p class="disclaimer">', linkbox(name) + '<p class="disclaimer">', 1)
        open(os.path.join(out, name), "w", encoding="utf-8").write(s)
        print(name, len(s) // 1024, "KB")


if __name__ == "__main__":
    main()
