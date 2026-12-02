#!/usr/bin/env python3
"""Xuất toàn bộ site thành các file HTML tĩnh theo luật LadiPage (ladipage-rules v2).

Cách dùng:  python3 build.py && python3 export_ladipage.py
Kết quả: ladipage/<duong-dan>.html – mỗi file là 1 landing page, xuất bản trên LadiPage
tại build.DOMAIN + <duong-dan> (hiện là the-tin-dung-da-nang.com) (trang chủ: index.html -> "/").
- CSS inline, icon inline, không JS (LadiPage không chạy JS tự viết)
- Link nội bộ trỏ tới URL thật trên tên miền (đường dẫn phẳng, không dấu "/" cuối)
- Trang chủ: form báo phí -> form thu lead; công cụ tính -> bảng ví dụ tĩnh
- FAQ dùng <details> (accordion LadiPage)
"""
import os, re

import build

HERE = os.path.dirname(os.path.abspath(__file__))
DOMAIN = build.DOMAIN
CSS = open(os.path.join(HERE, "assets/site.css"), encoding="utf-8").read()
ZALO, TEL = "https://zalo.me/" + build.SITE["phone"], "tel:" + build.SITE["phone"]


def flat(slug):
    """Đường dẫn trên LadiPage: 1 cấp, bỏ tiền tố kien-thuc/ của bài viết."""
    return slug.split("/")[-1] if slug.startswith("kien-thuc/") else slug


def lp_url(slug):
    return DOMAIN + flat(slug) if slug else DOMAIN


TLIST_CSS = """
/* Bản LadiPage: bảng -> danh sách xếp dọc (LadiPage cố định chiều cao ô bảng nên chữ bị che trên mobile) */
.tlist{list-style:none;margin:16px 0 20px;padding:0}
.tlist li{background:#f5f7fb;border-radius:12px;padding:14px 16px;margin:0 0 10px;line-height:1.65;color:#2a3654}
.tlist li strong{color:#0b1f44}
.tlist .fee{color:#d65f00;font-weight:800}
.calc .tlist li{background:#fff}
/* Lề đều hai bên trên điện thoại + chừa khoảng an toàn để chữ không chạm/tràn mép khung LadiPage */
@media(max-width:700px){
  .container{padding-left:28px!important;padding-right:28px!important}
  .prose p,.prose li,.prose h2,.prose h3,.phero h1,.phero .intro,.tldr li,.tlist li,.box p{padding-right:6px}
  .prose ul,.prose ol,.tldr ul{margin-left:18px;margin-right:0}
  .page{gap:28px}
  .btn{white-space:normal;max-width:100%;text-align:center}
  .center .btn,.calc .btn,.inline-cta .btn{width:100%;margin:6px 0}
}
"""


def cell(html):
    return re.sub(r"\s+", " ", html).strip()


def table_to_list(m):
    t = m.group(0)
    heads = [cell(re.sub(r"<.*?>", "", h)) for h in re.findall(r"<th[^>]*>(.*?)</th>", t, re.S)]
    items = []
    for row in re.findall(r"<tr>(.*?)</tr>", re.sub(r"<thead>.*?</thead>", "", t, flags=re.S), re.S):
        cells = re.findall(r"<td( class=\"fee\")?>(.*?)</td>", row, re.S)
        if not cells:
            continue
        vals = [(f'<span class="fee">{cell(v)}</span>' if fee else cell(v)) for fee, v in cells]
        first = re.sub(r"</?strong>", "", vals[0])
        if heads:
            # mỗi dòng 1 khối riêng: LadiPage tính sai chiều cao ô khi dùng <br> nên dòng cuối bị cắt
            rest = "".join(f'<div>{heads[i]}: {v}</div>' for i, v in enumerate(vals[1:], 1))
            items.append(f"<li><div><strong>{first}</strong></div>{rest}</li>")
        else:
            items.append(f"<li><strong>{first}</strong>: {' · '.join(vals[1:])}</li>")
    return '<ul class="tlist">' + "".join(items) + "</ul>"


def facts_to_list(m):
    pairs = re.findall(r"<dt>(.*?)</dt><dd>(.*?)</dd>", m.group(0), re.S)
    return '<ul class="tlist">' + "".join(f"<li><strong>{d}</strong>: {v}</li>" for d, v in pairs) + "</ul>"



# ===== Ẩn số điện thoại / Zalo / email – khách để lại thông tin qua form (lead về Telegram) =====
HIDE_CONTACT = True
NEEDS = ["Rút tiền thẻ tín dụng", "Đáo hạn thẻ tín dụng", "Rút tiền ví trả sau", "Tư vấn khác"]
AMOUNTS = ["Dưới 10 triệu", "10 – 50 triệu", "50 – 100 triệu", "Trên 100 triệu"]


def lead_form(n, title="Thẻ sắp đến hạn? Để lại số – báo phí trong 5 phút"):
    """Form ngắn 4 ô (tên, số điện thoại, nhu cầu, số tiền), xếp 2 cột trên máy tính."""
    opt = lambda ph, xs: f'<option value="" disabled selected>{ph}</option>' + "".join(f"<option>{x}</option>" for x in xs)
    return (f'<form class="qform lead-form" id="lead{n}">'
            f'<h3>{title}</h3>'
            '<p class="sub">⏱ Chỉ 15 giây · Không cần số thẻ · Gọi lại 1 lần duy nhất để báo phí</p>'
            '<div class="lf-row">'
            f'<div><label for="ten{n}">Tên của bạn</label><input id="ten{n}" name="name" type="text" placeholder="VD: Anh Nam"></div>'
            f'<div><label for="sdt{n}">Số điện thoại</label><input id="sdt{n}" name="phone" type="tel" placeholder="09xx xxx xxx"></div>'
            '</div><div class="lf-row">'
            f'<div><label for="nc{n}">Bạn cần</label><select id="nc{n}" name="dich_vu">{opt("Chọn nhu cầu", NEEDS)}</select></div>'
            f'<div><label for="st{n}">Số tiền cần</label><input id="st{n}" name="ghi_chu" type="text" inputmode="decimal" placeholder="VD: 20 triệu"></div>'
            '</div>'
            '<button type="submit" class="btn btn-zalo">Nhận báo phí miễn phí →</button>'
            '<p class="lf-note">🔒 Thông tin chỉ dùng để gọi báo phí, không chia sẻ cho bên thứ ba.</p>'
            '</form>')


LEAD_CSS = """
.lead-form .lf-row{display:grid;grid-template-columns:1fr 1fr;gap:0 12px}
.lead-form label{margin:10px 0 5px}
.lead-form .btn{margin-top:16px}
.lead-form .lf-note{font-size:.8rem;color:var(--muted);text-align:center;margin:10px 0 0}
.side-card .lead-form .lf-row{grid-template-columns:1fr}
@media(max-width:520px){.lead-form .lf-row{grid-template-columns:1fr}}
"""


TEXT_SWAPS = [
    ("Zalo/điện thoại <strong>0909 669 325</strong>", "để lại số điện thoại trên trang, nhân viên gọi lại"),
    ("Nhắn vị trí qua Zalo <strong>0909 669 325</strong>", "Để lại số điện thoại"),
    ("Nhắn Zalo <strong>0909 669 325</strong>: ", "Để lại số điện thoại, nhân viên gọi lại hỏi: "),
    ("Báo phí trước qua Zalo 0909 669 325", "Báo phí trước khi làm"),
    ("Báo phí chính xác qua Zalo 0909 669 325", "Báo phí chính xác trước khi làm"),
    ("Số điện thoại và Zalo duy nhất của chúng tôi là <b data-phone-text>0909 669 325</b>. ",
     "Chúng tôi chỉ gọi lại khách đã để lại thông tin trên website. "),
    ("liên hệ Zalo 0909 669 325", "để lại số điện thoại trên trang"),
    ("qua Zalo 0909 669 325", "qua form trên trang"),
    ("Zalo 0909 669 325", "form trên trang"),
    ("Nhắn vị trí qua Zalo", "Để lại số điện thoại"), ("nhắn vị trí qua Zalo", "để lại số điện thoại"),
    ("Nhắn vị trí ở", "Để lại số điện thoại và khu vực ở"),
    ("Trả lời Zalo trong 5 phút", "Gọi lại trong 5 phút"), ("Phản hồi Zalo trong", "Gọi lại trong"),
    ("chúng tôi gọi/nhắn Zalo báo phí ngay", "chúng tôi gọi lại báo phí ngay"),
    ("Minh hoạ một cuộc trò chuyện báo phí qua Zalo", "Minh hoạ một cuộc trao đổi báo phí"),
    ("<h3>Nhắn Zalo</h3>", "<h3>Để lại số</h3>"),
    ("<strong>Nhắn form trên trang:</strong> gửi", "<strong>Để lại số trên form:</strong> báo"), ("Nhắn form trên trang", "Để lại số trên form"), ("Nhắn Zalo ngay", "Để lại số ngay"), ("Nhắn Zalo", "Để lại số"), ("nhắn Zalo", "để lại số"),
    ("qua Zalo", "qua điện thoại"),
    (" Gọi/Zalo 0909 669 325.", ""),
    ("– Liên Hệ 0909 669 325", "– Liên Hệ Tư Vấn"),
    (", email Km.camvan@gmail.com", ""), (" · Email Km.camvan@gmail.com", ""),
    ("liên hệ duy nhất qua <strong>0909 669 325</strong>", "chỉ gọi lại khách đã để lại thông tin trên website"),
    ("chúng tôi chỉ liên hệ qua số 0909 669 325.", "chúng tôi chỉ gọi lại khách đã để lại thông tin trên website."),
    ("báo trước qua điện thoại <strong>0909 669 325</strong>", "báo trước khi làm"),
]


def hide_contact(s, home=False):
    """Bỏ mọi số điện thoại / Zalo / email hiển thị; thay nút liên hệ bằng form để lại thông tin."""
    head, body = s.split("<body", 1)
    # dữ liệu cấu trúc + meta: bỏ số điện thoại, email, link Zalo
    head = re.sub(r'"telephone": "[^"]*", ', "", head)
    head = re.sub(r'"email": "[^"]*", ', "", head)
    head = re.sub(r'"contactPoint": \[.*?\], ', "", head, flags=re.S)
    head = head.replace('"https://zalo.me/0909669325", ', "")
    head = head.replace("</style>", LEAD_CSS + "</style>", 1)
    b = body
    b = re.sub(r'<div class="topbar">.*?</div>',
               '<div class="topbar">⚡ Thẻ sắp đến hạn? Để lại số – chúng tôi gọi lại báo phí trong 5 phút, tránh phí phạt trễ hạn.</div>', b, count=1, flags=re.S)
    if home:  # trang chủ đã có form báo phí cạnh hero: thay bằng form 4 ô, bỏ nút ở hero
        b = re.sub(r'<form class="qform" id="qform".*?</form>', lead_form(1), b, count=1, flags=re.S)
        b = re.sub(r'<div class="hero-cta">.*?</div>', "", b, count=1, flags=re.S)
    else:
        b = re.sub(r'<div class="hero-cta">.*?</div>', lambda m: '<div class="hero-form" style="max-width:520px;margin-top:8px">' + lead_form(1) + "</div>", b, count=1, flags=re.S)
    b = re.sub(r'<div class="side-card">.*?</div>', '<div class="side-card" style="padding:0;border:0;box-shadow:none">' + lead_form(2, "Để lại số – nhận báo phí ngay") + "</div>", b, count=1, flags=re.S)
    b = re.sub(r'<div class="inline-cta"><p>.*?</p>.*?</div>',
               '<div class="inline-cta"><p>💡 Không cần tự tính phí: để lại số ở form trên trang, chúng tôi tính giúp và gọi lại trong 5 phút.</p></div>', b, flags=re.S)
    b = re.sub(r'<!-- Floating \(desktop\) -->\s*', "", b)
    b = re.sub(r'<div class="float">.*?</div>\s*', "", b, flags=re.S)
    b = re.sub(r'<!-- Sticky bar \(mobile\) -->\s*<div class="mbar">.*?</div>\s*', "", b, flags=re.S)
    b = re.sub(r'<div class="mbar">.*?</div>\s*', "", b, flags=re.S)
    b = re.sub(r'\s*<li>(📞|💬|✉️)[^\n]*</li>', "", b)
    b = re.sub(r'<p class="qhint">.*?</p>', "", b, flags=re.S)
    # mọi nút / link còn lại trỏ tới Zalo, gọi điện, email
    b = re.sub(r'\s*<a [^>]*href="(?:https://zalo\.me/[^"]*|tel:[^"]*|mailto:[^"]*)"[^>]*>.*?</a>', "", b, flags=re.S)
    b = re.sub(r'<li><strong>Điện thoại / Zalo</strong>:.*?</li><li><strong>Email</strong>:.*?</li>', "", b, flags=re.S)
    s = head + "<body" + b
    for a, c in TEXT_SWAPS:
        s = s.replace(a, c)
    return s



# ===== Ẩn tên thương hiệu "Vân Trần" (chỉ dùng tên chung "Thẻ Tín Dụng Đà Nẵng") =====
HIDE_BRAND = True
BRAND_SWAPS = [
    ("Dịch Vụ Thẻ Tín Dụng Đà Nẵng – Vân Trần (VT)", "Dịch Vụ Thẻ Tín Dụng Đà Nẵng"),
    ("Dịch Vụ Thẻ Tín Dụng Đà Nẵng (VT – Vân Trần)", "Dịch Vụ Thẻ Tín Dụng Đà Nẵng"),
    ("Về Vân Trần (VT) – dịch vụ thẻ tín dụng Đà Nẵng", "Về dịch vụ thẻ tín dụng Đà Nẵng"),
    ("<strong>Vân Trần (VT)</strong> là thương hiệu của Dịch Vụ Thẻ Tín Dụng Đà Nẵng,", "<strong>Dịch Vụ Thẻ Tín Dụng Đà Nẵng</strong> là đơn vị"),
    ("Vì sao chọn dịch vụ thẻ tín dụng Đà Nẵng Vân Trần?", "Vì sao chọn dịch vụ thẻ tín dụng Đà Nẵng của chúng tôi?"),
    ("Cam kết của dịch vụ thẻ tín dụng Vân Trần", "Cam kết của dịch vụ thẻ tín dụng Đà Nẵng"),
    ("Vân Trần · Uy tín · Bảo mật tại Đà Nẵng", "Uy tín · Bảo mật tại Đà Nẵng"),
    ('<span class="av">VT</span>', '<span class="av">TD</span>'),
    ('"VT – Vân Trần", "Vân Trần", "Thẻ Tín Dụng Vân Trần", ', ""),
    ('"Vân Trần", "Thẻ Tín Dụng Vân Trần"', '"Thẻ Tín Dụng Đà Nẵng"'),
    (" | Vân Trần", ""), (" – Vân Trần", ""), ("VT – Vân Trần", "Thẻ Tín Dụng Đà Nẵng"),
    ("Thẻ Tín Dụng Vân Trần", "Thẻ Tín Dụng Đà Nẵng"), ("thẻ tín dụng Vân Trần", "thẻ tín dụng Đà Nẵng"),
    (", Vân Trần", ""), ("Vân Trần (VT)", "chúng tôi"), ("Vân Trần", "chúng tôi"),
]


def hide_brand(s):
    for a, c in BRAND_SWAPS:
        s = s.replace(a, c)
    return s


# ===== Ảnh minh hoạ (infographic, img/info) + thêm chỗ để lại số =====
ADD_EXTRAS = True
IMG = {
    "dao-han": "https://w.ladicdn.com/ladisales/20845/quy-trinh-dao-han-the-tin-dung-da-nang-20261202012730691-A9BdZ.png",
    "rut-tien": "https://w.ladicdn.com/ladisales/20845/quy-trinh-rut-tien-the-tin-dung-da-nang-20261202012731950-ONWBZ.png",
    "vi": "https://w.ladicdn.com/ladisales/20845/quy-trinh-rut-tien-vi-tra-sau-da-nang-20261202012733330-SNnqf.png",
    "tan-noi": "https://w.ladicdn.com/ladisales/20845/rut-tien-the-tin-dung-tan-noi-da-nang-20261202012734631-apQgt.png",
    "sao-ke": "https://w.ladicdn.com/ladisales/20845/ngay-sao-ke-ngay-den-han-the-tin-dung-20261202012735981-7m4zl.png",
    "so-sanh": "https://w.ladicdn.com/ladisales/20845/so-sanh-tre-han-va-dao-han-the-tin-dung-20261202012737207-8d1OY.png",
    "bang-phi": "https://w.ladicdn.com/ladisales/20845/bang-phi-dao-han-rut-tien-the-tin-dung-da-nang-20261202012738874-AaWKq.png",
    "khu-vuc": "https://w.ladicdn.com/ladisales/20845/khu-vuc-ho-tro-tan-noi-da-nang-20261202012740164-QSmUW.png",
}
ALT = {
    "dao-han": "Quy trình đáo hạn thẻ tín dụng tại Đà Nẵng 4 bước: để lại số, nhận báo phí, thanh toán dư nợ, hoàn trả",
    "rut-tien": "Quy trình rút tiền thẻ tín dụng tại Đà Nẵng 4 bước: để lại số, nhận báo phí, giao dịch, nhận tiền",
    "vi": "Quy trình rút tiền ví trả sau tại Đà Nẵng 4 bước",
    "tan-noi": "Đặt lịch rút tiền thẻ tín dụng tận nơi tại Đà Nẵng 4 bước",
    "sao-ke": "Mốc ngày sao kê và ngày đến hạn thẻ tín dụng, 45–55 ngày miễn lãi",
    "so-sanh": "So sánh chi phí trễ hạn và đáo hạn thẻ tín dụng với dư nợ 30 triệu",
    "bang-phi": "Bảng phí đáo hạn, rút tiền thẻ tín dụng Đà Nẵng theo loại thẻ",
    "khu-vuc": "Khu vực hỗ trợ rút tiền, đáo hạn thẻ tín dụng tận nơi tại Đà Nẵng",
}


def image_for(name, h2id):
    slug = name[:-5]
    if h2id in ("quy-trinh", "qt", "cach-hoat-dong"):
        return "vi" if "vi-tra-sau" in slug else "rut-tien" if slug.startswith("rut-tien") else "dao-han"
    if h2id == "cach-dat":
        return "tan-noi"
    if h2id in ("khu-vuc", "kv"):
        return "khu-vuc"
    if h2id in ("bang-phi", "bang-phi-chinh", "bph"):
        return "bang-phi"
    if h2id in ("tre-han", "vi-sao", "tp") or (slug == "bang-phi" and h2id == "so-sanh") or (slug.startswith("tra-cham") and h2id == "vi-du"):
        return "so-sanh"
    if h2id in ("xem-han", "ngay-den-han"):
        return "sao-ke"
    return None


EXTRA_CSS = """
.info-fig{margin:14px 0 22px}
.info-fig img{display:block;width:100%;height:auto;border-radius:16px;box-shadow:0 8px 24px rgba(11,31,68,.10)}
.cta-box{margin:28px 0}
.cta-box .lead-form{background:#fff7ef;border:2px solid #ffb066}
.cta-box .lead-form h3{margin-top:0}
.final .lead-form{background:#fff;color:var(--navy);text-align:left;border-radius:18px;padding:22px;max-width:640px;margin:0 auto;box-shadow:0 10px 30px rgba(0,0,0,.18)}
.final .lead-form .btn-zalo{background:var(--orange);color:#fff}
.final .lead-form h3{color:var(--navy)}
"""


def add_extras(s, name):
    home = name == "index.html"
    used = set()

    def fig(m):
        k = image_for(name, m.group(1))
        if not k or k in used:
            return m.group(0)
        used.add(k)
        return m.group(0) + f'<figure class="info-fig"><img src="{IMG[k]}" alt="{ALT[k]}" width="1200" height="675" loading="lazy"></figure>'
    s = re.sub(r'<h2 id="([^"]+)"[^>]*>.*?</h2>', fig, s, flags=re.S)
    s = s.replace("</style>", EXTRA_CSS + "</style>", 1)
    if home:
        s = s.replace('<div class="final-cta">\n    </div>', '<div class="final-cta">' + lead_form(5, "Để lại số – báo phí trong 5 phút") + "</div>", 1)
        s = re.sub(r'<section[^>]*aria-labelledby="dh">', lambda m: '<div class="container"><div class="cta-box">' + lead_form(3, "Cần đáo hạn hoặc rút tiền thẻ? Để lại số – báo phí ngay") + "</div></div>\n" + m.group(0), s, count=1)
        return s
    # 1) giữa bài: trước H2 thứ 3 trong phần nội dung
    h2s = [m.start() for m in re.finditer(r'<h2 id="', s)]
    if len(h2s) >= 4:
        i = h2s[2]
        s = s[:i] + '<div class="cta-box">' + lead_form(3, "Thẻ đến hạn trong vài ngày tới? Để lại số – xử lý kịp trước hạn") + "</div>\n    " + s[i:]
    # 2) trước phần hỏi đáp: thay khung nhắc chữ bằng form
    s = re.sub(r'<div class="inline-cta"><p>.*?</p></div>',
               '<div class="cta-box">' + lead_form(4, "Còn thắc mắc về phí? Để lại số – nhân viên gọi lại giải đáp") + "</div>", s, count=1, flags=re.S)
    # 3) cuối trang
    s = s.replace("</main>", '<section class="final" style="padding:48px 0"><div class="container"><h2 style="color:#fff;margin-top:0">Đừng để thẻ trễ hạn</h2>'
                  '<p>Để lại số – chúng tôi gọi lại báo phí trong 5 phút. Tư vấn miễn phí, không ràng buộc.</p>'
                  + lead_form(5, "Nhận báo phí miễn phí") + "</div></section>\n</main>", 1)
    return s


def convert(s, slug):
    # CSS inline + marker LadiPage
    s = re.sub(r'<link rel="stylesheet" href="[./]*assets/site.css">',
               lambda m: '<meta name="ladipage-rules" content="v2">\n<style>\n' + CSS +
               "\n.reveal{opacity:1;transform:none}\nheader.nav{position:relative!important;backdrop-filter:none}\n.navlinks a{display:inline-block;padding:6px 2px}\n" + TLIST_CSS + "</style>", s)
    s = re.sub(r'<script src="[./]*assets/site.js"></script>', "", s)

    # Icon: thay <use href="#id"> bằng nội dung symbol (LadiPage không giữ sprite)
    symbols = {m.group(1): (m.group(2), m.group(3)) for m in
               re.finditer(r'<symbol id="([^"]+)" (viewBox="[^"]+"[^>]*)>(.*?)</symbol>', s, re.S)}
    s = re.sub(r'<svg width="0" height="0".*?</svg>\n', "", s, count=1, flags=re.S)
    s = re.sub(r'<svg([^>]*)><use href="#([^"]+)"/></svg>',
               lambda m: f'<svg{m.group(1)} {symbols[m.group(2)][0]}>{symbols[m.group(2)][1]}</svg>', s)

    # Logo 1 dòng (LadiPage phóng to chữ nhỏ -> tràn dòng trên mobile)
    s = s.replace("<span>Thẻ Tín Dụng Vân Trần<small>ĐÀ NẴNG · RÚT TIỀN · ĐÁO HẠN</small></span>",
                  '<span style="white-space:nowrap">Thẻ Tín Dụng Vân Trần</span>')

    # Menu: tránh LadiPage tự chuyển thành "menu nhiều cấp" (mất link) -> div + link thường
    s = s.replace('<nav class="menu" aria-label="Menu chính">', '<div class="menu navlinks">').replace('</nav>\n    <a href="#" class="btn btn-zalo" data-zalo>', '</div>\n    <a href="#" class="btn btn-zalo" data-zalo>')

    # Zalo / gọi điện cố định
    s = re.sub(r'href="#"([^>]*?)data-zalo', rf'href="{ZALO}" target="_blank" rel="noopener"\1data-zalo', s)
    s = re.sub(r'href="#"([^>]*?)data-tel', rf'href="{TEL}"\1data-tel', s)

    # URL tuyệt đối (canonical, og:url, JSON-LD) -> đường dẫn phẳng
    for p in sorted(build.PAGES, key=lambda q: -len(q["slug"])):
        s = s.replace(DOMAIN + p["slug"] + "/", lp_url(p["slug"]))

    # Link tương đối -> URL thật trên tên miền
    def relink(m):
        h = m.group(1)
        if h.startswith(("http", "tel:", "mailto:", "data:", "#")):
            return m.group(0)
        path, _, anchor = h.partition("#")
        target = os.path.normpath(os.path.join(slug or ".", path)) if path else ""
        target = "" if target in (".", "") else target.strip("/")
        return f'href="{lp_url(target)}{"#" + anchor if anchor else ""}"'
    s = re.sub(r'href="([^"]*)"', relink, s)

    # Bảng & danh sách thông tin -> danh sách xếp dọc
    s = re.sub(r'<div class="tbl"><table>.*?</table></div>', table_to_list, s, flags=re.S)
    s = re.sub(r'<dl class="facts">.*?</dl>', facts_to_list, s, flags=re.S)

    # Link "#..." tới trang khác: LadiPage không nhảy được tới mục -> trỏ thẳng trang đó
    s = re.sub(r'href="(' + re.escape(DOMAIN) + r'[^"#]*)#[^"]*"', r'href="\1"', s)
    s = re.sub(r'\s*<li><a href="[^"]*">Câu hỏi thường gặp</a></li>', "", s)

    # Mục lục: LadiPage bỏ id của tiêu đề nên link "#..." không nhảy -> bỏ mục lục
    s = re.sub(r'<nav class="toc".*?</nav>', "", s, flags=re.S)
    # Breadcrumb: flex + nhiều phần tử con bị LadiPage xếp chồng chữ → gộp thành 1 đoạn văn thường
    s = re.sub(r'<nav class="crumbs"[^>]*>(.*?)</nav>',
               lambda m: '<p class="crumbs" style="display:block">' + re.sub(r'<span>(.*?)</span>', r' › \1', m.group(1)) + '</p>',
               s, flags=re.S)

    # Dọn phần cần JS
    s = s.replace("<details open>", "<details>")
    s = s.replace(' class="reveal"', "").replace(" reveal", "")
    s = s.replace('<span id="yr">2026</span>', "2026")
    s = s.replace('<span data-address>Phục vụ tận nơi toàn TP</span>', "Phục vụ tận nơi toàn TP")
    return s


def convert_home(s):
    s = convert(s, "")
    form = f'''<form class="qform" id="qform">
        <span class="eyebrow">Miễn phí · Không ràng buộc</span>
        <h3 id="bp">Nhận báo phí trong 1 phút</h3>
        <p class="sub">Để lại thông tin, chúng tôi gọi/nhắn Zalo báo phí ngay. Không cần cung cấp số thẻ.</p>
        <label for="hoten">Họ và tên</label><input id="hoten" name="name" type="text" placeholder="Nguyễn Văn A">
        <label for="sdt">Số điện thoại / Zalo</label><input id="sdt" name="phone" type="tel" placeholder="09xx xxx xxx">
        <label for="dichvu">Bạn cần</label>
        <select id="dichvu" name="dich_vu"><option value="" disabled selected>Chọn dịch vụ</option><option>Đáo hạn thẻ</option><option>Rút tiền thẻ</option><option>Tư vấn mở thẻ</option></select>
        <label for="bank">Ngân hàng</label>
        <select id="bank" name="ngan_hang"><option value="" disabled selected>Chọn ngân hàng</option>{"".join(f"<option>{b[1]}</option>" for b in build.BANKS)}<option>Ngân hàng khác</option></select>
        <label for="amt">Số tiền (triệu đồng)</label><input id="amt" name="so_tien" type="number" placeholder="Ví dụ: 20">
        <label for="dueDate">Ngày đến hạn thanh toán</label><input id="dueDate" name="ngay_den_han" type="date">
        <button type="submit" class="btn btn-zalo">Gửi – nhận báo phí ngay</button>
        <p class="qhint">Cần gấp? <a href="{ZALO}" target="_blank" rel="noopener">Chat Zalo 0909 669 325</a></p>
      </form>'''
    s = re.sub(r'<form class="qform" id="qform".*?</form>', form, s, count=1, flags=re.S)
    calc = ('<div class="calc-box" style="grid-template-columns:1fr">\n      <div style="min-width:0">' + build.example_table() +
            '\n        <p class="note">* Ước tính: lãi 28%/năm trên toàn bộ dư nợ trong 30 ngày + phí phạt 5% khoản tối thiểu (tối thiểu 99.000đ). Mức thực tế theo biểu phí từng ngân hàng.</p>'
            f'\n        <a href="{ZALO}" target="_blank" rel="noopener" class="btn btn-zalo">So sánh phí đáo hạn qua Zalo</a>\n      </div>\n    </div>')
    s = re.sub(r'<div class="calc-box">.*?</div>\s*</div>\s*</div>\s*</section>', calc + "\n  </div>\n</section>", s, count=1, flags=re.S)
    s = s.replace(">Công cụ tính nhanh<", ">Ví dụ chi phí<")
    s = s.replace("Kéo thanh trượt để xem ước tính chi phí khi để thẻ trễ hạn.", "Bảng ước tính chi phí khi để thẻ trễ hạn 1 tháng.")
    s = re.sub(r'<span class="status" id="status">.*?</span></span>',
               '<span class="status"><i></i><span>Trả lời Zalo trong 5 phút (7h30 – 21h00)</span></span>', s, flags=re.S)
    s = re.sub(r'<div class="tbl"><table>.*?</table></div>', table_to_list, s, flags=re.S)
    # Link sang trang cũ dichvuthetindungdanang.com (đang ở trang 1 Google) – liên kết 2 trang với nhau
    s = s.replace("<footer", '<div class="container" style="padding-top:24px;padding-bottom:24px"><p style="background:#f5f7fb;color:#0b1f44;padding:16px;border-radius:14px;text-align:center;line-height:1.7;margin:0">'
                  'Thẻ Tín Dụng Vân Trần – trang giới thiệu dịch vụ: <a href="https://www.dichvuthetindungdanang.com/" style="color:#d65f00;font-weight:700;text-decoration:underline">Dịch vụ thẻ tín dụng Đà Nẵng – Vân Trần</a></p></div>\n<footer', 1)
    return s


def main():
    out = os.path.join(HERE, "ladipage")
    os.makedirs(out, exist_ok=True)
    for f in os.listdir(out):
        os.remove(os.path.join(out, f))
    files = [("index.html", convert_home(open(os.path.join(HERE, "index.html"), encoding="utf-8").read()))]
    for p in build.PAGES:
        src = open(os.path.join(HERE, p["slug"], "index.html"), encoding="utf-8").read()
        files.append((flat(p["slug"]) + ".html", convert(src, p["slug"])))
    for name, s in files:
        if HIDE_CONTACT:
            s = hide_contact(s, home=(name == "index.html"))
        if HIDE_BRAND:
            s = hide_brand(s)
        if ADD_EXTRAS:
            s = add_extras(s, name)
        open(os.path.join(out, name), "w", encoding="utf-8").write(s)
        bad = s.count("<use ") + len(re.findall(r'<script(?! type="application/ld\+json")(?! src="https://script\.google\.com/)', s))
        print(f"{name:52s} {len(s)//1024:4d} KB{'  !! use/script: ' + str(bad) if bad else ''}")


if __name__ == "__main__":
    main()
