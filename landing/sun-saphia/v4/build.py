import os
import re
# Dựng bộ trang Sun Saphia Residence theo giao diện Kick-off 23/10/2026
# Cách chạy: python3 build.py <commit chứa thư mục v4/img>
import sys
sys.path.insert(0, __import__('os').path.dirname(__file__))
from parts import *
from blocks import *
import calc_page

H = sys.argv[1] if len(sys.argv) > 1 else 'HASH'
V4 = RAW + H + '/landing/sun-saphia/v4/img/'
LOGO = V4 + 'logo-mark.webp'
FAV = V4 + 'favicon.png'
OG = V4 + 'chia-se-1200x630.jpg'
OUT = D + 'v4/out/'
ORG = {'@type': 'RealEstateAgent', '@id': MAIN + '/#tatiland', 'name': 'TATILAND – Công ty CP Đầu tư Địa ốc TATI', 'telephone': '+84904567009',
       'email': 'hiephoangmt@gmail.com', 'url': MAIN + '/', 'areaServed': 'Đà Nẵng', 'description': 'Đại lý phân phối chính thức dự án Sun Saphia Residence theo chứng nhận của Sun Property ngày 23/10/2026'}
RES = {'@type': 'Residence', '@id': MAIN + '/#du-an', 'name': 'Sun Saphia Residence', 'description': 'Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng: 30 tầng, 782 căn Studio, 1BR+, 2BR',
       'address': {'@type': 'PostalAddress', 'streetAddress': 'Giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa', 'addressLocality': 'Phường Ngũ Hành Sơn', 'addressRegion': 'Đà Nẵng', 'addressCountry': 'VN'}}
PERSON = {'@type': 'Person', 'name': 'Hoàng Phạm Đình Hiệp', 'jobTitle': 'Giám đốc kinh doanh', 'worksFor': ORG}

def article_ld(title, desc, url, pub='2026-10-17', mod='2026-10-24'):
    return {'@type': 'Article', 'headline': title, 'description': desc, 'datePublished': pub, 'dateModified': mod,
            'author': PERSON, 'publisher': ORG, 'image': OG, 'mainEntityOfPage': url, 'inLanguage': 'vi', 'about': {'@id': MAIN + '/#du-an'}}

INV_PAGES = {'/bang-gia': 'BẢNG GIÁ', '/mat-bang': 'MẶT BẰNG', '/cho-thue': 'CHO THUÊ', '/tinh-dong-tien': 'TÍNH DÒNG TIỀN', '/vi-sao-sun-group': 'VÌ SAO SUN GROUP', '/quy-hoach': 'QUY HOẠCH', '/phap-ly': 'PHÁP LÝ'}

VT_PAGES = {'/bang-gia': 'BẢNG GIÁ', '/mat-bang': 'MẶT BẰNG', '/phap-ly': 'PHÁP LÝ', '/cho-thue': 'CHO THUÊ', '/vi-sao-sun-group': 'VÌ SAO SUN GROUP', '/quy-hoach': 'QUY HOẠCH'}

def page(path, title, desc, kw, body, lds, cur, tools=False, canon=None, robots='index,follow'):
    url = MAIN + path
    body = body.replace('{M}', MAIN)
    if path in INV_PAGES and 'id="tai-chinh"' not in body:
        m = re.search(r'<section class="sec[^"]*" id="hoi-dap"', body)
        i = m.start() if m else body.rfind('<section')
        body = body[:i] + tai_chinh(INV_PAGES[path]) + tim_can(INV_PAGES[path]) + dau_tu_san(INV_PAGES[path]) + body[i:]
    if path in VT_PAGES and 'sec nv vtd' not in body:
        m = re.search(r'<section class="sec[^"]*" id="hoi-dap"', body)
        i = m.start() if m else body.rfind('<section')
        body = body[:i] + vitri_dark('vi-tri', VT_PAGES[path]) + body[i:]
    html = head(title, desc, canon or url, OG, kw, lds + [ORG, RES], FAV)
    html += '<body>\n' + header(cur, MAIN, LOGO) + '\n<main id="dau-trang">' + body + '</main>\n' + footer(MAIN) + '\n' + popup() + ('<script>window.SS4D_GATE=20;</script>' if tools else '') + tail(tools) + wave_audio() + motion() + '</body>\n</html>\n'
    return copy_fix(tour_insert(quiz_end(html)))

KUULA = 'https://kuula.co/share/LxsbY?logo=1&info=1&fs=1&vr=0&sd=1&thumbs=1'

def tour360():
    """Tour 360° (Kuula) – bấm mới tải để trang nhẹ."""
    bg = SK + 'thap-tren-cao-ngay.webp'
    return ('<section class="sec t360" id="tour-360"><div class="wrap">' + sh('↻', 'Tham quan ảo', 'Xem <b>360°</b> – như đang đứng tại Sun Saphia', 'o') +
            '<div class="t360w" data-src="' + KUULA + '" style="background-image:linear-gradient(rgba(10,30,60,.45),rgba(10,30,60,.65)),url(' + bg + ')">'
            '<button type="button" class="t360b" aria-label="Mở tour 360 độ"><span class="t360i">360°</span><b>Bấm để xem 360°</b><small>Kéo để xoay · chạm hai ngón để phóng to · bấm ⛶ để toàn màn hình</small></button></div>'
            '<div class="t360c"><p>Xem xong muốn biết <b>căn nào nhìn được góc này</b> và giá bao nhiêu? Chuyên viên gửi danh sách căn còn trống đúng hướng anh/chị thích.</p>'
            '<button type="button" class="btn" data-pop data-interest="Tour 360 – hỏi căn đúng hướng">Hỏi căn đúng hướng view này</button></div></div>'
            '<script>(function(){var w=document.querySelector("#tour-360 .t360w");if(!w)return;w.querySelector(".t360b").addEventListener("click",function(){'
            'var f=document.createElement("iframe");f.src=w.getAttribute("data-src");f.setAttribute("allow","xr-spatial-tracking; gyroscope; accelerometer; fullscreen");f.setAttribute("allowfullscreen","");f.setAttribute("loading","lazy");f.title="Tour 360 Sun Saphia Residence";'
            'w.innerHTML="";w.appendChild(f);w.classList.add("on");try{if(window.gtag)gtag("event","tour_360",{event_label:location.pathname})}catch(x){}});})();</script></section>')

def tam_view(d4=False):
    """Tầm view theo hướng (ảnh minh họa): hướng Đông nhìn thẳng biển, hướng Đông Nam nhìn dọc bờ biển."""
    def one(name, w, h, tag, title, lines, alt, b=V4, sz='560px'):
        return ('<figure class="tvf"><div class="tvi"><img src="%s%s.webp" srcset="%s%s-900.webp 900w, %s%s.webp %dw" sizes="(max-width: 760px) 100vw, %s" width="%d" height="%d" alt="%s" loading="lazy" decoding="async">'
                '<span class="tvt">%s</span></div><figcaption><b>%s</b>%s</figcaption></figure>') % (b, name, b, name, b, name, w, sz, w, h, alt, tag, title, ''.join('<span>%s</span>' % l for l in lines))
    return ('<section class="sec alt" id="tam-view"><div class="wrap">' + sh('◎', 'Tầm view từ căn', 'Mở rèm ra là thấy gì? <b>View theo từng hướng</b>', 'o') +
            '<style>#tam-view .tvg{display:grid;grid-template-columns:1fr 1fr;gap:22px}#tam-view .tvf:nth-child(3){grid-column:1/-1}#tam-view .tvf{margin:0;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 6px 24px rgba(10,37,64,.10)}'
            '#tam-view .tvi{position:relative}#tam-view .tvi img{display:block;width:100%;height:auto}'
            '#tam-view .tvt{position:absolute;left:12px;top:12px;background:#E96118;color:#fff;font-weight:800;font-size:13px;padding:7px 12px;border-radius:999px;box-shadow:0 4px 12px rgba(0,0,0,.25)}'
            '#tam-view figcaption{padding:14px 16px 16px;font-size:14.5px;line-height:1.55;color:#3D4A5C}#tam-view figcaption b{display:block;color:#0A2540;font-size:16.5px;margin-bottom:4px}'
            '#tam-view figcaption span{display:block}#tam-view figcaption span:before{content:"✓ ";color:#E96118;font-weight:800}'
            '#tam-view .tvn{font-size:12.5px;color:#6A7280;margin:12px 0 0}#tam-view .tvc{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:18px}'
            '@media(max-width:760px){#tam-view .tvg{grid-template-columns:1fr}}</style>'
            '<div class="tvg">'
            + one('view-huong-dong', 1886, 834, '🧭 Hướng Đông', 'Hướng Đông · nhìn thẳng ra biển',
                  ['Biển Mỹ Khê – Sơn Thủy trải ngang trước mặt, đón bình minh trên biển', 'Bán đảo Sơn Trà bên trái, ngày trong thấy rõ', 'Hợp phòng ngủ, cho thuê theo đêm giá cao'],
                  'Phòng ngủ hướng Đông Sun Saphia (ảnh minh họa): cửa kính lớn nhìn thẳng ra biển Mỹ Khê – Sơn Thủy, xa xa là bán đảo Sơn Trà')
            + one('view-huong-dong-nam', 1880, 837, '🧭 Hướng Đông Nam', 'Hướng Đông Nam · biển và dải resort',
                  ['Biển chạy dài về phía Hội An, núi Cù Lao Chàm phía xa', 'Dải resort, biệt thự ven biển và trục đường Trường Sa bên dưới', 'Logia đón gió biển, nắng sáng dịu'],
                  'Ban công hướng Đông Nam Sun Saphia (ảnh minh họa): biển chạy dài, dải resort ven biển, trục đường Trường Sa và cây xanh bên dưới')
            + one('view-studio-t15', 1886, 834, '🏙 View thành phố', 'Studio tầng 15 · view thành phố, hướng sân bay',
                  ['Toàn cảnh thành phố Đà Nẵng trải rộng, hướng về phía sân bay', 'Ngắm hoàng hôn buông xuống thành phố mỗi chiều', 'Cửa kính kịch trần mở ra logia, nội thất họa tiết thổ cẩm'],
                  'Phòng ngủ căn Studio tầng 15 Sun Saphia (ảnh minh họa của chủ đầu tư): cửa kính kịch trần nhìn ra toàn cảnh thành phố Đà Nẵng lúc hoàng hôn, hướng về phía sân bay',
                  RAW + 'c701d227f5d7800834aa3547906df9e3db53bb79/landing/sun-saphia/v4/img/', '1140px')
            + '</div><p class="tvn">Ảnh minh họa tầm nhìn từ tầng cao theo hướng; view thực tế tùy tầng, vị trí căn và công trình xung quanh. ' + ('Xem thêm ở mô hình 3D·4D, chế độ “5D · View từ căn”.' if d4 else '') + '</p>'
            '<div class="tvc"><button type="button" class="btn" data-pop data-interest="Tầm view – nhận ảnh view đúng tầng">Nhận ảnh view đúng tầng anh/chị chọn</button>'
            + ('<a class="btn ghost2" href="#ss4d" data-4d>Xem view từ căn trên mô hình 4D</a>' if d4 else '') + '</div></div></section>')

def tour_insert(html):
    if 'id="tam-view"' in html or '<main' not in html: return html
    for anchor in ['id="mat-bang"', 'id="tai-chinh"']:
        i = html.find(anchor)
        if i >= 0:
            i = html.rfind('<section', 0, i)
            return html[:i] + tam_view('4d-embed.js' in html) + html[i:]
    return html

def quiz_end(html):
    """Đưa phần test tìm căn xuống ngay trên form chốt cuối trang."""
    a = html.find('<section class="sec tcn" id="tim-can"')
    if a < 0 or 'id="dang-ky"' not in html: return html
    e = html.find('</section>', html.find('</script>', a)) + len('</section>')
    q = html[a:e]; html = html[:a] + html[e:]
    i = html.find('<section class="sec alt" id="tim-hieu-them"')
    if i < 0: i = html.find('<section class="sec" id="dang-ky"')
    return html[:i] + q + html[i:]

def band(*a, **k):
    return '<div class="bandw">' + cta_band(*a, **k) + '</div>'

def ins(b, marker, html):
    assert marker in b, marker
    return b.replace(marker, html + marker, 1)

def bands_at(b, items):
    """Chèn dải CTA trước mục thứ n (đếm các thẻ <section class="sec ...>, mục đầu = 0)."""
    import re as _re
    pos = [m.start() for m in _re.finditer(r'<section class="sec', b)]
    for n, html in sorted(items, key=lambda x: -x[0]):
        if n < len(pos):
            b = b[:pos[n]] + html + b[pos[n]:]
    return b

def cover():
    B = RAW + 'cf6083d846b6a2282f9f7a26e40607819b2cee3d/landing/sun-saphia/v4/img/'
    return ('<section class="cover"><picture><source media="(max-width: 760px)" srcset="%sphoi-canh-binh-minh-900.webp" width="900" height="498"><img src="%sanh-bia-kickoff.webp" srcset="%sanh-bia-kickoff-1200.webp 1200w, %sanh-bia-kickoff.webp 2000w" sizes="100vw" width="2000" height="317" alt="Ảnh bìa sự kiện Kick-off Sun Saphia Residence – Đón ánh dương, giao hòa nhịp sống, Đà Nẵng 23/10/2026" fetchpriority="high" decoding="async"></picture></section>') % (B, B, B, B)

def hero_home():
    return ('<section class="hero"><img class="sun" src="%smat-troi.webp" alt="" width="700" height="898" aria-hidden="true">'
            '<div class="wrap"><nav class="crumb" aria-label="Đường dẫn"><a href="{M}/">Trang chủ</a> › <span>Dự án Đà Nẵng</span> › <span>Sun Saphia Residence</span></nav>'
            '<div class="g2" style="margin-top:14px"><div>'
            '<span class="tag">📅 Đã mở bán từ <b>05/12/2026</b> · Sun Talk <b>14:00 · 11/12</b></span>'
            '<img class="ribbon" src="%sruy-bang.webp" alt="" width="608" height="232" style="margin-top:16px" aria-hidden="true">'
            '<h1 class="dp">Sun Saphia Residence – căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng</h1>'
            + SLOGAN
            + author() +
            '<p class="lead just">Tòa tháp 30 tầng (114 m) trên cung đường tỷ đô Võ Nguyên Giáp – Trường Sa, 782 căn Studio, 1BR+, 2BR, trần cao 3,5 m, pháp lý minh bạch, '
            'Vietcombank – BIDV – NCB hỗ trợ vay. Bài viết tổng hợp toàn bộ thông tin chủ đầu tư công bố tại sự kiện Kick-off '
            '"Đón ánh dương – Giao hòa nhịp sống" ngày 23/10/2026.</p>'
            '<div class="stats"><div><b>30 tầng</b><span>114 m · 2 hầm</span></div><div><b>782 căn</b><span>Studio · 1BR+ · 2BR</span></div>'
            '<div><b>~300 m</b><span>ra bãi tắm Sơn Thủy</span></div><div><b>3,5 m</b><span>chiều cao tầng mỗi căn</span></div></div>'
            '</div>'
            '<div class="hr">%s<div class="pic pic-home">%s<span>Phối cảnh minh họa</span></div></div></div></div></section>') % (
        SK, SK, form('dau', 'Web – trang chủ đầu trang', h='h2'),
        ('<img src="%sphoi-canh-binh-minh.webp" srcset="%sphoi-canh-binh-minh-900.webp 900w, %sphoi-canh-binh-minh.webp 1164w" sizes="(max-width: 760px) 100vw, 560px" width="1164" height="644" alt="Phối cảnh Sun Saphia Residence – tòa tháp 30 tầng bên bờ biển Đà Nẵng lúc bình minh" fetchpriority="high" decoding="async">' % ((RAW + 'cf6083d846b6a2282f9f7a26e40607819b2cee3d/landing/sun-saphia/v4/img/',) * 3)))

def bgal():
    return ('<div class="bgal"><figure class="fg" style="margin:0"><img src="' + RAW + '5d53a85bdc9cb6cd002b777b25f7f515fe602674/landing/sun-saphia/v4/img/bien-thuc-te-5.webp" srcset="' + RAW + '5d53a85bdc9cb6cd002b777b25f7f515fe602674/landing/sun-saphia/v4/img/bien-thuc-te-5-900.webp 900w, ' + RAW + '5d53a85bdc9cb6cd002b777b25f7f515fe602674/landing/sun-saphia/v4/img/bien-thuc-te-5.webp 1536w" sizes="(max-width: 760px) 100vw, 760px" width="1536" height="861" alt="Ảnh thực tế: hàng dừa, bãi cát trắng, biển xanh và bán đảo Sơn Trà" loading="lazy" decoding="async"><figcaption>Hàng dừa, cát trắng, nhìn về bán đảo Sơn Trà</figcaption></figure><div class="bgal4"><figure class="fg" style="margin:0"><img src="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-4.webp" srcset="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-4-900.webp 900w, ' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-4.webp 1600w" sizes="(max-width: 760px) 100vw, 300px" width="1600" height="901" alt="Ảnh thực tế: Hướng về Sơn Trà, chùa Linh Ứng" loading="lazy" decoding="async"><figcaption>Nhìn về chùa Linh Ứng</figcaption></figure><figure class="fg" style="margin:0"><img src="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-1.webp" srcset="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-1-900.webp 900w, ' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-1.webp 1600w" sizes="(max-width: 760px) 100vw, 300px" width="1600" height="901" alt="Ảnh thực tế: Chiều tắm biển đông vui" loading="lazy" decoding="async"><figcaption>Chiều tắm biển đông vui</figcaption></figure><figure class="fg" style="margin:0"><img src="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-3.webp" srcset="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-3-900.webp 900w, ' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-3.webp 1600w" sizes="(max-width: 760px) 100vw, 300px" width="1600" height="901" alt="Ảnh thực tế: Khách sạn, căn hộ ven biển" loading="lazy" decoding="async"><figcaption>Khách sạn, căn hộ ven biển</figcaption></figure><figure class="fg" style="margin:0"><img src="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-2.webp" srcset="' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-2-900.webp 900w, ' + RAW + '0990ec9d41d0bfa65b67041afd75264aa71ab929/landing/sun-saphia/v4/img/bien-thuc-te-2.webp 1600w" sizes="(max-width: 760px) 100vw, 300px" width="1600" height="901" alt="Ảnh thực tế: Bãi cát rộng, sóng êm" loading="lazy" decoding="async"><figcaption>Bãi cát rộng, sóng êm</figcaption></figure></div></div>')

def day4():
    return ('<div class="g4" style="margin-bottom:22px">'
          '<div class="card"><span class="n">5:30 SÁNG</span><h3 class="oc">Đón bình minh</h3><p>Mặt trời lên từ biển, nhìn thẳng từ ban công căn hướng Đông.</p></div>'
          '<div class="card"><span class="n">6:00</span><h3 class="oc">Chạy bộ trên cát</h3><p>Băng qua công viên ~300 m là tới bãi Sơn Thủy – Mỹ Khê.</p></div>'
          '<div class="card"><span class="n">17:00</span><h3 class="oc">Tắm biển cùng cả nhà</h3><p>Nước trong, sóng êm, cát trắng mịn – mùa hè kéo dài 6–7 tháng.</p></div>'
          '<div class="card"><span class="n">19:00</span><h3 class="oc">Hoàng hôn trên sông Hàn</h3><p>Tầng cao nhìn về thành phố lên đèn, Ngũ Hành Sơn phía Nam.</p></div></div>')

QHM_CSS = ('<style>.qhm-t{display:flex;gap:8px;margin:0 0 10px}.qhm-t button{border:1px solid #d9dee5;background:#fff;color:#0A2540;font:700 14px/1 inherit;padding:9px 14px;border-radius:999px;cursor:pointer}.qhm-t button.on{background:#0A2540;border-color:#0A2540;color:#fff}'
 '.qhm-p.off{display:none}.qhm-svg{border-radius:16px;overflow:hidden;box-shadow:0 14px 30px -14px rgba(10,37,64,.6);line-height:0}.qhm-svg svg{display:block;width:100%;height:auto}.qhm-map{position:relative;height:540px;border-radius:16px;overflow:hidden;background:#e8eef3;box-shadow:0 10px 26px -14px rgba(10,37,64,.45)}.qhm-ld{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#557585;font-size:14px}'
 '.qhm-c{display:flex;flex-direction:column;align-items:flex-end;gap:6px}.qhm-c button{border:0;background:#0A2540;color:#fff;font:700 12.5px/1 "Be Vietnam Pro",Arial,sans-serif;padding:8px 12px;border-radius:999px;cursor:pointer;box-shadow:0 4px 12px rgba(10,37,64,.3)}.qhm-c button+button{background:#fff;color:#0A2540}.qhm-lg{display:flex;flex-wrap:wrap;gap:6px 14px;margin:10px 2px 0;font-size:13.5px;color:#2B5A7E}.qhm-lg i{display:inline-block;width:11px;height:11px;border-radius:50%;margin-right:6px;vertical-align:-1px}.qhm-n{font-size:12.5px;color:#6a7280;margin:6px 2px 0!important;text-align:left!important}'
 '.qpin{display:inline-block;background:#E96118;color:#fff;font:800 12px/1 "Be Vietnam Pro",Arial,sans-serif;padding:7px 10px;border-radius:999px;white-space:nowrap;box-shadow:0 6px 14px -4px rgba(233,97,24,.7);transform:translate(-50%,-130%);border:2px solid #fff}'
 '.leaflet-tooltip.qtip{font:700 12.5px/1.3 "Be Vietnam Pro",Arial,sans-serif;border-radius:10px;padding:5px 9px;border:0;box-shadow:0 4px 12px rgba(10,37,64,.25);white-space:nowrap}.qtip small{display:block;font-weight:600;opacity:.85;font-size:11.5px}.leaflet-tooltip.qtip.g{background:#2f9e6a;color:#fff}.leaflet-tooltip.qtip.y{background:#FFAA01;color:#0A2540}.leaflet-tooltip.qtip.b{background:#1F6FB8;color:#fff}.leaflet-tooltip.qtip.o{background:#fff;color:#E96118}.leaflet-tooltip.qtip.d{background:rgba(10,37,64,.85);color:#fff;font-size:11.5px;padding:3px 7px}.qtip:before{display:none}'
 '.qhi{height:120px;border-radius:12px;margin:0 0 12px;display:flex;align-items:center;justify-content:center;font-size:46px}.qhi-cv{background:linear-gradient(135deg,#DDF3E6,#9fd9b8)}.qhi-tb{background:linear-gradient(135deg,#FFE7D6,#F7B27A)}.qhi-ga{background:linear-gradient(135deg,#DCE8F6,#9DBBE3)}.qhi-nhs{background:linear-gradient(135deg,#FFF3D1,#FFD166)}'
 '@media(max-width:760px){.qhm-map{height:420px}.leaflet-tooltip.qtip{font-size:11px;white-space:normal;width:max-content;max-width:150px;padding:4px 7px}.qtip small{font-size:10px}.qhi{height:84px;font-size:36px}}</style>'
 '<script>(function(){if(window.__qhm)return;window.__qhm=1;var J="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/";'
 'function load(cb){if(window.L)return cb();var c=document.createElement("link");c.rel="stylesheet";c.href=J+"leaflet.css";document.head.appendChild(c);var s=document.createElement("script");s.src=J+"leaflet.js";s.onload=cb;document.head.appendChild(s)}'
 'function km(d){return d<1000?"~"+Math.round(d/10)*10+" m":"~"+(d/1000).toFixed(1).replace(".",",")+" km"}'
 'function init(el){if(el.__m)return;el.__m=1;load(function(){el.innerHTML="";var S=[16.021148,108.257818],P=[[16.018846,108.25946],[16.01949,108.259109],[16.02077,108.261624],[16.020126,108.261974]],N=[16.0045,108.262],B=[16.023005,108.260479],V=[16.024242,108.256778];'
 'var m=L.map(el,{scrollWheelZoom:false});L.tileLayer("https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png",{subdomains:"abcd",maxZoom:19,attribution:"&copy; OpenStreetMap &copy; CARTO"}).addTo(m);'
 'var pc=L.polygon(P).getBounds().getCenter();'
 'L.polygon(P,{color:"#2f9e6a",weight:2,fillColor:"#2f9e6a",fillOpacity:.5}).addTo(m).bindTooltip((innerWidth<760?"Công viên 2,45 ha · ngay trước mặt":"Công viên 2,45 ha<small>Ngay trước mặt, bên kia đường · QĐ 2958</small>"),{permanent:true,direction:"bottom",offset:[0,6],className:"qtip g"});'
 'L.circle(N,{radius:540,color:"#E0A100",weight:2,fillColor:"#FFAA01",fillOpacity:.25}).addTo(m).bindTooltip("Danh thắng Ngũ Hành Sơn · "+km(m.distance(S,N))+"<small>Khu công viên văn hóa lịch sử 92 ha</small>",{permanent:true,direction:(innerWidth<760?"auto":"right"),offset:[10,0],className:"qtip y"});'
 'L.circleMarker(B,{radius:6,color:"#fff",weight:2,fillColor:"#1F6FB8",fillOpacity:1}).addTo(m).bindTooltip("Bãi tắm Sơn Thủy · "+km(m.distance(S,B)),{permanent:true,direction:"top",offset:[0,-8],className:"qtip b"});'
 'L.circleMarker(V,{radius:5,color:"#fff",weight:2,fillColor:"#E96118",fillOpacity:1}).addTo(m).bindTooltip((innerWidth<760?"Trục biển mở rộng":"Trục biển Võ Nguyên Giáp – Trường Sa<small>Mở rộng · 2.633 tỷ</small>"),{permanent:true,direction:(innerWidth<760?"auto":"right"),offset:[8,0],className:"qtip o"});'
 '[N,B].forEach(function(a){L.polyline([S,a],{color:"#0A2540",weight:1.5,dashArray:"5 6",opacity:.6}).addTo(m)});'
 'L.marker(S,{icon:L.divIcon({className:"",html:"<div class=qpin>📍 SUN SAPHIA</div>",iconSize:[0,0]}),zIndexOffset:1000}).addTo(m);'
 'var near=L.latLngBounds([S,B,V].concat(P)),all=L.latLngBounds([S,N,B,V].concat(P));m.fitBounds(near,{padding:[50,50]});''var C=L.control({position:"topright"});C.onAdd=function(){var d=L.DomUtil.create("div","qhm-c");d.innerHTML="<button type=button data-z=all>🏞 Tới Ngũ Hành Sơn · "+km(m.distance(S,N))+"</button><button type=button data-z=near>📍 Quanh dự án</button>";L.DomEvent.disableClickPropagation(d);d.onclick=function(e){var z=e.target.getAttribute("data-z");if(z)m.flyToBounds(z==="all"?all:near,{padding:[50,50],duration:1})};return d};C.addTo(m)})}'
 'function go(){document.querySelectorAll(".qhm-map").forEach(function(el){if(!("IntersectionObserver"in window))return init(el);var o=new IntersectionObserver(function(e){if(e[0].isIntersecting){o.disconnect();init(el)}},{rootMargin:"300px"});o.observe(el)})}'
 'document.addEventListener("click",function(e){var t=e.target.closest&&e.target.closest("[data-qt]");if(!t)return;var r=t.closest(".qhm");r.querySelectorAll("[data-qt]").forEach(function(b){b.classList.toggle("on",b===t)});r.querySelectorAll("[data-qp]").forEach(function(p){p.classList.toggle("off",p.getAttribute("data-qp")!==t.getAttribute("data-qt"))})});'
 'if(document.readyState!="loading")go();else document.addEventListener("DOMContentLoaded",go)})();</script>')


def qh4(num='↗', alt=True):
    return (('<section class="sec%s"><div class="wrap">' % (' alt' if alt else '')) + sh(num, 'Động lực tăng giá', '4 quy hoạch <b>bao quanh dự án</b>', 'o') + QHM_CSS +
          '<div class="g2 qh4" style="align-items:stretch;grid-template-columns:1.15fr 1fr"><style>.qh4 .card p{text-align:left}.qh4>div{display:flex;flex-direction:column}.qh4>div:first-of-type>p:last-child{margin-top:auto!important;padding-top:14px}.qh4 .qhcta{margin-top:auto;padding-top:14px}.qh4 .qhcta .btn{display:block;text-align:center}@media(max-width:760px){.qh4{grid-template-columns:1fr!important}}</style><div><div class="qhm"><div class="qhm-t" role="tablist"><button type="button" class="on" data-qt="map">🗺 Sơ đồ vị trí</button><button type="button" data-qt="pc">🌅 Phối cảnh dự án</button></div><div class="qhm-p" data-qp="map"><div class="qhm-svg">' + open(os.path.join(os.path.dirname(os.path.abspath(__file__)), 'data', 'qh-map.svg'), encoding='utf8').read() + '</div>''<p class="qhm-n">Nền là ảnh vệ tinh thật (Esri World Imagery) đã đổi tông màu · vùng công viên theo vị trí quy hoạch công bố, ranh giới minh họa.</p></div><div class="qhm-p off" data-qp="pc"><figure class="fg" style="margin:0"><img src="' + RAW + '1489ba0eae56d85e993a92102b638644a6a9c1e4/landing/sun-saphia/v4/img/phoi-canh-binh-minh.webp" srcset="' + RAW + '1489ba0eae56d85e993a92102b638644a6a9c1e4/landing/sun-saphia/v4/img/phoi-canh-binh-minh-900.webp 900w, ' + RAW + '1489ba0eae56d85e993a92102b638644a6a9c1e4/landing/sun-saphia/v4/img/phoi-canh-binh-minh.webp 1164w" sizes="(max-width: 760px) 100vw, 600px" width="1164" height="644" alt="Phối cảnh Sun Saphia Residence nhìn từ biển Sơn Thủy lúc bình minh" loading="lazy" decoding="async"><figcaption>Phối cảnh minh họa của chủ đầu tư</figcaption></figure></div></div>'
          ''
          '<div class="card" style="padding:16px 18px;margin-top:14px;background:#EEF4FB"><b>💡 Mua trước khi hạ tầng hoàn thiện</b><p style="margin:6px 0 0">Giá thường tăng theo từng mốc: công viên xong, đường mở rộng, ga tàu khởi công. Người vào sớm hưởng trọn phần tăng này.</p></div>'
          '<p style="margin-top:14px"><a class="lk" href="{M}/quy-hoach">Xem bản vẽ, hồ sơ và link nguồn từng dự án →</a></p>'
          '</div><div><div class="g2" style="gap:12px">'
          '<div class="card" style="border-top:5px solid #2f9e6a"><div class="qhi qhi-cv">🌳</div><span class="n">NGAY TRƯỚC MẶT</span><h3 class="oc">Công viên 2,45 ha</h3><p>Đã duyệt QĐ 2958 · 47+ tỷ · không ai xây chắn view.</p></div>'
          '<div class="card" style="border-top:5px solid #E96118"><div class="qhi qhi-tb">🛣️</div><span class="n">MẶT TIỀN</span><h3 class="oc">Trục biển 2.633 tỷ</h3><p>Mở rộng Võ Nguyên Giáp – Trường Sa, dự án ưu tiên.</p></div>'
          '<div class="card" style="border-top:5px solid #275286"><div class="qhi qhi-ga">🚆</div><span class="n">~500 M</span><h3 class="oc">Ga đường sắt đô thị</h3><p>Sân bay – Hội An, dự kiến khởi công 2/2027 (đề xuất).</p></div>'
          '<div class="card" style="border-top:5px solid #FFAA01"><div class="qhi qhi-nhs">🏞️</div><span class="n">~2,5 KM</span><h3 class="oc">CV Ngũ Hành Sơn 92 ha</h3><p>Vườn thiền, bảo tháp 58 m, du lịch tâm linh.</p></div></div>'
          '<div class="qhcta">'
          '<a class="btn" href="#" data-pop data-interest="Quy hoạch – nhận sơ đồ bản nét">Nhận sơ đồ quy hoạch bản nét qua Zalo</a></div></div></div></div></section>')

def khoi_de():
    B = RAW + '7a03668bc5f37f2d88ff71cb75c89278cfd633fc/landing/sun-saphia/v4/img/'
    def f(n, w, h, alt, cap):
        return ('<figure class="fg" style="margin:0"><img src="%s%s.webp" srcset="%s%s-900.webp 900w, %s%s.webp %dw" sizes="(max-width: 760px) 100vw, 560px" width="%d" height="%d" alt="%s" loading="lazy" decoding="async"><figcaption>%s</figcaption></figure>'
                % (B, n, B, n, B, n, w, w, h, alt, cap))
    return ('<div style="margin-top:30px"><span class="ey">Khối đế thương mại · mặt tiền Võ Nguyên Giáp</span>'
            '<h3 class="dp" style="font-size:28px;margin:4px 0 14px">Phố biển sầm uất <b>ngay dưới chân nhà</b></h3>'
            '<div class="g2 kd2" style="align-items:stretch"><style>.kd2 figure{display:flex;flex-direction:column}.kd2 img{flex:1;min-height:0;object-fit:cover;width:100%;aspect-ratio:auto}@media(max-width:760px){.kd2 img{aspect-ratio:16/10;flex:none}}</style>'
            + f('khoi-de-shop', 1024, 576, 'Phối cảnh khối đế thương mại Sun Saphia Residence trên đường ven biển Võ Nguyên Giáp, hàng dừa, phố đi bộ đông vui', 'Khối đế shop, café, nhà hàng nhìn ra trục biển (ảnh minh họa)')
            + f('phoi-canh-kickoff', 1440, 1020, 'Phối cảnh tòa tháp Sun Saphia Residence 30 tầng bên biển lúc bình minh, từ thư mời sự kiện Kick-off', 'Phối cảnh tòa tháp lúc bình minh (thư mời Kick-off 23/10/2026)')
            + '</div><div class="g4" style="margin-top:16px">'
            '<div class="card"><span class="n">MUA SẮM</span><h3 class="oc">Shop khối đế</h3><p>Cửa hàng, tiện ích thiết yếu ngay trong tòa nhà.</p></div>'
            '<div class="card"><span class="n">ẨM THỰC</span><h3 class="oc">Café · nhà hàng</h3><p>Ngồi nhìn ra trục biển, không cần đi xa.</p></div>'
            '<div class="card"><span class="n">DÒNG KHÁCH</span><h3 class="oc">Mặt tiền trục biển</h3><p>Võ Nguyên Giáp – Trường Sa, tuyến du lịch đông nhất Đà Nẵng.</p></div>'
            '<div class="card"><span class="n">CHO THUÊ</span><h3 class="oc">Tiện cho khách lưu trú</h3><p>Xuống nhà là có ăn uống, mua sắm – khách thuê đánh giá cao.</p></div></div></div>')

def home():
    fq, fld = faq([
        ('Sun Saphia Residence ở đâu?', 'Giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, khu Saphia, phường Ngũ Hành Sơn, TP Đà Nẵng, trên trục biển Võ Nguyên Giáp – Trường Sa; ra bãi tắm Sơn Thủy chỉ hơn 300 m qua công viên ven biển.'),
        ('Chủ đầu tư Sun Saphia Residence là ai?', 'Dự án do Sun Property – thành viên Tập đoàn Sun Group – phát triển, được giới thiệu là dự án căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng.'),
        ('Sun Saphia Residence có bao nhiêu tầng, bao nhiêu căn?', '1 tòa tháp 30 tầng, cao 114 m, 2 tầng hầm, tổng 782 căn trên khu đất 3.720,1 m². Căn hộ bố trí từ tầng 2 đến tầng 30, trần cao 3,5 m.'),
        ('Có những loại căn nào?', 'Studio 30–31 m² (513 căn), 1BR+ 50–51 m² (108 căn), 2BR 60–70 m² (133 căn), bàn giao liền tường (fit-out).'),
        ('Pháp lý Sun Saphia Residence thế nào?', 'GCN đăng ký đầu tư mã dự án 2572746483 do Sở Tài chính TP Đà Nẵng cấp, chứng nhận lần đầu 17/09/2026; thời hạn dự án 50 năm; công trình cấp I, niên hạn sử dụng 100 năm. Nghị quyết 278/NQ-CP (18/9/2026) xác định thời hạn sử dụng chung cư theo niên hạn công trình.'),
        ('Giá bán Sun Saphia Residence bao nhiêu?', 'Giá dự kiến chỉ từ khoảng 1,8 tỷ/căn, thanh toán khoảng 25% đến khi nhận nhà (11/2028); bảng giá chính thức từng căn chủ đầu tư công bố khi gần mở bán. Để so sánh, căn hộ mặt biển Đà Nẵng khác đang chào bán: studio 5,2–10,5 tỷ, 1BR 7,7–11,5 tỷ, 2BR 17,4–21,7 tỷ (tham khảo tại Kick-off).'),
        ('Khi nào mở bán, khi nào bàn giao?', 'Mở bán từ 05/12/2026 tại sự kiện bán hàng của chủ đầu tư ở Đà Nẵng; bàn giao dự kiến tháng 11/2028 (kế hoạch, có thể thay đổi theo công bố của chủ đầu tư).'),
        ('Vì sao nên quan tâm từ bây giờ?', 'Lãi suất đang có tín hiệu giảm, giai đoạn đầu thường có chính sách giá và hỗ trợ lãi suất tốt nhất, và người đăng ký sớm được chọn căn đẹp trước. Chính sách cụ thể theo công bố khi mở bán.'),
        ('Bây giờ có phải đặt cọc không?', 'Không. Hiện chỉ đăng ký nhận thông tin, bảng giá và mặt bằng; không thu bất kỳ khoản tiền nào.')])
    toc = [('thoi-diem', 'Thời điểm thị trường'), ('vi-sao-mua-som', 'Vì sao nên mua sớm'), ('tong-quan', 'Thông tin tổng quan'), ('vi-tri', '01 Vị trí'),
           ('tam-nhin', '02 Sông – Núi – Biển'), ('thiet-ke', '03 Cảm hứng thiết kế'), ('mat-bang', '04 Cơ cấu sản phẩm & chọn căn'), ('phap-ly', '05 Pháp lý'),
           ('tien-ich', '06 Tiện ích "may đo"'), ('chu-nhan', '07 Chủ nhân tương lai'), ('khan-hiem', '08 Mức độ khan hiếm'), ('cho-thue', '09 Dòng tiền cho thuê'),
           ('tien-do', 'Tiến độ'), ('hoi-dap', 'Hỏi đáp')]
    b = cover() + hero_home()
    b += su_kien('HOME')
    b += tai_chinh('HOME') + tim_can('HOME') + dau_tu_san('HOME')
    b += tldr('Sun Saphia Residence', [('Là gì', 'Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng, do Sun Property phát triển'), ('Vị trí', 'Giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, phường Ngũ Hành Sơn; ra biển Sơn Thủy ~300 m'),
        ('Quy mô', '1 tòa 30 tầng (114 m), 2 hầm, 782 căn trên 3.720,1 m²'), ('Loại căn', 'Studio 30–31 m² (513) · 1BR+ 50–51 m² (108) · 2BR 60–70 m² (133), trần 3,5 m'),
        ('Pháp lý', 'GCN đầu tư 2572746483 (17/09/2026), công trình cấp I niên hạn 100 năm'), ('Ngân hàng', 'Vietcombank, BIDV, NCB hỗ trợ vay'),
        ('Sự kiện · bàn giao', 'Mở bán từ 05/12/2026 tại Đà Nẵng · bàn giao 11/2028'), ('Giá bán', 'Dự kiến từ khoảng 1,8 tỷ/căn · thanh toán ~25% đến khi nhận nhà · bảng giá gốc qua Zalo 0904 567 009')])
    b += '<section class="sec" style="padding-top:0"><div class="wrap"><div class="toc" style="margin-top:26px">' + ''.join('<a href="#%s">%s</a>' % t for t in toc) + '</div></div></section>'
    # Thời điểm
    b += ('<section class="sec nv" id="thoi-diem">' + tiles('tr') + '<div class="wrap">'
          + sh('★', 'Thời điểm', 'Bất động sản <b>dòng tiền – giá trị thực – nghỉ dưỡng</b> lên ngôi', 'y') +
          '<div class="g2" style="align-items:start"><div class="txt">'
          '<h3>Tín hiệu cắt giảm lãi suất dứt khoát</h3><p>Ngày 15/10/2026, thông điệp "lãi suất ngân hàng phải giảm xuống" được đưa ra; ngày 19/10/2026 Ngân hàng Nhà nước họp các ngân hàng thương mại. '
          'Chỉ trong 4 ngày có 2 công văn yêu cầu các ngân hàng giảm lãi suất; Agribank, Vietcombank, BIDV, MB, ACB, Sacombank, LPBank, VietBank, Nam A Bank đồng loạt giảm lãi suất cho vay (báo chí 10/2026).</p>'
          '<h3>Tín dụng khách sạn, khu nghỉ dưỡng được tách khỏi dư nợ bất động sản</h3><p>Mục tiêu thúc đẩy du lịch nghỉ dưỡng và BĐS nghỉ dưỡng, tạo điều kiện cho tổ chức tín dụng cấp tín dụng phù hợp, phát triển thị trường bền vững. Thị trường Đà Nẵng được hưởng lợi trực tiếp.</p>'
          '<h3>Du lịch nghỉ dưỡng có nền tăng trưởng dài hạn</h3><p>AI có thể tự động hóa 60–70% thời gian làm việc, giải phóng thời gian và thu nhập cho tiêu dùng trải nghiệm; chi tiêu của nhóm 60+ tuổi toàn cầu dự kiến đạt 34 nghìn tỷ USD vào 2036 (từ 19 nghìn tỷ USD năm 2024); '
          'thị trường du lịch nghỉ dưỡng – sức khỏe toàn cầu dự kiến tăng từ 525 tỷ USD (2025) lên 910 tỷ USD (2030), khoảng +11,6%/năm. Thứ máy móc không làm hộ được: chăm sóc, cảm xúc, trải nghiệm của con người.</p>'
          '<p class="src">Nguồn: WEF Future of Jobs Report 2025 · McKinsey · World Data Lab · ResearchAndMarkets (ước tính) – theo tài liệu Kick-off.</p>'
          '<h3>Chính sách nhà nước đưa BĐS nghỉ dưỡng cất cánh</h3><p>Nghị quyết 08 (16/1/2017) của Bộ Chính trị đưa du lịch thành ngành kinh tế mũi nhọn; Nghị quyết 26 xác định Đà Nẵng là 1 trong 3 cực tăng trưởng du lịch cùng Hà Nội và TP.HCM. '
          'Mục tiêu 2030: 45–50 triệu lượt khách quốc tế (gấp 2 lần 2025) và 80–90 tỷ USD tổng doanh thu du lịch (gấp 3 lần 2025). Bộ Tài chính cũng đề xuất thuế suất 0,2% với đất bỏ hoang, chậm đưa vào sử dụng – bỏ hoang càng lâu, chi phí càng tăng.</p>'
          '</div><div>'
          '<span class="ey">Đà Nẵng · 9 tháng đầu năm 2026</span><div class="kpi" style="grid-template-columns:1fr">'
          '<div><b>15,86 triệu</b><span>Lượt khách du lịch</span><small>+29,6% so với cùng kỳ 2025</small></div>'
          '<div><b>7,69 triệu</b><span>Lượt khách quốc tế</span><small>+28,9% so với cùng kỳ 2025</small></div>'
          '<div><b>52.945 tỷ đồng</b><span>Doanh thu du lịch</span><small>+26,2% so với cùng kỳ 2025</small></div></div>'
          '<div style="margin-top:16px">' + nq278() + '</div></div></div></div></section>')
    b += ('<section class="sec" id="vi-sao-mua-som"><div class="wrap">' + sh('?', 'Mua sớm', 'Tại sao nên chọn <b>thời điểm này</b>?', 'o') + why_now() + '</div></section>')
    # Tổng quan
    b += ('<section class="sec alt" id="tong-quan">' + tiles('tr') + '<div class="wrap">' + sh('i', 'Thông tin tổng quan', 'Dự án căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng', 'n') +
          '<div class="g2 eq"><div>' + overview() + '<p class="note" style="margin-top:10px">Theo tài liệu công bố tại Kick-off 23/10/2026; giá bán và chính sách theo công bố chính thức của chủ đầu tư. <a class="lk" href="{M}/vi-sao-sun-group">Vì sao Sun Group ra mắt căn hộ mặt biển đầu tiên tại Đà Nẵng →</a></p></div>'
          '<div class="hr">' + fig('thap-cat-3', 'Tòa tháp Sun Saphia Residence 30 tầng giữa cây xanh, mặt đứng kính và ban công màu đồng', 'Tòa tháp 30 tầng – 114 m (phối cảnh minh họa)', cls='fill ct') + '<a class="btn" href="#" data-pop data-interest="Trang chủ – thông tin tổng quan">Nhận brochure &amp; bảng giá</a></div></div></div></section>')
    # 01 Vị trí
    b += qh4('↗', False)
    b += pband('30 tầng bên <b>biển Mỹ Khê</b>', 'Tòa tháp cao 114 m – biểu tượng mới của Sun Group bên biển Đà Nẵng.', 'Web – dải ảnh tòa tháp')
    b += vitri_dark('vi-tri', 'HOME') + ('<section class="sec"><div class="wrap">'
          '<h3 style="margin-top:34px" class="dp" >Những yếu tố hạ tầng <b>thúc đẩy giá trị</b></h3>'
          '<div class="g3" style="margin-top:16px">'
          '<article class="card">' + img('mo-rong-duong-bien', 'Trục đường biển Võ Nguyên Giáp – Trường Sa – Lạc Long Quân được mở rộng', 'r') + '<h3 style="margin-top:12px">Mở rộng trục biển 2.633 tỷ</h3><p class="just">TP Đà Nẵng quyết định mở rộng đường Võ Nguyên Giáp, Trường Sa, Lạc Long Quân; tổng mức đầu tư dự kiến 2.633 tỷ đồng.</p></article>'
          '<article class="card">' + img('lrt', 'Minh họa tàu điện đô thị LRT trên cao', 'r') + '<h3 style="margin-top:12px">500 m tới nhà ga LRT 09</h3><p class="just">Từ sân bay về Saphia thuận tiện, từ Saphia đến các địa danh du lịch; mở ra tiềm năng thương mại dịch vụ, khai thác cho thuê và gia tăng giá trị. Giai đoạn 1 dự kiến khởi công 2/2027.</p></article>'
          '<article class="card">' + img('galaxy-downtown', 'Phối cảnh tổ hợp Galaxy và Đà Nẵng Downtown cách dự án khoảng 4 km', 'r') + '<h3 style="margin-top:12px">4 km tới Galaxy – Downtown</h3><p class="just">Trung tâm mới của thành phố đủ gần để kết nối mỗi ngày; Khu thương mại tự do Đà Nẵng (QĐ 1142/QĐ-TTg, 6/2025) kéo theo chuyên gia, doanh nghiệp.</p></article></div>'
          '<div class="g2 eq" style="margin-top:34px"><div class="txt"><span class="ey">Công viên bãi tắm ngay trước thềm nhà</span><h3 class="dp" style="font-size:28px">Từ dự án bỏ hoang <b>thành công viên công cộng</b></h3>'
          '<p>Dự án Hòn Ngọc Á Châu quy mô 12 ha khởi công năm 2010, triển khai thời gian ngắn rồi bỏ hoang, gây lãng phí đất đai. Theo các quyết định điều chỉnh, thành phố chủ trương thu hồi khoảng <b>2,45 ha đất phía Nam (rộng 90 m)</b> để làm công viên công cộng – ngay trước Sun Saphia Residence.</p>'
          '<p>Dự án Công viên, Câu lạc bộ thể thao biển và Bãi tắm Sơn Thủy có phương án khảo sát được phê duyệt theo Quyết định 130 ngày 20/3/2025, quy mô khoảng 3 ha, mật độ xây dựng khoảng 3,9% – chủ yếu cây xanh, bãi cát, sân thể thao.</p>'
          '<p><b>Mới nhất:</b> UBND TP Đà Nẵng đã ban hành <b>Quyết định 2958/QĐ-UBND</b> phê duyệt dự án đầu tư xây dựng <b>Công viên công cộng</b> trên phần đất thu hồi, diện tích khoảng <b>2,45 ha</b>, tổng mức đầu tư <b>hơn 47 tỷ đồng</b> từ ngân sách thành phố, thực hiện giai đoạn 2025–2027.</p>'
          '<ul class="ck"><li>Quảng trường biển, khu tổ chức sự kiện</li><li>Đường dạo, sân tập thể dục, khu vui chơi trẻ em, khu dã ngoại</li><li>Bãi đậu xe, nhà vệ sinh, khu tắm nước ngọt, nhà gửi đồ</li></ul>'
          '<p><a class="lk" href="{M}/quy-hoach">Xem bản vẽ công viên &amp; 4 quy hoạch quanh dự án (trục biển, đường sắt đô thị, Ngũ Hành Sơn) →</a></p>'
          '<p class="src">Nguồn: VietnamPlus · Báo Pháp luật · Báo Văn Hóa · VnEconomy · tài liệu Kick-off. Phần đất còn lại của dự án đang được xử lý theo kết luận thanh tra (9/2026).</p></div>'
          + ('<figure class="fg"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 900px" width="1600" height="786" alt="Ảnh vệ tinh có chú thích: Sun Saphia Residence, khu đất ven biển quy hoạch công viên phía trước, cách biển chỉ hơn 300 m" loading="lazy" decoding="async"><figcaption>Khu đất công viên ven biển trước dự án</figcaption></figure>' % ((RAW + '07557a38e28b15379350b5b9ac36fc91356ef704/landing/sun-saphia/v4/img/vi-tri-saphia',) * 3)) + '</div></div></section>')
    # 02 Tầm nhìn
    b += ('<section class="sec alt" id="tam-nhin">' + tiles('tr') + '<div class="wrap">' + sh('02', 'Tầm nhìn', 'Sông, Núi, Biển <b>chung một tầm nhìn</b>', 'o') +
          '<div class="g2 eq"><div class="txt"><p>Từ tầng cao, thiên nhiên mở ra như một vũ điệu đa tầng cảnh sắc: dòng sông, dáng Ngũ Hành Sơn và sắc xanh biển Mỹ Khê cùng hiện diện trong một tầm nhìn khoáng đạt. '
          'Sông mềm mại, núi trùng điệp, biển mênh mang – ba lớp thiên nhiên hòa quyện, mang đến trải nghiệm sống giữa những chuyển động đặc trưng của Đà Nẵng.</p>'
          '<div class="trio"><div>Trước mặt là <b>Biển</b></div><div>Sau lưng là <b>Sông</b></div><div>Bên cạnh là <b>Núi</b></div></div></div>'
          + fig('song-nui-bien-art', 'Tranh minh họa sông, núi, biển Đà Nẵng hòa chung một tầm nhìn') + '</div>'
          '<div style="margin-top:26px">' + views() + '</div></div></section>')
    # 03 Thiết kế
    b += ('<section class="sec" id="thiet-ke"><div class="wrap">' + sh('03', 'Cảm hứng thiết kế', 'Vũ điệu Di sản – <b>dấu ấn Apsara</b> trong hình hài đương đại', 'n') +
          '<div class="g2 eq"><div class="txt"><p>Lấy cảm hứng từ nghệ thuật điêu khắc Chăm Pa và hình tượng vũ nữ Apsara, kiến trúc dự án chắt lọc tinh thần di sản để tái hiện bằng ngôn ngữ đương đại.</p>'
          '<p>Sự kết hợp giữa <b>bản sắc văn hóa địa phương</b> và <b>phong cách hiện đại</b> tạo nên một biểu tượng mới của Sun Group bên biển Đà Nẵng: khối tháp thẳng, mặt dài hướng biển, mặt đứng kính xanh nhạt với ban công và trụ màu đồng.</p></div>'
          + fig('apsara-art', 'Tranh vũ nữ Apsara cách điệu – cảm hứng thiết kế Vũ điệu Di sản của Sun Saphia Residence') + '</div></div></section>')
    # 04 Sản phẩm
    b += ('<section class="sec alt" id="mat-bang">' + tiles('tr') + '<div class="wrap">' + sh('04', 'Cơ cấu sản phẩm', 'Nhỏ diện tích – <b>lớn dư địa giá trị</b>', 'o') +
          '<p class="lead just">Căn diện tích gọn, vốn vào vừa sức, dễ ở và dễ cho thuê. Chiều cao tầng 3,5 m (sàn tới sàn), bàn giao liền tường: có điều hòa, bình nóng lạnh, thiết bị vệ sinh, đèn, cửa (chưa gồm tủ bếp, thiết bị bếp, hút mùi). Mặt bằng tầng thiết kế tối ưu về tầm view biển Mỹ Khê.</p>'
          + units_table() +
          '<div class="g2 eq" style="margin-top:26px">' + fig('tong-mat-bang-cdt', 'Mặt bằng tổng thể Sun Saphia Residence hướng ra biển Mỹ Khê, phía trước là công viên ven biển', 'Mặt bằng tổng thể – tối ưu tầm view biển Mỹ Khê', wm=True)
          + '<figure class="fg wm"><a href="' + RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-5-27-lon.webp" target="_blank" rel="noopener"><img src="' + RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-5-27-900.webp" srcset="' + RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-5-27-900.webp 900w, ' + RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-5-27.webp 1500w" sizes="(max-width: 760px) 100vw, 900px" width="1500" height="1061" loading="lazy" decoding="async" alt="Layout tầng điển hình 5–17 và 19–27 tòa Saphia, 28 căn mỗi tầng, bản vẽ chủ đầu tư cập nhật 23/11/2026"></a><figcaption>Layout tầng 5–17 & 19–27 · chủ đầu tư cập nhật 23/11</figcaption></figure>' + '</div>'
          + '<div style="margin-top:22px">' + units_drawings(V4) + '</div>'
          '<p style="margin-top:18px"><a class="btn sm nv" href="{M}/mat-bang">Xem chi tiết mặt bằng từng loại căn →</a></p>'
          '<div id="chon-can"></div></div></section>')
    # 05 Pháp lý
    b += ('<section class="sec" id="phap-ly"><div class="wrap">' + sh('05', 'Pháp lý dự án', 'Pháp lý <b>rõ ràng</b>, ngân hàng lớn đồng hành', 'n') + legal_box() +
          '<p style="margin-top:18px"><a class="btn sm nv" href="{M}/phap-ly">Pháp lý chi tiết &amp; Nghị quyết 278 →</a></p></div></section>')
    # 06 Tiện ích
    b += ('<section class="sec alt" id="tien-ich">' + tiles('tr') + '<div class="wrap">' + sh('06', 'Hệ tiện ích', 'Tiện ích <b>"may đo"</b> nghỉ dưỡng', 'y') +
          '<div class="g3">'
          '<article class="card">' + ('<img class="r" src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 400px" width="1600" height="900" alt="Hồ bơi tầng 3 nhìn ra biển lúc hoàng hôn – Sun Saphia Residence (ảnh minh họa)" loading="lazy" decoding="async">' % ((RAW + 'a0a6849c15880dc681b6e91708d2a0752bd2aa43/landing/sun-saphia/v4/img/ho-boi-tang-3',) * 3)) + '<h3 style="margin-top:12px">Wellness</h3><p>Hồ bơi tầng 3 view biển, phòng yoga – ngắm hoàng hôn từ mặt nước.</p></article>'
          '<article class="card">' + img('tien-ich-gym', 'Phòng gym, pilates hiện đại – tiện ích Healthy (ảnh minh họa)', 'r') + '<h3 style="margin-top:12px">Healthy</h3><p>Gym, pilates tại khu Gym &amp; Yoga; nhà trẻ, shop khối đế ngay trong tòa nhà.</p></article>'
          '<article class="card">' + img('the-thao-bien', 'Thể thao biển: bơi, dù lượn, kayak, jetski – tiện ích Waterfront (ảnh minh họa)', 'r') + '<h3 style="margin-top:12px">Waterfront</h3><p>Sống gắn với biển mỗi ngày: kayak, SUP, dù lượn, jetski ngay trước nhà.</p></article></div>'
          + khoi_de() +
          '<div class="g2 eq" style="margin-top:30px"><div class="txt"><span class="ey">Chuỗi 03 công viên bãi tắm</span><h3 class="dp" style="font-size:28px">Bãi biển hiện hữu <b>ngay trước thềm nhà</b></h3>'
          '<p>Bãi biển và vùng nước biển tại Việt Nam là tài sản công thuộc sở hữu toàn dân, do Nhà nước đại diện quản lý. Tại Saphia, bãi biển hiện hữu ngay trước "thềm nhà", cùng chuỗi 3 công viên bãi tắm:</p>'
          '<ul class="ck"><li><b>Bãi tắm Sơn Thủy</b> – bãi tắm đầu tiên trong chuỗi, sát khu Saphia</li><li><b>Công viên bãi tắm đối diện</b> – thuộc dự án thu hồi KDL Hòn Ngọc Á Châu, ngay trước dự án</li><li><b>Công viên bãi tắm Huyền Trân Công Chúa</b> – cuối đường Huyền Trân Công Chúa, gần Ngũ Hành Sơn</li></ul>' + ('<figure class="fg" style="margin-top:16px"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1108w" sizes="(max-width: 760px) 100vw, 900px" width="1108" height="620" alt="Ảnh thực tế bãi tắm Sơn Thủy gần Sun Saphia: bãi cát trắng, hàng dừa, nhìn về bán đảo Sơn Trà" loading="lazy" decoding="async"><figcaption>Ảnh thực tế bãi tắm Sơn Thủy – bãi cát trắng, hàng dừa, nhìn về bán đảo Sơn Trà</figcaption></figure>' % ((RAW + '8dc6de89aa9bb80ff88999c3ce0f24326031eae6/landing/sun-saphia/v4/img/bai-tam-son-thuy-thuc-te',) * 3)) + '</div>'
          + ('<figure class="fg"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 900px" width="1600" height="785" alt="Ảnh vệ tinh khu Saphia: Sun Saphia Residence bên đường ven biển Võ Nguyên Giáp – Trường Sa, 3 đường xuống biển Mỹ Khê – Sơn Thủy, khu đất quy hoạch công viên" loading="lazy" decoding="async"><figcaption>3 đường xuống biển ngay trước khu Saphia</figcaption></figure>' % ((RAW + '120376417ef276742a1870df38743bff7bb94046/landing/sun-saphia/v4/img/ba-duong-xuong-bien',) * 3)) + '</div>'
          '<div style="margin-top:30px"><span class="ey">Ảnh thực tế · chụp tại bãi biển</span><h3 class="dp" style="font-size:28px;margin:4px 0 14px">Biển Đà Nẵng <b>ngay trước thềm nhà</b></h3>'
          + day4() + bgal() +
          '<p class="src" style="margin-top:8px">Ảnh chụp thực tế bãi biển Mỹ Khê – Sơn Thủy hướng về bán đảo Sơn Trà; đã cân chỉnh ánh sáng.</p></div>'
          '<div class="g4 k2" style="margin-top:26px">'
          + fig('kayak', 'Chèo kayak trên mặt nước phẳng', '<b>Chèo kayak</b> – lướt trên mặt nước phẳng') + fig('sup', 'Chèo SUP đón bình minh trên biển', '<b>Chèo SUP</b> – đứng trên ván, đón bình minh')
          + fig('du-luon', 'Dù lượn trên biển xanh', '<b>Dù lượn</b> – nhìn Đà Nẵng từ trên cao') + fig('jetski', 'Jetski lướt sóng trên biển', '<b>Jetski</b> – tốc độ và sóng') + '</div>'
          '<p class="note">*Ảnh tiện ích, thể thao biển là ảnh minh họa.</p></div></section>')
    # 07 Chủ nhân
    b += ('<section class="sec" id="chu-nhan"><div class="wrap">' + sh('07', 'Chân dung khách hàng', 'Các chủ nhân tương lai của Saphia – <b>họ là ai?</b>', 'n') + personas() + '</div></section>')
    # 08 Khan hiếm
    b += ('<section class="sec alt" id="khan-hiem">' + tiles('tr') + '<div class="wrap">' + sh('08', 'Mức độ khan hiếm', 'Căn hộ mặt biển Đà Nẵng – <b>nguồn cung rất hữu hạn</b>', 'y') +
          '<div class="g2 eq"><div><p class="lead">Biển là tài nguyên hữu hạn. Sun Saphia Residence là căn hộ mặt biển hiếm hoi trên chuỗi resort Đà Nẵng – Hội An, cung đường tỷ đô Võ Nguyên Giáp – Trường Sa.</p>'
          + price_table() + '<p style="margin-top:14px"><a class="btn sm nv" href="{M}/bang-gia">Xem bảng giá &amp; tính vay →</a></p></div>'
          + fig('ban-do-gia-ban', 'Bản đồ giá chào bán các dự án căn hộ ven biển Đà Nẵng', 'Giá chào bán các dự án ven biển (tham khảo)') + '</div></div></section>')
    # 09 Dòng tiền
    b += ('<section class="sec" id="cho-thue"><div class="wrap">' + sh('09', 'Tiềm năng khai thác', 'Tiềm năng khai thác <b>dòng tiền vượt trội</b>', 'o') +
          '<p class="lead just">Đà Nẵng là điểm hội tụ 3 dòng di dân – một điểm đến: nhóm khách hàng thực, nguồn cầu thuê nhà bền vững.</p>' + migration() +
          '<div style="margin-top:30px">' + rent_night() + '</div><div class="g2 eq" style="margin-top:18px"><div>' + rent_month_table() + '</div>' + occ_chart() + '</div>'
          '<h3 class="dp" style="font-size:28px;margin:30px 0 14px">Ba nhóm <b>khách thuê</b> chính</h3>' + tenants() +
          '<div style="margin-top:26px">' + rent_case() + '</div><p><a class="btn sm nv" href="{M}/tinh-dong-tien">Tự tính dòng tiền theo căn →</a></p></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('♥', 'Giá trị', 'Bốn giá trị <b>cộng hưởng</b> trong một sản phẩm', 'n') + values4() + '</div></section>')
    b += ('<section class="sec" id="tien-do"><div class="wrap">' + sh('⌛', 'Tiến độ', 'Mốc thời gian <b>quan trọng</b>', 'y') + timeline() + '</div></section>')
    b += ('<section class="sec alt" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Câu hỏi thường gặp về <b>Sun Saphia Residence</b>', 'o') + fq +
          '<h3 style="margin-top:26px">Xem thêm</h3>' + related('/') + '</div></section>')
    b = ins(b, '<section class="sec" id="vi-sao-mua-som">', band('Thời điểm vàng – đừng để lỡ đợt đầu', 'Nhận phân tích thị trường và bảng giá gốc ngay khi chủ đầu tư công bố.', 'Nhận bảng giá sớm', 'Trang chủ – sau mục thời điểm', ('/bang-gia', 'Xem trang Bảng giá')))
    b = ins(b, '<section class="sec alt" id="tam-nhin">', band('Muốn xem thực tế vị trí?', 'Chuyên viên gọi video Zalo, đi từ dự án ra biển cho anh/chị xem – miễn phí.', 'Đặt lịch xem vị trí', 'Trang chủ – đặt lịch xem vị trí', ('/mat-bang', 'Xem mặt bằng & hướng view')))
    b = ins(b, '<section class="sec" id="phap-ly">', band('Căn view biển đẹp có hạn trên mỗi tầng', 'Để lại số để được ưu tiên giữ chỗ căn anh/chị chọn ngay khi mở bán.', 'Ưu tiên chọn căn', 'Trang chủ – ưu tiên chọn căn', ('/mat-bang', 'Chọn căn trên mặt bằng tầng')))
    b = ins(b, '<section class="sec alt" id="tien-ich">', band('Nhận bản sao pháp lý &amp; chính sách vay', 'GCN đầu tư, tiến độ, chính sách Vietcombank – BIDV – NCB gửi qua Zalo.', 'Nhận hồ sơ pháp lý', 'Trang chủ – hồ sơ pháp lý', ('/phap-ly', 'Xem trang Pháp lý')))
    b = ins(b, '<section class="sec alt"><div class="wrap">' + sh('♥', 'Giá trị', 'Bốn giá trị <b>cộng hưởng</b> trong một sản phẩm', 'n'), band('Nhận bảng tính dòng tiền theo căn', 'Tính theo giá thật khi có bảng giá: giá thuê, lấp đầy, lợi nhuận từng căn.', 'Nhận bảng tính', 'Trang chủ – bảng tính dòng tiền', ('/tinh-dong-tien', 'Mở bảng tính dòng tiền')))
    b += cta_block('Web – trang chủ cuối trang')
    title = 'Sun Saphia Residence Đà Nẵng: Giá, Mặt bằng, Pháp lý 2026'
    desc = 'Sun Saphia Residence – căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng: 30 tầng, 782 căn, pháp lý minh bạch, Vietcombank, BIDV, NCB hỗ trợ vay. Mở bán từ 05/12/2026 tại Đà Nẵng.'
    lds = [article_ld(title, desc, MAIN + '/'), fld]
    kw = 'sun saphia residence, sun saphia đà nẵng, căn hộ sun saphia, giá sun saphia residence, mặt bằng sun saphia, pháp lý sun saphia, căn hộ mặt biển đà nẵng, căn hộ sun group đà nẵng'
    return page('/', title, desc, kw, b, lds, '/', tools=True)

# ---------- Trang nhánh ----------

TB2 = RAW + '3c076ddb411cdc4df18a30f1fd09bd98b60ff86a/landing/sun-saphia/v4/img/thap-bien-hoang-hon-2'
def pband(title, sub, interest):
    """Dải ảnh lớn: phối cảnh tòa tháp bên biển, chữ ở góc dưới, ảnh không bị che."""
    return ('<section class="pband"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1280w" sizes="100vw" width="1280" height="720" '
            'alt="Phối cảnh Sun Saphia Residence – tòa tháp 30 tầng bên biển Mỹ Khê – Sơn Thủy, Đà Nẵng lúc hoàng hôn" loading="lazy" decoding="async">'
            '<span class="cap">Phối cảnh minh họa</span><div class="wrap"><div class="pbt"><h2 class="dp">%s</h2><p>%s</p>'
            '<button type="button" class="btn" data-pop data-interest="%s">Nhận bảng giá gốc</button></div></div></section>') % (TB2, TB2, TB2, title, sub, interest)

def sub_hero(path, name, h1, lead, img_name, alt, label):
    cr, ld = crumbs([('Trang chủ', MAIN + '/'), ('Sun Saphia Residence', MAIN + '/'), (name, MAIN + path)])
    return ('<section class="hero" style="padding-bottom:40px"><img class="sun" src="%smat-troi.webp" alt="" width="700" height="898" aria-hidden="true"><div class="wrap">%s'
            '<div class="g2" style="margin-top:14px"><div><span class="tag">📅 Đã mở bán từ <b>05/12/2026</b> · Sun Talk <b>14:00 · 11/12</b></span><img class="ribbon" src="%sruy-bang.webp" alt="" width="608" height="232" style="margin-top:14px" aria-hidden="true">'
            '<h1 class="dp">%s</h1>' + SLOGAN + '%s<p class="lead just">%s</p>%s</div><div class="hr">%s<div class="pic">%s</div></div></div></div></section>') % (
        SK, cr, SK, h1, author(), lead, hero_perks(), form('dau', label, h='h2'), (img_name if img_name.startswith('<') else img(img_name, alt, eager=True))), ld

def gia_tang15():
    """Giá tham khảo tầng 15 (rumor từ chủ đầu tư) – chỉ rõ 3 căn mẫu trên mặt bằng."""
    I = RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-5-27.webp'
    U = [('1515', 49.0, 34.0, 'Dãy trước – nhìn thẳng ra biển', 2.85, 'bien'),
         ('1509', 26.7, 49.3, 'Cánh hông – view thành phố, thoáng', 2.37, 'hong'),
         ('1524', 61.2, 52.5, 'Dãy phía sau – view phố, giá mềm nhất', 2.13, 'sau')]
    def f(x):
        return ('%.2f' % x).rstrip('0').rstrip('.').replace('.', ',') + ' tỷ' if x >= 1 else '%d triệu' % round(x * 1000)
    pins = ''.join('<span class="g15p g15-%s" style="left:%.1f%%;top:%.1f%%"><b>Tầng 15 · Căn %s</b>%s</span>' % (c, x, y, code[2:], f(p)) for code, x, y, _, p, c in U)
    rows = ''.join('<tr class="g15-%s"><td data-l="Căn"><b>Tầng 15 · Căn %s</b><small>Mã %s · Studio 30 m²</small></td><td data-l="Vị trí">%s</td><td data-l="Giá tham khảo"><b class="g15v">%s</b></td>'
                   '<td data-l="Đơn giá">~%d tr/m²</td><td data-l="Đến khi nhận nhà (25%%)">~%s</td><td data-l="Vay 70%%">~%s</td></tr>'
                   % (c, code[2:], code, v, f(p), round(p * 1000 / 30), f(p * .25), f(p * .7)) for code, x, y, v, p, c in U)
    return ('<section class="sec" id="gia-tang-15"><div class="wrap">' + sh('★', 'Giá tham khảo từ chủ đầu tư', 'Giá <b>tầng 15</b> – căn nào, giá bao nhiêu?', 'o') +
            '<p class="g15lead">Chủ đầu tư vừa đưa giá tham khảo 3 căn Studio ở <b>tầng 15</b>: <b>căn số 15</b>, <b>căn số 09</b> và <b>căn số 24</b> (mã căn = số tầng + số căn, ví dụ 1515 là tầng 15 căn 15). Anh/chị xem vị trí từng căn trên mặt bằng để thấy vì sao <b>cùng diện tích mà giá khác nhau</b>.</p>'
            '<div class="g15w"><figure class="g15m"><img src="' + I + '" width="1500" height="1061" loading="lazy" decoding="async" alt="Mặt bằng tầng điển hình Sun Saphia (áp dụng tầng 15) – vị trí căn 1515, 1509, 1524">' + pins +
            '<figcaption>Mặt bằng tầng 5–17 & 19–27 (bản chủ đầu tư 23/11) · phía trên là hướng biển</figcaption></figure>'
            '<div class="g15l"><h3 class="g15h">Vì sao cùng 30 m² mà giá khác nhau?</h3><ul class="ck g15why"><li><b>Hướng biển trực diện</b> đắt nhất – mở cửa là thấy biển.</li><li><b>Cánh hông</b> mềm hơn khoảng 0,5 tỷ, vẫn thoáng.</li>'
            '<li><b>Dãy phía sau</b> giá tốt nhất – hợp mua cho thuê dài hạn.</li><li><b>Tầng thấp hơn</b> mỗi tầng giảm thêm ~10–30 triệu → Studio tầng thấp không sân vườn ước tính <b>chỉ từ ~1,8 tỷ</b>.</li></ul></div>'
            '<div class="g15t"><table><thead><tr><th>Căn</th><th>Vị trí</th><th>Giá tham khảo</th><th>Đơn giá</th><th>Đến khi nhận nhà (25%)</th><th>Vay 70%</th></tr></thead><tbody>' + rows + '</tbody></table></div><div class="g15r"><p class="g15k">💡 Cùng dòng căn số 24 nhưng ở <b>tầng thấp</b>: chỉ khoảng <b>1,8–2 tỷ</b> → đến khi nhận nhà trả <b>~450–500 triệu</b>.</p>'
                        '<p class="note">Giá tham khảo chủ đầu tư đưa ra cho tầng 15, theo phương án thanh toán 25% + vay (vay 70%, hỗ trợ lãi suất tới 24 tháng); chưa gồm VAT và phí bảo trì, chưa trừ chiết khấu. Giá chính thức từng căn công bố khi gần mở bán.</p>'
            '<button type="button" class="btn" data-pop data-interest="Bảng giá – giá tầng 15">Nhận giá căn còn trống đúng tầng anh/chị thích</button></div></div></div></section>')

def bang_gia():
    hero, cld = sub_hero('/bang-gia', 'Bảng giá', 'Giá Sun Saphia Residence – <b>bảng giá</b> căn hộ mặt biển Đà Nẵng',
                         'Giá Sun Saphia Residence dự kiến chỉ từ khoảng 1,8 tỷ/căn, thanh toán khoảng 25% đến khi nhận nhà; bảng giá chính thức từng căn chủ đầu tư công bố khi gần mở bán. Trang này tổng hợp giá thị trường căn hộ mặt biển Đà Nẵng, những yếu tố làm giá từng căn khác nhau, cách vay ngân hàng – và sẽ cập nhật ngay khi có giá.',
                         'thap-tren-cao-ngay', 'Toàn cảnh Sun Saphia Residence bên bờ biển Đà Nẵng nhìn từ trên cao', 'Web – bảng giá đầu trang')
    fq, fld = faq([
        ('Khi nào có bảng giá Sun Saphia Residence?', 'Chủ đầu tư công bố khi gần mở bán. Anh/chị để lại số Zalo để nhận bảng giá gốc ngay khi chủ đầu tư công bố.'),
        ('Giá căn hộ mặt biển Đà Nẵng hiện bao nhiêu?', 'Theo giá chào bán trình bày tại Kick-off: studio khoảng 5,2–10,5 tỷ, 1BR 7,7–11,5 tỷ, 2BR 17,4–21,7 tỷ tùy dự án (The Soleil, Futa Residence, Nobu). The Newtown Diamond: 1BR+ 5,3–5,6 tỷ, 2BR 6,8–8,3 tỷ.'),
        ('Giá tham khảo 3 tỷ và 4,5 tỷ trong bài toán cho thuê là giá bán?', 'Không. Đó là giá giả định chủ đầu tư dùng để minh họa bài toán cho thuê (studio 30 m² và 1BR 50 m²), chưa phải giá bán chính thức.'),
        ('Ngân hàng nào cho vay mua Sun Saphia Residence?', 'Vietcombank, BIDV và NCB hỗ trợ cho vay. Tỷ lệ vay, thời gian ân hạn và hỗ trợ lãi suất theo chính sách bán hàng công bố khi mở bán.'),
        ('Mua qua đại lý có đắt hơn mua trực tiếp?', 'Không. TATILAND là đại lý phân phối chính thức do Sun Property chứng nhận, áp dụng bảng giá và chính sách gốc của chủ đầu tư.'),
        ('Bây giờ có phải đặt cọc để giữ giá?', 'Không. Hiện chỉ đăng ký nhận thông tin, không thu bất kỳ khoản tiền nào.')])
    b = hero + gia_tang15()
    b += tldr('giá Sun Saphia Residence', [('Giá chính thức', 'Chưa công bố; hiện có giá tham khảo từ chủ đầu tư: Studio tầng 15 ~2,1–2,9 tỷ (giá theo phương án thanh toán 25% + vay), tầng thấp hơn giảm ~10–30 triệu/tầng, giá chính thức công bố khi gần mở bán'), ('Giá tham khảo trong bài toán', '3 tỷ (studio 30 m²), 4,5 tỷ (1BR 50 m²) – giá giả định, không phải giá bán'),
        ('Giá thị trường ven biển', 'Studio 5,2–10,5 tỷ · 1BR 7,7–11,5 tỷ · 2BR 17,4–21,7 tỷ (The Soleil, Futa, Nobu)'), ('Vay', 'Vietcombank, BIDV, NCB; hỗ trợ lãi suất theo chính sách khi mở bán'),
        ('Nhận bảng giá gốc', 'Đại lý chính thức TATILAND · Zalo 0904 567 009 · không thu tiền giữ chỗ')])
    b += ('<section class="sec alt"><div class="wrap">' + sh('1', 'Tình trạng giá', 'Giá Sun Saphia Residence <b>hiện tại</b>', 'o') +
          '<div class="g2 eq"><div class="txt"><p>Giá dự kiến <b>chỉ từ khoảng 1,8 tỷ/căn</b>, thanh toán khoảng <b>25% đến khi nhận nhà</b>. Bảng giá chính thức từng căn chủ đầu tư công bố khi gần mở bán.</p>'
          '<p>Tại Kick-off, chủ đầu tư dùng <b>giá tham khảo 3 tỷ cho studio 30 m²</b> và <b>4,5 tỷ cho 1BR 50 m²</b> để minh họa bài toán cho thuê – đây là giá giả định, không phải giá bán.</p>'
          '<ul class="ck"><li>Bảng giá chính thức: chủ đầu tư công bố khi gần mở bán</li><li>Phương thức thanh toán, hỗ trợ lãi suất: công bố cùng chính sách bán hàng</li><li>Người đăng ký trước nhận bảng giá và mặt bằng căn còn trống sớm nhất</li></ul>'
          + slogan_box('Bảng giá – giữa trang') + '</div>'
          '<div class="g2" style="gap:14px">' + why_cards() + '</div></div></div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('2', 'So sánh', 'Giá căn hộ <b>mặt biển Đà Nẵng</b> đang chào bán', 'y') +
          '<div class="g2" style="align-items:start"><div>' + price_table() + '<p class="just" style="margin-top:14px">Sun Saphia Residence có lợi thế thương hiệu Sun Group, vị trí ngay trục biển Võ Nguyên Giáp – Trường Sa và cơ cấu căn nhỏ (65% là studio) giúp tổng vốn mỗi căn vừa sức hơn so với các dự án mặt biển hạng sang.</p></div>'
          + fig('ban-do-gia-ban', 'Bản đồ giá chào bán các dự án căn hộ ven biển Đà Nẵng: The Soleil, Futa Residence, Nobu, The Newtown Diamond', 'Vị trí và giá chào bán các dự án ven biển') + '</div></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('3', 'Giá từng căn', 'Vì sao <b>mỗi căn một giá</b>?', 'n') +
          '<div class="g4"><div class="card"><h3 class="oc">Loại căn</h3><p>Studio 30 m², 1BR+ 50 m², 2BR 60–70 m² – tổng giá khác nhau theo diện tích.</p></div>'
          '<div class="card"><h3 class="oc">Tầng</h3><p>Căn hộ từ tầng 2 đến tầng 30 (tầng 3A–29 mỗi tầng 28 căn); tầng càng cao tầm view biển – sông – núi càng thoáng.</p></div>'
          '<div class="card"><h3 class="oc">Hướng view</h3><p>Hướng biển Mỹ Khê, hướng Ngũ Hành Sơn, hướng sông Hàn, hướng đô thị.</p></div>'
          '<div class="card"><h3 class="oc">Căn góc</h3><p>Căn góc bo tròn có hai mặt thoáng, số lượng ít trên mỗi tầng.</p></div></div>'
          '<p style="margin-top:16px"><a class="btn sm nv" href="{M}/mat-bang">Xem mặt bằng và chọn căn →</a></p></div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('4', 'Vay ngân hàng', 'Vay mua căn hộ – <b>Vietcombank, BIDV, NCB</b>', 'o') +
          '<div class="g2" style="align-items:start"><div class="txt"><p>Ba ngân hàng hỗ trợ cho vay dự án: Vietcombank, BIDV, NCB. Lãi suất cho vay đang có xu hướng giảm sau chỉ đạo tháng 10/2026; chủ đầu tư thông tin mức hỗ trợ lãi suất cao nhất đang áp dụng cho giai đoạn đầu.</p>'
          + banks() +
          '<h3 style="margin-top:18px">Hồ sơ vay thường cần</h3><ul class="ck"><li>CCCD, giấy tờ cư trú, tình trạng hôn nhân</li><li>Chứng minh thu nhập: sao kê lương, hợp đồng thuê, kinh doanh</li><li>Hợp đồng mua bán / thỏa thuận đặt cọc với chủ đầu tư</li></ul>'
          '<p class="note" style="margin-top:10px">Bảng tính bên cạnh chỉ để ước lượng; con số thực tế theo hồ sơ vay và chính sách từng ngân hàng.</p>'
          '<button type="button" class="btn sm" data-pop data-interest="Bảng giá – tư vấn vay">Nhận tư vấn phương án vay</button></div>'
          '<div class="calc" id="tinh-vay"><h3>Tính trả góp hàng tháng</h3>'
          '<label>Giá căn (tỷ đồng) <output id="vg">3</output></label><input type="range" id="ig" min="2" max="12" step="0.1" value="3">'
          '<label>Tỷ lệ vay <output id="vt">50%%</output></label><input type="range" id="it" min="10" max="70" step="5" value="50">'
          '<label>Lãi suất (%%/năm) <output id="vl">8</output></label><input type="range" id="il" min="5" max="12" step="0.1" value="8">'
          '<label>Thời hạn (năm) <output id="vn">20</output></label><input type="range" id="in" min="5" max="30" step="1" value="20">'
          '<div class="res"><div><b id="r1">–</b><span>Số tiền vay</span></div><div><b id="r2">–</b><span>Trả mỗi tháng (gốc + lãi đều)</span></div><div><b id="r3">–</b><span>Vốn tự có</span></div></div></div></div></div></section>'
          '<script>(function(){function $(i){return document.getElementById(i)}function f(v){return v>=1e9?(v/1e9).toFixed(2).replace(".",",")+" tỷ":Math.round(v/1e6).toLocaleString("vi-VN")+" tr"}'
          'function u(){var g=+$("ig").value*1e9,t=+$("it").value/100,l=+$("il").value/1200,n=+$("in").value*12,v=g*t,m=v*l/(1-Math.pow(1+l,-n));'
          '$("vg").textContent=$("ig").value.replace(".",",");$("vt").textContent=$("it").value+"%%";$("vl").textContent=$("il").value.replace(".",",");$("vn").textContent=$("in").value;'
          '$("r1").textContent=f(v);$("r2").textContent=f(m);$("r3").textContent=f(g-v);}["ig","it","il","in"].forEach(function(i){$(i).addEventListener("input",u)});u();})();</script>') % ()
    b += ('<section class="sec alt" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>giá Sun Saphia</b>', 'y') + fq + '<h3 style="margin-top:26px">Xem thêm</h3>' + related('/bang-gia') + '</div></section>')
    b = bands_at(b, [(1, band('Bảng giá sắp công bố – nhận sớm nhất', 'Đăng ký ngay để nhận bảng giá gốc, chính sách thanh toán qua Zalo trước ngày mở bán.', 'Nhận bảng giá gốc', 'Bảng giá – giữa trang', ('/mat-bang', 'Xem mặt bằng trước khi chọn'))),
                     (3, band('Muốn biết căn nào hợp túi tiền?', 'Chuyên viên tư vấn phương án vốn, vay ngân hàng theo từng loại căn.', 'Tư vấn phương án vốn', 'Bảng giá – tư vấn vốn', ('/cho-thue', 'Xem dòng tiền cho thuê')))])
    b += cta_block('Web – bảng giá cuối trang', title='Nhận <b>bảng giá gốc</b> ngay khi công bố')
    title = 'Giá Sun Saphia Residence 2026 – Bảng giá, so sánh, vay ngân hàng'
    desc = 'Giá Sun Saphia Residence Đà Nẵng: tình trạng bảng giá, so sánh giá căn hộ mặt biển, vay Vietcombank, BIDV, NCB, bảng tính trả góp. Nhận bảng giá gốc qua Zalo.'
    return page('/bang-gia', title, desc, 'giá sun saphia residence, bảng giá sun saphia, giá căn hộ sun saphia đà nẵng, giá căn hộ mặt biển đà nẵng, vay mua sun saphia',
                b, [article_ld(title, desc, MAIN + '/bang-gia'), cld, fld], '/bang-gia')

def mb_ve(src='Web'):
    """Bản vẽ mặt bằng tầng điển hình 3A–29 (vẽ theo tỷ lệ, có watermark) + nút nhận căn còn trống."""
    I = RAW + 'f49e6fa292112d342083916a261a642a5fc30739/landing/sun-saphia/v4/img/mat-bang-tang-dien-hinh-ve'
    return ('<figure class="fg" style="margin:22px 0 0"><a href="%s.webp" target="_blank" rel="noopener"><img src="%s-900.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 1000px" width="1600" height="1498" loading="lazy" decoding="async" alt="Mặt bằng tầng điển hình 3A–29 Sun Saphia Residence: 28 căn/tầng gồm 19 Studio, 4 căn 1PN+1, 5 căn 2PN góc bo; phía trên là biển Đông, đường Trường Sa"></a>'
            '<figcaption>Mặt bằng tầng điển hình 3A–29 · 28 căn/tầng · phía trên là biển Đông · bấm ảnh để xem cỡ lớn</figcaption></figure>'
            '<p style="text-align:center;margin-top:14px"><button type="button" class="btn" data-pop data-interest="%s – mặt bằng tầng điển hình, hỏi căn còn trống">Nhận danh sách căn còn trống theo tầng</button></p>') % (I, I, I, I, src)

TANG_F = [('2', 'Tầng 2', 'Tầng tiện ích + 14 căn', [('Studio', 7), ('1BR+', 3), ('2BR', 4)],
           ['Cùng tầng với <b>hồ bơi</b> và khu <b>Gym + Yoga 346,2 m²</b>', '2BR SP0203 có ban công <b>84,29 m²</b>, SP0203A ban công 29,59 m²', '1BR+ SP0227 rộng 63,42 m² (ban công 19,9 m²), Studio SP0201 rộng 36 m²']),
          ('3', 'Tầng 3', '28 căn · ban công sân vườn', [('Studio', 19), ('1BR+', 4), ('2BR', 5)],
           ['Nhiều căn có <b>ban công lớn</b> nhìn xuống mái xanh khối đế', 'Studio SP0321–SP0324 ban công <b>53,71 m²</b>, SP0320 ban công 55,32 m²', '2BR SP0303 ban công 84,29 m² – hiếm trong tòa']),
          ('3a-18', 'Tầng 3A & 18', '28 căn/tầng', [('Studio', 19), ('1BR+', 4), ('2BR', 5)],
           ['Cùng bố trí tầng điển hình', 'Khác biệt: Studio căn 01 rộng <b>32,61 m²</b> (tim tường 37,07 m²)', 'Studio 30–31 m², 1BR+ 48,62–51,19 m², 2BR 60,81–70,21 m²']),
          ('5-27', 'Tầng 5–17 & 19–27', '22 tầng điển hình · 28 căn/tầng', [('Studio', 19), ('1BR+', 4), ('2BR', 5)],
           ['Studio 30–31 m², căn 01 rộng <b>35 m²</b>, Studio góc căn 20 rộng 39,69 m²', '1BR+ 48,62–51,19 m² · 2BR 60,81–70,21 m², căn góc bo tròn', 'Dãy căn hướng biển chạy dọc mặt trước tòa']),
          ('28-29', 'Tầng 28–29', '28 căn · căn 18, 19 đặc biệt', [('Studio', 19), ('1BR+', 4), ('2BR', 5)],
           ['Cùng bố trí tầng điển hình, căn 01 rộng 35 m²', 'Hai căn 2BR góc <b>SP2818 (67,91 m²)</b> và <b>SP2819 (67,42 m²)</b> bố trí đặc biệt, gắn với sân vườn trên mái thể hiện ở mặt bằng tầng 30', 'Tầng cao, tầm nhìn biển và thành phố thoáng']),
          ('30', 'Tầng 30', 'Tầng cao nhất · 16 căn lớn', [('1BR', 6), ('1BR+', 9), ('2BR', 1)],
           ['Dòng <b>1BR 49,99–71,29 m²</b> chỉ có ở tầng 30', '1BR+ 62,97–73,71 m² · 2BR SP3006 rộng <b>83,97 m²</b>', 'Số lượng ít nhất tòa – phù hợp khách muốn căn rộng, tầng cao']),]

def mb_tuongtac(src='Web'):
    """Mặt bằng tương tác: tầng điển hình 3A–29 bấm từng căn hiện thông tin; tab bản vẽ CĐT các tầng; bấm ảnh phóng to."""
    import json as _j, os
    D = _j.load(open(os.path.join(os.path.dirname(os.path.abspath(__file__)), 'data', 'mb-units.json'), encoding='utf8'))
    VE = RAW + '3af63bb28efa8f81c7675afdabc1ffb52bec06dc/landing/sun-saphia/v4/img/mat-bang-tang-dien-hinh-ve'
    T = RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-'
    paths = ''.join('<path class="mbx-u" data-u="%d" d="%s" tabindex="0" role="button" aria-label="Căn số %s"/>' % (i, u['d'], u['id']) for i, u in enumerate(D['u']))
    data = _j.dumps({'u': [[u['id'], u['t'], u['k'], u['face'], u['a']] for u in D['u']], 'I': D['INFO'], 'V': D['VIEW'], 's': src}, ensure_ascii=False)
    tabs = '<button type="button" data-mt="dh" class="on" aria-selected="true">Tầng 3A–29 <small>bấm từng căn</small></button>' + ''.join(
        '<button type="button" data-mt="%s">%s <small>%s</small></button>' % (k, n, sub.split(' · ')[0] if ' · ' in sub else sub) for k, n, sub, _, _ in TANG_F)
    fsel = ('<div class="mbx-fl"><label for="mbx-sel">Chọn tầng</label><button type="button" class="mbx-st" data-st="-1" aria-label="Tầng dưới">−</button>'
            '<select id="mbx-sel"><option value="0">Tất cả tầng 3A–29</option>' + ''.join('<option value="%d">Tầng %s</option>' % (f, '3A' if f == 4 else f) for f in range(4, 30)) + '</select>'
            '<button type="button" class="mbx-st" data-st="1" aria-label="Tầng trên">+</button><span class="mbx-fh">Chọn tầng để xem mã căn và độ cao view</span></div>')
    pans = ('<div class="mbx-p" data-mp="dh">' + fsel + '<div class="mbx-g"><figure class="mbx-f"><img src="%s-900.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 760px" width="1600" height="1498" loading="lazy" decoding="async" '
            'alt="Mặt bằng tầng điển hình 3A–29 Sun Saphia Residence: 28 căn/tầng gồm 19 Studio, 4 căn 1PN+1, 5 căn 2PN góc bo; phía trên là biển Đông, đường Trường Sa">'
            '<svg viewBox="%s" aria-label="Bấm vào căn để xem thông tin"><defs><clipPath id="mbx-clip"><path d="%s"/></clipPath></defs><g clip-path="url(#mbx-clip)">%s</g></svg></figure>'
            '<div class="mbx-c" aria-live="polite"><span class="ey">Tầng điển hình 3A–29 · 26 tầng</span><h3>👆 Bấm vào một căn trên mặt bằng</h3>'
            '<p>Xem ngay loại căn, diện tích, hướng view và bố trí của căn đó.</p><div class="mbx-m"><div><b>19</b><span>Studio</span></div><div><b>4</b><span>1PN+1</span></div><div><b>5</b><span>2PN góc</span></div></div>'
            '<p class="mbx-b"><button type="button" class="mbx-z" data-z="%s.webp">🔍 Phóng to mặt bằng</button><button type="button" class="mbx-z" data-z="%s5-27-lon.webp">📐 Bản vẽ CĐT tầng này</button></p></div></div></div>') % (
        VE, VE, VE, D['vb'], D['clip'], paths, VE, T)
    for k, n, sub, mix, pts in TANG_F:
        tot = sum(c for _, c in mix)
        pans += ('<div class="mbx-p off" data-mp="%s"><div class="mbx-g"><figure class="mbx-f mbx-zf" data-z="%s%s-lon.webp"><img src="%s%s-900.webp" srcset="%s%s-900.webp 900w, %s%s.webp 1500w" sizes="(max-width: 760px) 100vw, 760px" width="1500" height="1061" loading="lazy" decoding="async" alt="Mặt bằng %s Sun Saphia Residence – %d căn"><span class="mbx-h">🔍 Bấm để phóng to</span></figure>'
                 '<div class="mbx-c"><span class="ey">%s · bản vẽ chủ đầu tư 23/11</span><h3>%s</h3><div class="mbx-m">%s</div><ul class="ck">%s</ul>'
                 '<p class="mbx-b"><button type="button" class="btn sm" data-pop data-interest="%s – mặt bằng %s, hỏi căn còn trống">Nhận căn còn trống %s</button></p></div></div></div>') % (
            k, T, k, T, k, T, k, T, k, n.lower(), tot, n, sub, ''.join('<div><b>%d</b><span>%s</span></div>' % (c, t) for t, c in mix),
            ''.join('<li>%s</li>' % x for x in pts), src, n.lower(), n.lower())
    css = ('<style>.mbx{margin-top:22px}.mbx-t{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 16px}.mbx-t button{border:1px solid var(--ln,#d9dee5);background:#fff;color:var(--nv,#0A2540);font:700 15px/1.2 inherit;padding:10px 16px;border-radius:999px;cursor:pointer;text-align:left}'
           '.mbx-t button small{display:block;font-weight:500;font-size:12px;opacity:.75}.mbx-t button.on{background:var(--nv,#0A2540);border-color:var(--nv,#0A2540);color:#fff}'
           '.mbx-p.off{display:none}.mbx-g{display:grid;grid-template-columns:1.7fr 1fr;gap:24px;align-items:start}.mbx-f{position:relative;margin:0;border-radius:14px;overflow:hidden;background:#f7f4ee;box-shadow:0 8px 24px rgba(10,37,64,.10)}'
           '.mbx-f img{display:block;width:100%;height:auto}.mbx-f svg{position:absolute;inset:0;width:100%;height:100%}.mbx-u{fill:transparent;stroke:transparent;stroke-width:3;cursor:pointer;transition:fill .15s}'
           '.mbx-u:hover,.mbx-u:focus{fill:rgba(233,97,24,.22);outline:none}.mbx-u.on{fill:rgba(233,97,24,.35);stroke:#E96118}.mbx-zf{cursor:zoom-in}.mbx-h{position:absolute;right:10px;bottom:10px;background:rgba(10,37,64,.8);color:#fff;font-size:13px;font-weight:700;padding:6px 12px;border-radius:999px}'
           '.mbx-c{background:#fff;border:1px solid var(--ln,#e4dccd);border-radius:14px;padding:20px 22px;position:sticky;top:90px}.mbx-c h3{margin:6px 0 8px;font-size:22px;color:var(--nv,#0A2540)}.mbx-c p{margin:0 0 10px;line-height:1.5}'
           '.mbx-m{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:12px 0}.mbx-m div{background:#f7f4ee;border-radius:10px;padding:8px;text-align:center}.mbx-m b{display:block;font-size:22px;color:#E96118}.mbx-m span{font-size:13px}'
           '.mbx-b{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px!important}.mbx-z{border:1px solid var(--nv,#0A2540);background:#fff;color:var(--nv,#0A2540);font:700 14px inherit;padding:9px 14px;border-radius:999px;cursor:pointer}'
           '.mbx-fl{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:0 0 14px}.mbx-fl label{font-weight:800;color:var(--nv,#0A2540)}.mbx-fl select{font:700 15px inherit;padding:8px 12px;border:1px solid var(--ln,#d9dee5);border-radius:10px;background:#fff;color:var(--nv,#0A2540)}'
           '.mbx-st{width:38px;height:38px;border-radius:50%;border:1px solid var(--nv,#0A2540);background:#fff;color:var(--nv,#0A2540);font:800 18px/1 inherit;cursor:pointer}.mbx-fh{font-size:14px;color:#6a7280}'
           '.mbx-r{display:grid;grid-template-columns:auto 1fr;gap:4px 12px;font-size:15px;margin:10px 0}.mbx-r dt{color:#6a7280}.mbx-r dd{margin:0;font-weight:600}'
           '.mbx-lb{position:fixed;inset:0;z-index:2147483000;background:rgba(5,15,28,.92);display:flex;align-items:center;justify-content:center;padding:12px;cursor:zoom-out}.mbx-lb img{max-width:100%;max-height:100%;object-fit:contain;background:#fff;border-radius:8px}'
           '.mbx-lb b{position:absolute;top:10px;right:16px;color:#fff;font-size:34px;line-height:1}@media(max-width:860px){.mbx-g{grid-template-columns:1fr}.mbx-c{position:static}.mbx-t button{flex:1 1 auto;padding:8px 12px;font-size:14px}}</style>')
    js = ('<script>(function(){var r=document.currentScript.previousElementSibling,D=' + data.replace('</', '<\\/') + ';'
          'function e(s){return String(s).replace(/[&<>"]/g,function(c){return{"&":"&amp;","<":"&lt;",">":"&gt;","\\"":"&quot;"}[c]})}'
          'function m2(x){return String(x).replace(".",",")}'
          'var F=0,SEL=-1;function fn(f){return f===4?"3A":String(f)}function pad(f){return f===4?"3A":(f<10?"0":"")+f}function el(f){return Math.round(13+(f-3)*3.5+1.6)}function ar(u){var a=u[4];if(F&&u[0]==="01"&&(F===4||F===18))a=[32.61,37.07];if(F>=28&&u[0]==="21")a=[30,33.88];return a}'
          'function lb(src){var d=document.createElement("div");d.className="mbx-lb";d.setAttribute("role","dialog");d.innerHTML="<b aria-hidden=true>×</b><img alt=\\"Mặt bằng phóng to\\" src=\\""+e(src)+"\\">";'
          'function x(){d.remove();document.removeEventListener("keydown",k)}function k(ev){if(ev.key==="Escape")x()}d.onclick=x;document.addEventListener("keydown",k);document.body.appendChild(d)}'
          'function show(i){SEL=i;var u=D.u[i],I=D.I[u[2]]||D.I[u[1]],V=D.V[u[3].charAt(0)],N={"STU":"Studio","1PN+1":"1PN+1","2PN":"2PN góc"}[u[1]];'
          'r.querySelectorAll(".mbx-u").forEach(function(p){p.classList.toggle("on",+p.getAttribute("data-u")===i)});'
          'var c=r.querySelector("[data-mp=dh] .mbx-c");'
          'var cd=F?"SP"+pad(F)+u[0]:"",tl=F?"tầng "+fn(F):"tầng 3A–29",A=ar(u);'
          'c.innerHTML="<span class=ey>"+(F?"Tầng "+fn(F)+" · mã căn "+cd:"Tầng 3A–29 · căn số "+e(u[0]))+"</span><h3>"+(F?"Căn "+cd:"Căn số "+e(u[0]))+" · "+N+"</h3><dl class=mbx-r>"'
          '+(F?"<dt>Tầng</dt><dd>"+fn(F)+" · view cao ~"+el(F)+" m</dd>":"<dt>Tầng</dt><dd>3A–29 (chọn tầng ở trên để có mã căn)</dd>")'
          '+(A?"<dt>Diện tích</dt><dd>"+m2(A[0])+" m² thông thủy · "+m2(A[1])+" m² tim tường</dd>":"")+(F>=28&&(u[0]==="18"||u[0]==="19")?"<dt>Lưu ý</dt><dd>Tầng 28–29: căn 18, 19 bố trí đặc biệt, xem bản vẽ chủ đầu tư</dd>":"")'
          '+"<dt>Kích thước</dt><dd>"+e(I[1])+"</dd><dt>Hướng view</dt><dd>"+e(V[0])+"</dd><dt>Nắng</dt><dd>"+e(V[2])+"</dd></dl>"'
          '+"<p>"+e(V[1])+"</p><p><b>Bố trí:</b> "+e(I[2])+".</p>"'
          '+"<p class=mbx-b><button type=button class=\\"btn sm\\" data-pop data-interest=\\""+e(D.s+" – mặt bằng: căn "+(F?cd:"số "+u[0])+" ("+N+", "+tl+")")+"\\">Nhận giá căn "+e(F?cd:"số "+u[0])+"</button>"'
          '+"<button type=button class=mbx-z data-z=\\""+e(r.querySelector("[data-mp=dh] .mbx-z").getAttribute("data-z"))+"\\">🔍 Phóng to</button></p>";'
          'if(innerWidth<860)c.scrollIntoView({behavior:"smooth",block:"nearest"})}'
          'r.addEventListener("click",function(ev){var t=ev.target.closest("[data-mt]");if(t){r.querySelectorAll("[data-mt]").forEach(function(b){var on=b===t;b.classList.toggle("on",on);b.setAttribute("aria-selected",on)});'
          'r.querySelectorAll("[data-mp]").forEach(function(p){p.classList.toggle("off",p.getAttribute("data-mp")!==t.getAttribute("data-mt"))});try{gtag("event","mb_tang",{event_label:t.getAttribute("data-mt")})}catch(x){}return}'
          'var u=ev.target.closest(".mbx-u");if(u){show(+u.getAttribute("data-u"));try{gtag("event","mb_can",{event_label:D.u[+u.getAttribute("data-u")][0]})}catch(x){}return}'
          'var z=ev.target.closest("[data-z]");if(z){lb(z.getAttribute("data-z"))}});'
          'var sl=r.querySelector("#mbx-sel"),fh=r.querySelector(".mbx-fh");function setF(f){F=f;sl.value=f;fh.textContent=f?"Tầng "+fn(f)+" · view cao ~"+el(f)+" m · bấm căn để xem mã căn":"Chọn tầng để xem mã căn và độ cao view";if(SEL>=0)show(SEL);try{gtag("event","mb_floor",{event_label:fn(f)})}catch(x){}}'
          'sl.addEventListener("change",function(){setF(+sl.value)});r.querySelectorAll("[data-st]").forEach(function(b){b.addEventListener("click",function(){var f=F||17;f+=+b.getAttribute("data-st");setF(f===3?(b.getAttribute("data-st")<0?4:5):Math.max(4,Math.min(29,f)))})});'
          'r.addEventListener("keydown",function(ev){var u=ev.target.closest&&ev.target.closest(".mbx-u");if(u&&(ev.key==="Enter"||ev.key===" ")){ev.preventDefault();show(+u.getAttribute("data-u"))}})})();</script>')
    return css + '<div class="mbx"><div class="mbx-t" role="tablist">' + tabs + '</div>' + pans + '</div>' + js


def mb_4d():
    """Mặt bằng tầng = mô hình 4D mở sẵn chế độ "Mặt bằng tầng" (bấm từng căn). Mô hình 4D được đặt ngay sau #chon-can."""
    return ('<p class="lead" style="margin:4px 0 14px">Kéo thanh <b>Tầng</b> và <b>Giờ trong ngày</b> phía trên mô hình, bấm vào từng căn để xem loại căn, diện tích và hướng view. '
            'Màu căn: <b style="color:#E06A6A">Studio</b> · <b style="color:#3A8FC9">1PN+1</b> · <b style="color:#C9962A">2PN góc bo</b>.</p>'
            '<style>body.tool-on #wvb,body.tool-on #wvh{opacity:0!important;pointer-events:none!important;transition:opacity .2s}'
            'header.top{transition:transform .25s}@media(max-width:820px){body.tool-on header.top{transform:translateY(-110%)}#ss4d-box{height:calc(100svh - 16px)!important;min-height:460px!important}}</style>'
            '<script>(function(){var n=0;(function t(){var b=document.getElementById("ss4d-box");if(!b){if(++n<200)setTimeout(t,300);return}if(!("IntersectionObserver" in window))return;'
            'new IntersectionObserver(function(es){es.forEach(function(e){var on=e.intersectionRatio>.35||(e.isIntersecting&&e.intersectionRect.height>innerHeight*.5);document.body.classList.toggle("tool-on",on)})},{threshold:[0,.1,.2,.35,.5,.75,1]}).observe(b)})()})();</script>'
            '<div id="chon-can"></div>'
            '<script>window.SS4D_NOGATE=1;addEventListener("message",function(e){var d=e.data;if(!d||!d.ss4dUnit)return;var u=d.ss4dUnit;'
            'try{if(window.gtag)gtag("event",d.lead?"mb4d_lead":"mb4d_can",{event_label:u.code})}catch(x){}'
            'if(d.lead){var b=document.createElement("button");b.type="button";b.setAttribute("data-pop","");b.setAttribute("data-interest",(document.getElementById("h4d")?"ADS":"Web")+" – mặt bằng 4D: căn "+u.code+" ("+u.type+", "+u.area+" m², tầng "+u.floor+")");b.style.display="none";document.body.appendChild(b);b.click();setTimeout(function(){b.remove()},100);return}'
            'var bx=document.getElementById("ss4d-box");if(bx){var r=bx.getBoundingClientRect();if(r.bottom<=innerHeight+4&&r.bottom>innerHeight*.5)u.bottom=Math.round(innerHeight-r.bottom+r.height/6+18)}'
            'if(innerWidth<=820&&bx){var rr=bx.getBoundingClientRect();if(Math.abs(rr.top-8)>24)try{scrollTo({top:rr.top+scrollY-8,behavior:"smooth"})}catch(x){scrollTo(0,rr.top+scrollY-8)}u.bottom=Math.round(rr.height/6+26)}'
            'if(window.hhcUnit)hhcUnit(u)});</script>'
            '<script>(function(){var n=0,seen=0;(function t(){n++;var f=document.querySelector("#ss4d-box iframe"),d=null;try{d=f&&f.contentDocument}catch(e){}'
            'var b=d&&d.getElementById("mPlan"),cv=d&&d.querySelector("canvas");'
            'if(b&&cv){if(!seen)seen=Date.now();if(Date.now()-seen>2500){try{f.contentWindow.postMessage({ss4dPlanMode:1},"*")}catch(e){}if(b.getAttribute("aria-pressed")==="true"&&d.body.classList.contains("pm"))return}}'
            'if(n<400)setTimeout(t,300)})()})();</script>')

def mb_cdt(src='Web'):
    """Mặt bằng tầng theo bản vẽ chủ đầu tư (thay công cụ chọn căn): tab 5 loại tầng, bấm ảnh phóng to ngay trên trang."""
    I = RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-'
    order = ['5-27', '3a-18', '28-29', '2', '3', '30']
    F = sorted(TANG_F, key=lambda x: order.index(x[0]))
    tabs = ''.join('<button type="button" role="tab" data-cg="%s"%s>%s <small>%s</small></button>' % (k, ' class="on" aria-selected="true"' if i == 0 else ' aria-selected="false"', n, sub.split(' · ')[0])
                   for i, (k, n, sub, _, _) in enumerate(F))
    pans = ''
    for i, (k, n, sub, mix, pts) in enumerate(F):
        tot = sum(c for _, c in mix)
        pans += ('<div class="cdp%s" data-cp="%s" role="tabpanel"><figure class="cdf" data-cz="%s%s-lon.webp" tabindex="0" role="button" aria-label="Phóng to mặt bằng %s">'
                 '<img src="%s%s-900.webp" srcset="%s%s-900.webp 900w, %s%s.webp 1500w" sizes="(max-width: 860px) 100vw, 760px" width="1500" height="1061" loading="lazy" decoding="async" '
                 'alt="Mặt bằng %s Sun Saphia Residence theo bản vẽ chủ đầu tư: %d căn, mã căn, loại căn, diện tích thông thủy và tim tường"><span class="cdz">🔍 Bấm để phóng to</span></figure>'
                 '<div class="cdi"><span class="ey">Bản vẽ chủ đầu tư</span><h3>%s</h3><p class="cds">%s</p><div class="cdm">%s</div><ul class="ck">%s</ul>'
                 '<button type="button" class="btn sm" data-pop data-interest="%s – mặt bằng CĐT %s, hỏi căn còn trống">Nhận căn còn trống %s</button></div></div>') % (
            '' if i == 0 else ' off', k, I, k, n.replace('Tầng', 'tầng'), I, k, I, k, I, k, n.replace('Tầng', 'tầng'), tot, n, sub,
            ''.join('<div><b>%d</b><span>%s</span></div>' % (c, t) for t, c in mix), ''.join('<li>%s</li>' % x for x in pts), src, n.replace('Tầng', 'tầng'), n.replace('Tầng', 'tầng'))
    css = ('<style>.cdv{margin-top:18px}.cdt{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 16px}.cdt button{border:1px solid var(--ln);background:#fff;color:var(--nv);font-family:inherit;font-weight:700;font-size:15px;line-height:1.2;padding:10px 16px;border-radius:999px;cursor:pointer;text-align:left}'
           '.cdt button small{display:block;font-weight:500;font-size:12px;opacity:.75}.cdt button.on{background:var(--nv);border-color:var(--nv);color:#fff}.cdp{display:grid;grid-template-columns:1.75fr 1fr;gap:24px;align-items:start}.cdp.off{display:none}'
           '.cdf{position:relative;margin:0;border-radius:14px;overflow:hidden;background:#fff;box-shadow:0 10px 28px -12px rgba(10,37,64,.25);cursor:zoom-in}.cdf img{display:block;width:100%;height:auto}'
           '.cdz{position:absolute;right:10px;bottom:10px;background:rgba(11,26,58,.82);color:#fff;font-size:13px;font-weight:700;padding:6px 12px;border-radius:999px}'
           '.cdi{background:#fff;border:1px solid var(--ln);border-radius:14px;padding:20px 22px}.cdi h3{margin:6px 0 2px;font-size:24px;color:var(--nv)}.cds{margin:0 0 6px;color:var(--mut)}'
           '.cdm{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:12px 0}.cdm div{background:#F6F1EC;border-radius:10px;padding:8px;text-align:center}.cdm b{display:block;font-size:22px;color:var(--or)}.cdm span{font-size:13px}'
           '.cdi .ck{margin:8px 0 14px}.cdlb{position:fixed;inset:0;z-index:2147483000;background:rgba(5,12,28,.94);overflow:auto;-webkit-overflow-scrolling:touch}'
           '.cdlb img{display:block;width:min(1500px,100%);height:auto;margin:56px auto 20px;background:#fff}.cdlb.zm img{width:auto;max-width:none;height:auto;min-width:200%}'
           '.cdlbx{position:fixed;top:10px;right:12px;z-index:2;border:0;border-radius:999px;background:#F07B1F;color:#fff;font-family:inherit;font-weight:800;font-size:15px;padding:9px 16px;cursor:pointer}'
           '.cdlbz{position:fixed;top:10px;left:12px;z-index:2;border:0;border-radius:999px;background:#fff;color:#0B1A3A;font-family:inherit;font-weight:800;font-size:15px;padding:9px 16px;cursor:pointer}'
           '@media(max-width:860px){.cdp{grid-template-columns:1fr}.cdt button{flex:1 1 auto;padding:8px 12px;font-size:14px}}</style>')
    js = ('<script>(function(){var r=document.currentScript.previousElementSibling;'
          'function lb(src){var d=document.createElement("div");d.className="cdlb";d.setAttribute("role","dialog");d.setAttribute("aria-label","Mặt bằng chủ đầu tư phóng to");'
          'd.innerHTML="<button type=button class=cdlbz>🔍 Phóng to thêm</button><button type=button class=cdlbx>✕ Đóng</button><img alt=\\"Mặt bằng chủ đầu tư\\" src=\\""+src+"\\">";'
          'var ho=document.documentElement.style.overflow;document.documentElement.style.overflow="hidden";'
          'function x(){d.remove();document.documentElement.style.overflow=ho;document.removeEventListener("keydown",k)}function k(e){if(e.key==="Escape")x()}'
          'd.addEventListener("click",function(e){if(e.target.closest(".cdlbz")){d.classList.toggle("zm");e.target.textContent=d.classList.contains("zm")?"🔍 Vừa màn hình":"🔍 Phóng to thêm";return}if(e.target.closest(".cdlbx")||e.target===d)x()});'
          'document.addEventListener("keydown",k);document.body.appendChild(d);try{if(window.gtag)gtag("event","mb_cdt_zoom",{event_label:src.split("/").pop()})}catch(e){}}'
          'r.addEventListener("click",function(e){var b=e.target.closest("[data-cg]");if(b){r.querySelectorAll("[data-cg]").forEach(function(x){var on=x===b;x.classList.toggle("on",on);x.setAttribute("aria-selected",on)});'
          'r.querySelectorAll("[data-cp]").forEach(function(p){p.classList.toggle("off",p.getAttribute("data-cp")!==b.getAttribute("data-cg"))});try{if(window.gtag)gtag("event","mb_cdt_tang",{event_label:b.getAttribute("data-cg")})}catch(x){}return}'
          'var f=e.target.closest("[data-cz]");if(f)lb(f.getAttribute("data-cz"))});'
          'r.addEventListener("keydown",function(e){var f=e.target.closest&&e.target.closest("[data-cz]");if(f&&(e.key==="Enter"||e.key===" ")){e.preventDefault();lb(f.getAttribute("data-cz"))}})})();</script>')
    return (css + '<div class="cdv" id="chon-can"><div class="cdt" role="tablist">' + tabs + '</div>' + pans + '</div>' + js +
            '<p class="src" style="margin-top:10px">Bản vẽ mặt bằng theo tài liệu bán hàng của chủ đầu tư · tổng <b>782 căn</b> theo chủ đầu tư (bản layout tầng cập nhật 23/11/2026). Mã căn, diện tích thông thủy và tim tường ghi trên bản vẽ; bản chính thức theo hồ sơ bán hàng và Hợp đồng mua bán.</p>')

def tang_viewer():
    I = RAW + '5eaa523ae202185ce393057058f4e920b746656b/landing/sun-saphia/v4/img/mat-bang-tang-'
    F = TANG_F
    tabs = ''.join('<button type="button" role="tab" data-tg="%s"%s>%s</button>' % (k, ' class="on" aria-selected="true"' if i == 0 else '', n) for i, (k, n, _, _, _) in enumerate(F))
    pans = ''
    for i, (k, n, sub, mix, pts) in enumerate(F):
        tot = sum(c for _, c in mix)
        pans += ('<div class="tgp%s" data-tp="%s" role="tabpanel"><figure class="fg wm" style="margin:0"><a href="%s%s-lon.webp" target="_blank" rel="noopener"><img src="%s%s-900.webp" srcset="%s%s-900.webp 900w, %s%s.webp 1500w" sizes="(max-width: 760px) 100vw, 760px" width="1500" height="1061" alt="Mặt bằng %s tòa Saphia, Sun Saphia Residence: %d căn" loading="lazy" decoding="async"></a><figcaption>Mặt bằng %s · bấm ảnh để xem cỡ lớn · thông số chính thức theo hợp đồng</figcaption></figure>'
                 '<div class="tgi"><span class="ey">%s</span><h3>%s</h3><div class="tgm">%s</div><ul class="ck">%s</ul>'
                 '<button type="button" class="btn sm" data-pop data-interest="Mặt bằng – căn %s còn trống">Nhận căn còn trống %s</button></div></div>') % (
            '' if i == 0 else ' off', k, I, k, I, k, I, k, I, k, n, tot, n, n, sub,
            ''.join('<div><b>%d</b><span>%s</span></div>' % (c, t) for t, c in mix), ''.join('<li>%s</li>' % x for x in pts), n.replace('Tầng', 'tầng'), n.replace('Tầng', 'tầng'))
    return ('<div class="tgv"><div class="tgt" role="tablist">' + tabs + '</div>' + pans + '</div>'
            '<script>(function(){var r=document.currentScript.previousElementSibling;r.addEventListener("click",function(e){var b=e.target.closest("[data-tg]");if(!b)return;'
            'r.querySelectorAll("[data-tg]").forEach(function(x){var on=x===b;x.classList.toggle("on",on);x.setAttribute("aria-selected",on)});'
            'r.querySelectorAll("[data-tp]").forEach(function(p){p.classList.toggle("off",p.getAttribute("data-tp")!==b.getAttribute("data-tg"))})})})();</script>'
            '<p class="src" style="margin-top:10px">Tổng <b>782 căn</b> theo chủ đầu tư (layout tầng cập nhật 23/11/2026). Mặt bằng theo tài liệu bán hàng của dự án; diện tích thông thủy/tim tường từng căn ghi trên bản vẽ.</p>')

def mat_bang():
    hero, cld = sub_hero('/mat-bang', 'Mặt bằng', 'Mặt bằng Sun Saphia Residence – <b>bấm từng căn</b> tầng 2–30',
                         'Tòa tháp 30 tầng, căn hộ bố trí từ tầng 2 đến tầng 30, tầng 3A–29 mỗi tầng 28 căn. Mặt bằng tầng thiết kế tối ưu tầm view biển Mỹ Khê, gồm Studio 30–31 m², 1BR+ 50–51 m², 2BR 60–70 m² và các căn góc bo tròn. Bấm từng căn trên mặt bằng bên dưới để xem bản vẽ nội thất, hướng view.',
                         'tong-mat-bang-cdt', 'Tổng mặt bằng Sun Saphia Residence hướng ra biển Mỹ Khê, phía trước là công viên ven biển', 'Web – mặt bằng đầu trang')
    fq, fld = faq([
        ('Mỗi tầng Sun Saphia Residence có bao nhiêu căn?', 'Theo layout chủ đầu tư cập nhật 23/11, các tầng 3A–29 gồm 28 căn mỗi tầng, trong đó phần lớn là Studio, xen các căn 1BR+ và 2BR ở hai đầu và góc tòa.'),
        ('Căn Studio rộng bao nhiêu?', 'Studio 30–31 m², kích thước 3,8 × 9 m, có logia, giường + sofa không gian mở, bếp chữ L, WC tách khu tắm. Tổng 513 căn.'),
        ('Căn 1BR+1 khác căn 2BR thế nào?', '1BR+1 rộng 50–51 m² (6,2 × 9 m) gồm 1 phòng ngủ và phòng đa năng; 2BR rộng 60–70 m² (7,25 × 9,9 m) với 2 phòng ngủ, phòng khách, bếp.'),
        ('Trần căn hộ cao bao nhiêu?', 'Chiều cao tầng 3,5 m tính từ sàn dưới đến sàn trên (sàn thô); hành lang rộng 1,6 m, ban công rộng 1 m (thông thủy). Bàn giao liền tường, chưa gồm tủ bếp và thiết bị bếp.'),
        ('Căn nào view biển?', 'Mặt dài tòa tháp hướng biển Mỹ Khê. Các hướng còn lại nhìn về Ngũ Hành Sơn, sông Hàn và đô thị. Bấm từng căn trên mặt bằng tầng ở trang này để xem hướng view của căn đó.'),
        ('Mặt bằng đã là bản chính thức chưa?', 'Mặt bằng theo tài liệu giới thiệu dự án tại Kick-off; bản chính thức theo hồ sơ bán hàng và Hợp đồng mua bán.')])
    b = hero
    b += tldr('mặt bằng Sun Saphia Residence', [('Tầng căn hộ', 'Từ tầng 2 đến tầng 30; tầng 3A–29 mỗi tầng 28 căn (layout chủ đầu tư 23/11)'), ('Studio', '30–31 m² (căn 01: 35 m², góc 39,69 m²), 3,8 × 9 m, 513 căn'), ('1BR+1', '48,62–51,19 m², 6,2 × 9 m, 108 căn'),
        ('2BR', '60–70 m², 7,25 × 9,9 m, 133 căn, có căn góc bo tròn'), ('Chiều cao tầng', '3,5 m sàn tới sàn · bàn giao liền tường (fit-out), chưa gồm tủ bếp'), ('Hướng view', 'Biển Mỹ Khê – Sơn Thủy, Ngũ Hành Sơn, sông Hàn, đô thị')])
    b += ('<section class="sec alt"><div class="wrap">' + sh('1', 'Cơ cấu', '782 căn – <b>3 loại căn</b>', 'o') + units_table() +
          '<div style="margin-top:24px">' + units_drawings(V4) + '</div></div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('2', 'Layout tầng', 'Mặt bằng <b>từng tầng</b> tòa Saphia', 'n')
          + mb_4d() + '</div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('3', 'Hướng view', 'Mỗi hướng <b>một khung tranh</b>', 'y') + views() + '</div></section>')
    b += ('<section class="sec" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>mặt bằng</b>', 'o') + fq + '<h3 style="margin-top:26px">Xem thêm</h3>' + related('/mat-bang') + '</div></section>')
    b = bands_at(b, [(1, band('Căn view biển đẹp có hạn trên mỗi tầng', 'Để lại số để được ưu tiên chọn căn trên mặt bằng ngay khi mở bán.', 'Ưu tiên chọn căn', 'Mặt bằng – ưu tiên chọn căn', ('/bang-gia', 'Xem giá từng loại căn'))),
                     (3, band('Nhận mặt bằng căn còn trống', 'Gửi mặt bằng từng tầng, bản vẽ căn và hướng view qua Zalo.', 'Nhận mặt bằng', 'Mặt bằng – nhận mặt bằng tầng', ('/phap-ly', 'Xem pháp lý dự án')))])
    b += cta_block('Web – mặt bằng cuối trang', title='Nhận <b>mặt bằng căn còn trống</b>')
    title = 'Mặt bằng Sun Saphia Residence – Layout tầng mới nhất, chọn căn'
    desc = 'Mặt bằng tầng Sun Saphia Residence cập nhật 23/11, 28 căn mỗi tầng: Studio 30–35 m², 1BR+ 50 m², 2BR 60–70 m², căn góc. Bấm từng căn trên mặt bằng tầng xem loại căn, diện tích, hướng view.'
    return page('/mat-bang', title, desc, 'mặt bằng sun saphia residence, layout căn hộ sun saphia, mặt bằng tầng sun saphia, chọn căn sun saphia, căn studio sun saphia',
                b, [article_ld(title, desc, MAIN + '/mat-bang'), cld, fld], '/mat-bang', tools=True)

def phap_ly():
    hero, cld = sub_hero('/phap-ly', 'Pháp lý', 'Pháp lý Sun Saphia Residence – <b>giấy tờ</b>, tiến độ',
                         'Sun Saphia Residence có Giấy chứng nhận đăng ký đầu tư mã dự án 2572746483, chứng nhận lần đầu ngày 17/09/2026; công trình cấp I niên hạn 100 năm. Trang này giải thích các mốc pháp lý, ý nghĩa của Nghị quyết 278/NQ-CP và tiến độ mở bán – bàn giao.',
                         'thap-dem-resort', 'Sun Saphia Residence về đêm trên trục biển Võ Nguyên Giáp – Trường Sa', 'Web – pháp lý đầu trang')
    fq, fld = faq([
        ('Sun Saphia Residence sở hữu bao lâu?', 'Thời hạn dự án 50 năm kể từ ngày 17/09/2026 theo GCN đăng ký đầu tư. Công trình cấp I, niên hạn sử dụng 100 năm. Quyền lợi cụ thể của người mua ghi trong Hợp đồng mua bán.'),
        ('Nghị quyết 278/NQ-CP ảnh hưởng gì tới căn hộ 50 năm?', 'Nghị quyết (18/9/2026) xác định thời hạn sử dụng chung cư theo niên hạn công trình và hồ sơ thiết kế, làm rõ quyền và nghĩa vụ khi hết thời hạn, tách bạch quyền sở hữu căn hộ và quyền sử dụng đất – qua đó thu hẹp khoảng cách giữa sản phẩm 50 năm và căn hộ sở hữu lâu dài.'),
        ('Vì sao thời hạn 50 năm của Sun Saphia có lợi hơn?', 'Thời hạn được tính từ 17/09/2026 nên vừa mới bắt đầu, kéo dài tới 09/2076; khi nhận nhà 11/2028 còn khoảng 48 năm. Nhiều dự án 50 năm khác tính từ năm giao đất cách đây 10–15 năm nên người mua chỉ còn khoảng 35–40 năm. Còn nhiều năm hơn thì giữ giá, vay ngân hàng và bán lại đều thuận lợi hơn.'),
        ('Hết 50 năm thì căn hộ Sun Saphia ra sao?', '50 năm là thời hạn dự án (thời hạn đất) từ 17/09/2026; khi hết hạn, Luật Đất đai 2024 cho phép xem xét gia hạn nếu sử dụng đúng mục đích. Toà nhà là công trình cấp I, niên hạn 100 năm. Quyền lợi cụ thể theo quy định tại thời điểm đó và Hợp đồng mua bán.'),
        ('Hết niên hạn công trình có bị mất nhà không?', 'Theo Luật Nhà ở 2023, hết niên hạn không tự động mất quyền sở hữu. Toà nhà được kiểm định: còn an toàn thì tiếp tục sử dụng; không an toàn thì cải tạo, xây lại và chủ sở hữu được bồi thường, tái định cư hoặc nhận căn hộ mới theo phương án được duyệt.'),
        ('Dự án đã có giấy tờ gì?', 'GCN đăng ký đầu tư mã dự án 2572746483 do Sở Tài chính TP Đà Nẵng cấp, chứng nhận lần đầu 17/09/2026. Các giấy tờ tiếp theo theo tiến độ chủ đầu tư công bố.'),
        ('Khi nào được ký hợp đồng mua bán?', 'Theo quy trình và chính sách chủ đầu tư công bố khi mở bán (mở bán từ sự kiện bán hàng của chủ đầu tư 05/12/2026, Đà Nẵng). Đại lý chính thức sẽ hướng dẫn từng bước giữ chỗ – đặt cọc – ký hợp đồng.'),
        ('Mua qua TATILAND có an toàn không?', 'TATILAND được Sun Property chứng nhận là đại lý phân phối chính thức ngày 23/10/2026; giao dịch theo đúng quy trình, hợp đồng của chủ đầu tư.')])
    b = hero
    b += tldr('pháp lý Sun Saphia Residence', [('GCN đăng ký đầu tư', 'Mã dự án 2572746483, Sở Tài chính TP Đà Nẵng cấp, lần đầu 17/09/2026'), ('Thời hạn sở hữu', 'Theo GCN đầu tư và Hợp đồng mua bán – đại lý giải thích chi tiết kèm văn bản'),
        ('Công trình', 'Cấp I, niên hạn sử dụng 100 năm'), ('Chính sách mới', 'Nghị quyết 278/NQ-CP (18/9/2026) xác định thời hạn chung cư theo niên hạn công trình'),
        ('Tiến độ', 'Mở bán từ 05/12/2026 tại Đà Nẵng · bàn giao 11/2028'), ('Mua ở đâu', 'Đại lý phân phối chính thức TATILAND (Sun Property chứng nhận 23/10/2026)')])
    b += ('<section class="sec alt"><div class="wrap">' + sh('1', 'Giấy tờ dự án', 'Pháp lý <b>đã có</b>', 'o') + legal_box() + '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('2', 'Quyền sở hữu', 'Quyền lợi người mua <b>đang được làm rõ hơn</b>', 'n') +
          '<div class="g2" style="align-items:start"><div class="txt"><p>Căn hộ trong dự án có thời hạn thường bị so sánh thiệt thòi với căn hộ sở hữu lâu dài. Nghị quyết 278/NQ-CP ngày 18/9/2026 của Chính phủ đang thay đổi cách nhìn này, '
          'khi thời hạn sử dụng chung cư được xác định theo niên hạn công trình và hồ sơ thiết kế.</p>'
          '<p>Với Sun Saphia Residence, công trình được xếp <b>cấp I, niên hạn sử dụng 100 năm</b>. Quyền lợi cụ thể của người mua khi hết thời hạn dự án sẽ theo quy định pháp luật và Hợp đồng mua bán; anh/chị nên đọc kỹ điều khoản này khi ký.</p>'
          '<h3>Khi ký Hợp đồng mua bán nên xem kỹ</h3><ul class="ck"><li>Điều khoản thời hạn sở hữu và quyền lợi khi hết hạn</li><li>Tiến độ thanh toán, bàn giao, phạt chậm bàn giao</li><li>Phí quản lý, quy định cho thuê căn hộ</li></ul>'
          '<p class="note">Nội dung mang tính giải thích chung, không thay thế tư vấn pháp lý.</p></div>' + nq278() + '</div></div></section>')
    b += ('<section class="sec alt" id="thoi-han-moi"><div class="wrap"><div class="card" style="padding:20px 22px;display:flex;gap:18px;align-items:center;flex-wrap:wrap;justify-content:space-between">'
          '<div style="flex:1;min-width:240px"><b style="color:var(--nv);font-size:18px">🔑 Thời hạn sở hữu &amp; lợi thế riêng của Saphia</b>'
          '<p style="margin:6px 0 0">Saphia có một lợi thế về thời hạn mà nhiều khách chưa biết. Chuyên viên giải thích trực tiếp, kèm bản chụp GCN đầu tư để anh/chị tự đối chiếu.</p></div>'
          '<button type="button" class="btn sm" data-pop data-interest="Pháp lý – nghe giải thích thời hạn">Nghe giải thích 5 phút</button></div></div></section>')
    b += ('<section class="sec" id="het-han"><div class="wrap">' + sh('4', 'Hết hạn thì sao?', 'Hết thời hạn, hết niên hạn – <b>quyền lợi người mua</b>', 'o') +
          '<div class="g2" style="align-items:start"><div class="txt just">'
          '<p>Nhiều người nhầm hai mốc thời gian. Với Sun Saphia Residence:</p>'
          + tbl(['Mốc', 'Sun Saphia', 'Nghĩa là gì'], [['Thời hạn dự án', '50 năm từ 17/09/2026', 'Thời hạn sử dụng đất của dự án theo GCN đầu tư'], ['Niên hạn công trình', '100 năm (công trình cấp I)', 'Tuổi thọ thiết kế của toà nhà']]) +
          '<h3 style="margin-top:18px">Khi hết niên hạn công trình</h3>'
          '<p>Theo <b>Điều 58 Luật Nhà ở 2023</b> (Luật số 27/2023/QH15), thời hạn sử dụng chung cư được xác định theo hồ sơ thiết kế và thời gian sử dụng thực tế theo kết luận kiểm định. Hết niên hạn, cơ quan có thẩm quyền tổ chức <b>kiểm định chất lượng</b>:</p>'
          '<ul class="ck"><li><b>Còn an toàn</b>: tiếp tục sử dụng theo thời hạn ghi trong kết luận kiểm định.</li>'
          '<li><b>Không còn an toàn</b> (các trường hợp tại Điều 59): phá dỡ để cải tạo, xây dựng lại; chủ sở hữu được bồi thường, tái định cư hoặc nhận căn hộ mới, giá trị tương ứng theo phương án được duyệt.</li>'
          '<li>Luật hiện hành <b>không quy định tự động mất quyền sở hữu</b> khi hết niên hạn.</li></ul>'
          '<h3>Khi hết thời hạn dự án</h3>'
          '<p>Luật Đất đai 2024 (Luật số 31/2024/QH15) cho phép người sử dụng đất có thời hạn <b>được xem xét gia hạn</b> khi có nhu cầu, sử dụng đúng mục đích và chấp hành pháp luật. Cách gia hạn và nghĩa vụ tài chính đối với từng căn hộ theo quy định tại thời điểm đó và điều khoản trong Hợp đồng mua bán.</p>'
          '<p class="note">Nội dung mang tính giải thích chung, không thay thế tư vấn pháp lý. Đọc thêm: '
          '<a href="https://thuvienphapluat.vn/chinh-sach-phap-luat-moi/vn/ho-tro-phap-luat/tu-van-phap-luat/57443/thoi-han-su-dung-nha-chung-cu-theo-luat-nha-o-2023" target="_blank" rel="noopener">Thời hạn sử dụng nhà chung cư theo Luật Nhà ở 2023 (Thư viện Pháp luật)</a> · '
          '<a href="https://dantri.com.vn/bat-dong-san/luat-su-chung-cu-co-nien-han-khong-dong-nghia-het-quyen-khi-het-han-20260805121957957.htm" target="_blank" rel="noopener">Chung cư có niên hạn không đồng nghĩa “hết quyền” khi hết hạn (Dân trí)</a></p>'
          '</div><div class="hhr"><div class="card" style="padding:22px"><span class="n">KHI KÝ HỢP ĐỒNG</span><h3 class="oc">3 điều khoản cần đọc kỹ</h3>'
          '<ul class="ck" style="margin-top:10px"><li>Thời hạn sở hữu căn hộ và quyền gia hạn khi hết hạn</li><li>Trách nhiệm của chủ đầu tư, ban quản trị khi kiểm định, cải tạo toà nhà</li><li>Nghĩa vụ tài chính phát sinh (nếu có) khi gia hạn</li></ul>'
          '<button type="button" class="btn sm" data-pop data-interest="Pháp lý – hỏi về hết hạn" style="margin-top:12px">Nhận giải thích từ đại lý</button></div><div class="hfl"><span class="n">QUY TRÌNH KHI HẾT NIÊN HẠN</span><div class="fs">🏢 Hết niên hạn theo hồ sơ thiết kế<small>Điều 58 Luật Nhà ở 2023</small></div><div class="fa">▼</div><div class="fs">🔍 Kiểm định chất lượng toà nhà<small>Cơ quan có thẩm quyền tổ chức</small></div><div class="fa">▼</div><div class="fb"><div class="fs ok"><b>✅ Còn an toàn</b>Tiếp tục sử dụng</div><div class="fs no"><b>⚠️ Không an toàn</b>Cải tạo, xây lại – bồi thường, tái định cư hoặc căn mới<small>Điều 59</small></div></div><div class="fs gr"><b>50 năm thời hạn đất</b>Hết hạn được xem xét gia hạn<small>Luật Đất đai 2024</small></div></div></div></div></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('5', 'Tiến độ', 'Mốc thời gian <b>dự án</b>', 'y') + timeline() + '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('6', 'Mua ở đâu', 'Mua qua <b>đại lý phân phối chính thức</b>', 'o') + daily() + MIENTRU +
          '<div class="g4" style="margin-top:24px"><div class="card"><span class="n">BƯỚC 1</span><h3 class="oc">Đăng ký</h3><p>Để lại số Zalo, nhận tài liệu, mặt bằng. Không thu tiền.</p></div>'
          '<div class="card"><span class="n">BƯỚC 2</span><h3 class="oc">Nhận bảng giá</h3><p>Bảng giá, chính sách gốc khi chủ đầu tư công bố; chọn căn trên mặt bằng.</p></div>'
          '<div class="card"><span class="n">BƯỚC 3</span><h3 class="oc">Giữ chỗ / đặt cọc</h3><p>Theo quy trình chủ đầu tư tại sự kiện mở bán; tiền chuyển vào tài khoản theo hướng dẫn chính thức.</p></div>'
          '<div class="card"><span class="n">BƯỚC 4</span><h3 class="oc">Ký hợp đồng</h3><p>Ký Hợp đồng mua bán với chủ đầu tư, thanh toán theo tiến độ, vay ngân hàng nếu cần.</p></div></div></div></section>')
    b += ('<section class="sec alt" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>pháp lý</b>', 'n') + fq + '<h3 style="margin-top:26px">Xem thêm</h3>' + related('/phap-ly') + '</div></section>')
    b = bands_at(b, [(1, band('Nhận bản sao pháp lý dự án', 'GCN đăng ký đầu tư, Nghị quyết 278, tiến độ – gửi qua Zalo.', 'Nhận hồ sơ pháp lý', 'Pháp lý – nhận hồ sơ', ('/bang-gia', 'Xem bảng giá & vay'))),
                     (3, band('Đăng ký sớm để được giữ chỗ đầu tiên', 'Đại lý chính thức – bảng giá gốc, giữ chỗ đúng quy trình chủ đầu tư.', 'Đăng ký giữ chỗ', 'Pháp lý – đăng ký giữ chỗ', ('/mat-bang', 'Chọn căn trên mặt bằng')))])
    b += cta_block('Web – pháp lý cuối trang', title='Nhận <b>hồ sơ pháp lý</b> và chính sách')
    title = 'Pháp lý Sun Saphia Residence – GCN đầu tư, quyền sở hữu, tiến độ'
    desc = 'Pháp lý Sun Saphia Residence: GCN đầu tư 2572746483 (17/09/2026), công trình cấp I niên hạn 100 năm, Nghị quyết 278/NQ-CP, tiến độ mở bán – bàn giao.'
    return page('/phap-ly', title, desc, 'pháp lý sun saphia residence, sun saphia sở hữu bao lâu, căn hộ 50 năm đà nẵng, nghị quyết 278, tiến độ sun saphia',
                b, [article_ld(title, desc, MAIN + '/phap-ly'), cld, fld], '/phap-ly')

def cho_thue():
    hero, cld = sub_hero('/cho-thue', 'Cho thuê', 'Đầu tư căn hộ cho thuê Đà Nẵng – <b>dòng tiền</b> Sun Saphia',
                         'Studio view biển Đà Nẵng đang cho thuê 2,2–2,9 triệu/đêm, 1BR+ 3,3–3,7 triệu/đêm (ngoài mùa cao điểm); khách sạn Sun Group miền Trung lấp đầy 81,3% năm 2026. Trang này tổng hợp nguồn khách thuê, giá thuê theo đêm và theo tháng, và công cụ để anh/chị tự tính dòng tiền theo từng căn.',
                         ('<img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 900px" width="1600" height="900" alt="Hồ bơi tầng 3 nhìn ra biển Đà Nẵng lúc hoàng hôn – Sun Saphia Residence (ảnh minh họa)" fetchpriority="high" decoding="async">' % ((RAW + 'a0a6849c15880dc681b6e91708d2a0752bd2aa43/landing/sun-saphia/v4/img/ho-boi-tang-3',) * 3)), 'Hồ bơi tầng 3', 'Web – cho thuê đầu trang')
    fq, fld = faq([
        ('Cho thuê căn hộ Sun Saphia được bao nhiêu?', 'Giá thuê căn hộ view biển Đà Nẵng hiện khoảng 2,2–2,9 triệu/đêm (studio) và 3,3–3,7 triệu/đêm (1BR+), chưa tính mùa cao điểm. Thuê tháng các tòa ven sông Hàn: studio 18–20 triệu, 1PN 14–27 triệu, 2PN 20–45 triệu.'),
        ('Tỷ lệ lấp đầy thực tế ra sao?', 'Bài toán minh họa của chủ đầu tư dùng 60%. Khách sạn của Sun Group tại miền Trung đạt 81,3% năm 2026 (từ 70,65% năm 2025) – cao nhất cả nước.'),
        ('Lợi nhuận 11,7% có phải cam kết?', 'Không. Đó là bài toán minh họa với giá giả định 3 tỷ, giá thuê 2,5 triệu/đêm, lấp đầy 60%, lợi nhuận 65% doanh thu. Kết quả thực tế phụ thuộc giá mua, mùa vụ và cách vận hành.'),
        ('Ai sẽ thuê căn hộ?', 'Ba nhóm chính: nhân sự chuỗi resort ven biển (thuê trung hạn), khách thuê ngắn ngày kiểu Airbnb và khách du lịch ưu tiên căn hộ mặt biển.'),
        ('Người mới chưa từng cho thuê có làm được không?', 'Được. Có 4 cách: tự cho thuê ngắn ngày, giao đơn vị vận hành, cho thuê tháng hoặc cho thuê dài hạn. Người ở xa, bận rộn thường giao đơn vị vận hành (phí thường 15–30% doanh thu) hoặc cho thuê tháng cho nhàn.'),
        ('Cho thuê căn hộ có phải đóng thuế không?', 'Có, nếu doanh thu trên 100 triệu đồng/năm: khoảng 10% doanh thu (5% GTGT + 5% TNCN) theo Thông tư 40/2021/TT-BTC. Dưới 100 triệu/năm không phải nộp.'),
        ('Cần chuẩn bị gì để cho thuê?', 'Nội thất phong cách nghỉ dưỡng, thiết bị cơ bản (máy lạnh, wifi, bếp, máy giặt, khoá mã số), đồ dùng (ga gối 3 bộ xoay vòng, khăn, đồ vệ sinh), đồ an toàn (bình chữa cháy, hộp sơ cứu), ảnh chụp đẹp và tài khoản trên Airbnb, Booking, Agoda.'),
        ('Có đơn vị vận hành cho thuê không?', 'Phương án vận hành theo công bố của chủ đầu tư khi mở bán; đại lý sẽ tư vấn các lựa chọn tự vận hành hoặc thuê đơn vị quản lý.')])
    b = hero
    b += tldr('cho thuê căn hộ Sun Saphia', [('Giá thuê theo đêm', 'Studio view biển 2,2–2,9 triệu · 1BR+ 3,3–3,7 triệu (ngoài mùa cao điểm)'), ('Giá thuê theo tháng (khu lân cận)', 'Studio 18–20 triệu · 1PN 14–27 triệu · 2PN 20–45 triệu'),
        ('Lấp đầy', 'Khách sạn Sun Group miền Trung 81,3% năm 2026'), ('Bài toán minh họa', 'Studio 3 tỷ, 2,5 tr/đêm, lấp đầy 60% → ~351 triệu/năm (11,7%) – không phải cam kết'),
        ('Khách thuê', 'Nhân sự chuỗi resort, khách Airbnb ngắn ngày, khách du lịch')])
    b += ('<section class="sec alt"><div class="wrap">' + sh('1', 'Nguồn cầu', '3 dòng di dân – <b>1 điểm đến</b>', 'o') + migration() + '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('2', 'Giá thuê', 'Giá thuê căn hộ mặt biển <b>siêu ấn tượng</b>', 'y') +
          rent_night() + '<div class="g2 eq" style="margin-top:18px"><div>' + rent_month_table() + '</div>' + occ_chart() + '</div></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('3', 'Khách thuê', 'Ba nhóm <b>khách thuê</b> chính', 'n') + tenants() + '</div></section>')
    # 4 cách cho thuê
    b += ('<section class="sec"><div class="wrap">' + sh('4', 'Chọn cách cho thuê', '4 cách cho thuê – <b>chọn cách hợp với mình</b>', 'o') +
          '<p class="just" style="max-width:860px">Không có cách nào “tốt nhất” cho mọi người. Có thời gian và thích tự làm thì tự cho thuê ngắn ngày; bận rộn thì giao đơn vị vận hành; muốn nhàn, ổn định thì cho thuê theo tháng hoặc theo năm.</p>'
          + tbl(['', 'Ngắn ngày – tự vận hành', 'Ngắn ngày – giao đơn vị vận hành', 'Theo tháng (3–6 tháng)', 'Dài hạn (từ 1 năm)'], [
            ['Khách là ai', 'Khách du lịch, gia đình, cặp đôi', 'Khách du lịch, khách quốc tế', 'Chuyên gia, nhân sự resort, người làm việc từ xa', 'Gia đình, nhân sự ở lâu'],
            ['Giá tham khảo', 'Studio 2,2–2,9 tr/đêm', 'Studio 2,2–2,9 tr/đêm', 'Studio khu vực ~18–20 tr/tháng', 'Thấp hơn thuê tháng, đổi lại ổn định'],
            ['Công sức của chủ nhà', 'Nhiều: đăng tin, nhắn khách, dọn phòng', 'Ít: chỉ theo dõi báo cáo', 'Ít: tìm khách vài lần/năm', 'Rất ít'],
            ['Chi phí chính', 'Phí nền tảng, dọn phòng, điện nước, giặt là', 'Phí quản lý (thường 15–30% doanh thu) + chi phí vận hành', 'Môi giới (thường ~nửa tháng–1 tháng tiền nhà)', 'Môi giới 1 lần, bảo trì'],
            ['Dòng tiền', 'Cao nhất, lên xuống theo mùa', 'Cao, đều hơn tự làm', 'Đều, thấp hơn ngắn ngày', 'Đều nhất, thấp nhất'],
            ['Hợp với ai', 'Người ở Đà Nẵng, có thời gian', 'Người ở xa, bận rộn', 'Muốn nhàn mà vẫn tốt', 'Muốn “để đó” an tâm']]) +
          '<p class="src">Mức phí tham khảo thị trường Đà Nẵng, thay đổi theo đơn vị và hợp đồng. Phương án vận hành chính thức theo công bố của chủ đầu tư khi mở bán.</p>'
          '<div class="g3" style="margin-top:20px"><div class="card"><span class="n">MẸO 1</span><h3 class="oc">Kết hợp theo mùa</h3><p>Cao điểm (khoảng 4–8, Tết, mùa pháo hoa) cho thuê theo đêm; mùa mưa (khoảng 9–12) chuyển sang thuê tháng để không bỏ trống.</p></div>'
          '<div class="card"><span class="n">MẸO 2</span><h3 class="oc">Chọn căn theo khách</h3><p>Studio hợp cặp đôi, khách đi công tác; 1BR+ hợp gia đình nhỏ, ở dài; 2BR hợp nhóm bạn, gia đình đông người.</p></div>'
          '<div class="card"><span class="n">MẸO 3</span><h3 class="oc">View là giá thuê</h3><p>Căn nhìn thẳng biển, tầng cao thường đặt được giá cao hơn và kín lịch hơn – chọn căn ngay từ đầu là bước quan trọng nhất.</p></div></div>'
          '</div></section>')
    # 7 bước
    steps = [('Chọn đúng căn', 'Xác định khách mục tiêu trước (du lịch, gia đình hay ở dài), rồi chọn loại căn, hướng view, tầng phù hợp. Đại lý gửi mặt bằng căn trống để so sánh.'),
             ('Nhận nhà, làm nội thất', 'Căn bàn giao liền tường: đã có điều hòa, bình nóng lạnh, thiết bị vệ sinh, đèn; chỉ cần thêm tủ bếp, thiết bị bếp và đồ rời. Làm nội thất theo phong cách nghỉ dưỡng, sáng màu, dễ lau dọn – ảnh đẹp thì khách đặt nhiều.'),
             ('Làm thủ tục', 'Kiểm tra nội quy toà nhà về lưu trú; khai báo tạm trú cho khách (khách nước ngoài khai báo theo quy định); kê khai, nộp thuế cho thuê tài sản.'),
             ('Chụp ảnh, đăng tin', 'Chụp ảnh chuyên nghiệp lúc ban ngày và hoàng hôn. Ngắn ngày: Airbnb, Booking, Agoda, Traveloka. Thuê tháng: nhóm Facebook, Zalo, trang bất động sản.'),
             ('Định giá theo mùa', 'Giá cao vào hè, lễ Tết, sự kiện; giảm nhẹ hoặc chuyển sang thuê tháng vào mùa mưa. Theo dõi giá các căn view biển quanh khu vực.'),
             ('Vận hành hằng ngày', 'Khoá cửa mã số để khách tự nhận phòng; thuê dọn phòng, giặt là theo lượt; trả lời khách nhanh để giữ đánh giá tốt.'),
             ('Theo dõi tiền và thuế', 'Ghi chép doanh thu, chi phí từng tháng; nộp thuế đúng hạn; xem lại giá và lịch trống mỗi quý.')]
    b += ('<section class="sec alt"><div class="wrap">' + sh('5', 'Cho người mới', '7 bước từ <b>nhận nhà đến có khách</b>', 'y') +
          '<div class="stp">' + ''.join('<div class="card"><span class="sn">%d</span><h3>%s</h3><p>%s</p></div>' % (k + 1, t, d) for k, (t, d) in enumerate(steps)) +
          '<div class="card cta-c"><h3>Chưa rõ bước nào?</h3><p>Chuyên viên hướng dẫn từng bước, giới thiệu đơn vị nội thất và vận hành.</p><button type="button" class="btn sm" data-pop data-interest="Cho thuê – hướng dẫn người mới">Nhận hướng dẫn miễn phí</button></div></div>'
          '</div></section>')
    # chuẩn bị gì, cho thuê thêm gì
    b += ('<section class="sec"><div class="wrap">' + sh('6', 'Chuẩn bị gì', 'Cho thuê cần <b>những gì</b> – và kiếm thêm từ đâu', 'n') +
          '<div class="g4 prep">'
          '<div class="card"><span class="n">🛋 NỘI THẤT</span><ul class="ck"><li>Giường tốt, nệm êm</li><li>Sofa bed (thêm chỗ ngủ)</li><li>Bàn ăn, bàn làm việc nhỏ</li><li>Rèm cản sáng, đèn vàng ấm</li><li>Ghế, bàn trà ngoài ban công</li></ul></div>'
          '<div class="card"><span class="n">🔌 THIẾT BỊ</span><ul class="ck"><li>Máy lạnh, wifi mạnh</li><li>Smart TV (Netflix, YouTube)</li><li>Bếp từ, tủ lạnh, lò vi sóng</li><li>Máy giặt, bàn ủi, máy sấy tóc</li><li>Khoá cửa mã số</li></ul></div>'
          '<div class="card"><span class="n">🧺 ĐỒ DÙNG</span><ul class="ck"><li>Ga gối, khăn: 3 bộ xoay vòng</li><li>Đồ vệ sinh cá nhân</li><li>Chén bát, ly, ấm nước</li><li>Nước suối, cà phê chào khách</li><li>Sổ hướng dẫn nhà, wifi</li></ul></div>'
          '<div class="card"><span class="n">🛟 AN TOÀN</span><ul class="ck"><li>Bình chữa cháy nhỏ</li><li>Hộp sơ cứu</li><li>Két sắt mini</li><li>Số khẩn cấp, lối thoát hiểm</li><li>Bảo hiểm tài sản (nên có)</li></ul></div></div>'
          '<h3 style="margin-top:26px">Kiếm thêm ngoài tiền phòng</h3>'
          '<div class="g3"><div class="card"><h3 class="oc">Dịch vụ đi lại</h3><p>Đưa đón sân bay (10–15 phút), cho thuê xe máy, đặt xe đi Hội An, Bà Nà.</p></div>'
          '<div class="card"><h3 class="oc">Trải nghiệm biển</h3><p>Giới thiệu SUP, kayak, dù lượn, jetski ngay bãi biển trước nhà; tour Sơn Trà, Ngũ Hành Sơn.</p></div>'
          '<div class="card"><h3 class="oc">Tiện ích ở lâu</h3><p>Gói dọn phòng hằng tuần, giặt ủi, nấu ăn theo yêu cầu cho khách thuê tháng.</p></div></div>'
          '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('7', 'Dòng tiền', 'Bài toán vận hành – <b>tự tính theo căn</b>', 'o') +
          '<div class="g2" style="align-items:start"><div>' + rent_case() + '</div>'
          '<div class="calc" id="tinh-dong-tien"><h3>Tự tính dòng tiền</h3>'
          '<label>Giá mua (tỷ đồng) <output id="og">3</output></label><input type="range" id="cg" min="2" max="10" step="0.1" value="3">'
          '<label>Giá thuê (triệu/đêm) <output id="ot">2,5</output></label><input type="range" id="ct" min="1" max="6" step="0.1" value="2.5">'
          '<label>Tỷ lệ lấp đầy <output id="ol">60%</output></label><input type="range" id="cl" min="30" max="90" step="5" value="60">'
          '<label>Lợi nhuận sau chi phí vận hành <output id="op">65%</output></label><input type="range" id="cp" min="40" max="80" step="5" value="65">'
          '<div class="res"><div><b id="k1">–</b><span>Doanh thu/năm</span></div><div><b id="k2">–</b><span>Thực nhận/năm</span></div><div><b id="k3">–</b><span>Tỷ lệ trên giá mua</span></div></div>'
          '<p class="note" style="margin-top:10px">Chỉ để ước lượng, không phải cam kết lợi nhuận.</p></div></div></div></section>'
          '<script>(function(){function $(i){return document.getElementById(i)}function f(v){return Math.round(v).toLocaleString("vi-VN")+" tr"}'
          'function u(){var g=+$("cg").value*1000,t=+$("ct").value,l=+$("cl").value/100,p=+$("cp").value/100,d=t*365*l,n=d*p;'
          '$("og").textContent=$("cg").value.replace(".",",");$("ot").textContent=$("ct").value.replace(".",",");$("ol").textContent=$("cl").value+"%";$("op").textContent=$("cp").value+"%";'
          '$("k1").textContent=f(d);$("k2").textContent=f(n)+" (~"+f(n/12)+"/th)";$("k3").textContent=(n/g*100).toFixed(1).replace(".",",")+"%";}["cg","ct","cl","cp"].forEach(function(i){$(i).addEventListener("input",u)});u();})();</script>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('8', 'Lưu ý', 'Chi phí, thuế và <b>rủi ro</b> cần tính', 'y') +
          '<div class="g4"><div class="card"><h3 class="oc">Mùa vụ</h3><p>Hè và lễ Tết lấp đầy cao; mùa mưa (khoảng 9–12) thấp hơn.</p></div>'
          '<div class="card"><h3 class="oc">Chi phí vận hành</h3><p>Phí quản lý, dọn phòng, điện nước, hoa hồng nền tảng đặt phòng, khấu hao nội thất.</p></div>'
          '<div class="card"><h3 class="oc">Nội thất</h3><p>Bàn giao liền tường (đã có điều hòa, bình nóng lạnh, thiết bị vệ sinh) – dự trù thêm tủ bếp, thiết bị bếp và nội thất rời trước khi cho thuê.</p></div>'
          '<div class="card"><h3 class="oc">Quy định</h3><p>Lưu trú ngắn ngày theo nội quy toà nhà và quy định địa phương; khai báo tạm trú cho khách.</p></div></div>'
          '<div class="card" style="margin-top:18px"><h3 class="oc">Thuế cho thuê</h3><p class="just">Cá nhân cho thuê tài sản có doanh thu trên 100 triệu đồng/năm nộp thuế khoảng <b>10% doanh thu</b> (5% GTGT + 5% TNCN, theo Thông tư 40/2021/TT-BTC); dưới mức này không phải nộp. Có thể tự kê khai hoặc để đơn vị vận hành, bên thuê khai nộp thay theo hợp đồng.</p></div></div></section>')
    b += ('<section class="sec" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>cho thuê</b>', 'n') + fq + '<h3 style="margin-top:26px">Xem thêm</h3>' + related('/cho-thue') + '</div></section>')
    b = bands_at(b, [(1, band('Nhận bảng tính dòng tiền theo căn', 'Tính theo giá thật khi có bảng giá: giá thuê, lấp đầy, lợi nhuận từng căn.', 'Nhận bảng tính', 'Cho thuê – bảng tính dòng tiền', ('/bang-gia', 'Xem bảng giá'))),
                     (3, band('Studio hay 1BR+ cho thuê tốt hơn?', 'Chuyên viên so sánh dòng tiền từng loại căn theo nhu cầu của anh/chị.', 'Tư vấn chọn căn cho thuê', 'Cho thuê – tư vấn chọn căn', ('/mat-bang', 'Xem mặt bằng Studio, 1BR+')))])
    b += cta_block('Web – cho thuê cuối trang', title='Nhận <b>bảng tính dòng tiền</b> theo căn')
    title = 'Đầu tư căn hộ cho thuê Đà Nẵng – Dòng tiền Sun Saphia Residence'
    desc = 'Giá thuê căn hộ view biển Đà Nẵng 2,2–3,7 triệu/đêm, lấp đầy khách sạn Sun Group miền Trung 81,3%. Tự tính dòng tiền studio, 1BR+ Sun Saphia Residence theo giá và lấp đầy.'
    return page('/cho-thue', title, desc, 'đầu tư căn hộ cho thuê đà nẵng, cho thuê căn hộ sun saphia, giá thuê căn hộ view biển đà nẵng, airbnb đà nẵng, dòng tiền căn hộ',
                b, [article_ld(title, desc, MAIN + '/cho-thue'), cld, fld], '/cho-thue')

# ---------- Trang chạy quảng cáo ----------
def su_kien(ctx='ADS'):
    J = RAW + '7fb083a0c3c01120f3b4e68bc656d00e4f5d342f/landing/sun-saphia/v4/img/'
    I = RAW + '1489ba0eae56d85e993a92102b638644a6a9c1e4/landing/sun-saphia/v4/img/'
    AG = [('08:30 – 09:15', 'Đón khách &amp; trải nghiệm'), ('09:15 – 09:35', 'Trình diễn nghệ thuật &amp; khai mạc'),
          ('09:35 – 10:18', 'Giới thiệu dự án Sun Saphia Residence'), ('10:18 – 11:00', '<b>Chính thức nhận booking</b> &amp; tư vấn chuyên sâu'),
          ('11:15 – 11:30', 'Bốc thăm may mắn'), ('11:30', 'Kết thúc')]
    EV = [
          ('2026-12-11', '11/12', 'Sun Gallery · SUN TALK', 'Cất cánh cùng Đà Nẵng 2027', 'Góc nhìn từ chủ đầu tư và chuyên gia thị trường', 'evbig')]
    evs = ''.join('<li class="%s" data-end="%s"><time>%s</time><div><span class="evp">%s</span><b>%s</b><small>%s</small></div>'
                  '<button type="button" class="evb" data-evreg data-interest="%s – đăng ký sự kiện %s (%s)" data-ev-t="%s" data-ev-d="%s · %s" data-ev-n="%s">Đăng ký</button></li>'
                  % (c, e, d, p, t, n, ctx, d, t.replace('&amp;', '&'), t.replace('&amp;', '&'), d, p, n) for e, d, p, t, n, c in EV)
    tl = ('<section class="sec evt" id="su-kien"><div class="wrap">'
          '<style>.evt{background:linear-gradient(180deg,#FFFCF6,#EAF7FB)}.evl{text-align:left;list-style:none;margin:22px auto 0;padding:0;display:flex;flex-wrap:wrap;justify-content:center;gap:14px;max-width:1100px}.evl>li{flex:0 1 calc(25% - 11px);min-width:250px}@media(max-width:600px){.evl>li{flex-basis:100%}}'
          '.evl li{position:relative;display:flex!important;flex-wrap:nowrap;text-align:left;gap:12px;align-items:flex-start;background:#fff;border:1px solid #D3EAF2;border-radius:16px;padding:14px 14px 50px;box-shadow:0 10px 24px -18px rgba(14,110,153,.5)}'
          '.evl time{flex:0 0 auto;min-width:64px;text-align:center;background:linear-gradient(160deg,#168FC2,#0E6E99);color:#fff;font-weight:800;font-size:14px;line-height:1.25;border-radius:12px;padding:9px 8px}'
          '.evl li.evrs time{background:linear-gradient(160deg,#8BD3E5,#168FC2)}.evl li.evbig{border:2px solid #F4A45B;background:linear-gradient(160deg,#FFF8EE,#FFFFFF)}.evl li.evbig time{background:linear-gradient(160deg,#F4A45B,#E8893A)}'
          '.evl .evp{display:inline-block;font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#E8893A;margin-bottom:2px}'
          '.evl b{display:block;color:#0E6E99;font-size:16.5px;line-height:1.3}.evl small{display:block;color:#557585;font-size:13.5px;margin-top:3px}'
          '.evb{position:absolute;right:12px;bottom:12px;border:0;border-radius:999px;background:linear-gradient(135deg,#F4A45B,#E8893A);color:#fff;font-weight:800;font-size:13.5px;padding:8px 16px;cursor:pointer}'
          '.evl li.evpast{opacity:.55}.evl li.evpast .evb{display:none}.evl li.evpast time::after{content:"Đã diễn ra";display:block;font-size:10px;font-weight:600;opacity:.9}'
          '.evl li.evnext{outline:3px solid rgba(244,164,91,.55);outline-offset:2px}.evl li.evnext .evp::after{content:" · Sắp diễn ra";color:#168FC2}@media(max-width:760px){#su-kien p,#su-kien li{text-align:left!important}}</style>'
          + '<div class="evk"><style>.evt .evl{display:none!important}.evk{position:relative;max-width:1180px;margin:0 auto;border-radius:28px;overflow:hidden;min-height:560px;display:flex;align-items:center;box-shadow:0 30px 60px -30px rgba(19,74,142,.55);background:#7cc3e6}.evk>picture,.evk>picture img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:70% 60%}.evk:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(234,246,252,.55),rgba(234,246,252,0) 55%);pointer-events:none}.evkc{position:relative;z-index:2;margin:36px;max-width:500px;background:rgba(255,255,255,.80);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.9);border-radius:24px;padding:26px 28px 24px;text-align:left}.evkc .kl{display:block;width:150px;height:auto;margin:0 0 10px}.evkc .kp{display:inline-block;background:linear-gradient(135deg,#F7A13A,#EE7B1E);color:#fff;font-weight:800;font-size:12.5px;letter-spacing:.08em;text-transform:uppercase;padding:6px 14px;border-radius:999px}.evkc h2{margin:12px 0 4px;font-family:Fahkwang,serif;font-weight:400;color:#134A8E;font-size:clamp(30px,4.2vw,48px);line-height:1.05}.evkc h2 b{color:#EE7B1E;font-weight:400}.evkc .ks{margin:0 0 14px;color:#2B5A7E;font-weight:600;font-size:15.5px;line-height:1.45}.evkd{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin:0 0 14px}.evkd div{background:linear-gradient(160deg,#1F6FB8,#134A8E);color:#fff;border-radius:14px;padding:8px 4px;text-align:center}.evkd b{display:block;font-size:26px;line-height:1.1;font-weight:800}.evkd small{font-size:11.5px;opacity:.9}.evkn{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:0 0 16px}.evkn div{background:#fff;border:1px solid #D7E9F5;border-radius:14px;padding:9px 8px;text-align:center}.evkn b{display:block;color:#EE7B1E;font-size:20px;font-weight:800;line-height:1.1}.evkn small{display:block;color:#2B5A7E;font-size:12px;line-height:1.3;margin-top:2px}.evkb{display:flex;flex-wrap:wrap;gap:10px}.evkb button{border:0;border-radius:999px;padding:13px 20px;font:800 15px "Be Vietnam Pro",Arial,sans-serif;cursor:pointer}.evkb .k1{background:linear-gradient(135deg,#F7A13A,#EE7B1E);color:#fff;box-shadow:0 10px 22px -10px rgba(238,123,30,.9)}.evkb .k2{background:#fff;color:#134A8E;border:1.5px solid #134A8E}.evkc p{max-width:none!important;text-align:left!important;hyphens:none}.evkc .kn{margin:12px 0 0;font-size:12.5px;color:#557585;line-height:1.45}.evk .kt{position:absolute;right:14px;bottom:10px;z-index:2;color:#fff;font-size:11.5px;text-shadow:0 1px 3px rgba(0,0,0,.5)}@media(max-width:760px){.evk{display:block;min-height:0;border-radius:20px}.evk>picture{position:relative;display:block;aspect-ratio:4/3}.evk>picture img{position:absolute}.evk:after{display:none}.evkc{margin:-44px 12px 14px;padding:20px 18px 18px;background:rgba(255,255,255,.94)}.evkd b{font-size:22px}.evkn b{font-size:17px}.evkb button{flex:1 1 100%}.evk .kt{top:10px;bottom:auto}}</style>'
          '<picture><source media="(max-width: 760px)" srcset="' + RAW + '025e89766d893ea6aab99e2c181dd72ba91953a8/landing/sun-saphia/v4/img/kv-mo-ban-1100.webp"><img src="' + RAW + '025e89766d893ea6aab99e2c181dd72ba91953a8/landing/sun-saphia/v4/img/kv-mo-ban.webp" width="2000" height="1000" loading="lazy" decoding="async" alt="Key visual Sun Saphia Residence – tòa tháp mặt biển Đà Nẵng giữa sóng biển và ánh dương (ảnh minh họa của chủ đầu tư)"></picture>'
          '<span class="kt">Ảnh minh họa · key visual chủ đầu tư</span>'
          '<div class="evkc"><img class="kl" src="' + RAW + '025e89766d893ea6aab99e2c181dd72ba91953a8/landing/sun-saphia/v4/img/logo-sun-saphia.webp" width="600" height="358" alt="Logo Sun Saphia Residence Đà Nẵng" loading="lazy" decoding="async">'
          '<span class="kp">🎙 Series Sun Talk</span><h2>Cất cánh cùng <b>Đà Nẵng 2027</b></h2><p class="evsub">Góc nhìn từ Chủ đầu tư và Chuyên gia thị trường</p>'
          '<div class="evt2"><div><span>Thời gian</span><b>14:00 · Thứ Sáu 11/12/2026</b></div><div><span>Địa điểm</span><b>VPBH Sun Gallery · 01 Phan Đăng Lưu</b></div></div>'
          '<ul class="evsp"><li><b>Trần Phú Thiện</b><span>Phó Giám đốc Dự án · Sun Property</span></li><li><b>Huỳnh Tấn Thắng</b><span>Giám đốc · Công ty CP Đầu tư Địa ốc Tati</span></li><li><b>Hà Nghiệm</b><span>Giám đốc khu vực miền Trung · Batdongsan.com.vn</span></li></ul>'
          '<div class="evkd" aria-label="Đếm ngược tới Sun Talk"><div><b data-k="d">--</b><small>ngày</small></div><div><b data-k="h">--</b><small>giờ</small></div><div><b data-k="m">--</b><small>phút</small></div><div><b data-k="s">--</b><small>giây</small></div></div>'
          '<div class="evkb"><button type="button" class="k1" data-evreg data-interest="' + ctx + ' – đăng ký Sun Talk 11/12" data-ev-t="Sun Talk – Cất cánh cùng Đà Nẵng 2027" data-ev-d="11/12 · 14:00 · Sun Gallery, 01 Phan Đăng Lưu" data-ev-n="Góc nhìn từ chủ đầu tư và chuyên gia thị trường">Đăng ký tham dự 11/12</button>'
          '<button type="button" class="k2" data-pop data-keep data-interest="' + ctx + ' – nhận bảng giá và giỏ căn (khối sự kiện)">Nhận bảng giá &amp; giỏ căn</button></div>'
          '<p class="kn">Để lại số để nhận thư mời và định vị Sun Gallery qua Zalo.</p></div>'
          '<div class="evfan">'
          '<button type="button" class="f1" data-inv="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/3eb3cee4369a04e633ea292c0c37fdf3dc32e60b/landing/sun-saphia/v4/img/pc-tt2.webp"><img src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/3eb3cee4369a04e633ea292c0c37fdf3dc32e60b/landing/sun-saphia/v4/img/pc-a22-720.webp" width="720" height="480" loading="lazy" decoding="async" alt="Phối cảnh Sun Saphia Residence (ảnh minh họa)"><span>🏙 Phối cảnh</span></button>'
          '<button type="button" class="f2" data-inv="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/7d7b90d5407312fe3d3a93a3df62dba8be8fa57e/landing/sun-saphia/v4/img/sun-talk-1112.webp"><img src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/7d7b90d5407312fe3d3a93a3df62dba8be8fa57e/landing/sun-saphia/v4/img/sun-talk-1112-540.webp" width="540" height="837" loading="lazy" decoding="async" alt="Poster Sun Talk – Cất cánh cùng Đà Nẵng 2027, 14:00 ngày 11/12/2026 tại VPBH Sun Gallery, 01 Phan Đăng Lưu"><span>🎙 Poster Sun Talk</span></button>'
          '<button type="button" class="f3" data-inv="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/3eb3cee4369a04e633ea292c0c37fdf3dc32e60b/landing/sun-saphia/v4/img/pc-a18.webp"><img src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/3eb3cee4369a04e633ea292c0c37fdf3dc32e60b/landing/sun-saphia/v4/img/pc-a18-720.webp" width="720" height="480" loading="lazy" decoding="async" alt="Bình minh trên biển – phối cảnh Sun Saphia Residence (ảnh minh họa)"><span>🌅 Bình minh trên biển</span></button></div></div>'
          '<div class="evkn evkn2"><div><b>1.088</b><small>booking tại sự kiện Hà Nội 22/11</small></div><div><b>05/12</b><small>đã mở bán tại Đà Nẵng</small></div><div><b>782</b><small>căn hộ mặt biển</small></div><div><b>14:00</b><small>Sun Talk thứ Sáu 11/12 · Sun Gallery</small></div></div>'
          '<style>#su-kien .evkc{max-width:520px!important;padding:28px 30px!important}#su-kien .evkc h2{font-size:clamp(26px,2.6vw,34px)!important;line-height:1.15!important;margin:10px 0 4px!important;white-space:normal!important}#su-kien .evkc h2 b{white-space:normal!important}.evsub{margin:0 0 14px!important;font-size:15px;color:#557585;text-align:left!important}.evt2{display:grid;grid-template-columns:1fr 1.25fr;gap:10px;margin:0 0 14px}.evt2>div{background:#fff;border:1px solid #D7E9F5;border-radius:14px;padding:9px 12px;text-align:left}.evt2 span{display:block;font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;color:#E8893A;font-weight:800}.evt2 b{display:block;font-size:14.5px;color:#0A2540;line-height:1.35}.evsp{list-style:none;margin:0 0 16px;padding:0;border-top:1px solid #E3EEF5}.evsp li{display:flex;align-items:baseline;gap:10px;padding:7px 0;border-bottom:1px solid #E3EEF5;text-align:left}.evsp b{flex:0 0 150px;color:#134A8E;font-size:14.5px}.evsp span{color:#557585;font-size:13.5px;line-height:1.35}@media(max-width:760px){#su-kien .evkc{padding:20px 18px!important}.evt2{grid-template-columns:1fr}.evsp li{flex-direction:column;gap:1px}.evsp b{flex:none}#su-kien .evkc h2{font-size:25px!important}}.evkx span{white-space:normal!important;max-width:100%;line-height:1.35}.evkc h2{font-size:clamp(28px,3.3vw,40px)!important;line-height:1.12!important;overflow-wrap:break-word}#su-kien .evkc h2,#su-kien .evkc h2 b{white-space:normal!important}@media(max-width:760px){#su-kien .evkc h2{font-size:25px!important}.evkx{flex-direction:column;align-items:flex-start}.evkx span{font-size:13px!important}}.evkc .kth{font-size:clamp(15px,1.5vw,18px)!important}.evkc{max-width:500px!important}.evkx{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px}.evkx span{background:#fff;border:1px solid #D7E9F5;border-radius:999px;padding:6px 12px;font-size:14px;color:#134A8E}.evkx b{color:#EE7B1E}.evfan{position:absolute;z-index:3;right:3%;top:50%;transform:translateY(-50%);width:min(46%,520px);height:440px}.evfan button{position:absolute;top:50%;border:0;padding:0;background:#fff;border-radius:16px;overflow:hidden;cursor:zoom-in;box-shadow:0 26px 50px -20px rgba(10,37,64,.65);transition:transform .35s cubic-bezier(.2,.8,.2,1),z-index 0s}.evfan img{display:block;width:100%;height:100%;object-fit:cover}.evfan span{position:absolute;left:0;right:0;bottom:0;padding:22px 10px 8px;background:linear-gradient(transparent,rgba(10,37,64,.78));color:#fff;font-weight:800;font-size:13px;text-align:left}.evfan .f1,.evfan .f3{width:44%;aspect-ratio:4/5}.evfan .f1{left:0;transform:translateY(-50%) rotate(-7deg)}.evfan .f3{right:0;transform:translateY(-50%) rotate(7deg)}.evfan .f2{left:50%;width:42%;aspect-ratio:9/16;z-index:2;transform:translate(-50%,-50%)}.evfan .f2 span{display:none}.evfan button:hover{z-index:4}.evfan .f1:hover{transform:translateY(-52%) rotate(-3deg) scale(1.04)}.evfan .f3:hover{transform:translateY(-52%) rotate(3deg) scale(1.04)}.evfan .f2:hover{transform:translate(-50%,-52%) scale(1.03)}.evkn2{max-width:1180px;margin:14px auto 0!important;grid-template-columns:repeat(4,1fr)!important}.evkn2 div{box-shadow:0 10px 24px -18px rgba(14,110,153,.5)}.evkc .evkn{display:none}.evkc .kth{display:block;margin:10px 0 0;font-family:Fahkwang,serif;font-style:italic;color:#D2607E;font-size:19px;letter-spacing:.02em}.evkc h2{margin-top:2px!important}.evkx{flex-wrap:nowrap!important}.evkx span{flex:1 1 0;text-align:center;font-size:13.5px!important;padding:7px 8px!important;white-space:nowrap}.evkb{display:grid!important;grid-template-columns:1fr 1fr;gap:10px!important}.evkb button{width:100%;padding:13px 8px!important;font-size:14.5px!important}#su-kien .evkc .kn{text-align:center!important;width:100%!important;max-width:100%!important;display:block}.evkc h2{white-space:nowrap;font-size:clamp(30px,3.5vw,44px)!important}.evkc{padding:28px 30px 24px!important}@media(min-width:1001px){.evfan{height:540px!important;width:min(50%,580px)!important;right:2%!important}}@media(max-width:760px){.evkx{flex-wrap:wrap!important}.evkx span{flex:1 1 auto}.evkb{grid-template-columns:1fr}}.invlb{position:fixed;inset:0;z-index:2147483000;background:rgba(5,15,28,.9);display:flex;align-items:center;justify-content:center;padding:14px;cursor:zoom-out}.invlb img{max-width:100%;max-height:100%;border-radius:10px}.invlb b{position:absolute;top:10px;right:18px;color:#fff;font-size:34px}@media(max-width:1000px){.evfan{position:relative;right:auto;top:auto;transform:none;width:auto;height:auto;margin:0 12px 14px;display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.evfan button,.evfan .f1,.evfan .f2,.evfan .f3{position:relative;left:auto;right:auto;top:auto;width:auto;transform:none!important;aspect-ratio:4/5}.evfan .f2 span{display:block}.evfan span{font-size:11px;padding:14px 6px 5px;line-height:1.25}.evfan .f2 img{object-position:50% 30%}.evkn2{grid-template-columns:repeat(2,1fr)!important}}</style>''<script>document.addEventListener("click",function(e){var t=e.target.closest&&e.target.closest("[data-inv]");if(!t)return;var u=t.getAttribute("data-inv")||"' + RAW + '3dc938c7fd88f603b074152b5103f2ddce254af1/landing/sun-saphia/v4/img/thu-moi-05-12.webp",d=document.createElement("div");d.className="invlb";d.setAttribute("role","dialog");d.innerHTML="<b aria-hidden=true>×</b><img alt=\\"Ảnh sự kiện\\" src=\\""+u+"\\">";d.onclick=function(){d.remove()};document.body.appendChild(d);try{gtag("event","xem_thu_moi_0512")}catch(x){}});</script>'
          '<script>(function(){var T=Date.parse("2026-12-11T14:00:00+07:00");function z(n){return(n<10?"0":"")+n}function t(){var d=Math.max(0,T-Date.now())/1e3,u={d:Math.floor(d/86400),h:z(Math.floor(d%86400/3600)),m:z(Math.floor(d%3600/60)),s:z(Math.floor(d%60))};document.querySelectorAll(".evkd [data-k]").forEach(function(e){e.textContent=u[e.getAttribute("data-k")]})}t();setInterval(t,1000)})();</script>'
          '<div class="skg2">'
          '<style>.skg2{max-width:1100px;margin:26px auto 8px;text-align:left}.skg2 h3{font-family:Fahkwang,serif;font-weight:400;color:#0E6E99;font-size:clamp(22px,2.8vw,30px);margin:0 0 6px}.skg2 .sks{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 14px}.skg2 .sks b{background:linear-gradient(135deg,#F4A45B,#E8893A);color:#fff;border-radius:999px;padding:7px 14px;font-size:14.5px}.skg2{margin-top:34px!important}.skg2 .skw{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.skg2 .skw figure:first-child{grid-column:span 2;grid-row:span 2}.skg2 .skw figure:first-child img{aspect-ratio:auto;height:100%}.skg2 figure{margin:0;position:relative;border-radius:14px;overflow:hidden;background:#EAF7FB;box-shadow:0 12px 28px -18px rgba(14,110,153,.6)}.skg2 img{display:block;width:100%;aspect-ratio:3/2;object-fit:cover}.skg2 figcaption{position:absolute;left:0;right:0;bottom:0;padding:18px 12px 8px;color:#fff;font-size:13.5px;font-weight:700;background:linear-gradient(transparent,rgba(10,37,64,.75))}.skg2 .skn{font-size:12.5px;color:#6A7280;margin:8px 0 0}@media(max-width:760px){.skg2 .skw{grid-template-columns:1fr 1fr}.skg2 .skw figure:first-child{grid-row:auto}.skg2 .skw figure:first-child img{aspect-ratio:3/2}}</style>'
          '<h3>Sức hút thực tế · sự kiện Hà Nội 22/11</h3><div class="sks"><b>🎉 1.088 booking</b><b>🐦 Early Bird chiết khấu 3&#37;</b><b>🏨 Khách sạn Daewoo Hà Nội · kín bàn</b></div><div class="skw">'
          '<figure><img src="' + RAW + '66795f575db12107d8cfc1c80baf7c9e9fb4be66/landing/sun-saphia/v4/img/' + 'sk2211-1088.webp" alt="Màn hình chúc mừng 1.088 booking – sự kiện Sun Saphia tại khách sạn Daewoo Hà Nội 22/11/2026 (ảnh thực tế)" width="900" height="600" loading="lazy" decoding="async"><figcaption>Chúc mừng 1.088 booking</figcaption></figure>'
          '<figure><img src="' + RAW + '1297740b748e04afbaaa238cbde6d592355c39db/landing/sun-saphia/v4/img/' + 'sk2211-earlybird.webp" alt="Chủ đầu tư công bố Early Bird chiết khấu 3&#37; – sự kiện Sun Saphia tại khách sạn Daewoo Hà Nội 22/11/2026 (ảnh thực tế)" width="900" height="600" loading="lazy" decoding="async"><figcaption>Early Bird 3&#37;</figcaption></figure>'
          '<figure><img src="' + RAW + '1297740b748e04afbaaa238cbde6d592355c39db/landing/sun-saphia/v4/img/' + 'sk2211-san-khau.webp" alt="Sân khấu Radiance of Heritage – sự kiện Sun Saphia tại khách sạn Daewoo Hà Nội 22/11/2026 (ảnh thực tế)" width="900" height="600" loading="lazy" decoding="async"><figcaption>Sân khấu sự kiện</figcaption></figure>'
          '<figure><img src="' + RAW + '1297740b748e04afbaaa238cbde6d592355c39db/landing/sun-saphia/v4/img/' + 'sk2211-khan-phong.webp" alt="Khán phòng kín bàn – sự kiện Sun Saphia tại khách sạn Daewoo Hà Nội 22/11/2026 (ảnh thực tế)" width="900" height="600" loading="lazy" decoding="async"><figcaption>Kín bàn từ sớm</figcaption></figure>'
          '<figure><img src="' + RAW + '1297740b748e04afbaaa238cbde6d592355c39db/landing/sun-saphia/v4/img/' + 'sk2211-trinh-dien.webp" alt="Tiết mục trình diễn – sự kiện Sun Saphia tại khách sạn Daewoo Hà Nội 22/11/2026 (ảnh thực tế)" width="900" height="600" loading="lazy" decoding="async"><figcaption>Trình diễn nghệ thuật</figcaption></figure>'
          '<figure><img src="' + RAW + '1297740b748e04afbaaa238cbde6d592355c39db/landing/sun-saphia/v4/img/' + 'sk2211-toan-canh.webp" alt="Toàn cảnh khán phòng – sự kiện Sun Saphia tại khách sạn Daewoo Hà Nội 22/11/2026 (ảnh thực tế)" width="900" height="600" loading="lazy" decoding="async"><figcaption>Toàn cảnh khán phòng</figcaption></figure>'
          '</div><p class="skn">Ảnh chụp thực tế tại sự kiện "Radiance of Heritage – Kiệt tác giữa biển trời" do chủ đầu tư tổ chức.</p></div>'
          '<ol class="evl">' + evs + '</ol>'
          '<div id="evReg" class="evr" role="dialog" aria-modal="true" aria-labelledby="evr-t" hidden><div class="evrb"><button type="button" class="evrx" aria-label="Đóng">×</button>'
          '<style>.evr{position:fixed;inset:0;z-index:9500;background:rgba(14,110,153,.45);backdrop-filter:blur(3px);display:flex;align-items:center;justify-content:center;padding:16px}.evr[hidden]{display:none}'
          '.evrb{position:relative;width:min(480px,100%);max-height:94vh;overflow:auto;background:#FFFCF6;border-radius:22px;box-shadow:0 30px 70px -20px rgba(0,0,0,.45);text-align:left}'
          '.evrh{background:linear-gradient(160deg,#B9E5EF,#FDEFD9 60%,#F7EBD6);padding:22px 22px 16px;border-radius:22px 22px 0 0}.evrh small{display:inline-block;background:linear-gradient(135deg,#F4A45B,#E8893A);color:#fff;font-weight:800;font-size:12px;letter-spacing:.06em;text-transform:uppercase;padding:5px 12px;border-radius:999px}'
          '.evrh h3{margin:10px 0 4px;font-family:Fahkwang,serif;font-weight:400;font-size:26px;line-height:1.2;color:#0E6E99}.evrh p{margin:0;color:#16485F;font-weight:600;font-size:15px}'
          '.evrf{padding:16px 22px 20px;display:grid;gap:10px}.evrf label{font-size:13px;font-weight:700;color:#557585;display:grid;gap:4px}'
          '.evrf input,.evrf select{width:100%;box-sizing:border-box;padding:12px 13px;border:1.5px solid #D3EAF2;border-radius:12px;font:16px "Be Vietnam Pro",Arial,sans-serif;background:#fff;color:#16485F}.evrf input:focus,.evrf select:focus{outline:0;border-color:#168FC2}'
          '.evrf .row{display:grid;grid-template-columns:1fr 1fr;gap:10px}@media(max-width:560px){.evrf .row{grid-template-columns:1fr}.evrh{padding:20px 50px 14px 18px}.evrh h3{font-size:22px}.evrh p{font-size:14px}.evrf{padding:14px 18px 18px}}.evrf .er{display:none;color:#C0392B;font-weight:700;font-size:13px}'
          '.evrf button{border:0;border-radius:12px;padding:14px;background:linear-gradient(135deg,#F4A45B,#E8893A);color:#fff;font:800 16px "Be Vietnam Pro",Arial,sans-serif;cursor:pointer;box-shadow:0 10px 22px -10px rgba(232,137,58,.8)}'
          '.evrf[hidden],.evrok[hidden]{display:none!important}.evrf .nt{margin:0;font-size:12.5px;color:#557585;text-align:center}.evrx{position:absolute;right:12px;top:10px;border:0;background:rgba(255,255,255,.75);width:34px;height:34px;border-radius:50%;font-size:22px;color:#557585;cursor:pointer;z-index:2}'
          '.evrok{padding:26px 22px 24px;text-align:center}.evrok b{display:block;font-size:40px}.evrok h4{margin:6px 0 8px;font-family:Fahkwang,serif;font-weight:400;font-size:24px;color:#0E6E99}.evrok p{color:#16485F;margin:0 0 6px}</style>'
          '<div class="evrh"><small>📅 Đăng ký tham dự sự kiện</small><h3 id="evr-t">Sự kiện</h3><p id="evr-d"></p></div>'
          '<div class="evrf" id="evrForm"><label>Họ và tên<input name="name" type="text" autocomplete="name" placeholder="Anh/chị tên gì ạ?"></label>'
          '<label>Số điện thoại / Zalo<input name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxx" required></label>'
          '<div class="row"><label>Số người tham dự<select name="n"><option>1 người</option><option selected>2 người</option><option>3 người</option><option>4 người trở lên</option></select></label>'
          '<label>Buổi tham dự<select name="ev" id="evrSel"></select></label></div>'
          '<div class="er" id="evrE">Anh/chị nhập giúp em số điện thoại / Zalo đúng nhé</div>'
          '<button type="button" id="evrBtn">Giữ chỗ tham dự</button><p class="nt">Miễn phí · chuyên viên gửi thư mời, giờ và định vị qua Zalo</p></div>'
          '<div class="evrok" id="evrOk" hidden><b>✅</b><h4>Đã giữ chỗ cho anh/chị</h4><p id="evrOkT"></p><p style="color:#557585;font-size:14px">Chuyên viên sẽ nhắn Zalo xác nhận và gửi thư mời trong ít phút.</p></div>'
          '</div></div>'
          '<script>(function(){var M=document.getElementById("evReg");if(!M)return;var F=document.getElementById("evrForm"),S=document.getElementById("evrSel"),cur=null;'
          'function x(s){return String(s||"").replace(/[<>&]/g,"")}'
          'var L=null;function key(b){var m=/(\\d{2}\\/\\d{2})/.exec(b.getAttribute("data-ev-d")||"");return m?m[1]:""}'
          'function build(){if(L)return;L=[];var seen={},now=Date.now();[].slice.call(document.querySelectorAll(".evl li:not(.evrs) [data-evreg]")).forEach(function(b){var li=b.closest("li"),end=Date.parse((li.getAttribute("data-end")||"")+"T23:59:59+07:00");if(end&&end<now)return;var k=key(b);if(seen[k])return;seen[k]=1;L.push(b)});'
          'L.forEach(function(b,i){var o=document.createElement("option");o.value=i;o.textContent=key(b)+" · "+(b.getAttribute("data-ev-d").split(" · ")[1]||"")+" – "+b.getAttribute("data-ev-t");S.appendChild(o)})}'
'function show(b){cur=b;document.getElementById("evr-t").textContent=b.getAttribute("data-ev-t");document.getElementById("evr-d").textContent=b.getAttribute("data-ev-d")+" · "+b.getAttribute("data-ev-n");'
          'build();var i=-1;L.forEach(function(c,j){if(key(c)===key(b))i=j});if(i<0){L.push(b);i=L.length-1;var o=document.createElement("option");o.value=i;o.textContent=key(b)+" · "+(b.getAttribute("data-ev-d").split(" · ")[1]||"")+" – "+b.getAttribute("data-ev-t");S.appendChild(o)}S.value=i;}'
          'function op(b){show(b);F.hidden=false;document.getElementById("evrOk").hidden=true;document.getElementById("evrE").style.display="none";M.hidden=false;document.body.classList.add("lp-on");'
          'setTimeout(function(){var p=F.querySelector("[name=name]");if(p&&innerWidth>760)p.focus()},80);try{if(window.gtag)gtag("event","event_reg_open",{event_label:b.getAttribute("data-ev-d")})}catch(e){}}'
          'function cl(){M.hidden=true;document.body.classList.remove("lp-on")}'
          'S.addEventListener("change",function(){var b=L&&L[+S.value];if(b)show(b)});'
          'document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-evreg]");if(b){e.preventDefault();op(b);return}if(e.target===M||(e.target.closest&&e.target.closest(".evrx")))cl()});'
          'document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!M.hidden)cl()});'
          'F.addEventListener("keydown",function(e){if(e.key==="Enter"&&e.target.tagName==="INPUT"){e.preventDefault();go()}});document.getElementById("evrBtn").addEventListener("click",go);function go(){var n=F.querySelector("[name=name]").value.trim(),p=F.querySelector("[name=phone]").value.replace(/[^0-9+]/g,""),k=F.querySelector("[name=n]").value,b=cur;'
          'if(!/^(\\+?84|0)\\d{8,10}$/.test(p)){document.getElementById("evrE").style.display="block";return}'
          'var ev=b.getAttribute("data-ev-d")+" – "+b.getAttribute("data-ev-t")+" ("+b.getAttribute("data-ev-n")+")",it="ĐĂNG KÝ SỰ KIỆN: "+ev+" · "+k+" · ' + ctx + '";'
          'var r="";try{if(window.hhcLead){r=hhcLead({name:n,phone:p,interest:it,su_kien:ev,so_nguoi:k});if(r==="dup")hhcLead({thong_bao:"Khách cũ đăng ký thêm sự kiện",name:n,phone:p,interest:it,su_kien:ev,so_nguoi:k})}}catch(x){}'
          'try{if(window.gtag)gtag("event","event_register",{event_label:ev})}catch(x){}'
          'F.hidden=true;document.getElementById("evrOkT").innerHTML="<b style=\\"font-size:16px;display:inline\\">"+x(b.getAttribute("data-ev-t"))+"</b><br>"+x(b.getAttribute("data-ev-d"))+" · "+x(k);document.getElementById("evrOk").hidden=false}'
          '})();</script>'
          '<p class="src" style="margin-top:12px">Lịch dự kiến theo kế hoạch triển khai dự án; thời gian, địa điểm chính xác gửi qua Zalo khi anh/chị đăng ký.</p>'
          '<script>(function(){var now=Date.now(),first=null;document.querySelectorAll(".evl li").forEach(function(li){var e=Date.parse(li.getAttribute("data-end")+"T23:59:59+07:00");'
          'if(e<now)li.classList.add("evpast");});var up=[].slice.call(document.querySelectorAll(".evl li:not(.evpast):not(.evrs)"));up.sort(function(a,b){return Date.parse(a.dataset.end)-Date.parse(b.dataset.end)});if(up[0])up[0].classList.add("evnext");'
          'var l=document.querySelector(".evl");if(l){[].slice.call(l.querySelectorAll("li.evpast")).forEach(function(x){l.appendChild(x)})}})();</script>'
          '</div></section>')
    return tl
    _old_ra_mat = ('<section class="sec sk" id="ra-mat"><div class="wrap"><div class="g2 skg">'
            '<div class="skl"><figure class="fg" style="margin:0"><img src="' + J + 'thu-moi-ra-mat-v2.webp" srcset="' + J + 'thu-moi-ra-mat-v2-900.webp 900w, ' + J + 'thu-moi-ra-mat-v2.webp 1414w" sizes="(max-width: 760px) 100vw, 520px" width="1414" height="2000" alt="Thư mời sự kiện ra mắt Sun Saphia Residence: Chạm nhịp Ánh Dương – Bừng sáng vị thế, 9:00 Chủ nhật 01/11/2026, khách sạn Hilton Đà Nẵng" loading="lazy" decoding="async"><span class="skshine" aria-hidden="true" style="-webkit-mask-image:url(' + RAW + 'a67ff434a5ee2000ba927f6e90c1ec4f296386bb/landing/sun-saphia/v4/img/thu-moi-chu-mask.png);mask-image:url(' + RAW + 'a67ff434a5ee2000ba927f6e90c1ec4f296386bb/landing/sun-saphia/v4/img/thu-moi-chu-mask.png)"></span><img class="sknote l" src="' + J + 'thu-moi-not-l.png" alt="" aria-hidden="true"><img class="sknote r" src="' + J + 'thu-moi-not-r.png" alt="" aria-hidden="true"><span class="skshine skkm" aria-hidden="true" style="-webkit-mask-image:url(' + J + 'thu-moi-kinh-moi-mask.png);mask-image:url(' + J + 'thu-moi-kinh-moi-mask.png)"></span><span class="skline" aria-hidden="true"></span><span class="skthap" aria-hidden="true" style="-webkit-mask-image:url(' + RAW + 'e5fbf11956e7c6e6c5424c632b10d52d3cdb3deb/landing/sun-saphia/v4/img/thu-moi-thap-mask.png);mask-image:url(' + RAW + 'e5fbf11956e7c6e6c5424c632b10d52d3cdb3deb/landing/sun-saphia/v4/img/thu-moi-thap-mask.png)"></span></figure>'
            '<div class="skcd"><b class="skcdt">⏳ Còn lại tới giờ khai mạc</b><div class="skcdb"><div><b data-k="d">--</b><small>ngày</small></div><div><b data-k="h">--</b><small>giờ</small></div><div><b data-k="m">--</b><small>phút</small></div><div><b data-k="s">--</b><small>giây</small></div></div>'
            '<p>Thư mời có số lượng – đăng ký sớm để đại lý giữ chỗ ngồi và phiếu bốc thăm cho anh/chị.</p>'
            '<button type="button" class="btn sm" data-pop data-interest="' + ctx + ' – giữ chỗ sự kiện 01/11 (thẻ đếm ngược)">Giữ chỗ ngay</button></div></div>'
            '<div><span class="ey">Thư mời sự kiện ra mắt</span><h2 class="dp skh">Chạm nhịp Ánh Dương – <b>Bừng sáng vị thế</b></h2>'
            '<ul class="skc"><li>✨ Chạm vào đường cong Apsara để thấy di sản thức giấc.</li><li>🌊 Chạm vào nhịp sóng để cảm nhận chất Wellness thuần khiết.</li><li>☀️ Chạm vào ánh dương bình minh để bắt đầu hành trình thịnh vượng.</li></ul>'
            '<div class="ski"><div><small>Thời gian</small><b>09:00 · Chủ nhật 01.11.2026</b></div><div><small>Địa điểm</small><b>Khách sạn Hilton Đà Nẵng</b><span>50 Bạch Đằng, Hải Châu, Đà Nẵng</span></div></div>'
            '<ol class="ska">' + ''.join('<li><time>%s</time><span>%s</span></li>' % a for a in AG) + '</ol>'
            '<div class="skq"><div class="skqh">🎁 Quà bốc thăm may mắn <small>dành cho khách tham dự sự kiện</small></div>'
            '<div class="skqb"><img src="' + RAW + 'b97cef25e05d05734507977415c36e5bf33a7021/landing/sun-saphia/v4/img/qua-boc-tham-su-kien.webp" width="450" height="325" alt="Quà bốc thăm may mắn sự kiện ra mắt Sun Saphia: loa Marshall Kilburn III, máy massage cổ vai gáy Philips PPM3306, tai nghe Sony WH-CH520" loading="lazy" decoding="async">'
            '<ul><li><span>🥇 Giải nhất</span><b>Loa Bluetooth Marshall Kilburn III</b></li><li><span>🥈 Giải nhì</span><b>Máy massage cổ vai gáy Philips PPM3306</b></li><li><span>🥉 Giải ba</span><b>Tai nghe Bluetooth Sony WH-CH520</b></li></ul></div>'
            '<p>Bốc thăm lúc 11:15 – có mặt tại hội trường để nhận quà.</p></div>'
            '<div class="hcta"><button type="button" class="btn" data-pop data-interest="' + ctx + ' – đăng ký tham dự sự kiện ra mắt 01/11">Đăng ký nhận thư mời</button>'
            '<a class="btn ghost2" href="https://www.google.com/maps/search/?api=1&amp;query=Hilton+Da+Nang+50+Bach+Dang" target="_blank" rel="noopener">📍 Chỉ đường tới Hilton</a></div>'
            '<p class="src" style="margin-top:10px">Chương trình theo thư mời của Sun Property. Số lượng thư mời có hạn – đăng ký để đại lý giữ chỗ cho Anh/Chị.</p></div>'
            '</div></div><script>(function(){var T=Date.parse("2026-11-01T09:00:00+07:00");function z(n){return(n<10?"0":"")+n}function t(){var d=Math.max(0,T-Date.now())/1e3;document.querySelectorAll(".skcd").forEach(function(e){var u={d:Math.floor(d/86400),h:Math.floor(d%86400/3600),m:Math.floor(d%3600/60),s:Math.floor(d%60)};for(var k in u){var b=e.querySelector("[data-k="+k+"]");if(b)b.textContent=k=="d"?u[k]:z(u[k])}if(d<=0){var x=e.querySelector(".skcdt");if(x)x.textContent="🎉 Sự kiện đang diễn ra tại Hilton Đà Nẵng"}})}t();setInterval(t,1000)})();</script><script>(function(){if(Date.now()>Date.parse("2026-11-01T12:00:00+07:00")){var e=document.getElementById("ra-mat");if(e)e.style.display="none"}})();</script></section>')

def thu_vien(ctx='ADS'):
    """Thư viện ảnh phối cảnh mới của chủ đầu tư (23/11): tab theo nhóm, ảnh lớn + dải ảnh nhỏ, bấm phóng to."""
    I = RAW + '1e2febd69da760081eb0070d09e3324d46f78e8c/landing/sun-saphia/v4/img/'
    G = [('pool', '🏊 Hồ bơi', 'Hồ bơi tràn nhìn biển, khu tắm khoáng và ghế nằm thư giãn', [
            ('tv-pool-1', 'Hồ bơi tràn bờ dưới chân tòa tháp, nhìn ra biển'), ('tv-pool-2', 'Hồ bơi bao quanh hàng cột ốp đá, cây xanh nhiệt đới'),
            ('tv-pool-3', 'Bể sục tròn nhìn ra biển'), ('tv-pool-4', 'Khu ghế nằm có mái che bên hồ bơi'), ('tv-pool-5', 'Hồ bơi khu có mái che, ghế nằm dọc tường hoa văn')]),
         ('gym', '💪 Gym &amp; Yoga', 'Phòng gym máy hiện đại, phòng yoga mở ra vườn, sảnh lounge', [
            ('tv-gym-1', 'Phòng gym với máy chạy, xe đạp, vách kính nhìn ra cây xanh'), ('tv-gym-2', 'Khu tập tạ và máy đa năng'),
            ('tv-yoga-1', 'Phòng yoga mở ra sân vườn'), ('tv-yoga-2', 'Phòng yoga sàn gỗ, ánh sáng tự nhiên'), ('tv-gym-3', 'Sảnh lounge khu gym &amp; yoga')]),
         ('kid', '🧸 Kid Club', 'Khu vui chơi cho trẻ: cầu trượt, hồ bóng, góc đọc sách', [
            ('tv-kid-1', 'Kid Club với cầu trượt ống và thú nhún'), ('tv-kid-2', 'Bàn học vẽ và kệ đồ chơi'), ('tv-kid-3', 'Góc đọc sách cho bé'), ('tv-kid-4', 'Khu vận động trong nhà')]),
         ('sanh', '🏛️ Sảnh &amp; hành lang', 'Sảnh đón tông đỏ đất, hoa văn Chăm Pa, hành lang và sảnh thang máy', [
            ('tv-sanh-1', 'Sảnh đón cư dân với quầy lễ tân và vòm tường SAPHIA'), ('tv-sanh-2', 'Sảnh lễ tân nhìn về khu chờ'),
            ('tv-sanh-3', 'Khu chờ ở sảnh tầng'), ('tv-sanh-4', 'Sảnh thang máy ốp đồng và gỗ'), ('tv-sanh-5', 'Hành lang lát gạch hoa văn')]),
         ('view', '🌅 View từ căn', 'Phối cảnh tầm nhìn từ phòng khách, ban công, phòng ngủ ở các tầng', [
            ('tv-view-10', 'Tầng 10 · ban công nhìn biển lúc bình minh'), ('tv-view-5', 'Tầng 5 · phòng khách nhìn biển lúc bình minh'),
            ('tv-view-20', 'Tầng 20 · ban công nhìn Ngũ Hành Sơn và sông Cổ Cò'), ('tv-view-25', 'Tầng 25 · phòng ngủ nhìn về sông và Sunneva Island')]),
         ('tt', '🏙️ Toàn cảnh', 'Tòa tháp 30 tầng bên công viên ven biển Sơn Thủy', [
            ('tv-tt-1', 'Toàn cảnh tòa tháp, công viên và biển lúc hoàng hôn'), ('tv-tt-2', 'Tòa tháp bên trục đường biển, bãi biển trải dài phía trước'),
            ('tv-tt-3', 'Tòa tháp nhìn từ phía công viên ven biển'), ('tv-tt-4', 'Tòa tháp nhìn về phía thành phố'), ('tv-tt-5', 'Khối đế và lối vào tòa nhà')])]
    tabs = ''.join('<button type="button" role="tab" data-tv="%s"%s>%s</button>' % (k, ' class="on" aria-selected="true"' if i == 0 else ' aria-selected="false"', n) for i, (k, n, _, _) in enumerate(G))
    pans = ''
    for i, (k, n, d, L) in enumerate(G):
        f0 = L[0]
        thumbs = ''.join('<button type="button" class="tvt%s" data-src="%s%s.webp" data-cap="%s" aria-label="%s"><img src="%s%s-720.webp" width="720" height="480" loading="lazy" decoding="async" alt=""></button>'
                         % (' on' if j == 0 else '', I, f, c, c, I, f) for j, (f, c) in enumerate(L))
        pans += ('<div class="tvp%s" data-tp="%s" role="tabpanel"><figure class="tvm" tabindex="0" role="button" aria-label="Phóng to ảnh"><img src="%s%s.webp" srcset="%s%s-720.webp 720w, %s%s.webp 1600w" sizes="(max-width: 760px) 100vw, 1100px" width="1600" height="1067" loading="lazy" decoding="async" alt="%s – Sun Saphia Residence (ảnh minh họa chủ đầu tư)">'
                 '<figcaption><b>%s</b><span>%s</span></figcaption><i class="tvz">🔍 Phóng to</i></figure><div class="tvs">%s</div><p class="tvd">%s</p></div>') % (
            '' if i == 0 else ' off', k, I, f0[0], I, f0[0], I, f0[0], f0[1], n.split(' ', 1)[1], f0[1], thumbs, d)
    css = ('<style>.tv{max-width:1100px;margin:0 auto}.tvb{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 12px;scrollbar-width:none}.tvb::-webkit-scrollbar{display:none}'
           '.tvb button{flex:0 0 auto;border:1.5px solid #D7E9F5;background:#fff;color:#134A8E;font:700 14.5px "Be Vietnam Pro",Arial,sans-serif;padding:9px 15px;border-radius:999px;cursor:pointer;white-space:nowrap}'
           '.tvb button.on{background:linear-gradient(135deg,#1F6FB8,#134A8E);border-color:#134A8E;color:#fff;box-shadow:0 8px 18px -10px rgba(19,74,142,.8)}'
           '.tvp.off{display:none}.tvm{position:relative;margin:0;border-radius:22px;overflow:hidden;cursor:zoom-in;box-shadow:0 24px 50px -28px rgba(19,74,142,.6);background:#EAF3F9}'
           '.tvm img{display:block;width:100%;aspect-ratio:3/2;object-fit:cover;transition:opacity .25s}'
           '.tvm figcaption{position:absolute;left:0;right:0;bottom:0;padding:40px 20px 16px;color:#fff;background:linear-gradient(transparent,rgba(8,30,60,.78));text-align:left}'
           '.tvm figcaption b{display:inline-block;background:rgba(238,123,30,.95);font-size:12px;letter-spacing:.06em;text-transform:uppercase;padding:4px 10px;border-radius:999px;margin-bottom:6px}.tvm figcaption span{display:block;font-size:17px;font-weight:700}'
           '.tvz{position:absolute;right:12px;top:12px;font-style:normal;background:rgba(8,30,60,.6);color:#fff;font-size:12.5px;font-weight:700;padding:5px 11px;border-radius:999px}'
           '.tvs{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:10px;margin-top:10px}.tvt{border:0;padding:0;border-radius:12px;overflow:hidden;cursor:pointer;opacity:.62;outline:3px solid transparent;outline-offset:-3px;transition:opacity .2s}'
           '.tvt img{display:block;width:100%;aspect-ratio:3/2;object-fit:cover}.tvt.on,.tvt:hover{opacity:1}.tvt.on{outline-color:#EE7B1E}'
           '.tvd{margin:10px 0 0;color:#557585;font-size:14px;text-align:left!important}'
           '.tvlb{position:fixed;inset:0;z-index:2147483000;background:rgba(5,15,28,.93);display:flex;align-items:center;justify-content:center;padding:12px;cursor:zoom-out}.tvlb img{max-width:100%;max-height:92vh;object-fit:contain;border-radius:8px}.tvlb b{position:absolute;top:8px;right:16px;color:#fff;font-size:36px}'
           '@media(max-width:760px){.tvs{display:flex;overflow-x:auto;scrollbar-width:none}.tvs::-webkit-scrollbar{display:none}.tvt{flex:0 0 30%}.tvm{border-radius:16px}.tvm figcaption span{font-size:15px}}</style>')
    js = ('<script>(function(){var r=document.currentScript.previousElementSibling;'
          'r.addEventListener("click",function(e){var t=e.target.closest("[data-tv]");if(t){r.querySelectorAll("[data-tv]").forEach(function(b){var on=b===t;b.classList.toggle("on",on);b.setAttribute("aria-selected",on)});'
          'r.querySelectorAll("[data-tp]").forEach(function(p){p.classList.toggle("off",p.getAttribute("data-tp")!==t.getAttribute("data-tv"))});try{gtag("event","thu_vien_tab",{event_label:t.getAttribute("data-tv")})}catch(x){}return}'
          'var h=e.target.closest(".tvt");if(h){var p=h.closest(".tvp"),m=p.querySelector(".tvm img");p.querySelectorAll(".tvt").forEach(function(b){b.classList.toggle("on",b===h)});'
          'm.src=h.getAttribute("data-src");m.removeAttribute("srcset");p.querySelector(".tvm figcaption span").innerHTML=h.getAttribute("data-cap");return}'
          'var f=e.target.closest(".tvm");if(f){var d=document.createElement("div");d.className="tvlb";d.innerHTML="<b>×</b><img alt=\\"\\" src=\\""+f.querySelector("img").currentSrc+"\\">";d.onclick=function(){d.remove()};document.body.appendChild(d)}});'
          'r.addEventListener("keydown",function(e){var f=e.target.closest&&e.target.closest(".tvm");if(f&&(e.key==="Enter"||e.key===" ")){e.preventDefault();f.click()}})})();</script>')
    return (css + '<div class="tv"><div class="tvb" role="tablist">' + tabs + '</div>' + pans + '</div>' + js +
            '<p class="src" style="margin-top:10px">Ảnh minh họa phối cảnh do chủ đầu tư công bố (cập nhật 23/11/2026). Thiết kế thực tế theo hồ sơ dự án.</p>'
            '<p style="text-align:center;margin-top:14px"><button type="button" class="btn" data-pop data-interest="' + ctx + ' – xem tiện ích, nhận bộ ảnh phối cảnh">Nhận trọn bộ ảnh &amp; video dự án</button></p>')

def vitri_dark(sid='vi-tri', ctx='ADS'):
    I = RAW + '3c076ddb411cdc4df18a30f1fd09bd98b60ff86a/landing/sun-saphia/v4/img/'
    T = [('5\'', 'đi bộ', 'Biển Sơn Thủy (~300 m)'), ('3\'', 'phút', 'Chuỗi resort 5 sao ven biển'),
         ('5\'', 'phút', 'Phố du lịch An Thượng'), ('5\'', 'phút', 'Danh thắng Ngũ Hành Sơn'),
         ('6\'', 'đi bộ', 'Ga LRT 09 (quy hoạch, ~500 m)'), ('15\'', 'phút', 'Cầu Rồng · cầu Trần Thị Lý'),
         ('15\'', 'phút', 'Sân bay quốc tế Đà Nẵng'), ('30\'', 'phút', 'Phố cổ Hội An')]
    cards = ''.join('<div><b>%s<small>%s</small></b><span>%s</span></div>' % t for t in T)
    return ('<section class="sec nv vtd" id="%s"><div class="wrap"><div class="g2 vtd2">'
            '<div><span class="ey">Vị trí dự án</span><h2 class="dp vth">Vị trí Sun Saphia – <b>mặt biển Ngũ Hành Sơn</b></h2>'
            '<p class="just">Sun Saphia Residence nằm tại giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, phường Ngũ Hành Sơn, ngay trên trục biển Mỹ Khê – Sơn Thủy. '
            'Một hướng về trung tâm, cầu Rồng và bán đảo Sơn Trà; một hướng về Ngũ Hành Sơn và phố cổ Hội An. Phía trước là công viên bãi tắm quy hoạch khoảng <b>2,45 ha</b>, trục biển đang mở rộng <b>2.633 tỷ</b>.</p>'
            '<div class="tmg">' + cards + '</div>'
            '<p class="src" style="margin-top:12px">Thời gian ước tính đi ô tô (trừ mục ghi đi bộ), tùy giờ cao điểm.</p>'
            '<button type="button" class="btn sm" data-pop data-interest="%s – đặt lịch xem vị trí qua video">Đặt lịch xem vị trí qua video</button></div>'
            '<div class="vtr"><figure class="fg" style="margin:0"><img src="' + I + 'thap-bien-hoang-hon-2.webp" width="1280" height="720" alt="Phối cảnh Sun Saphia Residence 30 tầng bên biển Mỹ Khê – Sơn Thủy, Ngũ Hành Sơn, Đà Nẵng" loading="lazy" decoding="async"></figure>'
            '<div class="gmap"><iframe src="https://maps.google.com/maps?q=16.021300,108.257659&amp;z=16&amp;hl=vi&amp;output=embed" title="Bản đồ Google vị trí Sun Saphia Residence" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>'
            '<a class="gml" href="https://www.google.com/maps/search/?api=1&amp;query=16.021300,108.257659" target="_blank" rel="noopener">📍 Mở trong Google Maps</a></div></div>'
            '</div></div></section>') % (sid, ctx)

ADS_TOC = [('su-kien', 'Sự kiện'), ('tong-quan', 'Tổng quan'), ('vi-tri', 'Vị trí'), ('tien-ich', 'Tiện ích'), ('mat-bang', 'Mặt bằng'), ('loai-can', 'Loại căn'),
           ('tai-chinh', 'Chính sách')]   # theo đúng thứ tự bố cục trang Ads

def tim_can(ctx='ADS'):
    Q = [('muc', 'Anh/chị mua để làm gì?', False, [('o', '🏖 Để ở / nghỉ dưỡng gia đình'), ('ngan', '🧳 Cho thuê ngắn hạn (theo đêm)'), ('dai', '📅 Cho thuê dài hạn (theo tháng)'), ('tg', '📈 Đầu tư chờ tăng giá'), ('san', '🏢 Mua nhiều căn / cả 1 sàn')]),
         ('nguoi', 'Thường có mấy người cùng ở / cùng đi?', False, [('1', '👤 1–2 người'), ('3', '👨‍👩‍👧 3–4 người'), ('5', '👨‍👩‍👧‍👦 5 người trở lên')]),
         ('von', 'Tài chính anh/chị dự tính thế nào?', False, [('it', '🔑 Có sẵn khoảng 500–900 triệu, còn lại vay'), ('2', '💰 Khoảng 2–3 tỷ'), ('4', '💰💰 Khoảng 3–5 tỷ'), ('6', '💎 Trên 5 tỷ')]),
         ('uu', 'Điều gì làm anh/chị “ưng” nhất? (chọn nhiều)', True, [('bien', '🌊 Mở cửa thấy biển'), ('cao', '🏙 Tầng cao, nhìn xa'), ('vuon', '🌿 Ban công / sân vườn rộng'), ('goc', '📐 Căn góc, 2 mặt thoáng'), ('gia', '🏷 Giá mềm nhất')])]
    qs = ''
    for i, (k, t, multi, opts) in enumerate(Q):
        qs += ('<div class="tq%s" data-q="%s" data-m="%d"><p class="tqn">Câu %d/4</p><h3>%s</h3><div class="tqo">%s</div>%s</div>') % (
            '' if i == 0 else ' off', k, 1 if multi else 0, i + 1, t,
            ''.join('<button type="button" data-v="%s">%s</button>' % o for o in opts),
            '<button type="button" class="btn sm tqnext">Xem phương án của tôi →</button>' if multi else '')
    js = r'''<script>(function(){var R=document.getElementById("timcan");if(!R)return;var A={uu:[]},
L={muc:{o:"Để ở/nghỉ dưỡng",ngan:"Cho thuê ngắn hạn",dai:"Cho thuê dài hạn",tg:"Đầu tư tăng giá",san:"Mua nhiều căn/1 sàn"},nguoi:{"1":"1–2 người","3":"3–4 người","5":"5+ người"},von:{it:"vốn sẵn 500–900tr, còn lại vay","2":"2–3 tỷ","4":"3–5 tỷ","6":"trên 5 tỷ"},uu:{bien:"view biển",cao:"tầng cao",vuon:"ban công/sân vườn",goc:"căn góc",gia:"giá mềm"}},
FUN={o:"Chuẩn gu nghỉ dưỡng – sáng mở cửa là gió biển 🌊",ngan:"Khách du lịch Đà Nẵng mê căn nhìn biển lắm ạ 🧳",dai:"Thu nhập đều tay mỗi tháng, nghe đã thấy yên tâm 📅",tg:"Mặt biển Sun Group – hàng hiếm, đúng gu nhà đầu tư 📈",san:"Ồ, gặp nhà đầu tư lớn rồi 😄","1":"Gọn nhẹ, tự do – chọn căn dễ lắm ạ","3":"Gia đình nhỏ ấm áp – cần thêm 1 góc riêng","5":"Cả nhà cùng ra biển, vui phải biết 🎉",it:"Vốn vừa phải vẫn vào được – vì chỉ cần ~25% đến nhận nhà 😉","2":"Vừa đẹp tầm Studio – 1BR+ ạ","4":"Tầm này chọn căn thoải mái rồi ạ","6":"Tầm này chọn căn đẹp nhất tòa được luôn ✨"},
D={st:{t:"Studio",a:"30–31 m² (Studio góc 40 m²)",p:1.8,l:18,s:30},br1:{t:"1BR+ – 1 phòng ngủ + phòng đa năng",a:"49–51 m² (tầng 30 có dòng 1BR 63–74 m²)",p:3,l:24,s:42},br2:{t:"2BR – 2 phòng ngủ",a:"60–70 m² (tầng 30 có căn 83,97 m²)",p:3.8,l:35,s:0},san:{t:"Cả 1 sàn (28 căn) hoặc nhóm Studio",a:"Tầng điển hình ~1.115 m² · có chiết khấu khi mua nhiều căn",p:78,l:610,s:0}};
function f(x){return x>=1?(Math.round(x*100)/100).toString().replace(".",",")+" tỷ":Math.round(x*1000)+" triệu"}function tr(x){return x>=1000?f(x/1000):Math.round(x)+" tr"}
var qs=[].slice.call(R.querySelectorAll(".tq")),bar=R.querySelector(".tqbar i"),fun=R.querySelector(".tqfun");function show(i){qs.forEach(function(q,j){q.classList.toggle("off",j!==i)});bar.style.width=(i/qs.length*100)+"%"}
function say(v){if(!FUN[v])return;fun.textContent=FUN[v];fun.classList.remove("on");void fun.offsetWidth;fun.classList.add("on")}
R.addEventListener("click",function(e){var b=e.target.closest("button");if(!b)return;
if(b.hasAttribute("data-ask")){var q=b.getAttribute("data-ask");try{if(window.gtag)gtag("event","tim_can_hoi",{event_label:q})}catch(x){}if(window.hhcAsk)window.hhcAsk(q);else location.href="https://zalo.me/0904567009";return}
if(b.classList.contains("tqre")){A={uu:[]};R.querySelectorAll(".tqo button.on").forEach(function(x){x.classList.remove("on")});R.querySelector(".tqr").classList.add("off");fun.classList.remove("on");show(0);return}
var q=b.closest(".tq");if(!q)return;var i=qs.indexOf(q),k=q.getAttribute("data-q");
if(b.classList.contains("tqnext")){res();return}
if(q.getAttribute("data-m")==="1"){b.classList.toggle("on");var v=b.getAttribute("data-v"),p=A.uu.indexOf(v);if(p<0)A.uu.push(v);else A.uu.splice(p,1);return}
q.querySelectorAll("button").forEach(function(x){x.classList.toggle("on",x===b)});A[k]=b.getAttribute("data-v");say(A[k]);setTimeout(function(){show(i+1)},450)});
function has(x){return A.uu.indexOf(x)>=0}
function li(a){return a.map(function(x){return"<li>"+x+"</li>"}).join("")}
function res(){var k,why=[],tip=[],ask=[];
if(A.muc==="san")k="san";else if(A.nguoi==="5"||A.von==="6")k="br2";else if(A.nguoi==="3"||A.von==="4")k="br1";else k="st";
var d=D[k],P=d.p,c25=P*.25,c70=P*.7,c5=P*.05,yl=d.l*12,ys=d.s*12;
if(k==="san"){why.push("Mua cả sàn được chiết khấu, vận hành như 1 khách sạn mini ngay mặt biển");why.push("Không phải xin phép xây, không lo giá vật liệu leo thang");}
else if(k==="br2")why.push("Đủ phòng cho cả nhà, có phòng khách riêng để quây quần");else if(k==="br1")why.push("Vừa ở gia đình nhỏ, vừa dễ cho thuê – phòng đa năng làm phòng làm việc / phòng trẻ");else why.push("Vốn vào nhẹ nhất, dễ cho thuê nhất – khách du lịch chuộng Studio");
if(A.muc==="ngan")why.push("Khách du lịch thích căn nhìn biển, giá đêm Studio dự kiến 2,2–2,9 tr");if(A.muc==="dai")why.push("Thuê theo tháng ổn định, ít công quản lý");if(A.muc==="o")why.push("Mở cửa là biển, ~300 m ra bãi tắm Sơn Thủy");if(A.muc==="tg")why.push("Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng – quỹ căn có hạn");if(A.von==="it")why.push("Chỉ ~25% đến nhận nhà – vay 70% được hỗ trợ lãi suất tới 24 tháng");
if(has("vuon"))tip.push("Tầng 2–3: Studio ban công 53,71 m², 2BR ban công tới 84,29 m²");if(has("cao"))tip.push("Tầng 20–30: tầng 30 chỉ 16 căn, căn rộng nhất tòa");if(has("goc"))tip.push("Căn góc bo tròn 2 mặt thoáng (vị trí 03, 03A, 11, 18, 19, 20)");if(has("bien"))tip.push("Dãy căn mặt trước nhìn thẳng biển Mỹ Khê – Sơn Thủy");if(has("gia"))tip.push("Tầng thấp: mỗi tầng thấp hơn giá giảm ~10–30 triệu, vẫn gần biển");if(!tip.length)tip.push("Dãy căn mặt trước nhìn biển – nhóm được hỏi nhiều nhất");
var m='<div class="tqm"><div><small>Giá dự kiến</small><b>'+"~"+f(P)+'</b><em>'+(k==="st"?"tầng thấp chỉ từ ~1,8 tỷ":k==="br1"?"ước tính chỉ từ ~3 tỷ":k==="br2"?"ước tính chỉ từ ~3,8 tỷ":"ước tính ~70 tr/m²")+'</em></div>'+
'<div class="hl"><small>Đến nhận nhà chỉ trả</small><b>~'+f(c25)+'</b><em>25% giá căn</em></div>'+
'<div><small>Vay ngân hàng 70%</small><b>~'+f(c70)+'</b><em>hỗ trợ lãi suất lên tới 24 tháng</em></div>'+
'<div><small>Cho thuê dự kiến</small><b>'+tr(d.l)+'<i>/tháng</i></b><em>'+(k==="san"?"thuê dài hạn cả sàn · ~"+tr(yl)+"/năm":"dài hạn · ~"+tr(yl)+"/năm"+(d.s?" · ngắn hạn ~"+tr(d.s)+"/tháng":""))+'</em></div></div>';
var y=Math.round(yl/(P*1000)*1000)/10;
var note='<p class="tqnote">💡 <b>Đọc nhanh bài toán:</b> bỏ ra khoảng <b>'+f(c25)+'</b> trong suốt thời gian xây, khoản vay 70% được <b>hỗ trợ lãi suất lên tới 24 tháng</b>. Khi nhận nhà, tiền thuê dài hạn dự kiến ~<b>'+String(y).replace(".",",")+'%/năm</b> trên giá căn (trước chi phí). Nhận sổ đóng thêm 5% (~'+f(c5)+').'+(k!=="san"?' Căn hộ mặt biển Đà Nẵng đang bán: Studio <b>5–6 tỷ</b>, 1PN <b>7–9 tỷ</b>, 2PN <b>12–20 tỷ</b> – ở đây Studio dự kiến chỉ từ khoảng 1,8 tỷ.':' So với khách sạn rao bán gần biển 65–89 tỷ nhưng nằm đường sau.')+'</p>';
ask.push("Sau nhận nhà, tiền thuê có đủ trả góp không?");
if(k==="san")ask.push("Mua 1 sàn được chiết khấu bao nhiêu?");else if(has("goc")||has("cao"))ask.push("Căn góc nhìn được những hướng nào?");else ask.push("Căn nào view biển đẹp nhất?");
ask.push(A.muc==="ngan"||A.muc==="dai"?"Khách thuê ở đây chủ yếu là ai?":"Vì sao giá thấp hơn dự án bên cạnh?");ask.push("Chính sách bán hàng hiện tại thế nào?");
var r=R.querySelector(".tqr");r.querySelector(".tqt").textContent=d.t;r.querySelector(".tqa").textContent=d.a;r.querySelector(".tqw").innerHTML=li(why);r.querySelector(".tqp").innerHTML=li(tip);
r.querySelector(".tqmw").innerHTML=m+note;r.querySelector(".tqask").innerHTML=ask.map(function(x){return'<button type="button" data-ask="'+x+'">'+x+'</button>'}).join("");
var sum="Phương án: "+d.t+" · "+(L.muc[A.muc]||"")+" · "+(L.nguoi[A.nguoi]||"")+" · "+(L.von[A.von]||"")+(A.uu.length?" · ưu tiên "+A.uu.map(function(x){return L.uu[x]}).join(", "):"")+" · giá dự kiến "+f(P)+", 25% ~"+f(c25);r.querySelector("textarea").value=sum;
qs.forEach(function(q){q.classList.add("off")});fun.classList.remove("on");bar.style.width="100%";r.classList.remove("off");try{if(window.gtag)gtag("event","tim_can",{event_label:d.t})}catch(x){}r.scrollIntoView({behavior:"smooth",block:"start"})}})();</script>'''
    return ('<section class="sec tcn" id="tim-can"><div class="wrap"><div class="sh"><span class="ey">Thử nhanh 30 giây · 4 câu</span><h2 class="dp">Căn nào <b>hợp với anh/chị?</b></h2>'
            '<p class="tqsub">Chọn vài ý thôi – em gợi ý loại căn và tính luôn bài toán tiền cho mình, nhẹ nhàng dễ hiểu 😊</p></div>'
            '<div class="tqw0" id="timcan"><div class="tqbar"><i></i></div><p class="tqfun" aria-live="polite"></p>' + qs +
            '<div class="tqr off"><span class="tqk">🎯 Phương án hợp với anh/chị</span><h3 class="tqt"></h3><p class="tqa"></p>'
            '<div class="tqg"><div><b>Vì sao hợp</b><ul class="ck tqw"></ul></div><div><b>Gợi ý tầng / vị trí căn</b><ul class="ck tqp"></ul></div></div>'
            '<h4 class="tqh">Bài toán tiền <span>(dự kiến)</span></h4><div class="tqmw"></div>'
            '<div class="tqq"><b>Anh/chị có đang thắc mắc… 👀</b><div class="tqask"></div></div>'
            '<div class="tqz"><p><b>Muốn bảng tính chi tiết đúng căn này?</b> Chuyên viên gửi qua Zalo: căn còn trống, giá từng căn khi công bố, lịch thanh toán và bảng dòng tiền cho thuê.</p>'
            '<form class="hm-form tqf" data-form="' + ctx + ' – test tìm căn"><textarea name="nhu_cau" hidden></textarea>'
            '<input name="name" type="text" placeholder="Anh/chị tên gì ạ?" autocomplete="name"><input name="phone" type="tel" inputmode="tel" placeholder="Số Zalo 09xx xxx xxx" required autocomplete="tel">'
            '<button class="btn" type="submit">Gửi phương án qua Zalo cho tôi</button></form>'
            '<p class="tqzl">Hoặc <a href="https://zalo.me/0904567009" target="_blank" rel="noopener">nhắn Zalo 0904 567 009</a> · miễn phí · số liệu dự kiến, giá chính thức theo chủ đầu tư</p></div>'
            '<button type="button" class="tqre">↺ Làm lại</button></div></div></div>' + js + '</section>')


def tai_chinh(ctx='ADS'):
    return ('<section class="sec nv tcx" id="tai-chinh"><div class="wrap">'
            '<div class="sh"><span class="ey">Giá &amp; thanh toán dự kiến</span><h2 class="dp">Chỉ từ <b>1,8 tỷ</b> – thanh toán <b>25%</b> đến khi nhận nhà</h2></div>'
            '<div class="tcg"><div class="tcc"><span>Giá dự kiến</span><b>Từ 1,8 tỷ</b><em class="dk">dự kiến</em><p>Giá tham khảo từ chủ đầu tư: Studio tầng 15 <strong>2,1–2,9 tỷ</strong> (giá theo phương án thanh toán 25% + vay), tầng thấp hơn giảm ~10–30 triệu/tầng · chưa VAT · giá chính thức công bố khi mở bán</p></div>'
            '<div class="tcc hot"><span>Đến khi nhận nhà (11/2028)</span><b>~<i id="tcbig">450 triệu</i></b><em class="dk">dự kiến</em><p><strong>Chỉ 25% giá căn</strong> · thanh toán dần theo tiến độ ~2 năm</p></div>'
            '<div class="tcc"><span>Vay ngân hàng 70%</span><b>Hỗ trợ lãi suất</b><p><strong>Lên tới 24 tháng</strong> · miễn phí trả nợ trước hạn · <strong>5%</strong> khi nhận sổ</p></div></div>'
            '<ol class="tcs"><li><b>Từ nay → 11/2028</b><span>Chỉ thanh toán dần <strong>25%</strong> theo tiến độ</span></li><li><b>Khoản vay 70%</b><span>Chủ đầu tư <strong>hỗ trợ lãi suất lên tới 24 tháng</strong></span></li><li><b>Trước khi nhận nhà</b><span>Muốn tất toán sớm: <strong>miễn phí trả nợ trước hạn</strong></span></li><li><b>Nhận nhà 11/2028</b><span>Bắt đầu trả góp ngân hàng, hoặc cho thuê lấy tiền thuê trả góp</span></li><li><b>Khi nhận sổ</b><span>Thanh toán <strong>5%</strong> còn lại</span></li></ol>'
            '<div class="tcal"><div class="tcl"><label for="tcv">Giá căn anh/chị quan tâm: <b id="tcvv">1,8 tỷ</b></label>'
            '<input type="range" id="tcv" min="1.8" max="6" step="0.1" value="1.8" aria-label="Giá căn (tỷ đồng)"></div>'
            '<div class="tcr"><div><small>25% đến khi nhận nhà</small><b id="tc25">450 triệu</b><em class="dk">dự kiến</em></div><div><small>Vay 70% – hỗ trợ lãi suất tới 24 tháng</small><b id="tc70">1,26 tỷ</b><em class="dk">dự kiến</em></div></div></div>'
            '<p class="src" style="margin-top:10px">Ước tính để anh/chị hình dung dòng tiền. Chính sách vay 70%, hỗ trợ lãi suất (lên tới 24 tháng) và miễn phí trả nợ trước hạn áp dụng theo thông báo của chủ đầu tư và ngân hàng; điều kiện chi tiết đại lý gửi khi anh/chị đăng ký.</p>'
            '<div class="rtw"><h3>Cho thuê <b>từ bao nhiêu?</b></h3><div class="rtg"><div class="rtc"><span class="rtt">Studio · 30–31 m²</span><div class="rtr"><small>Dài hạn (theo tháng)</small><b>~18 triệu<i>/tháng</i></b><span>≈ 216 triệu/năm</span></div><div class="rtr"><small>Ngắn hạn (theo đêm)</small><b>~30 triệu<i>/tháng</i></b><span>≈ 356 triệu/năm</span></div><em class="dk">dự kiến</em></div><div class="rtc"><span class="rtt">1BR+ · 50–51 m²</span><div class="rtr"><small>Dài hạn (theo tháng)</small><b>~24 triệu<i>/tháng</i></b><span>≈ 288 triệu/năm</span></div><div class="rtr"><small>Ngắn hạn (theo đêm)</small><b>~42 triệu<i>/tháng</i></b><span>≈ 505 triệu/năm</span></div><em class="dk">dự kiến</em></div><div class="rtc"><span class="rtt">2BR · 60–70 m²</span><div class="rtr"><small>Dài hạn (theo tháng)</small><b>~35 triệu<i>/tháng</i></b><span>≈ 420 triệu/năm</span></div><div class="rtr"><small>Ngắn hạn (theo đêm)</small><b class="ask">Theo mùa</b><span>nhận bảng tính riêng</span></div><em class="dk">dự kiến</em></div></div>'
            '<p class="src" style="margin-top:8px">Dài hạn: tham chiếu căn hộ Sun Group bên sông Hàn (The Panoma: Studio 18–20 tr, 1PN 24 tr, 2PN 35 tr/tháng). Ngắn hạn: giá đêm căn view biển Studio 2,2–2,9 tr, 1BR+ 3,3–3,7 tr (tài liệu Kick-off), giả định lấp đầy 60%, đã trừ ~35% chi phí vận hành.</p></div>'

            '<div class="hcta" style="justify-content:center"><button type="button" class="btn" data-pop data-interest="' + ctx + ' – nhận bảng giá &amp; lịch thanh toán 25%">Nhận bảng giá &amp; lịch thanh toán chi tiết</button></div>'
            '<script>(function(){var r=document.getElementById("tcv");if(!r)return;function f(x){return x>=1000?(x/1000).toFixed(2).replace(".",",").replace(/,?0+$/,"")+" tỷ":Math.round(x)+" triệu"}'
            'function u(){var v=parseFloat(r.value),q=v*1000*0.25;document.getElementById("tcvv").textContent=v.toFixed(1).replace(".",",")+" tỷ";document.getElementById("tc25").textContent=f(q);document.getElementById("tcbig").textContent=f(q);document.getElementById("tc70").textContent=f(v*1000*0.7)}'
            'r.addEventListener("input",u);u()})();</script>'
            '</div></section>')

def dau_tu_san(ctx='ADS'):
    no = ['Xin phép xây dựng, PCCC, kinh doanh lưu trú – thủ tục kéo dài nhiều năm', 'Ở xa, đi lại giám sát công trình khó khăn', 'Giá vật liệu, nhân công leo thang, dễ đội vốn', 'Vốn lớn bỏ ra một lần, đọng vốn trong lúc xây', 'Tự lo thương hiệu, tiện ích, tìm khách từ đầu']
    yes = ['Chủ đầu tư <b>bán nguyên sàn</b> (tầng điển hình 28 căn) hoặc <b>nhiều căn</b> – vận hành như khách sạn', 'Pháp lý dự án đã có, <b>công trình cấp I</b>, Sun Group xây và bàn giao 11/2028', 'Tận dụng <b>thương hiệu Sun Group</b>, hồ bơi, gym, khối đế thương mại có sẵn', 'Vị trí <b>mặt biển Mỹ Khê – Sơn Thủy</b>, ~300 m ra biển, khách du lịch quanh năm', '<b>Có chiết khấu khi mua nhiều căn</b>; vốn nhẹ ~25% đến khi nhận nhà, ngân hàng hỗ trợ vay']
    return ('<section class="sec dts" id="dau-tu"><div class="wrap">'
            '<div class="sh"><span class="ey">Dành cho nhà đầu tư</span><h2 class="dp">Muốn xây khách sạn? <b>Mua 1 sàn Sun Saphia</b> có thể nhanh hơn</h2></div>'
            '<p class="lead just" style="max-width:860px;margin:0 auto 18px;text-align:center">Thuê dài hạn có dòng tiền ổn định, thuê ngắn hạn cho doanh thu cao hơn theo mùa. Nếu anh/chị đang tính xây tòa căn hộ hay khách sạn để cho thuê, đây có thể là một lựa chọn gọn hơn.</p>'
            '<div class="dtg"><div class="dtc no"><h3>Tự xây tòa căn hộ / khách sạn</h3><ul>' + ''.join('<li>%s</li>' % x for x in no) + '</ul></div>'
            '<div class="dtc yes"><h3>Đầu tư 1 sàn hoặc nhiều căn Sun Saphia</h3><ul>' + ''.join('<li>%s</li>' % x for x in yes) + '</ul></div></div>'
            '<div class="dtb"><h3>Bài toán <b>1 sàn</b>: so với mua khách sạn gần biển</h3><div class="dtt"><table><thead><tr><th></th><th>Khách sạn rao bán gần biển Mỹ Khê</th><th>1 sàn Sun Saphia (tầng điển hình)</th></tr></thead><tbody><tr><th>Giá</th><td data-l="Khách sạn gần biển"><b>65–89 tỷ</b> cho lô 185–235 m² đường phía sau; lô lớn sát biển rao tới <b>165 tỷ</b></td><td data-l="1 sàn Sun Saphia"><b>~78 tỷ</b> dự kiến · chưa trừ chiết khấu mua sàn</td></tr><tr><th>Vốn đến khi nhận</th><td data-l="Khách sạn gần biển">Gần như toàn bộ ngay</td><td data-l="1 sàn Sun Saphia"><b>~19–20 tỷ</b> (25%) đến 11/2028; vay 70% được <b>hỗ trợ lãi suất lên tới 24 tháng</b></td></tr><tr><th>Quy mô</th><td data-l="Khách sạn gần biển">37–60 phòng khách sạn nhỏ, 10–12 tầng</td><td data-l="1 sàn Sun Saphia">28 căn hộ 30–70 m² (19 Studio, 4 1BR+, 5 2BR), ~1.115 m² thông thủy</td></tr><tr><th>Vị trí &amp; tầm nhìn</th><td data-l="Khách sạn gần biển">Dưới 150 tỷ đa phần ở <b>đường phía sau</b> (Hồ Nghinh, Lê Mạnh Trinh, Phạm Văn Đồng) – <b>không mặt biển</b>, view bị các tòa phía trước che</td><td data-l="1 sàn Sun Saphia"><b>Mặt tiền trục biển</b> Võ Nguyên Giáp, tòa 30 tầng – view biển, sông Hàn, Ngũ Hành Sơn thoáng; công viên 2,45 ha phía trước</td></tr><tr><th>Tiện ích & thương hiệu</th><td data-l="Khách sạn gần biển">Tự vận hành, ít tiện ích chung</td><td data-l="1 sàn Sun Saphia">Thương hiệu Sun Group, hồ bơi, gym, khối đế thương mại</td></tr><tr><th>Cho thuê tham chiếu</th><td data-l="Khách sạn gần biển">Ví dụ tin rao: 37 phòng thuê nguyên tòa ~280 triệu/tháng</td><td data-l="1 sàn Sun Saphia">Thuê dài hạn cả sàn ~610 triệu/tháng dự kiến (theo giá thuê Panoma)</td></tr><tr><th>Pháp lý</th><td data-l="Khách sạn gần biển">Tự kiểm tra hoàn công, PCCC từng tòa</td><td data-l="1 sàn Sun Saphia">GCN đầu tư đã có, công trình cấp I</td></tr></tbody></table></div><p class="src dsrc"><b>Dẫn chứng – tin rao trên nhadatdanang.asia, alonhadat.com.vn tháng 5–7/2026 (giá chào bán, chưa phải giá chốt):</b> Hồ Nghinh – 11 tầng, 40 phòng, 70 tỷ · Lê Mạnh Trinh – 12 tầng, 60 phòng, 89 tỷ · Lô 368 m², ngang 18,5 m – 165 tỷ. 1 sàn Saphia ước tính theo mặt bằng tầng điển hình (~1.115 m² thông thủy) và giá tham khảo Studio tầng 15 khoảng 2,1–2,9 tỷ (~70–95 tr/m²); giá chính thức theo công bố của chủ đầu tư.</p></div>'
            '<div class="hcta" style="justify-content:center;margin-top:18px"><button type="button" class="btn" data-pop data-interest="' + ctx + ' – phương án đầu tư 1 sàn / nhiều căn">Nhận phương án đầu tư 1 sàn / nhiều căn</button></div>'
            '<p class="src" style="text-align:center;margin-top:8px">Mức chiết khấu mua sàn / nhiều căn theo chính sách chủ đầu tư từng đợt – đại lý gửi phương án riêng theo ngân sách của anh/chị.</p>'
            '</div></section>')

COVER = RAW + '603a0eb4fe48be7d1a98da1e046ff0b749618d81/landing/sun-saphia/v4/img/'
def cover_top():
    """Ảnh đại diện đầu trang chủ: phối cảnh 4K của CĐT lúc hoàng hôn, tràn màn hình."""
    big = 'https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/69e18b11732095845a707a4c95fa372769cccdf2/landing/sun-saphia/v4/img/hero-tt02.webp'
    sm = 'https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/1a8ea014b50892b6db2496f2d37b6809736926cb/landing/sun-saphia/v4/img/hero-tt02-doc-720.webp 720w, https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/1a8ea014b50892b6db2496f2d37b6809736926cb/landing/sun-saphia/v4/img/hero-tt02-doc.webp 1080w'
    return ('<style>.cvt{position:relative;overflow:hidden;background:#0B1A3A;color:#fff}'
            '.cvt img{display:block;width:100%;height:min(86vh,56.25vw);min-height:300px;object-fit:cover;object-position:50% 55%;animation:cvtZ 16s ease-out both}@keyframes cvtZ{from{transform:scale(1.06)}to{transform:none}}'
            '.cvt:after{content:"";position:absolute;inset:auto 0 0 0;height:48%;background:linear-gradient(rgba(11,26,58,0),rgba(11,26,58,.88));pointer-events:none}'
            '.cvtc{position:absolute;left:0;right:0;bottom:0;z-index:2;max-width:1180px;margin:0 auto;padding:0 20px 26px;display:flex;justify-content:space-between;align-items:flex-end;gap:14px}'
            '.cvtc b{display:block;font-family:"Playfair Display",Georgia,serif;font-size:clamp(28px,4.4vw,58px);line-height:1.05;font-weight:700;text-shadow:0 2px 18px rgba(0,0,0,.35)}.cvtc b em{color:#FFA04A}'
            '.cvtc span{display:block;font-size:clamp(13px,1.4vw,17px);color:#E2EAF4;margin-top:8px}.cvtc small{display:block;margin-top:4px;font-size:11px;color:#B8C6DA}'
            '.cvtd{flex:none;display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,.55);color:#fff;text-decoration:none;font-size:19px;animation:cvtB 1.8s infinite}'
            '@keyframes cvtB{0%,100%{transform:none}50%{transform:translateY(6px)}}'
            '@media(max-width:760px){.cvt img{height:64svh;min-height:380px;max-height:none;object-position:50% 38%;animation:none}.cvt:after{display:none}.cvtc{top:10px;bottom:auto;padding:0 10px;justify-content:flex-end}.cvtc b,.cvtc span,.cvtd{display:none}.cvtc small{margin:0;background:rgba(0,0,0,.35);padding:2px 8px;border-radius:999px}}@media(prefers-reduced-motion:reduce){.cvt img,.cvtd{animation:none}}</style>'
            '<section class="cvt" aria-label="Phối cảnh Sun Saphia Residence"><picture><source media="(max-width:760px)" srcset="' + sm + '" sizes="100vw" width="1080" height="1350">'
            '<img src="' + big + '" width="2000" height="1125" fetchpriority="high" decoding="async" '
            'alt="Phối cảnh Sun Saphia Residence Đà Nẵng: tòa tháp mặt biển Sun Group nhìn ra biển lúc hoàng hôn (ảnh minh họa chủ đầu tư)"></picture>'
            '<div class="cvtc"><div><b>Sun Saphia <em>Residence</em></b><span>Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng · Mở bán từ 05/12/2026</span><small>Phối cảnh minh họa</small></div><a class="cvtd" href="#dau" aria-label="Xem tiếp">↓</a></div></section>')

def hero_fx():
    """Đầu trang kiểu FourS: tiêu đề + 3 con số lớn + dấu tick bên trái, form bên phải; ngay dưới là dải số liệu."""
    P = 'https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/ee46a5171093f0137923551fcb2d6e6593653c16/landing/sun-saphia/v4/vid/poster.webp'
    css = ('<style>.hx{position:relative;color:#fff;background:#0A2E4A url("' + P + '") center/cover no-repeat;overflow:hidden}'
           '.hx:before{content:"";position:absolute;inset:0;background:linear-gradient(100deg,rgba(6,34,58,.96) 0%,rgba(8,52,86,.9) 52%,rgba(10,70,110,.62) 100%)}'
           '.hxw{position:relative;z-index:1;max-width:1180px;margin:0 auto;padding:54px 20px 50px;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);gap:44px;align-items:center}'
           '.hxe{display:block;font-size:13px;font-weight:800;letter-spacing:2.5px;text-transform:uppercase;color:#FFB15C;margin-bottom:14px}'
           '.hx h1{font-family:inherit;font-size:clamp(32px,4.6vw,54px);line-height:1.12;margin:0 0 16px;color:#fff;font-weight:800}.hx h1 em{font-style:italic;color:#FF9A45}'
           '.hxl{font-size:17px;line-height:1.65;color:#DCEAF4;margin:0 0 22px;max-width:620px}.hxl b{color:#fff}'
           '.hxn{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:0 0 18px;max-width:620px}'
           '.hxn div{border:1px solid rgba(255,154,69,.75);border-radius:14px;padding:14px 10px 12px;text-align:center;background:rgba(255,255,255,.04)}'
           '.hxn b{display:block;font-size:clamp(30px,3.6vw,42px);line-height:1.05;color:#FF9A45;font-weight:800}.hxn span{display:block;font-size:13px;line-height:1.35;color:#E6EEF5;margin-top:6px}'
           '.hxc{display:flex;flex-wrap:wrap;gap:8px 18px;list-style:none;margin:0;padding:0;font-size:14px;color:#E6EEF5}.hxc li:before{content:"✓ ";color:#FF9A45;font-weight:800}'
           '.hxa{margin-top:18px;display:flex;gap:16px;flex-wrap:wrap;align-items:center}.hxa button{background:none;border:0;color:#fff;font-weight:700;font-size:15px;cursor:pointer;padding:0;text-decoration:underline;text-underline-offset:4px}'
           '.hxf{background:#fff;color:#0A2540;border-radius:20px;border-top:5px solid #F2802F;box-shadow:0 30px 60px -20px rgba(0,0,0,.55);padding:6px 4px 4px}'
           '.hxf .fc{box-shadow:none!important;border:0!important;margin:0!important;background:#fff!important}.hxk{display:inline-block;margin:14px 0 0 22px;background:#FFF1E4;color:#C4560F;font-size:13px;font-weight:800;padding:6px 12px;border-radius:999px}.hxk b{font-variant-numeric:tabular-nums}'
           '.hxs{background:#0E3A60;color:#fff}.hxsw{max-width:1180px;margin:0 auto;display:grid;grid-template-columns:repeat(5,minmax(0,1fr))}'
           '.hxs div{text-align:center;padding:22px 8px;border-left:1px solid rgba(255,255,255,.12)}.hxs div:first-child{border-left:0}'
           '.hxs b{display:block;font-size:clamp(26px,3vw,40px);line-height:1.1;color:#FF9A45;font-weight:800}.hxs span{display:block;font-size:13.5px;color:#D5E2EE;margin-top:4px}'
           '@media(max-width:900px){.hxw{grid-template-columns:1fr;gap:26px;padding:30px 16px 30px}.hxl{font-size:16px}.hxn{gap:8px}.hxn div{padding:11px 4px 10px}.hxn b{font-size:26px!important}.hxn span{font-size:12px}.hxc{font-size:13.5px;gap:6px 14px}'
           '.hxsw{grid-template-columns:repeat(2,minmax(0,1fr))}.hxs div{border-left:0;border-top:1px solid rgba(255,255,255,.12);padding:14px 6px}.hxs div:last-child{grid-column:1/-1}.hxk{margin-left:16px}}</style>')
    js = ('<script>(function(){var EV=[["2026-12-11T14:00:00+07:00","Sun Talk 11/12"]];'
          'var k=document.getElementById("hxk");if(!k)return;function t(){var n=Date.now();for(var i=0;i<EV.length;i++){var d=Date.parse(EV[i][0])-n;if(d>0){var D=Math.floor(d/864e5),H=Math.floor(d/36e5)%24;'
          'k.innerHTML="⏳ "+EV[i][1]+" · còn <b>"+(D?D+" ngày ":"")+H+" giờ</b>";return}}k.style.display="none"}t();setInterval(t,30000)})();</script>')
    return (css + '<section class="hx" id="dau"><div class="hxw"><div>'
            '<span class="hxe">Sun Group · Mặt biển Sơn Thủy, Đà Nẵng</span>'
            '<h1>Căn hộ mặt biển Sun Group – chỉ <em>~450 triệu</em> đến khi nhận nhà</h1>'
            '<p class="hxl">Sun Saphia Residence – căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng. Studio giá dự kiến <b>từ ~1,8 tỷ</b>, thanh toán <b>25%</b> đến khi nhận nhà, ngân hàng cho vay <b>70%</b> hỗ trợ lãi suất tới 24 tháng.</p>'
            '<div class="hxn"><div><b>25%</b><span>vốn tự có đến khi nhận nhà</span></div><div><b>70%</b><span>vay ngân hàng, hỗ trợ lãi suất tới 24 tháng</span></div><div><b>~300 m</b><span>ra bãi tắm Sơn Thủy</span></div></div>'
            '<ul class="hxc"><li>Sun Group phát triển</li><li>Công trình cấp I · niên hạn 100 năm</li><li>Sổ hồng lâu dài 50 năm</li><li>Đã mở bán từ 05/12/2026</li><li>Early Bird chiết khấu 3&#37; cho khách giữ chỗ sớm</li><li>Đại lý phân phối chính thức</li></ul>'
            '<div class="hxa"><button type="button" data-film>▶ Xem phim dự án 3 phút</button><button type="button" data-4d>🏙 Xem mô hình 4D</button></div>'
            '<p style="margin:14px 0 0;font-size:12px;color:#9FB8CC">Giá và chính sách dự kiến, theo thông tin chủ đầu tư công bố chính thức.</p></div>'
            '<div class="hxf"><span class="hxk" id="hxk">🎙 Sun Talk 14:00 · 11/12</span>'
            + form('dau', 'ADS – form đầu trang', title='Nhận bảng giá &amp; giỏ căn view biển', note='Gửi qua Zalo trong 15 phút – không cần gặp mặt. Bảng tính từng đợt thanh toán đúng căn anh/chị chọn.', btn='NHẬN BẢNG GIÁ QUA ZALO →', h='h2') +
            '</div></div></section>'
            '<section class="hxs" aria-label="Số liệu dự án"><div class="hxsw"><div><b>30 tầng</b><span>cao 114 m</span></div><div><b>782</b><span>căn hộ</span></div>'
            '<div><b>2,45 ha</b><span>công viên biển trước mặt</span></div><div><b>3,5 m</b><span>chiều cao tầng</span></div><div><b>1,8 tỷ</b><span>giá dự kiến từ (Studio)</span></div></div></section>' + js)

def posters():
    """Dải poster quảng cáo (ảnh vuông dựng sẵn: chữ to chuyển màu, tòa tháp đè lên chữ) + dải Chủ nhân tiên phong."""
    PB = RAW + 'ed6bae2432d4411e4246e2d74c18b2a917267d17/landing/sun-saphia/v4/img/'
    P = [('poster-1-dau-an-mat-bien', 'Dấu ấn mặt biển – căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng, hơn 300 m ra bãi tắm Sơn Thủy (ảnh minh họa)', 'ADS – poster Dấu ấn mặt biển'),
         ('poster-2-khan-hiem-vi-tri', 'Khan hiếm vị trí – quỹ đất mặt biển không thể nhân bản, mặt tiền trục biển Võ Nguyên Giáp – Trường Sa (ảnh minh họa)', 'ADS – poster Khan hiếm vị trí'),
         ('poster-3-782-co-hoi', '782 cơ hội sở hữu – đặc quyền tầm nhìn biển và tầng cao, tòa 30 tầng (ảnh minh họa)', 'ADS – poster 782 cơ hội sở hữu'),
         ('poster-4-chi-tu-1-8-ty', 'Chỉ từ 1,8 tỷ – thanh toán khoảng 25% tới lúc nhận nhà, vay 70%, hỗ trợ lãi suất tới 24 tháng (giá tham khảo, chưa VAT)', 'ADS – poster giá từ 1,8 tỷ')]
    cards = ''.join('<button type="button" class="pst-c" data-pop data-interest="%s"><img src="%s%s-720.webp" alt="%s" width="720" height="720" loading="lazy" decoding="async"><span class="pst-go">Nhận bảng giá ›</span></button>' % (it, PB, n, alt) for n, alt, it in P)
    return ('<section class="pst" aria-label="Điểm nổi bật Sun Saphia Residence"><style>'
            '.pst{background:linear-gradient(180deg,#FFF6EC,#FFFDF9);padding:34px 0 30px}'
            '.pst .wrap{display:grid;gap:18px}'
            '.pst-g{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}'
            '.pst-c{position:relative;display:block;padding:0;border:0;cursor:pointer;border-radius:22px;overflow:hidden;background:#FFE8D0;'
            'box-shadow:0 14px 36px rgba(10,37,64,.16);transition:transform .3s,box-shadow .3s;aspect-ratio:1/1}'
            '.pst-c img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .6s}'
            '.pst-c:hover,.pst-c:focus-visible{transform:translateY(-4px);box-shadow:0 22px 48px rgba(10,37,64,.24);outline:none}'
            '.pst-c:hover img{transform:scale(1.03)}'
            '.pst-go{position:absolute;right:16px;top:16px;background:linear-gradient(135deg,#FF8A3D,#E96118);color:#fff;font-weight:800;font-size:14px;padding:8px 14px;border-radius:999px;box-shadow:0 6px 16px rgba(233,97,24,.4);opacity:0;transform:translateY(-6px);transition:.3s}'
            '.pst-c:hover .pst-go,.pst-c:focus-visible .pst-go{opacity:1;transform:none}'
            '.pst-f{position:relative;display:grid;grid-template-columns:1.2fr 1fr;align-items:center;gap:18px;border-radius:22px;overflow:hidden;padding:24px 26px;color:#fff;'
            'background:linear-gradient(100deg,rgba(10,37,64,.96) 0%,rgba(10,37,64,.85) 48%,rgba(10,37,64,.25) 100%),url("' + V4 + 'thap-bien-hoang-hon-2-900.webp") right center/cover no-repeat}'
            '.pst-k{font-weight:800;font-size:14px;letter-spacing:.08em;text-transform:uppercase;color:#FFB347}'
            '.pst-ft{display:block;font-family:"Be Vietnam Pro",sans-serif;font-weight:800;font-size:clamp(28px,3.4vw,42px);line-height:1.2;margin:4px 0 8px;'
            'background:linear-gradient(95deg,#FFD07A,#FF8A3D 50%,#FF5A3C);-webkit-background-clip:text;background-clip:text;color:transparent}'
            '.pst-fp{margin:0;font-size:15px;line-height:1.55;color:#DCE6EF;max-width:46ch}.pst-fp b{color:#fff}'
            '.pst-fa{display:flex;flex-wrap:wrap;gap:10px;justify-content:flex-end}'
            '.pst-note{font-size:12px;color:#6A7280;margin:0}'
            '.pst .wrap{max-width:1040px}'
            '@media(max-width:620px){.pst{padding:22px 0}.pst-g{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:12px;margin:0 -16px;padding:0 16px 6px;scrollbar-width:none}'
            '.pst-g::-webkit-scrollbar{display:none}.pst-c{flex:0 0 86%;scroll-snap-align:center}.pst-go{display:none}'
            '.pst-f{grid-template-columns:1fr;padding:20px 18px;background:linear-gradient(180deg,rgba(10,37,64,.94),rgba(10,37,64,.88)),url("' + V4 + 'thap-bien-hoang-hon-2-900.webp") center/cover}.pst-fa{justify-content:flex-start}}'
            '@media(prefers-reduced-motion:reduce){.pst-c,.pst-c img,.pst-go{transition:none}}'
            '</style><div class="wrap"><div class="pst-g">' + cards + '</div>'
            '<div class="pst-f"><div><span class="pst-k">Founding owners</span><b class="pst-ft">Chủ nhân tiên phong</b>'
            '<p class="pst-fp">Đặt chỗ <b>50 triệu/căn, hoàn lại 100%</b> nếu không mua, được <b>ưu tiên chọn căn</b> trong giỏ hàng còn lại.</p></div>'
            '<div class="pst-fa"><button type="button" class="btn" data-pop data-interest="ADS – poster Chủ nhân tiên phong (đặt chỗ ưu tiên)">Giữ suất ưu tiên chọn căn</button></div></div>'
            '<p class="pst-note">Ảnh minh họa – phối cảnh dự án. Giá tham khảo, chưa VAT; giá và chính sách chính thức chủ đầu tư công bố khi mở bán.</p>'
            '</div></section>')

def ads(domain, home_page=False):
    url = MAIN + '/ads'  # cả hai tên miền chuẩn hóa về trang ads chính
    HB = RAW + '90c9302fe8dca2fa597009660b9635821c7d1eb5/landing/sun-saphia/v4/img/hero-bien'
    b = ('<section class="hcv"><div class="hban hvid">'
         '<div class="h4d" id="h4d"><img class="hv" src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/ee46a5171093f0137923551fcb2d6e6593653c16/landing/sun-saphia/v4/vid/poster.webp" alt="Sun Saphia Residence – mô hình 4D tòa tháp mặt biển Mỹ Khê, Đà Nẵng" fetchpriority="high"><span class="h4dw" aria-hidden="true"></span><span class="h4dl">🌅 Hướng biển: bình minh · 🎆 Hướng phố: đêm pháo hoa</span><div class="h4dc" id="h4dc" hidden role="region" aria-label="Nhận bảng giá gốc"><button type="button" class="h4dx" aria-label="Đóng">×</button><div class="h4dk">⏳ Sự kiện sau <b id="h4dcd">--:--:--</b> · Sun Talk 11/12</div><b class="h4dt" id="h4dt">🌅 Sáng nào cũng thức dậy với biển Mỹ Khê – căn đó còn không?</b><ul class="h4du"><li>Bảng giá <b>gốc chủ đầu tư</b>, đại lý chính thức</li><li><b>3 căn view biển đẹp nhất</b> còn trống</li><li>Chỉ cần <b>~450 triệu</b> (25%%) đến khi nhận nhà</li></ul><div class="h4df"><input id="h4dP" type="tel" inputmode="numeric" autocomplete="tel" maxlength="14" placeholder="Nhập số Zalo của anh/chị" aria-label="Số Zalo"><button type="button" id="h4dB">Giữ suất ưu tiên →</button></div><div class="h4de" id="h4dE"></div><small class="h4ds">🔒 Miễn phí · chỉ nhắn Zalo · không gọi làm phiền</small></div><div class="h4dg" id="h4dg" hidden role="dialog" aria-label="Mở khóa xem tiếp mô hình"><div class="h4dgb"><div class="h4dk">🎆 21:00 · pháo hoa sông Hàn</div><b class="h4dgt">Pháo hoa nổ ngay trước ban công – căn nhìn được cảnh này còn mấy căn?</b><p class="h4dgp">Nhập số Zalo để <b>mở khóa xem tiếp</b> trọn vòng ngày – đêm. Chuyên viên gửi ngay <b>danh sách căn hướng sông Hàn &amp; biển còn trống</b> kèm <b>bảng giá gốc</b>.</p><div class="h4df"><input id="h4dgP" type="tel" inputmode="numeric" autocomplete="tel" maxlength="14" placeholder="Số Zalo của anh/chị" aria-label="Số Zalo"><button type="button" id="h4dgB">Mở khóa xem tiếp →</button></div><div class="h4de" id="h4dgE"></div><small class="h4ds">🔒 Miễn phí · chỉ nhắn Zalo · không gọi làm phiền · <a href="tel:0904567009">gọi 0904 567 009</a></small></div></div></div>'
         '<style>.h4d{position:relative;overflow:hidden;background:#0b2447}.h4d img.hv{display:block;width:100%%;height:clamp(300px,46vw,640px);object-fit:cover;transition:opacity 1.2s}.h4d.on img.hv{opacity:0}'
         '.h4dw{position:absolute;inset:0;z-index:1;pointer-events:none;opacity:.2;background-image:url("data:image/svg+xml,%%3Csvg xmlns=%%27http://www.w3.org/2000/svg%%27 width=%%27360%%27 height=%%27200%%27%%3E%%3Ctext x=%%2710%%27 y=%%27120%%27 transform=%%27rotate(-18 180 100)%%27 font-family=%%27Arial%%27 font-size=%%2718%%27 font-weight=%%27700%%27 fill=%%27%%23ffffff%%27%%3Esun-saphia-residence.com %%C2%%B7 0904 567 009%%3C/text%%3E%%3C/svg%%3E")}'
         '.h4dl{position:absolute;left:14px;top:12px;z-index:2;background:rgba(10,37,64,.72);color:#fff;font-size:12.5px;font-weight:700;padding:6px 12px;border-radius:999px;opacity:0;transition:opacity 1s}.h4d.on .h4dl{opacity:1}'
         '.h4dc{position:absolute;left:18px;bottom:18px;z-index:3;width:min(440px,calc(100%% - 36px));background:linear-gradient(160deg,rgba(10,37,64,.96),rgba(18,53,92,.96));color:#fff;border-radius:18px;padding:14px 16px 12px;box-shadow:0 16px 40px rgba(0,0,0,.45),0 0 0 1px rgba(255,255,255,.08);transform:translateY(18px);opacity:0;transition:all .55s cubic-bezier(.2,.9,.3,1.2)}'
         '.h4dc.on{transform:none;opacity:1}.h4dk{display:inline-block;background:#E96118;color:#fff;font-size:12.5px;font-weight:700;padding:5px 11px;border-radius:999px;margin-bottom:8px}.h4dk b{font-variant-numeric:tabular-nums;letter-spacing:.5px}'
         '.h4dt{display:block;font-size:18px;line-height:1.3;padding-right:22px;transition:opacity .4s}.h4du{list-style:none;margin:8px 0 10px;padding:0;font-size:13.5px;line-height:1.5;color:#DCE6EF}.h4du li:before{content:"✓ ";color:#FFB347;font-weight:800}.h4du b{color:#fff}'
         '.h4df{display:flex;gap:8px}.h4df input{flex:1;min-width:0;border:0;border-radius:11px;padding:12px 13px;font-size:16px;color:#0A2540}.h4df button{border:0;border-radius:11px;background:linear-gradient(135deg,#FF8A3D,#E96118);color:#fff;font-weight:800;font-size:15px;padding:0 16px;cursor:pointer;white-space:nowrap;animation:h4dpulse 1.8s infinite}'
         '.h4dg{position:absolute;inset:0;z-index:4;display:flex;align-items:center;justify-content:center;padding:14px;background:rgba(5,15,30,.45);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);opacity:0;transition:opacity .5s}.h4dg.on{opacity:1}'
         '.h4dgb{width:min(520px,100%%);background:linear-gradient(160deg,rgba(10,37,64,.97),rgba(18,53,92,.97));color:#fff;border-radius:20px;padding:20px 20px 14px;box-shadow:0 20px 50px rgba(0,0,0,.5);border-top:4px solid #FF8A3D;transform:scale(.94);transition:transform .5s cubic-bezier(.2,.9,.3,1.3)}.h4dg.on .h4dgb{transform:none}'
         '.h4dgt{display:block;font-size:21px;line-height:1.3;margin:2px 0 8px}.h4dgp{margin:0 0 12px;font-size:14.5px;line-height:1.5;color:#DCE6EF}.h4dgp b{color:#fff}'
         '@media(max-width:760px){.h4dg{align-items:flex-end;padding:8px}.h4dgb{padding:12px 12px 9px;border-radius:16px}.h4dg .h4dk{display:none}.h4dgt{font-size:15.5px;margin-bottom:8px}.h4dgp{display:none}.h4dg .h4ds{font-size:10.5px}}'
         '@keyframes h4dpulse{0%%{box-shadow:0 0 0 0 rgba(255,138,61,.65)}70%%{box-shadow:0 0 0 12px rgba(255,138,61,0)}100%%{box-shadow:0 0 0 0 rgba(255,138,61,0)}}'
         '.h4de{display:none;color:#FFB4A8;font-size:12.5px;font-weight:700;margin-top:6px}.h4ds{display:block;margin-top:7px;font-size:11.5px;color:#9FB3C8}.h4dx{position:absolute;right:10px;top:8px;border:0;background:none;font-size:22px;line-height:1;color:#9FB3C8;cursor:pointer}.h4dc a{color:#FFB347}'
         '@media(max-width:760px){.h4d img.hv{height:auto;aspect-ratio:1/1}.h4dl{display:none}.h4dc{left:8px;bottom:8px;width:calc(100%% - 16px);padding:11px 12px 9px}.h4dt{font-size:15.5px}.h4du{display:none}.h4dt{margin-bottom:8px}.h4df button{font-size:14px;padding:0 12px}}#h4dc{display:none!important}</style>'
         '<script>(function(){var c=document.getElementById("h4dc"),P=document.getElementById("h4dP"),E=document.getElementById("h4dE"),box=document.getElementById("h4d");if(!c)return;'
         'var T0=new Date("2026-12-11T14:00:00+07:00").getTime(),cd=document.getElementById("h4dcd"),ht=document.getElementById("h4dt"),side="";'
         'function z(n){return(n<10?"0":"")+n}setInterval(function(){var d=Math.max(0,T0-Date.now()),D=Math.floor(d/864e5),H=Math.floor(d/36e5)%%24,M=Math.floor(d/6e4)%%60,S=Math.floor(d/1e3)%%60;if(cd)cd.textContent=(D?D+" ngày ":"")+z(H)+":"+z(M)+":"+z(S)},1000);'
         'var G=document.getElementById("h4dg"),GP=document.getElementById("h4dgP"),GE=document.getElementById("h4dgE"),gDone=false;'
         'function fr(){var f=box.querySelector("iframe");return f&&f.contentWindow}'
         'addEventListener("message",function(e){var m=e.data;if(!m||m.ss4dHero!=="h"||gDone||!G)return;if((m.h>=20.5||m.h<3)&&!sentL()&&!document.body.classList.contains("lp-on")){gDone=true;c.classList.remove("on");G.hidden=false;setTimeout(function(){G.classList.add("on")},30);try{fr().postMessage({ss4dHero:"pause"},"*")}catch(x){}try{if(window.gtag)gtag("event","hero_gate_show")}catch(x){}}});'
         'function gGo(){var p=norm(GP.value),m=chk(p);if(m){GE.textContent=m;GE.style.display="block";GP.focus();return}GE.style.display="none";'
         'try{if(window.hhcLead)hhcLead({phone:p,interest:"ADS – hero 4D (đêm pháo hoa): mở khóa xem tiếp, căn hướng sông Hàn & biển còn trống"})}catch(x){}try{localStorage.setItem("ss4d_ok",p)}catch(x){}'
         'G.querySelector(".h4dgb").innerHTML="<b class=h4dgt>✅ Đã mở khóa! Mời anh/chị xem tiếp</b><p class=h4dgp>Chuyên viên sẽ nhắn Zalo danh sách căn còn trống và bảng giá gốc trong ít phút.</p>";'
         'setTimeout(function(){G.classList.remove("on");setTimeout(function(){G.hidden=true},500);try{fr().postMessage({ss4dHero:"play"},"*")}catch(x){}},1600)}'
         'document.getElementById("h4dgB").onclick=gGo;GP.addEventListener("keydown",function(e){if(e.key==="Enter"){e.preventDefault();gGo()}});GP.addEventListener("input",function(){GE.style.display="none"});'
         'addEventListener("message",function(e){var m=e.data;if(!m||m.ss4dHero!=="h"||!ht)return;var s2=(m.h>=4.5&&m.h<9)?"sea":(m.h>=17||m.h<4.5)?"city":"mid";if(s2===side)return;side=s2;ht.style.opacity=0;setTimeout(function(){ht.textContent=s2==="sea"?"🌅 Sáng nào cũng thức dậy với biển Mỹ Khê – căn đó còn không?":s2==="city"?"🎆 Đêm xuống, pháo hoa sông Hàn ngay trước ban công – xem giá căn hướng này":"☀️ Tầng cao, gió biển, view trọn Sơn Trà – căn nào còn trống?";ht.style.opacity=1},350)});'
         'function sent(){try{if(localStorage.getItem("ss4d_ok")||localStorage.getItem("h4d_x"))return true;for(var i=0;i<localStorage.length;i++)if(/^hhc_sent_/.test(localStorage.key(i)))return true}catch(e){}return false}'
         'function sentL(){try{if(localStorage.getItem("ss4d_ok"))return true;for(var i=0;i<localStorage.length;i++)if(/^hhc_sent_/.test(localStorage.key(i)))return true}catch(e){}return false}'
         'function vis(){var r=box.getBoundingClientRect();return r.bottom>innerHeight*.35&&r.top<innerHeight*.6}'
         'var left=9000,last=Date.now(),tk=setInterval(function(){var n=Date.now();if(!document.hidden&&vis())left-=n-last;last=n;if(left<=0){clearInterval(tk);if(sent()||document.body.classList.contains("lp-on"))return;c.hidden=false;setTimeout(function(){c.classList.add("on")},30);try{if(window.gtag)gtag("event","hero_cta_show")}catch(e){}}},400);'
         'function norm(v){var p=String(v||"").replace(/\\D/g,"");if(p.indexOf("84")===0&&p.length===11)p="0"+p.slice(2);return p}'
         'function chk(p){if(!/^0\\d{9}$/.test(p))return"Số Zalo gồm 10 số, ví dụ 0905 xxx xxx.";if(!/^0(3[2-9]|5[2689]|7[06-9]|8[1-9]|9\\d)/.test(p))return"Đầu số chưa đúng số di động Việt Nam.";if(p==="0904567009")return"Đây là số hotline tư vấn ạ, anh/chị nhập số của mình nhé.";'
         'var t=p.slice(3);if(/^(\\d)\\1{6}$/.test(t)||/(\\d)\\1{5}/.test(p)||/0123456|1234567|2345678|3456789|9876543|8765432|7654321|6543210/.test(p)||/^(\\d\\d)\\1{2}/.test(t))return"Số này chưa giống số Zalo thật, anh/chị kiểm tra lại giúp em.";return""}'
         'function go(){var p=norm(P.value),m=chk(p);if(m){E.textContent=m;E.style.display="block";P.focus();return}E.style.display="none";'
         'try{if(window.hhcLead)hhcLead({phone:p,interest:"ADS – hero 4D: bảng giá gốc + 3 căn view biển đẹp nhất"})}catch(e){}'
         'c.innerHTML="<b class=h4dt>✅ Đã nhận số của anh/chị!</b><p class=h4dp>Chuyên viên sẽ nhắn Zalo bảng giá gốc và 3 căn view biển đẹp nhất trong ít phút. Cần gấp: gọi <a href=tel:0904567009><b>0904 567 009</b></a>.</p>";setTimeout(function(){c.classList.remove("on")},6000)}'
         'document.getElementById("h4dB").onclick=go;P.addEventListener("keydown",function(e){if(e.key==="Enter"){e.preventDefault();go()}});P.addEventListener("input",function(){E.style.display="none"});'
         'c.querySelector(".h4dx").onclick=function(){c.classList.remove("on");setTimeout(function(){c.hidden=true},500);try{localStorage.setItem("h4d_x","1")}catch(e){}}})();</script>'
         '<script src="https://cdn.jsdelivr.net/gh/hiephoangmt-debug/hoang-hiep-crm@cb57bafc214d58a9d4d9548112afda22dabf66a8/projects/sun-saphia/4d/hero/hero-4d-embed.js"></script>'
         '<span class="cap">Mô hình 4D minh họa · không phải bản vẽ thiết kế</span></div>'
         '<div class="vmod" id="vmod" hidden><div class="vbox"><button type="button" class="vx" aria-label="Đóng">✕</button>'
         '<video id="vfull" controls playsinline preload="none" poster="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/ee46a5171093f0137923551fcb2d6e6593653c16/landing/sun-saphia/v4/vid/poster.webp"><source src="https://cdn.jsdelivr.net/gh/hiephoangmt-debug/hoang-hiep-crm@f61cc91a1ee71f0250c83d7df99e4780676de705/landing/sun-saphia/v4/vid/phim-du-an.mp4" type="video/mp4"><source src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/f61cc91a1ee71f0250c83d7df99e4780676de705/landing/sun-saphia/v4/vid/phim-du-an.mp4" type="video/mp4"></video></div></div>'
         '<script>(function(){var m=document.getElementById("vmod"),v=document.getElementById("vfull");if(!m)return;'
         'function op(){m.hidden=false;document.documentElement.style.overflow="hidden";try{v.play()}catch(e){}try{if(window.gtag)gtag("event","xem_phim",{event_label:"ads hero"})}catch(e){}}'
         'function cl(){m.hidden=true;document.documentElement.style.overflow="";try{v.pause()}catch(e){}}'
         'document.addEventListener("click",function(e){if(e.target.closest&&e.target.closest("[data-film]")){e.preventDefault();op()}else if(e.target===m||(e.target.closest&&e.target.closest(".vx")))cl()});'
         'document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!m.hidden)cl()});})();</script>'
         '<div class="hcvt"><div class="wrap"><span class="tag" id="hevT">🎙 Sun Talk · <b>14:00 · 11/12/2026</b></span>'
         '<h1 class="dp ssn"><span class="ssn1">Sun Saphia</span> <span class="ssn2">Residence</span></h1><p class="ssl"><i>Biển trời</i> khiêu vũ <span>·</span> Tiện ích hòa nhịp</p><p class="msg">Căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng – mở cửa là biển</p>'
         '<div class="cdn"><span class="cdl">⏳ Đếm ngược tới Sun Talk · 14:00 · 11/12/2026</span><div class="cdb"><div><b data-u="d">--</b><small>ngày</small></div><div><b data-u="h">--</b><small>giờ</small></div><div><b data-u="m">--</b><small>phút</small></div><div><b data-u="s">--</b><small>giây</small></div></div><a class="cdm" href="#su-kien" style="display:inline-block;margin-top:10px;color:#0E6E99;font-weight:700;font-size:14px">Xem lịch mở bán →</a></div><script>(function(){var EV=[["2026-12-05T08:30:00+07:00","05/12/2026","ngày mở bán tại Đà Nẵng"]];function z(n){return(n<10?"0":"")+n}function nx(){var now=Date.now();for(var i=0;i<EV.length;i++){var t=Date.parse(EV[i][0]);if(t>now)return [t,EV[i]]}return null}function t(){var n=nx(),tg=document.getElementById("hevT");document.querySelectorAll(".cdn").forEach(function(e){var l=e.querySelector(".cdl"),c=e.querySelector(".cdb");if(!n){if(c)c.style.display="none";if(l)l.textContent="🏁 Đang nhận booking – liên hệ để giữ căn";return}var d=Math.max(0,n[0]-Date.now())/1000,u={d:Math.floor(d/86400),h:Math.floor(d%%86400/3600),m:Math.floor(d%%3600/60),s:Math.floor(d%%60)};for(var k in u){var b=e.querySelector("[data-u="+k+"]");if(b)b.textContent=k=="d"?u[k]:z(u[k])}if(l)l.textContent="⏳ Đếm ngược tới "+n[1][2]+" · "+n[1][1]});if(tg&&n)tg.innerHTML="📅 Sự kiện sắp tới · <b>"+n[1][1]+"</b>"}t();setInterval(t,1000)})();</script><div class="hnum"><div><b>~300 m</b><span>ra bãi tắm Sơn Thủy</span></div><div><b>30 tầng</b><span>114 m · 782 căn</span></div>'
         '<div><b>1,8 tỷ</b><em class="dk">dự kiến</em><span>Studio tầng thấp · giá tham khảo CĐT</span></div><div><b>~450 triệu</b><em class="dk">dự kiến</em><span>25%% đến khi nhận nhà (căn 1,8 tỷ)</span></div></div>'
         '<div class="hcta"><a class="btn" href="#dang-ky">Nhận bảng giá gốc qua Zalo</a><button type="button" class="btn ghost" data-film>▶ Xem phim dự án 3 phút</button></div></div></div></section>'
         '<section class="sec tq" id="tong-quan"><div class="wrap">'
         '<style>.tq{background:linear-gradient(180deg,#fff,#f6f1e7)}.tq .tqh{font-size:clamp(28px,4.2vw,46px);line-height:1.15;color:#0A2540;margin:6px 0 14px;font-weight:800}.tq .tqh b{color:#E96118}'
         '.tq .tqp{font-size:17.5px;line-height:1.75;color:#33475b;max-width:860px;margin:0 0 12px;text-align:justify}.tq .tqp b{color:#0A2540}'
         '.tqk{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:22px 0 18px}.tqk div{background:#fff;border:1px solid #eadfcb;border-radius:14px;padding:14px 12px;text-align:center;box-shadow:0 6px 16px rgba(10,37,64,.06)}'
         '.tqk b{display:block;font-size:24px;color:#E96118;font-weight:800}.tqk span{font-size:13.5px;color:#5d6b7a}.tqa{display:flex;gap:10px;flex-wrap:wrap;align-items:center}.tqa a.nx{color:#0A2540;font-weight:700;text-decoration:none;border-bottom:2px solid #E96118}'
         '.tqg{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:32px;align-items:center}.tqf{margin:0;display:block!important;width:100%%!important}.tqf img{width:100%%!important;max-width:none!important;height:auto!important;display:block;border-radius:20px;box-shadow:0 30px 60px -34px rgba(14,110,153,.7)}.tqf figcaption{font-size:13px;color:#557585;margin-top:8px;text-align:center}'
         '@media(max-width:760px){.tqg{grid-template-columns:1fr;gap:18px}.tqk{grid-template-columns:repeat(2,minmax(0,1fr))}.tq .tqp{font-size:16px;text-align:left}}</style>'
         + sh('01', 'Tổng quan dự án', 'Một tòa tháp – <b>ba khung trời</b>: biển, sông, núi', 'o') +
         '<div class="tqg"><div class="tqt">'
         '<p class="tqp">Sáng mở rèm, <b>mặt trời mọc lên từ biển Mỹ Khê</b>. Chiều xuống, Sơn Trà và Ngũ Hành Sơn đổi màu ngay trước tầm mắt. Đêm về, ánh đèn sông Hàn và <b>pháo hoa mùa lễ hội</b> sáng rực phía thành phố. Đó là nhịp sống mỗi ngày ở <b>Sun Saphia Residence</b> – căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng.</p>'
         '<p class="tqp">Tòa tháp 30 tầng đứng ở giao lộ <b>Võ Nguyên Giáp – Trường Sa</b>, cách bãi tắm Sơn Thủy chỉ hơn 300 m. Dự án chỉ có ba loại căn gọn gàng – <b>Studio 30 m², 1BR+ 50 m², 2BR 60–70 m²</b>, chiều cao tầng 3,5 m – vừa để ở, vừa dễ cho thuê. Mời anh/chị kéo xuống xem vị trí, tiện ích và tự chọn căn trên mặt bằng từng tầng.</p>'
         '<p class="tqp">Kiến trúc lấy cảm hứng từ <b>nghệ thuật điêu khắc Chăm Pa</b> và hình tượng <b>vũ nữ Apsara</b>, chắt lọc tinh thần di sản bằng ngôn ngữ đương đại – một biểu tượng mới của Sun Group bên biển Đà Nẵng.</p>'
         '</div><figure class="tqf"><img src="' + RAW + '26dd1b88cf3f28ab74c043008a290cec21eae5dd/landing/sun-saphia/v4/img/phoi-canh-vi-tri-cham-pa-800.webp" srcset="' + RAW + '26dd1b88cf3f28ab74c043008a290cec21eae5dd/landing/sun-saphia/v4/img/phoi-canh-vi-tri-cham-pa-800.webp 800w, ' + RAW + '26dd1b88cf3f28ab74c043008a290cec21eae5dd/landing/sun-saphia/v4/img/phoi-canh-vi-tri-cham-pa.webp 1076w" sizes="(max-width: 760px) 100vw, 600px" width="800" height="1040" loading="lazy" decoding="async" alt="Phối cảnh Sun Saphia Residence lúc hoàng hôn tại giao lộ đường Võ Nguyên Giáp – Nguyễn Đức Thuận – Nguyễn Đình Trân, nhìn ra bãi tắm Sơn Thủy, Đà Nẵng">'
         '<figcaption>Phối cảnh minh họa · giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận, sát bãi tắm Sơn Thủy</figcaption></figure></div>'
         '<div class="tqk"><div><b>30 tầng</b><span>782 căn hộ</span></div><div><b>~300 m</b><span>ra bãi tắm Sơn Thủy</span></div><div><b>3,5 m</b><span>chiều cao tầng mỗi căn</span></div><div><b>Cấp I</b><span>niên hạn công trình 100 năm</span></div></div>'
         '<div class="tqa"><button type="button" class="btn" data-pop data-interest="ADS – tổng quan">Nhận bảng giá gốc qua Zalo</button><a class="nx" href="#vi-tri">Xem vị trí dự án ↓</a></div>'
         '</div></section>'
         '<section class="hstrip"><div class="wrap">%s'
         '<div class="qlinks"><a href="#tai-chinh">Giá &amp; thanh toán</a><a href="#mat-bang">Mặt bằng &amp; chọn căn</a><a href="#dau-tu">Đầu tư 1 sàn</a><a href="#su-kien">Lịch sự kiện &amp; mở bán</a></div></div></section>'
         '<script>document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("[data-4d]");if(!a)return;var b=document.getElementById("ss4d-box");if(!b)return;e.preventDefault();var s0=document.getElementById("ss4d");if(s0)s0.classList.add("op");if(innerWidth<=760&&window.ss4dFull){ss4dFull();return}'
         'try{b.scrollIntoView({behavior:"smooth",block:"center"})}catch(x){b.scrollIntoView()}var g=document.getElementById("ss4d-go");if(g)g.click();'
         'try{if(window.gtag)gtag("event","xem_4d",{event_label:"hero"})}catch(x){}});</script>') % (
       
        hero_perks(),)
    # Bố cục: hero 4D → sự kiện → tổng quan → vị trí → tiện ích → (360°, tầm view) → mặt bằng → loại căn → chính sách → quy hoạch → đầu tư → pháp lý → tầm nhìn
    i = b.index('<div class="hcvt">'); b = b[:i] + '</section>' + b[b.index('</section>', i) + 10:]
    b = cover_top() + hero_fx() + b
    b = b.replace('<section class="sec tq" id="tong-quan">', posters() + su_kien('ADS') + '<section class="sec tq" id="tong-quan">', 1)
    cut = b.index('<section class="sec tq" id="tong-quan">')
    b += tldr('Sun Saphia Residence', [('Dự án', 'Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng, 30 tầng, 782 căn'), ('Loại căn', 'Studio 30 m² · 1BR+ 50 m² · 2BR 60–70 m²'),
        ('Công trình', 'Cấp I, niên hạn 100 năm · Vietcombank, BIDV, NCB hỗ trợ vay'), ('Sự kiện', 'Mở bán từ 05/12/2026 tại Đà Nẵng · Early Bird chiết khấu 3&#37;'), ('Nhận bảng giá', 'Zalo 0904 567 009 · đại lý chính thức · không thu tiền')])
    b += ('<section class="sec"><div class="wrap">' + sh('☀', 'Một ngày ở Saphia', 'Mở cửa ra là <b>biển</b>', 'y') +
          day4()
          + bgal() +
          '<p class="src" style="margin-top:8px">Ảnh chụp thực tế bãi biển Mỹ Khê – Sơn Thủy hướng về bán đảo Sơn Trà.</p></div></section>')
    b += pband('30 tầng bên <b>biển Mỹ Khê</b>', 'Căn hộ cao tầng mặt biển đầu tiên của Sun Group tại Đà Nẵng – mở bán từ 05/12/2026 tại Đà Nẵng, Early Bird chiết khấu 3&#37; cho khách giữ chỗ sớm.', 'ADS – dải ảnh tòa tháp')
    b += vitri_dark('vi-tri', 'ADS')
    b += ('<section class="sec alt" id="tien-ich"><div class="wrap">' + sh('04', 'Tiện ích &amp; không gian sống', 'Sống như <b>nghỉ dưỡng mỗi ngày</b>', 'y') +
          thu_vien('ADS') + '<div style="margin-top:26px">' + khoi_de() + '</div>' + '</div></section>')
    b += band('Mỗi tầng chỉ vài căn nhìn thẳng ra biển', 'Người đăng ký sớm được gửi mặt bằng trước và ưu tiên chọn căn ngay khi mở bán.', 'Ưu tiên chọn căn', 'ADS – ưu tiên chọn căn')
    b += ('<section class="sec" id="mat-bang"><div class="wrap">' + sh('05', 'Mặt bằng', 'Mặt bằng tầng – <b>bấm từng căn</b>', 'n') +
          mb_4d() + '</div></section>')
    b += ('<section class="sec alt" id="loai-can"><div class="wrap">' + sh('06', 'Loại căn', '3 loại căn – <b>Studio · 1BR+1 · 2BR</b>', 'o') + units_table() +
          '<div style="margin-top:20px">' + units_drawings(V4) + '</div></div></section>')
    b += tai_chinh('ADS')
    b += ('<section class="sec alt"><div class="wrap">' + sh('★', 'Thời điểm vàng', 'Vì sao <b>đăng ký sớm</b>?', 'o') + why_now() + '</div></section>')
    b += band('Thời điểm vàng – đừng để lỡ đợt đầu', 'Nhận bảng giá gốc và chính sách sớm nhất qua Zalo.', 'Nhận bảng giá sớm', 'ADS – sau lý do mua sớm')
    b += qh4()
    b += dau_tu_san('ADS')
    b += ('<section class="sec"><div class="wrap">' + sh('09', 'Bài toán đầu tư · cho thuê', 'Tiềm năng <b>dòng tiền</b>', 'o') + rent_night() + '<div style="margin-top:20px">' + rent_case() + '</div></div></section>')
    b += band('Nhận bảng tính dòng tiền theo căn', 'Giá thuê, lấp đầy, lợi nhuận từng căn – gửi qua Zalo.', 'Nhận bảng tính', 'ADS – bảng tính dòng tiền')
    b += ('<section class="sec alt"><div class="wrap">' + sh('10', 'Pháp lý', 'Công trình <b>cấp I</b> – pháp lý rõ ràng', 'n') + legal_box_ads() + '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('11', 'Tầm nhìn', 'Mỗi hướng <b>một khung tranh</b>', 'o') + views('<img class="vb" src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1668w" sizes="(max-width: 760px) 100vw, 900px" width="1668" height="943" alt="Biển ngay ngoài ban công – căn hộ cao tầng mặt biển Đà Nẵng lúc hoàng hôn (ảnh minh họa)" loading="lazy" decoding="async">' % (HB, HB, HB)) + '</div></section>')
    b += tim_can('ADS')
    fq_h, fld_h = faq([
        ('Sun Saphia Residence Đà Nẵng ở đâu?', 'Sun Saphia Residence nằm ở góc ngã ba Võ Nguyên Giáp – Trường Sa – Nguyễn Đức Thuận, phường Ngũ Hành Sơn, Đà Nẵng. Trước mặt dự án là công viên ven biển, đi bộ hơn 300 m là tới bãi tắm Sơn Thủy – Mỹ Khê.'),
        ('Chủ đầu tư Sun Saphia Residence là ai?', 'Dự án do Sun Group phát triển, Sun Property phân phối. Đây là tòa căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng: 30 tầng, 782 căn, trên khu đất 3.720,1 m².'),
        ('Khi nào Sun Saphia Residence Đà Nẵng mở bán?', 'Chủ đầu tư mở bán chính thức từ ngày 05/12/2026 tại Đà Nẵng. Tại sự kiện ở Hà Nội ngày 22/11, dự án ghi nhận 1.088 booking và công bố chính sách Early Bird chiết khấu 3&#37;.'),
        ('Giá căn hộ Sun Saphia Residence Đà Nẵng bao nhiêu?', 'Theo tài liệu chủ đầu tư, Studio giá dự kiến từ khoảng 1,8 tỷ; thanh toán khoảng 25&#37; đến khi nhận nhà, ngân hàng cho vay 70&#37; và hỗ trợ lãi suất tới 24 tháng. Bảng giá chính thức công bố khi mở bán.'),
        ('Sun Saphia Residence có những loại căn nào?', 'Studio 30–35 m² (513 căn), 1 phòng ngủ + 1 khoảng 48,6–51,2 m² (108 căn) và 2 phòng ngủ 60,8–70,2 m² (133 căn); tầng 30 có các căn lớn 50–84 m². Bàn giao liền tường, trần cao 3,5 m.'),
        ('Tiện ích Sun Saphia Residence gồm những gì?', 'Hồ bơi tràn nhìn biển, gym, yoga, Kid Club ngay trong tòa nhà; khối đế shop, cà phê, nhà hàng; ra biển chỉ vài phút đi bộ với chuỗi 3 công viên bãi tắm.'),
    ])
    b += ('<section class="sec alt" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>Sun Saphia Residence Đà Nẵng</b>', 'y') + fq_h + '</div></section>')
    b += more_pages()
    b += cta_block('ADS – form cuối trang')
    if home_page:   # trang chủ gọn: gợi mở, chi tiết chỉ gửi khi khách để lại số
        import home_short
        b = b[:cut].replace(posters(), '') + home_short.body('Trang chủ') + home_short.offer('Trang chủ') + '<style>#ss4d-slot #ss4d{border-radius:20px}</style><script>(function(){var n=0,t=setInterval(function(){var s=document.getElementById("ss4d"),m=document.getElementById("ss4d-slot");if(s&&m){if(s.parentNode!==m)m.appendChild(s);s.classList.add("op");clearInterval(t)}if(++n>80)clearInterval(t)},250)})();document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("[data-4d]");if(!a)return;var s=document.getElementById("ss4d");if(!s)return;e.preventDefault();s.classList.add("op");if(window.ss4dFull&&innerWidth<=760){ss4dFull();return}var b=document.getElementById("ss4d-box")||s;try{b.scrollIntoView({behavior:"smooth",block:"center"})}catch(x){b.scrollIntoView()}var g=document.getElementById("ss4d-go");if(g)g.click();try{if(window.gtag)gtag("event","xem_4d",{event_label:"hero"})}catch(x){}});</script>'
        b = b.replace('<li>Sở hữu 50 năm · pháp lý rõ ràng</li>', '<li>Chủ đầu tư Sun Group</li>')
        b = re.sub(r'<h1>Căn hộ mặt biển Sun Group – chỉ <em>~450 triệu</em> đến khi nhận nhà</h1>', '<h1>Căn hộ mặt biển Sun Group – <em>vốn ban đầu nhẹ</em> bất ngờ</h1>', b)
        b = re.sub(r'<p class="hxl">.*?</p>', '<p class="hxl">Sun Saphia Residence – căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng. Mặt tiền <b>Võ Nguyên Giáp</b>, cạnh dải resort 5 sao. Giá và lịch thanh toán từng căn <b>chỉ gửi riêng qua Zalo</b>.</p>', b, count=1, flags=re.S)
        b = re.sub(r'<div class="hxn">.*?</div></div>', '<div class="hxn"><div><b>Sun Group</b><span>chủ đầu tư</span></div><div><b>Mặt tiền</b><span>đường Võ Nguyên Giáp</span></div><div><b>Vài phút</b><span>đi bộ ra bãi tắm</span></div></div>', b, count=1, flags=re.S)
        b = b.replace('<li>Công trình cấp I · niên hạn 100 năm</li><li>Chủ đầu tư Sun Group</li>', '<li>Công trình cấp I</li><li>View biển · view pháo hoa (số lượng ít)</li>')
    title = 'Sun Saphia Residence Đà Nẵng – Căn hộ mặt biển Sun Group từ 1,8 tỷ'
    desc = 'Sun Saphia Residence Đà Nẵng – căn hộ mặt biển đầu tiên của Sun Group, mở bán từ 05/12/2026: Studio chỉ từ ~1,8 tỷ (dự kiến), thanh toán 25% đến khi nhận nhà, vay 70% hỗ trợ lãi suất 24 tháng. Cách biển chỉ hơn 300m, công trình cấp I. Zalo 0904 567 009.'
    for frag, sid in [('4 quy hoạch <b>bao quanh dự án</b>', 'quy-hoach'), ('Tiềm năng <b>dòng tiền</b>', 'dong-tien'), ('Công trình <b>cấp I</b>', 'phap-ly')]:
        i = b.find(frag)
        if i > 0:
            j = b.rfind('<section', 0, i); t = b.index('>', j)
            if ' id="' not in b[j:t]: b = b[:j] + '<section id="%s"' % sid + b[j + 8:]
    b = re.sub(r'<p[^>]*><a class="lk" href="\{M\}/quy-hoach">[^<]*</a></p>', '', b)
    html = head(title, desc, url, COVER + 'og-saphia-hoang-hon.jpg', 'sun saphia residence, sun saphia residence đà nẵng, sun saphia đà nẵng, căn hộ mặt biển đà nẵng, bảng giá sun saphia', [article_ld(title, desc, url), ORG, RES, fld_h], FAV)
    b = b.replace('{M}', MAIN)
    html += '<body>\n' + header('/ads', MAIN, LOGO, menu=False, toc=ADS_TOC) + '\n<main id="dau-trang">' + b + '</main>\n' + footer(MAIN, pages=home_page) + '\n' + popup() + '<script>window.SS4D_GATE=20;</script>' + tail(True) + wave_audio() + motion() + '</body>\n</html>\n'
    return copy_fix(tour_insert(quiz_end(html)))

def tinh_dong_tien():
    cr, cld = crumbs([('Trang chủ', MAIN + '/'), ('Sun Saphia Residence', MAIN + '/'), ('Tính dòng tiền', MAIN + '/tinh-dong-tien')])
    fq, fld = faq([
        ('Cho thuê studio Sun Saphia được bao nhiêu mỗi tháng?', 'Với giả định 2,5 triệu/đêm, lấp đầy 60%, chi phí vận hành 35% doanh thu, studio mang về khoảng 356 triệu/năm, tức khoảng 30 triệu/tháng. Anh/chị có thể kéo các thanh để tính theo giả định của mình.'),
        ('Nên cho thuê ngày hay cho thuê tháng?', 'Cho thuê ngày (kiểu Airbnb) doanh thu cao hơn nhưng cần đơn vị vận hành, chi phí 30–40% doanh thu. Cho thuê tháng ổn định, ít công, chi phí khoảng 10% nhưng giá thấp hơn: studio khu vực khoảng 18–20 triệu/tháng.'),
        ('Tỷ lệ lấp đầy bao nhiêu là hợp lý?', 'Bài toán của chủ đầu tư dùng 60%. Khách sạn Sun Group tại miền Trung đạt 81,3% năm 2026; mùa mưa (khoảng tháng 9–12) thường thấp hơn.'),
        ('Kết quả bảng tính có phải cam kết?', 'Không. Đây là ước tính theo giả định; kết quả thực tế phụ thuộc giá mua, mùa du lịch, cách vận hành và chi phí thực tế.')])
    b = ('<section class="sec nv" style="padding:30px 0 40px"><div class="wrap">' + cr.replace('class="crumb"', 'class="crumb" style="color:#AFC0DA"') +
         '<span class="ey" style="margin-top:14px">Sun Saphia Residence · Đà Nẵng</span><h1 class="dp" style="color:#fff">Bảng tính <b>dòng tiền</b> cho thuê</h1>'
         '<p class="lead" style="color:#C9D6EA">Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng. Anh/chị chọn loại căn, kéo các thanh để tính thử tiền về túi mỗi tháng theo ý mình.</p>'
         '</div></section>')
    b += '<section class="sec alt" style="padding-top:30px"><div class="wrap">' + calc_page.page_body() + '</div></section>'
    b += ('<section class="sec" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>dòng tiền cho thuê</b>', 'o') + fq +
          '<h3 style="margin-top:26px">Xem thêm</h3>' + related('/tinh-dong-tien') + '</div></section>')
    b += cta_block('Web – tính dòng tiền cuối trang', title='Nhận <b>bảng tính chi tiết</b> theo căn anh/chị chọn')
    title = 'Bảng tính dòng tiền cho thuê căn hộ Sun Saphia Residence Đà Nẵng'
    desc = 'Tự tính tiền cho thuê căn hộ Sun Saphia Residence: Studio, 1PN+, 2PN, cho thuê ngày hoặc tháng, giá thuê, lấp đầy, chi phí, lợi nhuận và thời gian hoàn vốn.'
    return page('/tinh-dong-tien', title, desc, 'tính dòng tiền căn hộ, cho thuê căn hộ đà nẵng, lợi nhuận cho thuê studio, airbnb đà nẵng, sun saphia cho thuê',
                b, [article_ld(title, desc, MAIN + '/tinh-dong-tien'), cld, fld], '/tinh-dong-tien')

def vi_sao():
    P = '/vi-sao-sun-group'
    hero, cld = sub_hero(P, 'Vì sao mặt biển', 'Có phải lần đầu tiên Sun Group làm <b>căn hộ cao tầng ngay mặt biển</b> Đà Nẵng?',
                         'Đúng. Sun Saphia Residence là dự án căn hộ cao tầng mặt biển đầu tiên của Sun Group tại Đà Nẵng (trước đó tập đoàn mới có resort, biệt thự biển), ra mắt tại Kick-off 23/10/2026. Bài viết phân tích 6 lý do khiến thời điểm này và vị trí này phù hợp: '
                         'quỹ đất mặt biển gần như cạn, du lịch Đà Nẵng tăng gần 30%, hạ tầng trục biển và đường sắt đô thị, dân số mới sau sáp nhập, lãi suất đi xuống và nhu cầu căn hộ nhỏ để ở – cho thuê.',
                         'thap-tren-cao-ngay', 'Sun Saphia Residence trên trục biển Võ Nguyên Giáp – Trường Sa nhìn từ trên cao', 'Web – vì sao mặt biển đầu trang')
    fq, fld = faq([
        ('Sun Saphia Residence có phải căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng?', 'Đúng. Dự án do Sun Property – thành viên Tập đoàn Sun Group – phát triển, được giới thiệu tại Kick-off 23/10/2026 là dự án căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng, trên trục Võ Nguyên Giáp – Trường Sa, cách bãi tắm Sơn Thủy chỉ hơn 300 m. Trước đó Sun Group đã có resort và biệt thự biển (InterContinental, Premier Village), nhưng đây là sản phẩm căn hộ cao tầng mặt biển đầu tiên.'),
        ('Sun Group đã làm những dự án nào ở Đà Nẵng?', 'Du lịch – nghỉ dưỡng: Sun World Ba Na Hills (cáp treo, Cầu Vàng), InterContinental Danang Sun Peninsula Resort, Premier Village Danang Resort, Sun World Asia Park; biệt thự biển tại Premier Village. Căn hộ: Sun Cosmo, Sun Ponte, Sun Symphony ven sông Hàn; Sun Galaxy Complex; FourS Tower (Sun Riverpolis). Sun Saphia Residence là dự án căn hộ cao tầng mặt biển đầu tiên.'),
        ('Khu đất trước Sun Saphia sẽ làm gì?', 'UBND TP Đà Nẵng đã phê duyệt dự án Công viên công cộng (Quyết định 2958/QĐ-UBND) trên khoảng 2,45 ha đất thu hồi từ dự án Hòn Ngọc Á Châu, tổng mức đầu tư hơn 47 tỷ đồng, giai đoạn 2025–2027, gồm quảng trường biển, đường dạo, khu vui chơi, bãi đậu xe, khu tắm nước ngọt.'),
        ('Vì sao căn hộ mặt biển ở Đà Nẵng hiếm?', 'Biển là tài nguyên hữu hạn; dải đất ven biển Đà Nẵng phần lớn đã dành cho resort, khách sạn và không gian công cộng. Bãi biển là tài sản công, nên căn hộ có thể nhìn thẳng ra biển và đi bộ ra bãi tắm chỉ còn rất ít vị trí.'),
        ('Căn hộ mặt biển Đà Nẵng đang chào bán giá bao nhiêu?', 'Theo giá chào bán trình bày tại Kick-off: studio khoảng 5,2–10,5 tỷ, 1BR 7,7–11,5 tỷ, 2BR 17,4–21,7 tỷ tùy dự án (The Soleil, Futa Residence, Nobu). Sun Saphia Residence dự kiến chỉ từ khoảng 1,8 tỷ/căn, thanh toán khoảng 25% đến khi nhận nhà.'),
        ('Mua căn hộ mặt biển để cho thuê có tốt không?', 'Đà Nẵng đón 15,86 triệu lượt khách 9 tháng đầu 2026 (+29,6%); khách sạn Sun Group miền Trung lấp đầy 81,3% năm 2026. Studio view biển đang cho thuê 2,2–2,9 triệu/đêm ngoài mùa cao điểm. Kết quả thực tế phụ thuộc giá mua, mùa vụ và cách vận hành.'),
        ('Khi nào mở bán Sun Saphia Residence?', 'Mở bán từ 05/12/2026 tại sự kiện bán hàng của chủ đầu tư ở Đà Nẵng; bàn giao dự kiến tháng 11/2028. Đăng ký nhận thông tin, bảng giá là miễn phí.')])
    b = hero
    b += tldr('vì sao Sun Group ra mắt căn hộ mặt biển tại Đà Nẵng', [
        ('Hành trình', 'Núi (Bà Nà) → resort, biệt thự biển (InterContinental, Premier Village) → căn hộ sông Hàn (Sun Cosmo, Ponte, Symphony) → Nam trung tâm (Galaxy, FourS) → căn hộ cao tầng mặt biển (Saphia)'),
        ('1. Quỹ đất', 'Đất mặt biển Đà Nẵng gần như cạn; khu Saphia là một trong rất ít vị trí căn hộ đi bộ ra biển (~300 m)'),
        ('2. Du lịch', '15,86 triệu lượt khách 9 tháng 2026 (+29,6%); Đà Nẵng là 1 trong 3 cực tăng trưởng du lịch cả nước'),
        ('3. Hạ tầng', 'Mở rộng trục biển 2.633 tỷ; ga LRT 09 cách ~500 m; Khu thương mại tự do Đà Nẵng'),
        ('4. Dân số', '~3 triệu dân sau sáp nhập Quảng Nam; di cư ròng 15–16 nghìn người/năm'),
        ('5. Thời điểm', 'Lãi suất cho vay đồng loạt giảm 10/2026; Nghị quyết 278/NQ-CP định hình lại giá trị căn hộ có thời hạn'),
        ('6. Sản phẩm', 'Studio, 1BR+ diện tích gọn, vốn vừa sức, hợp để ở và cho thuê – 513/782 căn là Studio')])
    b += ('<section class="sec alt"><div class="wrap">' + sh('1', 'Quỹ đất', 'Đất mặt biển Đà Nẵng – <b>gần như không còn</b>', 'o') +
          '<div class="g2"><div class="txt just"><p>Biển là tài nguyên hữu hạn. Dải đất ven biển Đà Nẵng từ Sơn Trà về Hội An phần lớn đã thuộc về resort, khách sạn và không gian công cộng; '
          'bãi biển và vùng nước biển là tài sản công do Nhà nước quản lý. Vì vậy những vị trí <b>căn hộ để ở</b> mà đi bộ được ra biển là rất hiếm.</p>'
          '<p>Sun Saphia Residence nằm ở giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, trên khu đất 3.720,1 m², cách bãi tắm Sơn Thủy chỉ hơn 300 m qua công viên ven biển. '
          'Phía trước, thành phố thu hồi khoảng <b>2,45 ha</b> đất của dự án Hòn Ngọc Á Châu bỏ hoang để làm <b>công viên công cộng hơn 47 tỷ đồng</b> (Quyết định 2958/QĐ-UBND, giai đoạn 2025–2027) với quảng trường biển, đường dạo, khu vui chơi – tầm nhìn ra biển được giữ thoáng. <a class="lk" href="{M}/quy-hoach">Xem bản vẽ và 4 quy hoạch quanh dự án →</a></p>'
          '<ul class="ck"><li>Trước mặt là biển Mỹ Khê – Sơn Thủy</li><li>Sau lưng là sông Hàn, bên cạnh là Ngũ Hành Sơn</li><li><b>3 đường xuống biển</b> ngay trước khu Saphia – băng qua đường là tới bãi cát</li><li>Chuỗi 3 công viên bãi tắm: Sơn Thủy, công viên đối diện, Huyền Trân Công Chúa</li></ul></div>'
          + '<div style="display:flex;flex-direction:column;gap:18px">' + ('<figure class="fg"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 900px" width="1600" height="785" alt="Ảnh vệ tinh khu Saphia: Sun Saphia Residence bên đường ven biển Võ Nguyên Giáp – Trường Sa, phía trước có 3 đường xuống biển Mỹ Khê – Sơn Thủy" loading="lazy" decoding="async"><figcaption>3 đường xuống biển ngay trước khu Saphia (ảnh vệ tinh theo tài liệu Kick-off)</figcaption></figure>' % ((RAW + '120376417ef276742a1870df38743bff7bb94046/landing/sun-saphia/v4/img/ba-duong-xuong-bien',) * 3)) + ('<figure class="fg"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 900px" width="1600" height="786" alt="Bản đồ vị trí Sun Saphia Residence tại giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận, cách biển Mỹ Khê – Sơn Thủy chỉ hơn 300 m, phía trước là khu đất quy hoạch công viên" loading="lazy" decoding="async"><figcaption>Vị trí dự án trên ảnh vệ tinh – trước mặt là khu đất ven biển quy hoạch công viên, rồi tới bãi biển</figcaption></figure>' % ((RAW + '07557a38e28b15379350b5b9ac36fc91356ef704/landing/sun-saphia/v4/img/vi-tri-saphia',) * 3)) + '</div>' + '</div></div></section>')
    b += pband('Căn hộ cao tầng <b>mặt biển đầu tiên</b>', 'Tòa tháp 30 tầng – 114 m của Sun Group trên trục biển Võ Nguyên Giáp – Trường Sa.', 'Vì sao mặt biển – dải ảnh tòa tháp')
    b += ('<section class="sec"><div class="wrap">' + sh('2', 'Hành trình Sun Group', 'Từ núi, qua sông, <b>ra biển</b> Đà Nẵng', 'n') +
          '<div class="txt just"><p>Bà Nà Hills là dự án đầu tiên đánh dấu chặng đường của Sun Group tại Việt Nam (từ 2007). Gần 20 năm qua, tập đoàn đã đi một vòng trọn vẹn quanh Đà Nẵng: '
          '<b>lên núi</b> với Bà Nà, <b>ra bán đảo và bờ biển</b> với khu nghỉ dưỡng, biệt thự biển, <b>về sông Hàn</b> với chuỗi căn hộ trung tâm, mở rộng <b>về phía Nam</b> – và nay là <b>căn hộ cao tầng mặt biển đầu tiên</b>: Sun Saphia Residence.</p></div>'
          '<div class="g4 jr">'
          '<div class="card"><span class="n">CHẶNG 1 · NÚI</span><h3 class="oc"><a href="https://banahills.sunworld.vn/" target="_blank" rel="noopener">Sun World Ba Na Hills</a></h3><p>Cáp treo Bà Nà (2009) giữ 2 kỷ lục Guinness, tuyến dài 5.042,62 m; Cầu Vàng (6/2018) thành biểu tượng du lịch Đà Nẵng ra thế giới.</p></div>'
          '<div class="card"><span class="n">CHẶNG 2 · RESORT &amp; BIỆT THỰ BIỂN</span><h3 class="oc">InterContinental · Premier Village</h3><p><a href="https://www.danang.intercontinental.com/" target="_blank" rel="noopener">InterContinental Danang Sun Peninsula Resort</a> trên bán đảo Sơn Trà – được World Travel Awards vinh danh khu nghỉ dưỡng sang trọng hàng đầu thế giới; Premier Village Danang Resort với các biệt thự ven biển Võ Nguyên Giáp. Cùng Sun World Asia Park bên sông Hàn.</p></div>'
          '<div class="card"><span class="n">CHẶNG 3 · SÔNG HÀN</span><h3 class="oc">Sun Cosmo · Sun Ponte · Sun Symphony</h3><p>Chuỗi căn hộ ven sông Hàn: Sun Cosmo (cầu Trần Thị Lý, tòa The Panoma đã bàn giao), Sun Ponte (cạnh cầu Rồng, 2 tháp 26 tầng, gần 500 căn), <a href="https://www.sun-symphony5.com/" target="_blank" rel="noopener">Sun Symphony</a> (bến Bạch Đằng, 3 tháp, khoảng 1.313 căn) – đã lần lượt bàn giao cho cư dân.</p></div>'
          '<div class="card"><span class="n">CHẶNG 4 · NAM TRUNG TÂM</span><h3 class="oc">Sun Galaxy · FourS Tower</h3><p><a href="https://www.sun-galaxy-complex.com.vn/" target="_blank" rel="noopener">Sun Galaxy Complex</a> 47 tầng cạnh cầu Trần Thị Lý (căn hộ mang thương hiệu Accor); <a href="https://www.sun-fours-tower.com/" target="_blank" rel="noopener">FourS Tower</a> trong khu đô thị Sun Riverpolis, Ngũ Hành Sơn – đã mở bán tháp F2 (Tháp Mùa Xuân).</p></div>'
          '</div>'
          '<div class="g2" style="margin-top:22px;align-items:center"><div class="sbox2"><span class="ey">CHẶNG 5 · BIỂN</span><h3 class="dp" style="font-size:30px;margin:6px 0 10px">Căn hộ cao tầng mặt biển – <b>mảnh ghép còn thiếu</b></h3>'
          '<p class="just">Sun Group đã có núi (Bà Nà), có sông (chuỗi căn hộ sông Hàn), có resort và <b>biệt thự biển</b> – nhưng chưa có <b>căn hộ cao tầng</b> nào ngay mặt biển Đà Nẵng. Biệt thự biển giá trị lớn, số lượng ít; căn hộ cao tầng mở cánh cửa sở hữu “nhà mặt biển” cho nhiều người hơn, với vốn vừa sức. Saphia lấp đúng khoảng trống đó: '
          'trên trục Võ Nguyên Giáp – Trường Sa, cách bãi tắm Sơn Thủy chỉ hơn 300 m, tầm nhìn cùng lúc về biển Mỹ Khê, sông Hàn và Ngũ Hành Sơn. '
          'Vì vậy thông điệp của dự án là <b>“Trước mặt là Biển · Sau lưng là Sông · Bên cạnh là Núi”</b>.</p></div>'
          '<div><ul class="ck"><li><b>Kinh nghiệm bàn giao</b> – chuỗi căn hộ sông Hàn đã về tay cư dân, người mua có thể đến xem chất lượng thực tế</li>'
          '<li><b>Thương hiệu cho thuê</b> – các tòa Sun Group sông Hàn (như The Panoma) đang cho thuê 18–35 triệu/tháng, là mốc tham chiếu cho căn mặt biển</li>'
          '<li><b>Hệ sinh thái du lịch</b> – Bà Nà, Sun World, resort của tập đoàn kéo khách về Đà Nẵng, tạo nguồn khách thuê</li>'
          '<li><b>Bước lên của sản phẩm</b> – từ căn hộ ven sông và biệt thự biển sang căn hộ cao tầng mặt biển: quỹ đất hiếm hơn, vốn vừa sức hơn biệt thự, dòng tiền nghỉ dưỡng rõ hơn</li></ul>'
          '<a class="lk" href="{M}/cho-thue">So sánh giá thuê các tòa ven sông →</a></div></div>'
          '<p class="src">Nguồn: báo chí (VnExpress, Reatimes, Cafeland…) và thông tin chủ đầu tư công bố; quy mô, tiến độ từng dự án theo công bố của chủ đầu tư. '
          'Phần phân tích là góc nhìn của đại lý phân phối TATILAND, không phải phát biểu chính thức của chủ đầu tư.</p></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('3', 'Du lịch', 'Du lịch Đà Nẵng <b>tăng gần 30%</b>', 'y') +
          '<div class="stats"><div><b>15,86 triệu</b><span>lượt khách 9 tháng 2026 · +29,6%</span></div><div><b>7,69 triệu</b><span>khách quốc tế · +28,9%</span></div>'
          '<div><b>52.945 tỷ</b><span>doanh thu du lịch · +26,2%</span></div><div><b>81,3%</b><span>lấp đầy khách sạn Sun Group miền Trung 2026</span></div></div>'
          '<div class="g2" style="margin-top:22px"><div class="txt just"><p>Nghị quyết 26 xác định Đà Nẵng là 1 trong 3 cực tăng trưởng du lịch cùng Hà Nội và TP.HCM. Mục tiêu đến 2030 của cả nước: 45–50 triệu lượt khách quốc tế và 80–90 tỷ USD doanh thu du lịch.</p>'
          '<p>Khách ngày càng ưu tiên chỗ ở phía biển. Studio view biển Đà Nẵng đang cho thuê <b>2,2–2,9 triệu/đêm</b>, 1BR+ <b>3,3–3,7 triệu/đêm</b> ngoài mùa cao điểm – nền cầu thuê cho căn hộ mặt biển.</p>'
          '<a class="lk" href="{M}/cho-thue">Xem dòng tiền cho thuê →</a></div>'
          + fig('khach-du-lich', 'Khách du lịch trên bãi biển Đà Nẵng', 'Khách du lịch đến Đà Nẵng vì biển') + '</div>'
          '<p class="src">Nguồn: Sở VH-TT-DL, Cục Thống kê TP Đà Nẵng (9 tháng 2026) · Sun Group · theo tài liệu Kick-off.</p></div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('4', 'Hạ tầng', 'Hạ tầng <b>mở đường</b> cho trục biển', 'o') +
          '<div class="g3"><div class="card"><span class="n">TRỤC BIỂN</span><h3 class="oc">2.633 tỷ</h3><p>Mở rộng đường Võ Nguyên Giáp, Trường Sa, Lạc Long Quân – trục chính trước dự án.</p></div>'
          '<div class="card"><span class="n">ĐƯỜNG SẮT ĐÔ THỊ</span><h3 class="oc">~500 m tới ga LRT 09</h3><p>Tuyến sân bay – Hội An, giai đoạn 1 dự kiến khởi công 2/2027.</p></div>'
          '<div class="card"><span class="n">KHU THƯƠNG MẠI TỰ DO</span><h3 class="oc">QĐ 1142/QĐ-TTg</h3><p>Khu thương mại tự do Đà Nẵng (6/2025) kéo theo chuyên gia, doanh nghiệp; Galaxy – Downtown cách 4 km.</p></div></div>'
          '<p style="margin-top:14px"><a class="lk" href="{M}/quy-hoach">Sơ đồ 4 quy hoạch quanh Sun Saphia và link nguồn từng dự án →</a></p>'
          '<div class="g2" style="margin-top:20px">' + fig('mo-rong-duong-bien', 'Tuyến đường ven biển Võ Nguyên Giáp – Trường Sa được mở rộng', 'Trục biển Võ Nguyên Giáp – Trường Sa mở rộng (2.633 tỷ)')
          + fig('lrt-ban-do', 'Bản đồ quy hoạch tuyến đường sắt đô thị sân bay – Hội An đi qua khu Ngũ Hành Sơn', 'Tuyến đường sắt đô thị sân bay – Hội An (quy hoạch)') + '</div></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('5', 'Dân số', 'Đà Nẵng mới – <b>~3 triệu dân</b>', 'n') + migration() + '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('6', 'Thời điểm', 'Lãi suất giảm, <b>chính sách mở</b>', 'y') +
          '<div class="g2"><div class="txt just"><p>Tháng 10/2026, Ngân hàng Nhà nước yêu cầu giảm lãi suất; Agribank, Vietcombank, BIDV, MB, ACB, Sacombank… đồng loạt giảm lãi suất cho vay. '
          'Tín dụng khách sạn, khu nghỉ dưỡng được tách khỏi dư nợ bất động sản để thúc đẩy du lịch nghỉ dưỡng.</p>'
          '<p>Nghị quyết 278/NQ-CP (18/9/2026) xác định thời hạn sử dụng chung cư theo niên hạn công trình – Sun Saphia Residence là công trình cấp I, niên hạn 100 năm.</p>'
          '<a class="lk" href="{M}/phap-ly">Xem pháp lý chi tiết →</a></div>' + nq278() + '</div></div></section>')
    b += ('<section class="sec alt"><div class="wrap">' + sh('7', 'Sản phẩm', 'Căn nhỏ – <b>vừa túi tiền, dễ cho thuê</b>', 'o') +
          '<div class="txt just"><p>Thay vì căn lớn giá chục tỷ như phần lớn căn hộ ven biển đang chào bán, Sun Saphia Residence tập trung căn gọn: <b>513 Studio 30–31 m²</b>, 108 căn 1BR+ 50–51 m², 133 căn 2BR 60–70 m², trần cao 3,5 m. '
          'Vốn vào vừa sức người trẻ, người mua second home và nhà đầu tư cho thuê.</p></div>' + price_table() +
          '<p style="margin-top:14px"><a class="lk" href="{M}/bang-gia">Xem bảng giá &amp; tính vay →</a> · <a class="lk" href="{M}/mat-bang">Chọn căn trên mặt bằng →</a></p></div></section>')
    b += ('<section class="sec" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp: <b>căn hộ mặt biển</b> Sun Group Đà Nẵng', 'n') + fq +
          '<h3 style="margin-top:26px">Xem thêm</h3>' + related(P) + '</div></section>')
    b = bands_at(b, [(2, band('Căn hộ mặt biển có hạn – đợt đầu chọn căn đẹp nhất', 'Nhận bảng giá gốc và mặt bằng căn trống qua Zalo.', 'Nhận bảng giá sớm', 'Vì sao mặt biển – giữa trang', ('/bang-gia', 'Xem bảng giá'))),
                     (5, band('Muốn biết căn nào cho thuê tốt nhất?', 'Nhận bảng tính dòng tiền theo căn anh/chị quan tâm.', 'Nhận bảng tính', 'Vì sao mặt biển – dòng tiền', ('/tinh-dong-tien', 'Tự tính dòng tiền')))])
    b += cta_block('Web – vì sao mặt biển cuối trang', title='Sở hữu căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng')
    title = 'Có phải lần đầu tiên Sun Group làm căn hộ cao tầng ngay mặt biển Đà Nẵng?'
    desc = 'Đúng. Sun Saphia Residence là căn hộ cao tầng mặt biển đầu tiên của Sun Group tại Đà Nẵng. Vì sao là lúc này: đất biển hiếm, du lịch +29,6%, lãi suất giảm.'
    return page(P, title, desc, 'căn hộ mặt biển đầu tiên sun group, căn hộ cao tầng mặt biển đà nẵng, vì sao sun group đà nẵng, các dự án sun group đà nẵng, sun saphia residence',
                b, [article_ld(title, desc, MAIN + P, '2026-10-24', '2026-10-24'), cld, fld], P)

def cong_vien():
    P = '/quy-hoach'
    VT = RAW + '07557a38e28b15379350b5b9ac36fc91356ef704/landing/sun-saphia/v4/img/vi-tri-saphia'
    hero_img = ('<img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 900px" width="1600" height="786" '
                'alt="Ảnh vệ tinh có chú thích: Sun Saphia Residence và khu đất ven biển phía trước quy hoạch công viên công cộng khoảng 2,45 ha" fetchpriority="high" decoding="async">') % (VT, VT, VT)
    hero, cld = sub_hero(P, 'Quy hoạch quanh dự án', 'Quy hoạch quanh Sun Saphia: <b>4 dự án hạ tầng</b> thay đổi khu biển Ngũ Hành Sơn',
                         'Ngay trước Sun Saphia Residence là công viên công cộng 2,45 ha (QĐ 2958/QĐ-UBND, hơn 47 tỷ đồng); mặt tiền là trục biển Võ Nguyên Giáp – Trường Sa được đưa vào nhóm dự án ưu tiên với vốn dự kiến 2.633 tỷ; cách khoảng 500 m là ga đường sắt đô thị sân bay – Hội An (dự kiến khởi công 2/2027); '
                         'cách khoảng 2,5 km là Công viên văn hóa lịch sử Ngũ Hành Sơn. Bài viết tổng hợp bản vẽ, hồ sơ, mốc thời gian và link nguồn đầy đủ để anh/chị tự kiểm chứng.',
                         hero_img, '', 'Web – quy hoạch đầu trang')
    fq, fld = faq([
        ('Khu đất trước Sun Saphia Residence quy hoạch làm gì?', 'Làm công viên công cộng. TP Đà Nẵng thu hồi khoảng 2,45 ha ở phía Nam dự án KDL ven biển Hòn Ngọc Á Châu (phường Ngũ Hành Sơn) và phê duyệt dự án đầu tư xây dựng Công viên công cộng theo Quyết định 2958/QĐ-UBND.'),
        ('Công viên rộng bao nhiêu, đầu tư bao nhiêu?', 'Khoảng 2,45 ha, tổng mức đầu tư hơn 47 tỷ đồng từ vốn ngân sách thành phố. Chủ đầu tư là Ban Quản lý dự án đầu tư xây dựng các công trình dân dụng, công nghiệp và hạ tầng kỹ thuật Đà Nẵng.'),
        ('Khi nào công viên hoàn thành?', 'Thời gian thực hiện dự án theo thông tin công bố là giai đoạn 2025–2027. Tiến độ thực tế phụ thuộc giải phóng mặt bằng và thi công.'),
        ('Công viên có những gì?', 'Theo bản vẽ phương án điều chỉnh (24.488 m², rộng khoảng 88 m, dài khoảng 272 m từ đường Trường Sa ra biển): bãi đậu xe, vịnh dừng xe, đường dạo, sân nền, sân tập thể dục, khu vui chơi trẻ em, khu dã ngoại, quảng trường biển, khu tổ chức sự kiện, nhà vệ sinh công cộng, gian lam che nắng và cây xanh cảnh quan.'),
        ('Bên cạnh còn dự án nào?', 'Dự án Công viên, Câu lạc bộ thể thao biển và Bãi tắm Sơn Thủy (khoảng 3,1 ha, mật độ xây dựng khoảng 3,9%) đã có phương án kỹ thuật khảo sát xây dựng được phê duyệt theo Quyết định 130 ngày 20/3/2025.'),
        ('Công viên ảnh hưởng gì tới Sun Saphia Residence?', 'Khoảng không trước dự án được giữ làm không gian xanh công cộng thay vì công trình cao tầng, nên tầm nhìn ra biển thoáng hơn; cư dân và khách thuê có thêm không gian dạo bộ, vui chơi, đường ra biển. Đây là nhận định của đại lý, không phải cam kết của chủ đầu tư.'),
        ('Đường Võ Nguyên Giáp trước Sun Saphia có mở rộng không?', 'Có trong kế hoạch: TP Đà Nẵng đưa dự án mở rộng tuyến Võ Nguyên Giáp – Trường Sa – Lạc Long Quân vào nhóm dự án ưu tiên “luồng xanh”, vốn dự kiến 2.633 tỷ đồng (Tuổi Trẻ, 10/2026). Mặt cắt và thời gian khởi công chưa công bố.'),
        ('Ga đường sắt đô thị gần Sun Saphia ở đâu?', 'Theo tài liệu Kick-off, ga LRT 09 cách dự án khoảng 500 m. Tuyến sân bay Đà Nẵng – Hội An (giai đoạn 1, 30,2 km, 14 ga) đang ở bước đề xuất PPP, nhà đầu tư dự kiến khởi công 2/2027.'),
        ('Công viên Ngũ Hành Sơn cách Sun Saphia bao xa?', 'Khoảng 2,5 km. Công viên văn hóa lịch sử Ngũ Hành Sơn rộng khoảng 92,46 ha, đang giải phóng mặt bằng; các dự án thành phần gồm vườn thiền, vườn tượng, bảo tháp Báo Thiên cao 58 m.'),
        ('Thông tin này lấy từ đâu?', 'Từ các bài báo của TTXVN (Báo Tin tức), VietnamPlus, Báo Văn Hóa, Tuổi Trẻ, Báo Pháp luật đưa tin về Quyết định 2958/QĐ-UBND; link bài gốc ở cuối trang. Văn bản gốc tra cứu trên cổng thông tin của UBND TP Đà Nẵng.')])
    b = hero
    b += tldr('quy hoạch quanh Sun Saphia Residence', [
        ('1. Công viên trước dự án', 'Công viên công cộng 2,45 ha, hơn 47 tỷ đồng, QĐ 2958/QĐ-UBND, 2025–2027'),
        ('2. Trục biển', 'Mở rộng Võ Nguyên Giáp – Trường Sa – Lạc Long Quân, vốn dự kiến 2.633 tỷ, dự án "luồng xanh"'),
        ('3. Đường sắt đô thị', 'Sân bay – Hội An – Chu Lai ~103 km, ~265.972 tỷ (đề xuất PPP), dự kiến khởi công 2/2027; ga gần dự án ~500 m'),
        ('4. Ngũ Hành Sơn', 'Công viên văn hóa lịch sử ~92,46 ha; quy hoạch danh thắng QĐ 822/QĐ-TTg; vườn thiền, bảo tháp Báo Thiên 58 m'),
])
    def srcs(items):
        return '<p class="src" style="margin-top:12px">Nguồn: ' + ' · '.join('<a href="%s" target="_blank" rel="noopener">%s</a>' % (u, t) for t, u in items) + '</p>'
    b += ('<section class="sec"><div class="wrap">' + sh('★', 'Tổng quan', '4 quy hoạch – <b>tính từ Sun Saphia</b>', 'o') +
          '<div class="g4">'
          '<a class="card" href="#cong-vien" style="text-decoration:none;color:inherit;border-top:6px solid #2f9e6a"><span class="n">0 M · NGAY TRƯỚC DỰ ÁN</span><h3 class="oc">Công viên 2,45 ha</h3><p>Hơn 47 tỷ đồng, QĐ 2958/QĐ-UBND, 2025–2027. Kèm bãi tắm Sơn Thủy ~3,1 ha.</p><span class="lk">Xem bản vẽ →</span></a>'
          '<a class="card" href="#truc-bien" style="text-decoration:none;color:inherit;border-top:6px solid #E96118"><span class="n">MẶT TIỀN DỰ ÁN</span><h3 class="oc">Trục biển 2.633 tỷ</h3><p>Mở rộng Võ Nguyên Giáp – Trường Sa – Lạc Long Quân, nhóm dự án ưu tiên “luồng xanh”.</p><span class="lk">Xem chi tiết →</span></a>'
          '<a class="card" href="#duong-sat" style="text-decoration:none;color:inherit;border-top:6px solid #275286"><span class="n">~500 M TỚI GA</span><h3 class="oc">Đường sắt đô thị</h3><p>Sân bay – Hội An, giai đoạn 1 dài 30,2 km, 14 ga; dự kiến khởi công 2/2027.</p><span class="lk">Xem chi tiết →</span></a>'
          '<a class="card" href="#ngu-hanh-son" style="text-decoration:none;color:inherit;border-top:6px solid #FFAA01"><span class="n">~2,5 KM</span><h3 class="oc">Công viên Ngũ Hành Sơn</h3><p>~92,46 ha văn hóa – lịch sử – tâm linh; vườn thiền, bảo tháp Báo Thiên 58 m.</p><span class="lk">Xem chi tiết →</span></a>'
          '</div>'
          + ('<figure class="fg" style="margin-top:22px"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 1100px" width="1600" height="1180" '
             'alt="Sơ đồ quy hoạch quanh Sun Saphia Residence: công viên 2,45 ha ngay trước dự án, trục biển Võ Nguyên Giáp – Trường Sa mở rộng, ga đường sắt đô thị cách khoảng 500 m, công viên văn hóa lịch sử Ngũ Hành Sơn cách khoảng 2,5 km" loading="lazy" decoding="async">'
             '<figcaption>Sơ đồ 4 quy hoạch quanh Sun Saphia – bờ biển, sông theo Google Maps; hướng tuyến đường sắt theo tài liệu Kick-off, minh họa</figcaption></figure>') % ((RAW + '68c1e86b7ea36c01f79e9e0a49b668d2cf9f2498/landing/sun-saphia/v4/img/so-do-quy-hoach',) * 3)
          + '<p class="src" style="margin-top:12px">Khoảng cách ước tính theo bản đồ; trạng thái từng dự án ghi rõ trong từng mục (đã phê duyệt / đang đề xuất).</p></div></section>')
    H = RAW + 'c0db44c75500ffa5396166a597a896cd3f37b793/landing/sun-saphia/v4/img/'
    def hf(name, w, h, alt, cap, style=''):
        return ('<figure class="fg" style="margin:0;%s"><img src="%s%s.webp" width="%d" height="%d" alt="%s" loading="lazy" decoding="async" style="background:#fff">'
                '<figcaption>%s</figcaption></figure>') % (style, H, name, w, h, alt, cap)
    b += ('<section class="sec alt" id="cong-vien"><div class="wrap">' + sh('1', 'Công viên trước dự án', 'Khu đất công viên <b>ngay trước thềm</b> Sun Saphia', 'o') +
          '<div class="g2" style="align-items:start"><div><div class="txt just">'
          '<p>Sun Saphia Residence nằm ở giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa. Băng qua đường Trường Sa là dải đất ven biển của dự án KDL Hòn Ngọc Á Châu – khu đất khởi công từ năm 2010 rồi bỏ hoang nhiều năm.</p>'
          '<p>Thành phố đã thống nhất với chủ đầu tư thu hồi <b>khoảng 2,45 ha ở phía Nam</b> dự án để làm <b>công viên công cộng</b>. Trên sơ đồ quy hoạch, khu đất được đánh dấu <b>“Vị trí quy hoạch”</b> – một dải chạy từ đường Trường Sa thẳng ra bờ biển.</p>'
          '<ul class="ck"><li>Chỉ hơn <b>300 m</b> từ Sun Saphia ra mép biển</li><li>Không gian công cộng – không xây cao tầng chắn tầm nhìn</li><li>Nằm trong chuỗi công viên bãi tắm ven biển Ngũ Hành Sơn</li></ul></div>'
          + fig('khu-dat-cong-vien', 'Ảnh vệ tinh khu vực Sun Saphia Residence và dải đất ven biển phía trước, nơi quy hoạch công viên công cộng', 'Ảnh vệ tinh khu vực – dải đất ven biển phía trước dự án') + '</div>'
          + hf('quy-hoach-vi-tri-cong-vien', 946, 1285, 'Bản đồ quy hoạch khu ven biển Ngũ Hành Sơn, đánh dấu vị trí quy hoạch công viên công cộng giữa các khu du lịch ven biển', 'Sơ đồ “Vị trí quy hoạch” trong hồ sơ dự án công viên') + '</div></div></section>')
    leg = [('1–2', 'Lối vào, trục đường dạo chính từ đường Trường Sa'), ('3', 'Cây xanh cảnh quan'), ('4', 'Thảm cỏ lớn phục vụ hoạt động dã ngoại'),
           ('5 · C', 'Khu vui chơi thiếu nhi, thiết bị trò chơi trẻ em'), ('6', 'Nhà vệ sinh công cộng'), ('7 · E', 'Quảng trường biển – không gian tổ chức sự kiện, bậc cấp ghế ngồi'),
           ('8 · B', 'Gian lam che nắng, ghế ngồi'), ('D', 'Thiết bị tập thể dục'), ('P · A', 'Bãi đỗ xe, vịnh dừng xe sát đường Trường Sa')]
    b += ('<section class="sec"><div class="wrap">' + sh('2', 'Bản vẽ phương án', 'Công viên 2,45 ha <b>có gì?</b>', 'y') +
          '<div class="g2" style="align-items:start">'
          + hf('mat-bang-cong-vien-2-45ha', 784, 1279, 'Bản vẽ mặt bằng phương án điều chỉnh công viên công cộng 24.488 m², rộng khoảng 88 m, dài khoảng 272 m, từ đường Trường Sa ra biển', 'Mặt bằng “Phương án điều chỉnh” – công viên công cộng (hồ sơ dự án)') +
          '<div><div class="g3" style="gap:12px;margin-bottom:16px"><div class="card" style="padding:16px"><span class="n">DIỆN TÍCH</span><h3 class="oc">24.488 m²</h3><p>≈ 2,45 ha khu điều chỉnh quy hoạch</p></div>'
          '<div class="card" style="padding:16px"><span class="n">KÍCH THƯỚC</span><h3 class="oc">~88 × 272 m</h3><p>Từ đường Trường Sa thẳng ra biển</p></div>'
          '<div class="card" style="padding:16px"><span class="n">VỐN</span><h3 class="oc">47+ tỷ</h3><p>Ngân sách TP · QĐ 2958/QĐ-UBND</p></div></div>'
          '<div class="card" style="padding:20px"><span class="n">CHÚ THÍCH TRÊN BẢN VẼ</span><ul class="ck" style="margin-top:8px">'
          + ''.join('<li><b>%s</b> – %s</li>' % x for x in leg) + '</ul>'
          '<p class="src" style="margin-top:8px">Hai bên: dự án KDL ven biển Hòn Ngọc Á Châu (đang nghiên cứu điều chỉnh quy hoạch) và lối xuống biển khu The Song (đã thi công).</p></div>'
          + hf('phoi-canh-quang-truong-bien', 946, 323, 'Phối cảnh quảng trường biển và đường dạo trong công viên công cộng ven biển', 'Phối cảnh quảng trường biển trong hồ sơ dự án', 'margin-top:16px') + '</div></div></div></section>')
    tl = [('2010', '#8a9ab0', 'Hòn Ngọc Á Châu khởi công', 'Dự án KDL ven biển khoảng 12 ha khởi công, triển khai thời gian ngắn rồi bỏ hoang nhiều năm.', ''),
          ('07/2025', '#d99a00', 'Thống nhất thu hồi 2,45 ha', 'Thành phố thống nhất thu hồi khoảng 2,45 ha phía Nam dự án để làm công viên công cộng, đầu tư khoảng 47 tỷ đồng.', 'Tuổi Trẻ · 08/07/2025'),
          ('07/2026', '#E96118', 'Quyết định 2958/QĐ-UBND', 'UBND TP phê duyệt dự án đầu tư xây dựng Công viên công cộng, tổng mức hơn 47 tỷ đồng, vốn ngân sách.', 'TTXVN – Báo Tin tức · 06/07/2026'),
          ('2025–2027', '#2f9e6a', 'Thực hiện dự án', 'Chủ đầu tư: Ban QLDA đầu tư xây dựng các công trình dân dụng, công nghiệp và hạ tầng kỹ thuật Đà Nẵng.', 'VietnamPlus · Báo Văn Hóa')]
    b += ('<section class="sec alt"><div class="wrap">' + sh('3', 'Mốc thời gian', 'Từ dự án bỏ hoang <b>thành công viên công cộng</b>', 'n') +
          '<div class="g4">' + ''.join('<div class="card" style="border-top:6px solid %s"><span class="n" style="color:%s">%s</span><h3 class="oc">%s</h3><p>%s</p>%s</div>'
              % (c, c, d, t, x, ('<p class="src" style="margin-top:8px">Nguồn: %s</p>' % sr) if sr else '') for d, c, t, x, sr in tl) + '</div>'
          + srcs([('Cổng TTĐT TP Đà Nẵng', 'https://danang.gov.vn/vi/w/hon-47-ty-dong-dau-tu-cong-vien-tai-phuong-ngu-hanh-son'), ('TTXVN – Báo Tin tức', 'https://baotintuc.vn/kinh-te/da-nang-xay-cong-vien-cong-cong-tren-dien-tich-dat-thu-hoi-tu-du-an-treo-20260706171716932.htm'),
                  ('VietnamPlus', 'https://www.vietnamplus.vn/da-nang-xay-cong-vien-tren-dien-tich-dat-thu-hoi-tu-du-an-hon-ngoc-a-chau-post1122567.vnp'), ('Tuổi Trẻ', 'https://tuoitre.vn/thu-hoi-mot-phan-hon-ngoc-a-chau-da-nang-dau-tu-47-ti-dong-lam-cong-vien-cong-cong-20250708065249329.htm')]) + '</div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('4', 'Thêm một dự án', 'Công viên, CLB thể thao biển <b>&amp; bãi tắm Sơn Thủy</b>', 'o') +
          '<div class="g2" style="align-items:start"><div class="txt just">'
          '<p>Cạnh khu Saphia còn có dự án <b>Công viên, Câu lạc bộ thể thao biển và Bãi tắm Sơn Thủy</b> (phường Hòa Hải cũ, nay thuộc phường Ngũ Hành Sơn). Hồ sơ <b>Phương án kỹ thuật khảo sát xây dựng</b> (gói khảo sát địa chất, địa hình) đã được:</p>'
          '<ul class="ck"><li><b>Thẩm tra</b> theo văn bản số 20/KQTT-TTTV ngày 13/3/2025 – Trung tâm Tư vấn kỹ thuật xây dựng, Sở Xây dựng Đà Nẵng</li>'
          '<li><b>Phê duyệt</b> theo Quyết định số 130 ngày 20/3/2025 – Ban QLDA đầu tư xây dựng các công trình dân dụng, công nghiệp và hạ tầng kỹ thuật Đà Nẵng</li></ul>'
          '<div class="card" style="padding:20px;margin-top:14px"><span class="n">QUY MÔ THEO BẢN VẼ</span><h3 class="oc">~3,1 ha · mật độ xây dựng 3,9%</h3>'
          '<p>Khu đất điều chỉnh quy hoạch khoảng <b>30.971 m²</b>, gồm khu CLB thể thao biển, bãi tắm Sơn Thủy và công viên cây xanh – phần lớn là cây xanh, bãi cát, sân thể thao.</p></div>'
          '<p class="note">Ảnh chụp hồ sơ thực tế ngày 02/04/2025 tại hiện trường. Đây là bước khảo sát; thiết kế và tiến độ chính thức theo hồ sơ được cấp có thẩm quyền phê duyệt.</p></div>'
          '<div class="g2" style="gap:12px">' + hf('ho-so-son-thuy-phuong-an', 720, 1280, 'Ảnh chụp bìa hồ sơ Phương án kỹ thuật khảo sát xây dựng dự án Công viên, CLB thể thao biển và Bãi tắm Sơn Thủy có dấu phê duyệt và thẩm tra', 'Bìa hồ sơ có dấu phê duyệt (QĐ 130, 20/3/2025) và thẩm tra')
          + hf('ho-so-son-thuy-ban-ve', 720, 1280, 'Ảnh chụp bản vẽ mặt bằng dự án Công viên, CLB thể thao biển và Bãi tắm Sơn Thủy kèm bảng cân bằng sử dụng đất, mật độ xây dựng 3,9%', 'Bản vẽ mặt bằng và bảng cân bằng sử dụng đất') + '</div></div>'
          + ('<figure class="fg" style="margin-top:20px"><img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1108w" sizes="(max-width: 760px) 100vw, 900px" width="1108" height="620" alt="Ảnh thực tế bãi tắm Sơn Thủy gần Sun Saphia: bãi cát trắng, hàng dừa, nhìn về bán đảo Sơn Trà" loading="lazy" decoding="async"><figcaption>Ảnh thực tế bãi tắm Sơn Thủy – bãi cát trắng, hàng dừa, nhìn về bán đảo Sơn Trà</figcaption></figure>' % ((RAW + '8dc6de89aa9bb80ff88999c3ce0f24326031eae6/landing/sun-saphia/v4/img/bai-tam-son-thuy-thuc-te',) * 3))
          + '<div class="g3" style="margin-top:20px">'
          '<div class="card"><span class="n">THỂ THAO BIỂN</span><h3 class="oc">Sân cát · nhà thuyền</h3><p>Sân thể thao bãi cát, sân tập luyện, nhà để thuyền (canoe, kayak).</p></div>'
          '<div class="card"><span class="n">BÃI TẮM</span><h3 class="oc">Tắm tráng · thay đồ</h3><p>Khu tắm tráng, thay đồ, quầy gửi đồ, nhà vệ sinh.</p></div>'
          '<div class="card"><span class="n">CÔNG VIÊN</span><h3 class="oc">Vui chơi · cây xanh</h3><p>Khu vui chơi trẻ em, bãi đậu xe, cây xanh cảnh quan.</p></div></div></div></section>')
    b += ('<section class="sec alt" id="truc-bien"><div class="wrap">' + sh('5', 'Trục biển', 'Mở rộng Võ Nguyên Giáp – Trường Sa: <b>2.633 tỷ</b>', 'o') +
          '<div class="g2" style="align-items:stretch"><div class="txt just">'
          '<p>Sun Saphia Residence có mặt tiền trên trục biển Võ Nguyên Giáp – Trường Sa. TP Đà Nẵng đưa dự án <b>mở rộng tuyến Võ Nguyên Giáp – Trường Sa – Lạc Long Quân</b> vào nhóm dự án đầu tư công trọng điểm được ưu tiên thủ tục theo cơ chế <b>“luồng xanh”</b>, vốn dự kiến <b>2.633 tỷ đồng</b>.</p>'
          '<p>Đây là trục nối trung tâm Đà Nẵng với Hội An dọc biển. Mở rộng giúp tăng năng lực lưu thông, rút ngắn thời gian di chuyển – kéo theo giá trị các vị trí mặt tiền biển như khu Saphia.</p>'
          '<ul class="ck"><li>Trạng thái: <b>đang chuẩn bị đầu tư</b>, chưa công bố mặt cắt và thời gian khởi công</li><li>Vốn dự kiến 2.633 tỷ đồng – đầu tư công</li><li>Dự án đi ngang trước Sun Saphia</li></ul>'
          + srcs([('Tuổi Trẻ – Đà Nẵng mở “luồng xanh” cho loạt dự án đầu tư công', 'https://tuoitre.vn/da-nang-mo-luong-xanh-cho-loat-du-an-dau-tu-cong-100261007145100694.htm'),
                  ('VnExpress – Bất động sản Đà Nẵng thêm lực đẩy nhờ mở trục ven biển', 'https://vnexpress.net/bat-dong-san-da-nang-them-luc-day-nho-mo-truc-ven-bien-5057017.html'),
                  ('CafeF', 'https://cafef.vn/sang-go-kho-khoang-san-chieu-thao-vuong-thuy-dien-da-nang-but-toc-tang-truong-188261009142219824.chn')]) + '</div>'
          + fig('mo-rong-duong-bien', 'Trục đường biển Võ Nguyên Giáp – Trường Sa – Lạc Long Quân, Đà Nẵng', 'Trục biển Võ Nguyên Giáp – Trường Sa (tài liệu dự án)') + '</div></div></section>')
    b += ('<section class="sec" id="duong-sat"><div class="wrap">' + sh('6', 'Đường sắt đô thị', 'Tàu điện sân bay – Hội An, <b>ga cách ~500 m</b>', 'n') +
          '<div class="g2" style="align-items:stretch">' + fig('lrt-ban-do', 'Bản đồ quy hoạch tuyến đường sắt đô thị sân bay Đà Nẵng – Hội An đi qua khu Ngũ Hành Sơn', 'Tuyến đường sắt đô thị sân bay – Hội An (quy hoạch)') +
          '<div class="txt just"><p>Tuyến đường sắt đô thị Đà Nẵng dài khoảng <b>103 km</b>, từ nhà ga T1 sân bay Đà Nẵng tới sân bay Chu Lai, tổng mức khoảng <b>265.972 tỷ đồng</b>. <b>Giai đoạn 1</b> dài 30,2 km với 14 nhà ga, nối sân bay Đà Nẵng với Hội An – đi qua khu Ngũ Hành Sơn.</p>'
          '<ul class="ck"><li>Nhà đầu tư đề xuất: Công ty CP Địa ốc Đại Quang Minh (THACO), phương thức PPP</li><li>Dự kiến khởi công <b>2/2027</b>, tuyến đầu tiên vận hành khoảng <b>2032</b></li><li>Ga LRT 09 cách Sun Saphia khoảng <b>500 m</b> (theo tài liệu Kick-off)</li></ul>'
          '<p class="note">Trạng thái: <b>đang ở bước đề xuất</b>, mốc khởi công là dự kiến của nhà đầu tư, chờ thành phố phê duyệt dự án và lựa chọn nhà đầu tư.</p>'
          + srcs([('Tuổi Trẻ – Tuyến đường sắt đô thị Đà Nẵng sẽ khởi công vào tháng 2-2027', 'https://tuoitre.vn/tuyen-duong-sat-do-thi-da-nang-se-khoi-cong-vao-thang-2-2027-20260420182515178.htm'),
                  ('Thanh Niên – Tuyến đường sắt đô thị gần 266.000 tỉ đồng', 'https://thanhnien.vn/tuyen-duong-sat-do-thi-da-nang-gan-266000-ti-dong-se-khoi-cong-dau-nam-2027-185260420200135035.htm'),
                  ('Tạp chí Công Thương', 'https://tapchicongthuong.vn/da-nang--tuyen-duong-sat-do-thi-gan-266-000-ty-dong-se-khoi-cong-vao-dau-nam-2027-511805.htm')]) + '</div></div></div></section>')
    b += ('<section class="sec alt" id="ngu-hanh-son"><div class="wrap">' + sh('7', 'Ngũ Hành Sơn', 'Công viên văn hóa lịch sử Ngũ Hành Sơn <b>~92 ha</b>', 'y') +
          '<div class="g2" style="align-items:stretch"><div class="txt just">'
          '<p>Cách Sun Saphia khoảng <b>2,5 km</b>, danh thắng quốc gia đặc biệt Ngũ Hành Sơn đã có <b>Quy hoạch bảo quản, tu bổ, phục hồi</b> được Thủ tướng phê duyệt theo <b>Quyết định 822/QĐ-TTg ngày 11/7/2023</b>, phạm vi khoảng 105 ha.</p>'
          '<p>Dự án <b>Công viên văn hóa lịch sử Ngũ Hành Sơn</b> rộng khoảng <b>92,46 ha</b> – khu văn hóa, lịch sử, tâm linh kết hợp dịch vụ, thương mại – đang được thành phố tập trung giải phóng mặt bằng: đến 9/2026 đã bàn giao khoảng 1.022/1.612 hồ sơ.</p>'
          '<ul class="ck"><li><b>Vườn thiền</b> khoảng 5.528 m², <b>vườn tượng</b> khoảng 8.988 m² quanh núi Thổ Sơn</li><li><b>Bảo tháp Báo Thiên</b> mới cao 58 m, 13 tầng</li><li>Bãi đỗ xe, kè chắn, chiếu sáng nghệ thuật phục vụ du lịch đêm</li><li>Dự án thành phần dự kiến thực hiện 2026–2028</li></ul>'
          '<p class="note">Trạng thái: quy hoạch danh thắng đã phê duyệt; công viên đang giải phóng mặt bằng; các dự án thành phần đang trình chủ trương đầu tư (theo báo chí 9/2026).</p>'
          + srcs([('Cổng TTĐT Đà Nẵng – Công viên văn hóa lịch sử Ngũ Hành Sơn', 'https://cttdt.danangportal.gov.vn/vi/web/dng/w/cong-vien-van-hoa-lich-su-ngu-hanh-son-i'),
                  ('Cổng TTĐT Đà Nẵng – Bảo đảm quyền lợi hộ dân giải tỏa', 'https://danang.gov.vn/vi/web/dng/w/bao-dam-quyen-loi-cho-ho-dan-bi-giai-toa-du-an-cong-vien-van-hoa-lich-su-ngu-hanh-son'),
                  ('Đại Đoàn Kết – Đầu tư vườn thiền, Báo Thiên bảo tháp', 'https://daidoanket.vn/dau-tu-vuon-thien-bao-thien-bao-thap-chieu-sang-nghe-thuat-ngu-hanh-son-phuc-vu-du-lich.html'),
                  ('Thanh Niên – Gỡ điểm nghẽn mặt bằng công viên Ngũ Hành Sơn', 'https://thanhnien.vn/quyet-go-diem-nghen-mat-bang-du-an-cong-vien-ngu-hanh-son-18526012622042913.htm'),
                  ('Quy hoạch danh thắng Ngũ Hành Sơn (QĐ 822/QĐ-TTg)', 'https://thitruongtaichinhtiente.vn/quy-hoach-bao-quan-tu-bo-phuc-hoi-danh-lam-thang-canh-quoc-gia-dac-biet-ngu-hanh-son-47864.html')]) + '</div>'
          + '<figure class="fg"><img src="' + RAW + 'd443a56cc187f0b4688bf62115977d2f5ef0cf27/landing/sun-saphia/v4/img/flycam-ngu-hanh-son.webp" srcset="' + RAW + 'd443a56cc187f0b4688bf62115977d2f5ef0cf27/landing/sun-saphia/v4/img/flycam-ngu-hanh-son-900.webp 900w, ' + RAW + 'd443a56cc187f0b4688bf62115977d2f5ef0cf27/landing/sun-saphia/v4/img/flycam-ngu-hanh-son.webp 1080w" sizes="(max-width: 760px) 100vw, 560px" width="1080" height="720" alt="Ảnh flycam núi Ngũ Hành Sơn, chùa bên sông Cổ Cò, cánh đồng xanh và thành phố Đà Nẵng nhìn ra biển" loading="lazy" decoding="async"><figcaption>Ảnh flycam thực tế: núi Ngũ Hành Sơn bên sông Cổ Cò, phía xa là biển và thành phố</figcaption></figure></div>'
          '<div class="g2 nhsg" style="margin-top:24px;align-items:center;grid-template-columns:1.06fr 1fr"><figure class="fg" style="margin:0;background:#fff"><img src="' + RAW + '9efad2f7cf04d7cb2fe23a522bf63085cb02a467/landing/sun-saphia/v4/img/khop-noi-quy-hoach-nhs.webp" width="805" height="1024" alt="Bản đồ khớp nối tổng thể các đồ án quy hoạch chi tiết 1/500 quận Ngũ Hành Sơn và vùng phụ cận, TP Đà Nẵng" loading="lazy" decoding="async"><figcaption>Bản đồ khớp nối tổng thể quy hoạch chi tiết 1/500 quận Ngũ Hành Sơn và vùng phụ cận (TP Đà Nẵng)</figcaption></figure>'
          '<div class="card" style="padding:24px 26px"><span class="n">ĐỌC BẢN ĐỒ QUY HOẠCH</span><h3 class="oc" style="margin-bottom:10px">Dải ven biển Ngũ Hành Sơn đã được quy hoạch kín</h3><ul class="ck"><li>Sát biển là chuỗi <b>khu du lịch, resort</b> xen kẽ <b>bãi tắm công cộng</b> và lối xuống biển</li><li>Khu <b>Hòn Ngọc Á Châu</b> – phần phía Nam thành công viên trước Sun Saphia</li><li>Quỹ đất ở, căn hộ cao tầng sát biển còn rất ít – lý do căn hộ mặt biển khan hiếm</li></ul><div class="g2" style="gap:10px;margin-top:14px"><div class="card" style="padding:14px 16px;border-top:5px solid #FFAA01"><span class="n">QUY HOẠCH DANH THẮNG</span><h3 class="oc">~105 ha</h3><p>QĐ 822/QĐ-TTg (11/7/2023) – bảo quản, tu bổ, phục hồi</p></div><div class="card" style="padding:14px 16px;border-top:5px solid #2f9e6a"><span class="n">CÔNG VIÊN VĂN HÓA LỊCH SỬ</span><h3 class="oc">~92,46 ha</h3><p>Văn hóa – tâm linh kết hợp dịch vụ, thương mại</p></div><div class="card" style="padding:14px 16px;border-top:5px solid #E96118"><span class="n">ĐIỂM NHẤN MỚI</span><h3 class="oc">Bảo tháp 58 m</h3><p>Báo Thiên 13 tầng, vườn thiền ~5.528 m², vườn tượng ~8.988 m²</p></div><div class="card" style="padding:14px 16px;border-top:5px solid #275286"><span class="n">GIẢI PHÓNG MẶT BẰNG</span><h3 class="oc">1.022/1.612 hồ sơ</h3><p>Đã bàn giao (9/2026); dự án thành phần 2026–2028</p></div></div><p class="src" style="margin-top:10px">Bản đồ do khách hàng cung cấp, độ phân giải thấp; tra cứu bản gốc tại Sở Xây dựng / cổng thông tin quy hoạch TP Đà Nẵng.</p></div></div>'
          '<figure class="fg" style="margin-top:24px"><img src="' + RAW + 'c99214600ac601548797cdd8bc4dddf8d02f024b/landing/sun-saphia/v4/img/so-do-ngu-hanh-son.webp" srcset="' + RAW + 'c99214600ac601548797cdd8bc4dddf8d02f024b/landing/sun-saphia/v4/img/so-do-ngu-hanh-son-900.webp 900w, ' + RAW + 'c99214600ac601548797cdd8bc4dddf8d02f024b/landing/sun-saphia/v4/img/so-do-ngu-hanh-son.webp 1600w" sizes="(max-width: 760px) 100vw, 1100px" width="1600" height="1193" alt="Sơ đồ minh họa định hướng quy hoạch danh thắng Ngũ Hành Sơn: Thủy Sơn, Mộc Sơn, Hỏa Sơn, Thổ Sơn, Kim Sơn, quảng trường lễ hội, bảo tháp Báo Thiên, vườn thiền, vườn tượng" loading="lazy" decoding="async"><figcaption>Sơ đồ quy hoạch danh thắng Ngũ Hành Sơn, vẽ lại theo bản đồ định hướng tổ chức không gian kiến trúc, cảnh quan (QĐ 822/QĐ-TTg)</figcaption></figure></div></section>')
    b += ('<section class="sec"><div class="wrap">' + sh('8', 'Ý nghĩa', 'Các quy hoạch mang lại gì <b>cho người mua Saphia?</b>', 'o') +
          '<div class="g4">'
          '<div class="card"><span class="n">TẦM NHÌN</span><h3 class="oc">View biển thoáng</h3><p>Khoảng đất trước dự án là không gian xanh công cộng, không phải công trình cao tầng chắn tầm nhìn.</p></div>'
          '<div class="card"><span class="n">SỐNG</span><h3 class="oc">Sân chơi chung</h3><p>Đường dạo, sân tập, khu vui chơi trẻ em ngay bên kia đường – cả nhà ra biển mỗi sáng chiều.</p></div>'
          '<div class="card"><span class="n">CHO THUÊ</span><h3 class="oc">Điểm cộng với khách</h3><p>Khách du lịch thích căn gần biển, có công viên, quảng trường sự kiện – dễ cho thuê, dễ được đánh giá tốt.</p></div>'
          '<div class="card"><span class="n">GIÁ TRỊ</span><h3 class="oc">Hạ tầng bao quanh</h3><p>Công viên 47 tỷ trước mặt, trục biển 2.633 tỷ mặt tiền, ga tàu điện ~500 m, công viên Ngũ Hành Sơn ~2,5 km.</p></div>'
          '</div><p class="src" style="margin-top:12px">Phần nhận định là góc nhìn của đại lý phân phối, không phải cam kết của chủ đầu tư.</p></div></section>')
    news = [('TTXVN · Báo Tin tức · 06/07/2026', 'Đà Nẵng: Xây công viên công cộng trên diện tích đất thu hồi từ dự án \'treo\'', 'https://baotintuc.vn/kinh-te/da-nang-xay-cong-vien-cong-cong-tren-dien-tich-dat-thu-hoi-tu-du-an-treo-20260706171716932.htm'),
            ('VietnamPlus', 'Đà Nẵng xây công viên trên diện tích đất thu hồi từ dự án Hòn Ngọc Á Châu', 'https://www.vietnamplus.vn/da-nang-xay-cong-vien-tren-dien-tich-dat-thu-hoi-tu-du-an-hon-ngoc-a-chau-post1122567.vnp'),
            ('Báo Văn Hóa', 'Đà Nẵng đầu tư hơn 47 tỉ đồng xây dựng công viên công cộng ven biển', 'https://baovanhoa.vn/van-hoa/da-nang-dau-tu-hon-47-ti-dong-xay-dung-cong-vien-cong-cong-ven-bien-244295.html'),
            ('Báo Pháp luật', 'Đà Nẵng chi hơn 47 tỷ đồng xây công viên công cộng ven biển', 'https://doanhnhan.baophapluat.vn/da-nang-chi-hon-47-ty-dong-xay-cong-vien-cong-cong-ven-bien.html'),
            ('Tuổi Trẻ · 08/07/2025', 'Thu hồi một phần Hòn Ngọc Á Châu, Đà Nẵng đầu tư 47 tỉ đồng làm công viên công cộng', 'https://tuoitre.vn/thu-hoi-mot-phan-hon-ngoc-a-chau-da-nang-dau-tu-47-ti-dong-lam-cong-vien-cong-cong-20250708065249329.htm'),
            ('Tiền Phong', 'Đà Nẵng rót 47 tỷ đồng \'đánh thức\' khu đất vàng bỏ hoang', 'https://tienphong.vn/da-nang-rot-47-ty-dong-danh-thuc-khu-dat-vang-bo-hoang-post1767479.tpo')]
    b += ('<section class="sec alt" id="nguon"><div class="wrap">' + sh('9', 'Dẫn chứng', 'Công viên trước dự án – <b>báo chí đưa tin</b>', 'y') +
          '<div class="g2" style="gap:14px">' + ''.join('<a class="card" href="%s" target="_blank" rel="noopener" style="display:block;border-left:6px solid #275286;text-decoration:none;color:inherit"><span class="n">%s</span><h3 style="font-size:18px;margin-top:6px;line-height:1.4">%s</h3><span class="lk">Đọc bài gốc →</span></a>' % (u, pn, h) for pn, h, u in news) +
          '</div><p class="note" style="margin-top:14px">Văn bản gốc Quyết định 2958/QĐ-UBND tra cứu tại cổng thông tin điện tử UBND TP Đà Nẵng. Ngày 06/07/2026 là ngày TTXVN đưa tin. Bản vẽ mặt bằng, sơ đồ vị trí, phối cảnh và ảnh hồ sơ khảo sát ở mục 1, 2, 4 do đại lý thu thập.</p></div></section>')
    b += ('<section class="sec" id="hoi-dap"><div class="wrap">' + sh('?', 'Hỏi đáp', 'Hỏi đáp về <b>quy hoạch quanh Sun Saphia</b>', 'n') + fq +
          '<h3 style="margin-top:26px">Xem thêm</h3>' + related(P) + '</div></section>')
    b = bands_at(b, [(2, band('Muốn chọn căn nhìn thẳng ra công viên – biển?', 'Nhận mặt bằng căn trống và hướng view qua Zalo.', 'Nhận mặt bằng', 'Công viên – giữa trang', ('/mat-bang', 'Xem mặt bằng')))])
    b += cta_block('Web – quy hoạch cuối trang', title='Đón đầu hạ tầng – <b>nhận bảng giá Sun Saphia</b>')
    title = 'Quy hoạch quanh Sun Saphia: công viên 2,45 ha, trục biển 2.633 tỷ, đường sắt đô thị, Ngũ Hành Sơn'
    desc = 'Công viên 2,45 ha trước dự án (QĐ 2958), mở rộng trục biển Võ Nguyên Giáp 2.633 tỷ, ga đường sắt đô thị ~500 m, công viên văn hóa lịch sử Ngũ Hành Sơn ~92 ha – có bản vẽ, link nguồn.'
    return page(P, title, desc, 'quy hoạch quanh sun saphia, công viên trước sun saphia, mở rộng đường võ nguyên giáp, đường sắt đô thị đà nẵng, công viên ngũ hành sơn, quy hoạch hòn ngọc á châu, quyết định 2958/qđ-ubnd, công viên công cộng ngũ hành sơn, sun saphia residence',
                b, [article_ld(title, desc, MAIN + P, '2026-10-25', '2026-10-25'), cld, fld], P)

def chinh_sach():
    P = '/chinh-sach-bao-mat'
    cr, cld = crumbs([('Trang chủ', MAIN + '/'), ('Sun Saphia Residence', MAIN + '/'), ('Chính sách bảo mật', MAIN + P)])
    toc = [('ai', 'Ai quản lý thông tin'), ('thu-thap', 'Thông tin thu thập'), ('muc-dich', 'Mục đích sử dụng'), ('chia-se', 'Chia sẻ & dịch vụ kỹ thuật'),
           ('cookie', 'Cookie & đo lường quảng cáo'), ('luu-tru', 'Lưu trữ & bảo vệ'), ('quyen', 'Quyền của Anh/Chị'), ('lien-he', 'Liên hệ & khiếu nại'), ('thay-doi', 'Thay đổi chính sách')]
    def sec(i, id_, title, html):
        return ('<section class="card pol" id="%s" style="padding:26px 28px;margin-bottom:16px"><span class="n">MỤC %d</span><h2 class="oc" style="font-size:22px;margin:6px 0 12px">%s</h2><div class="txt just">%s</div></section>' % (id_, i, title, html))
    b = ('<section class="hero" style="padding-bottom:30px"><div class="wrap">' + cr +
         '<div class="g2" style="margin-top:14px;align-items:center"><div><span class="tag">🔒 Bảo vệ dữ liệu cá nhân · Cập nhật 25/10/2026</span>'
         '<h1 class="dp" style="margin-top:14px">Chính sách <b>bảo mật thông tin</b></h1>'
         '<p class="lead" style="text-align:left">Áp dụng cho trang thông tin dự án Sun Saphia Residence tại sun-saphia-residence.com và sun-shaphiaresidence.com, gồm form đăng ký, khung chat trả lời nhanh, nút gọi và Zalo.</p></div>'
         '<div class="card polsum" style="padding:24px 26px;border-top:6px solid var(--or)"><style>.polsum,.polsum *{text-align:left!important}</style><span class="n">TÓM TẮT 30 GIÂY</span><ul class="ck" style="margin-top:10px">'
         '<li>Anh/Chị để lại thông tin <b>chỉ để nhận tài liệu và được tư vấn</b> về dự án</li>'
         '<li>Trang <b>không thu bất kỳ khoản tiền nào</b>, không bán hay chia sẻ thông tin cho bên thứ ba vì mục đích thương mại</li>'
         '<li>Không thu số căn cước, tài khoản ngân hàng, mật khẩu</li>'
         '<li>Xem, sửa, xoá thông tin bất cứ lúc nào qua Zalo/điện thoại <b>0904 567 009</b> hoặc <b>hiephoangmt@gmail.com</b> – xử lý trong 72 giờ làm việc</li></ul></div></div></div></section>')
    body = ''.join([
        sec(1, 'ai', 'Ai quản lý thông tin của Anh/Chị',
            '<p>Trang thông tin dự án Sun Saphia Residence do <b>Hoàng Phạm Đình Hiệp</b> – Giám đốc kinh doanh <b>TATILAND</b> (Công ty CP Đầu tư Địa ốc TATI), đại lý phân phối chính thức dự án theo chứng nhận của Sun Property ngày 23/10/2026 – thực hiện và quản lý thông tin khách hàng.</p>'
            '<p>Đây <b>không phải website chính thức của chủ đầu tư</b> (Sun Property – Sun Group). Bảng giá, chính sách và thông tin chính thức theo công bố của chủ đầu tư và Hợp đồng mua bán.</p>'
            '<p>Liên hệ: Hotline/Zalo <a href="tel:0904567009">0904 567 009</a> · Email <a href="mailto:hiephoangmt@gmail.com">hiephoangmt@gmail.com</a>.</p>'),
        sec(2, 'thu-thap', 'Thông tin được thu thập',
            '<ul class="ck"><li><b>Thông tin Anh/Chị tự nhập</b> vào form hoặc khung chat: họ tên, số điện thoại/Zalo, loại căn quan tâm, nhu cầu, ngân sách, câu hỏi.</li>'
            '<li><b>Nội dung trao đổi</b> trong khung chat trả lời nhanh trên trang.</li>'
            '<li><b>Thông tin truy cập</b>: trang đang xem, mã chiến dịch quảng cáo (utm, gclid, fbclid), thời điểm gửi.</li></ul>'
            '<p>Trang <b>không thu thập</b> số căn cước/CCCD, thông tin tài khoản ngân hàng, thẻ thanh toán hay mật khẩu. Nhân viên tư vấn cũng không yêu cầu chuyển tiền qua khung chat.</p>'),
        sec(3, 'muc-dich', 'Mục đích sử dụng',
            '<ul class="ck"><li>Gửi bảng giá, mặt bằng, chính sách, tài liệu dự án khi chủ đầu tư công bố.</li>'
            '<li>Liên hệ tư vấn qua điện thoại, Zalo hoặc email theo yêu cầu của Anh/Chị.</li>'
            '<li>Đo lường hiệu quả quảng cáo ở mức tổng hợp, không nhằm nhận diện cá nhân.</li></ul>'
            '<p>Thông tin chỉ được xử lý khi Anh/Chị <b>đồng ý</b>, thể hiện bằng việc tự nguyện gửi form hoặc để lại số trong khung chat. Anh/Chị có thể rút lại sự đồng ý bất cứ lúc nào (mục 7).</p>'),
        sec(4, 'chia-se', 'Chia sẻ thông tin và các dịch vụ kỹ thuật',
            '<p>Không bán, cho thuê hay trao đổi thông tin của Anh/Chị. Để vận hành trang, thông tin được lưu và chuyển qua các dịch vụ kỹ thuật sau, chỉ phục vụ mục đích ở mục 3:</p>'
            + tbl(['Dịch vụ', 'Dùng để'], [['LadiPage', 'Lưu trữ trang web và dữ liệu form'], ['Google Sheets, Apps Script', 'Sổ quản lý khách hàng của người phụ trách tư vấn'],
                                            ['Telegram', 'Nhận thông báo khách mới để liên hệ kịp thời'], ['FormSubmit', 'Chuyển thông tin đăng ký về email'], ['Zalo, điện thoại', 'Trao đổi trực tiếp khi Anh/Chị chủ động nhắn hoặc gọi']]) +
            '<p style="margin-top:12px">Khi chủ đầu tư mở bán, việc giữ chỗ, đặt cọc, ký hợp đồng thực hiện theo quy trình và hợp đồng của chủ đầu tư; thông tin cần thiết cho giao dịch chỉ được cung cấp khi Anh/Chị đồng ý tiến hành giao dịch.</p>'
            '<p>Thông tin chỉ được cung cấp cho cơ quan nhà nước có thẩm quyền khi có yêu cầu theo quy định pháp luật.</p>'),
        sec(5, 'cookie', 'Cookie và đo lường quảng cáo',
            '<ul class="ck"><li><b>Google Ads (thẻ Google)</b>: đo số lượt đăng ký từ quảng cáo; có thể đặt cookie trên trình duyệt.</li>'
            '<li><b>Meta Pixel</b> (nếu được bật): đo hiệu quả quảng cáo Facebook ở mức tổng hợp.</li>'
            '<li><b>Bộ nhớ trình duyệt</b> (bộ nhớ phiên, bộ nhớ cục bộ): lưu tạm mã chiến dịch và dấu đã gửi để tránh gửi trùng.</li></ul>'
            '<p>Anh/Chị có thể xoá hoặc chặn cookie trong cài đặt trình duyệt, hoặc điều chỉnh quảng cáo tại trang cài đặt quảng cáo của Google, Facebook. Trang vẫn hoạt động bình thường khi tắt cookie.</p>'),
        sec(6, 'luu-tru', 'Lưu trữ và bảo vệ',
            '<p>Thông tin được lưu trong thời gian cần thiết để tư vấn dự án, <b>tối đa 24 tháng</b> kể từ lần liên hệ gần nhất, hoặc đến khi Anh/Chị yêu cầu xoá. Chỉ người phụ trách tư vấn được truy cập; tài khoản quản lý được bảo vệ bằng mật khẩu và xác thực của nhà cung cấp dịch vụ.</p>'
            '<p>Nếu phát hiện sự cố lộ lọt dữ liệu, người phụ trách sẽ khắc phục, thông báo cho Anh/Chị bị ảnh hưởng và cơ quan có thẩm quyền theo quy định.</p>'),
        sec(7, 'quyen', 'Quyền của Anh/Chị',
            '<p>Theo quy định pháp luật về bảo vệ dữ liệu cá nhân (Nghị định 13/2023/NĐ-CP và các văn bản liên quan), Anh/Chị có quyền:</p>'
            '<div class="g2" style="gap:12px">'
            '<div class="card" style="padding:16px 18px"><b>Được biết</b><p>Biết thông tin nào đang được lưu và dùng vào việc gì.</p></div>'
            '<div class="card" style="padding:16px 18px"><b>Xem, chỉnh sửa</b><p>Yêu cầu xem và sửa thông tin của mình.</p></div>'
            '<div class="card" style="padding:16px 18px"><b>Xoá, rút đồng ý</b><p>Yêu cầu xoá thông tin hoặc rút lại sự đồng ý.</p></div>'
            '<div class="card" style="padding:16px 18px"><b>Ngừng nhận tin</b><p>Yêu cầu ngừng gọi, nhắn tin tư vấn.</p></div></div>'),
        sec(8, 'lien-he', 'Liên hệ và khiếu nại',
            '<p>Gửi yêu cầu qua Zalo/điện thoại <a href="tel:0904567009"><b>0904 567 009</b></a> hoặc email <a href="mailto:hiephoangmt@gmail.com"><b>hiephoangmt@gmail.com</b></a>, ghi rõ số điện thoại đã đăng ký. Yêu cầu được xử lý trong vòng <b>72 giờ làm việc</b>.</p>'
            '<p>Nếu thông tin bị sử dụng sai mục đích, Anh/Chị có quyền khiếu nại tới người phụ trách và cơ quan nhà nước có thẩm quyền theo quy định pháp luật.</p>'
            '<p><a class="btn sm" href="https://zalo.me/0904567009" target="_blank" rel="noopener">Nhắn Zalo yêu cầu xem/xoá thông tin</a></p>'),
        sec(9, 'thay-doi', 'Thay đổi chính sách',
            '<p>Chính sách có thể được cập nhật khi thay đổi dịch vụ hoặc quy định pháp luật; ngày cập nhật ghi ở đầu trang. Việc Anh/Chị tiếp tục gửi thông tin sau khi cập nhật được hiểu là đồng ý với nội dung mới.</p>'),
    ])
    nav = '<nav class="card" aria-label="Mục lục" style="padding:20px 22px;position:sticky;top:90px"><span class="n">MỤC LỤC</span><ol style="margin:10px 0 0 18px;line-height:2">' + ''.join('<li><a href="#%s">%s</a></li>' % t for t in toc) + '</ol></nav>'
    b += ('<section class="sec alt"><div class="wrap"><div style="display:grid;grid-template-columns:260px 1fr;gap:22px;align-items:start" class="polg">' + nav + '<div>' + body + '</div></div>'
          '<style>@media(max-width:860px){.polg{grid-template-columns:1fr!important}.polg nav{position:static!important}}.pol .txt p{margin:0 0 10px}.polg nav,.polg nav *,.polsum,.polsum *{text-align:left!important}</style></div></section>')
    title = 'Chính sách bảo mật – Sun Saphia Residence'
    desc = 'Chính sách bảo mật thông tin khách hàng của trang thông tin dự án Sun Saphia Residence: thu thập gì, dùng vào việc gì, lưu bao lâu, quyền xem, sửa, xoá theo Nghị định 13/2023/NĐ-CP.'
    return page(P, title, desc, 'chính sách bảo mật sun saphia residence, bảo vệ dữ liệu cá nhân', b, [cld], P)


# Tông màu dự án: biển – trời – cát – nắng (theo bộ nhận diện "Biển trời khiêu vũ")
PALETTE = {
    # biến màu chung
    '--cr2:#FFEDE2': '--cr2:#F7EBD6', '--pp:#F3F6FB': '--pp:#EAF7FB', '--cr:#FFFFFF': '--cr:#FFFCF6', '--nvd:#0B2447': '--nvd:#0E6E99',
    '--or:#E96118': '--or:#E8893A', '--or2:#F2802F': '--or2:#F4A45B', '--yl:#FFAA01': '--yl:#F3D7A4',
    '--nv:#275286': '--nv:#168FC2', '--nv2:#1A3A66': '--nv2:#1280B0', '--ink:#2B3650': '--ink:#16485F',
    '--mut:#5F6A80': '--mut:#557585', '--ln:#E3E9F2': '--ln:#D3EAF2',
    # mã màu viết thẳng
    '#E96118': '#E8893A', '#F26B1D': '#E8893A', '#F2802F': '#F4A45B', '#FF8A3D': '#F4A45B', '#E8460F': '#D9762A',
    '#F7A66B': '#F6BE86', '#FFB37A': '#F6BE86', '#FFD9A8': '#F1D9B0', '#FFF1E6': '#FBF1E0', '#FFF6EE': '#FCF7EE',
    '#FFF4EA': '#FBF4E6', '#FFC24F': '#E9C58D', '#FFB347': '#E9C58D', '#FFAA01': '#E9C58D', '#C2410C': '#B8672A',
    '#0B2447': '#0E6E99', '#0A2540': '#0E6E99', '#0B2545': '#0E6E99', '#0A1F38': '#1280B0', '#275286': '#168FC2',
    '#24507F': '#168FC2', '#1E4D8C': '#168FC2', '#1A3A66': '#1280B0',
    'rgba(233,97,24': 'rgba(232,137,58', 'rgba(255,138,61': 'rgba(244,164,91', 'rgba(240,123,31': 'rgba(232,137,58',
    'rgba(11,36,71': 'rgba(14,110,153', 'rgba(10,37,64': 'rgba(14,110,153', 'rgba(39,82,134': 'rgba(22,143,194',
    'rgba(255,170,1': 'rgba(233,197,141', 'rgba(232,70,15': 'rgba(217,118,42',
}
FRESH = ('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Great+Vibes&amp;subset=vietnamese&amp;display=swap"><style id="ss-fresh">'
         'figure img,.card img,img.r,.bgal img,.day4 img,.pband img,.h4d img.hv,.views img,.fig img,section img[loading]{filter:saturate(1.16) brightness(1.05) contrast(1.03)}'
         '.hcv{position:relative;background:linear-gradient(180deg,#C9E9F1 0%,#F9E6C9 24%,#FDEFD9 34%,#B9E5EF 50%,#8BD3E5 66%,#5DBFDD 84%,#4AB3D8 100%)!important;color:#16485F!important;padding-bottom:150px!important}'
         '.hcv::before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 12% 78%,rgba(255,255,255,.75) 0 1.5px,transparent 2.5px),radial-gradient(circle at 37% 72%,rgba(255,255,255,.6) 0 1px,transparent 2px),radial-gradient(circle at 63% 81%,rgba(255,255,255,.7) 0 1.5px,transparent 2.5px),radial-gradient(circle at 86% 74%,rgba(255,255,255,.6) 0 1px,transparent 2px);background-size:260px 140px;pointer-events:none;opacity:.8;animation:ssGl 4s ease-in-out infinite alternate}@keyframes ssGl{from{opacity:.35}to{opacity:.9}}'
         '.hcv::after,.sec.vtd::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:140px;background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%201440%20140%27%20preserveAspectRatio%3D%27none%27%3E%3Cpath%20fill%3D%27%23fff%27%20fill-opacity%3D%27.35%27%20d%3D%27M0%2038C200%2014%20420%2062%20700%2036S1180%2010%201440%2034V140H0Z%27/%3E%3Cpath%20fill%3D%27%23fff%27%20fill-opacity%3D%27.55%27%20d%3D%27M0%2058C240%2034%20500%2082%20780%2056S1240%2034%201440%2058V140H0Z%27/%3E%3Cpath%20fill%3D%27%23E9C58D%27%20d%3D%27M0%2074C260%2052%20540%2098%20820%2072S1260%2054%201440%2076V140H0Z%27/%3E%3Cpath%20fill%3D%27none%27%20stroke%3D%27%23fff%27%20stroke-width%3D%275%27%20stroke-opacity%3D%27.9%27%20d%3D%27M0%2074C260%2052%20540%2098%20820%2072S1260%2054%201440%2076%27/%3E%3Cpath%20fill%3D%27%23F1D9B0%27%20d%3D%27M0%2096C320%2082%20640%20112%20960%2096S1320%2086%201440%2098V140H0Z%27/%3E%3Cpath%20fill%3D%27%23FFFCF6%27%20d%3D%27M0%20118C420%20108%20900%20128%201440%20114V140H0Z%27/%3E%3C/svg%3E") bottom/100% 100% no-repeat;pointer-events:none;z-index:1}'
         '.sec.vtd{position:relative;padding-bottom:170px!important}.sec.vtd::after{background-image:url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%201440%20140%27%20preserveAspectRatio%3D%27none%27%3E%3Cpath%20fill%3D%27%23fff%27%20fill-opacity%3D%27.35%27%20d%3D%27M0%2038C200%2014%20420%2062%20700%2036S1180%2010%201440%2034V140H0Z%27/%3E%3Cpath%20fill%3D%27%23fff%27%20fill-opacity%3D%27.55%27%20d%3D%27M0%2058C240%2034%20500%2082%20780%2056S1240%2034%201440%2058V140H0Z%27/%3E%3Cpath%20fill%3D%27%23E9C58D%27%20d%3D%27M0%2074C260%2052%20540%2098%20820%2072S1260%2054%201440%2076V140H0Z%27/%3E%3Cpath%20fill%3D%27none%27%20stroke%3D%27%23fff%27%20stroke-width%3D%275%27%20stroke-opacity%3D%27.9%27%20d%3D%27M0%2074C260%2052%20540%2098%20820%2072S1260%2054%201440%2076%27/%3E%3Cpath%20fill%3D%27%23F1D9B0%27%20d%3D%27M0%2096C320%2082%20640%20112%20960%2096S1320%2086%201440%2098V140H0Z%27/%3E%3Cpath%20fill%3D%27%23EAF7FB%27%20d%3D%27M0%20118C420%20108%20900%20128%201440%20114V140H0Z%27/%3E%3C/svg%3E")}'
         '.hcv>*:not(.vmod){position:relative;z-index:2}.vmod{position:fixed!important;inset:0!important}'
         '.h4d::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:170px;background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20viewBox%3D%270%200%201440%20160%27%20preserveAspectRatio%3D%27none%27%3E%3Cpath%20fill%3D%27%23C9E9F1%27%20fill-opacity%3D%27.35%27%20d%3D%27M0%2070C180%2040%20360%2096%20560%2072S960%2030%201160%2060S1360%2084%201440%2066V160H0Z%27/%3E%3Cpath%20fill%3D%27%23C9E9F1%27%20fill-opacity%3D%27.6%27%20d%3D%27M0%2098C220%2074%20430%20122%20680%20100S1100%2070%201300%2094S1420%20104%201440%2098V160H0Z%27/%3E%3Cpath%20fill%3D%27none%27%20stroke%3D%27%23fff%27%20stroke-opacity%3D%27.75%27%20stroke-width%3D%273%27%20d%3D%27M0%2098C220%2074%20430%20122%20680%20100S1100%2070%201300%2094S1420%20104%201440%2098%27/%3E%3Cpath%20fill%3D%27%23C9E9F1%27%20d%3D%27M0%20124C260%20108%20520%20140%20800%20124S1240%20110%201440%20126V160H0Z%27/%3E%3C/svg%3E") bottom/100% 100% no-repeat,linear-gradient(180deg,rgba(201,233,241,0) 0%,rgba(201,233,241,.35) 60%,rgba(201,233,241,.7) 100%);pointer-events:none;z-index:2}@media(max-width:760px){.h4d::after{height:90px}}'
         '.tq{background:linear-gradient(180deg,#FFFCF6,#F7EBD6)!important}'
         '.hcvt h1.dp{color:#0E6E99!important}.hcvt .msg{color:#16485F!important}.hcvt .msg b{color:#E8893A!important}.hcvt .cdl{color:#0E6E99!important}'
         '.hcv .hnum div{background:rgba(255,255,255,.62)!important;border:1px solid rgba(255,255,255,.9)!important;box-shadow:0 10px 24px -14px rgba(14,110,153,.45)}'
         '.hcv .hnum b{color:#168FC2!important}.hcv .hnum span{color:#2F5F72!important}.hcv .hnum em.dk{color:#E8893A!important}'
         '.hcv .btn.ghost{border-color:#0E6E99!important;color:#0E6E99!important;background:rgba(255,255,255,.55)!important}'
         '.ssn{margin:6px 0 2px!important;line-height:1!important}.ssn1{display:block;font-family:"Great Vibes",cursive;font-weight:400;font-size:clamp(64px,10vw,124px);color:#168FC2;line-height:1.05;letter-spacing:0;text-shadow:0 2px 0 rgba(255,255,255,.6)}'
         '.ssn2{display:block;font-family:Fahkwang,serif;font-weight:400;font-size:clamp(14px,1.8vw,20px);letter-spacing:.62em;text-transform:uppercase;color:#0E6E99;margin:2px 0 0 .62em}'
         '.ssl{text-align:center!important;text-align-last:center!important;margin:12px 0 10px;font-family:Fahkwang,serif;font-size:clamp(18px,2.3vw,26px);color:#0E6E99}.ssl i{font-family:"Great Vibes",cursive;font-style:normal;font-size:1.55em;color:#168FC2;margin-right:4px}.ssl span{color:#F4A45B;margin:0 6px}'
         'img[src*="logo"],img[alt*="logo" i],img[src*="favicon"],img[src*="mat-bang"],img[src*="layout"],img[src*="ban-ve"],img[src*="phap-ly"],img[src*="giay"]{filter:none!important}'
         '</style>')
# Tông màu FourS (navy + cam + kem, tiêu đề Playfair) – đồng bộ với sun-fours-tower.com. Bộ "biển" cũ giữ ở PALETTE/FRESH để khôi phục khi cần.
FOURS = {
    '--cr2:#FFEDE2': '--cr2:#F6F1EC', '--pp:#F3F6FB': '--pp:#F6F1EC', '--nvd:#0B2447': '--nvd:#0B1A3A',
    '--or:#E96118': '--or:#F07B1F', '--or2:#F2802F': '--or2:#FFA04A', '--yl:#FFAA01': '--yl:#FFB067',
    '--nv:#275286': '--nv:#13285A', '--nv2:#1A3A66': '--nv2:#1F3F82', '--ink:#2B3650': '--ink:#1B2333',
    '--mut:#5F6A80': '--mut:#5A6275', '--ln:#E3E9F2': '--ln:#E7DDD3',
    '#E96118': '#F07B1F', '#F26B1D': '#F07B1F', '#F2802F': '#F47A1F', '#FF8A3D': '#FFA04A', '#E8460F': '#E0600A',
    '#0B2447': '#0B1A3A', '#0A2540': '#0B1A3A', '#0B2545': '#0B1A3A', '#0A1F38': '#0B1A3A', '#275286': '#13285A',
    '#24507F': '#13285A', '#1E4D8C': '#1F3F82', '#1A3A66': '#13285A', '#FFB347': '#FFB067', '#FFC24F': '#FFB067', '#FFAA01': '#FFB067',
    '#0A2E4A': '#0B1A3A', '#0E3A60': '#13285A', '#FF9A45': '#FFA04A', '#FFB15C': '#FFB067',
    'rgba(233,97,24': 'rgba(240,123,31', 'rgba(255,138,61': 'rgba(255,160,74', 'rgba(11,36,71': 'rgba(11,26,58', 'rgba(10,37,64': 'rgba(11,26,58',
    'rgba(39,82,134': 'rgba(19,40,90', 'rgba(6,34,58': 'rgba(11,26,58', 'rgba(8,52,86': 'rgba(13,32,72', 'rgba(10,70,110': 'rgba(19,40,90',
}
FOURS_CSS = ('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&amp;subset=vietnamese&amp;display=swap"><style id="ss-fours">'
             'h1,h2,.dp,.sh h2,.fct,.hx h1{font-family:"Playfair Display",Georgia,serif!important;letter-spacing:0;font-variant-numeric:lining-nums}'
             'h2.dp b,.sh h2 b,.dp b,.hx h1 em{font-style:italic;color:#F07B1F}'
             '.hcv{background:#0B1A3A!important;padding-bottom:0!important}.hcv .cap{color:#9FB0CC}'
             '.sec.alt,.tq{background:#F6F1EC!important}'
             '.top{background:rgba(11,26,58,.97)!important;border-bottom:1px solid rgba(255,255,255,.08)!important}.top .mnav a{color:#fff!important;background:transparent!important}.top .mnav a:hover{background:rgba(255,255,255,.1)!important}'
             '.top .mnav a[aria-current],.top .mnav.ptoc a.on{background:#F07B1F!important;color:#fff!important}.lgc span{color:#FFA04A!important}.lgc i{color:#FFB067!important}'
             '.hxn b,.hxs b,.hnum b,.tqk b,.cdb b,.ccdb b{font-family:"Playfair Display",Georgia,serif!important;font-variant-numeric:lining-nums}'
             'img[src*="logo"],img[src*="mat-bang"],img[src*="layout"],img[src*="phap-ly"],img[src*="giay"]{filter:none!important}'
             '</style>')

def palette(html):
    for a, b in FOURS.items():
        html = re.sub(re.escape(a), b, html, flags=re.I)
    if '</head>' in html and 'ss-fours' not in html:
        html = html.replace('</head>', FOURS_CSS + '</head>', 1)
    return html

if __name__ == '__main__':
    import os
    os.makedirs(OUT, exist_ok=True)
    out = {'trang-chu.html': home(), 'bang-gia.html': bang_gia(), 'mat-bang.html': mat_bang(), 'phap-ly.html': phap_ly(), 'cho-thue.html': cho_thue(), 'tinh-dong-tien.html': tinh_dong_tien(), 'vi-sao-sun-group.html': vi_sao(), 'quy-hoach.html': cong_vien(), 'chinh-sach-bao-mat.html': chinh_sach(),
           'ads.html': ads(MAIN), 'ads-shaphia.html': ads('https://www.sun-shaphiaresidence.com')}
    # Trang chủ tên miền phụ: cùng nội dung, chuẩn hóa về tên miền chính để tránh trùng nội dung
    # Trang chính = bố cục trang Ads (hero 4D …), đường dẫn chuẩn là trang chủ; lead ghi nguồn "Trang chủ"; /ads giữ nguyên cho quảng cáo
    out['trang-chu-cu.html'] = out['trang-chu.html']   # bản trang chủ cũ, giữ để khôi phục khi cần
    hp = ads(MAIN, home_page=True).replace(MAIN + '/ads"', MAIN + '/"').replace('ADS – ', 'Trang chủ – ')
    # Trang chủ đã có đủ các mục: menu nhảy đúng mục ngay trên trang
    hp = hp.replace('href="#loai-can"', 'href="#loai-can-hs"').replace('href="#mat-bang"', 'href="#mat-bang-3d"')
    hp = re.sub(r'(<div class="mdg">.*?</div>)', lambda m: m.group(1).replace('href="%s/#tong-quan"' % MAIN, 'href="#tong-quan"').replace('href="%s/quy-hoach"' % MAIN, 'href="#vi-tri"').replace('href="%s/mat-bang"' % MAIN, 'href="#mat-bang-3d"'), hp, count=1, flags=re.S)
    hp = hp.replace('</head>', '<style>main section[id]{scroll-margin-top:76px}</style></head>', 1)
    hp = hp.replace('</head>', '<style>.hxn b{font-size:clamp(17px,4.6vw,26px)!important;line-height:1.15}</style></head>', 1)
    out['trang-chu.html'] = hp
    out['shaphia.html'] = out['trang-chu.html']
    import tn
    out['trai-nghiem.html'] = tn.trai_nghiem(page, mb_tuongtac)
    import slides_page
    out['trinh-chieu.html'] = slides_page.trinh_chieu(page, ORG, RES)
    out['dao-tao-sale.html'] = slides_page.dao_tao(head, header, tail, FAV, OG, LOGO)
    import cdn
    for k, v in out.items():
        v = cdn.finish(palette(v))
        left = re.findall(r'\{\{|%[sd]\b', v)
        open(OUT + k, 'w', encoding='utf8').write(v)
        print(k, len(v))
