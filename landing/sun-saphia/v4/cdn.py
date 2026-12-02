"""Xử lý cuối cho mọi trang khi build:
- Câu chữ đúng chính sách quảng cáo (không hứa tăng giá, không "sổ hồng lâu dài").
- Ảnh/video từ GitHub raw → jsDelivr (nhanh hơn), giữ nguyên commit; file > 20 MB giữ link raw.
- Đoạn dự phòng: ảnh jsDelivr nào lỗi thì tự lấy lại từ GitHub raw.
Không đụng link .js."""
import re, subprocess, os

TEXT = [
    ("<li>Sổ hồng lâu dài 50 năm</li>", "<li>Chủ đầu tư Sun Group</li>"),
    ("<li><b>3 căn view biển đẹp nhất</b> còn trống</li>", "<li><b>Danh sách căn view biển</b> còn trống theo tầng</li>"),
    ("bảng giá gốc + 3 căn view biển đẹp nhất", "bảng giá gốc + danh sách căn view biển"),
    ("bảng giá gốc và 3 căn view biển đẹp nhất", "bảng giá gốc và danh sách căn view biển"),
    ("Người vào sớm hưởng trọn phần tăng này.", "Hạ tầng hoàn thiện dần là yếu tố hỗ trợ giá trị khu vực; diễn biến giá không được bảo đảm."),
]

PAT = re.compile(r'https://raw\.githubusercontent\.com/([^/\s"\']+)/([^/\s"\']+)/([0-9a-f]{7,40})/([^\s"\'()<>\\?#]+?\.(?:webp|png|jpg|jpeg|gif|svg|mp4))', re.I)

FB = ('<script>/*jsd-fallback: ảnh jsDelivr lỗi thì tự lấy lại từ GitHub*/(function(){var J="https://cdn.jsdelivr.net/gh/hiephoangmt-debug/hoang-hiep-crm@",'
      'R="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/";function f(v){return v&&v.indexOf(J)>-1?v.split(J).join(R):v}'
      'function fix(el){var c=0;["src","srcset","poster"].forEach(function(a){var v=el.getAttribute&&el.getAttribute(a),w=f(v);if(w!==v){el.setAttribute(a,w);c=1}});return c}'
      'document.addEventListener("error",function(e){var t=e.target;if(!t||!t.tagName)return;var c=fix(t),p=t.parentNode;'
      'if(p&&(p.tagName==="PICTURE"||p.tagName==="VIDEO")){[].forEach.call(p.querySelectorAll("source,img"),function(s){if(fix(s))c=1});if(c&&p.load)p.load()}},true);'
      'var pr=new Image();pr.onerror=function(){function all(){[].forEach.call(document.querySelectorAll("[style*=\'cdn.jsdelivr.net/gh/\']"),function(el){el.setAttribute("style",f(el.getAttribute("style")))});'
      '[].forEach.call(document.querySelectorAll("style"),function(s){if(s.textContent.indexOf(J)>-1)s.textContent=f(s.textContent)});[].forEach.call(document.querySelectorAll("video[poster]"),fix)}'
      'if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",all);else all()};'
      'pr.src=J+"70e1c77ea2547183b73cf92800ebaf33218a083b/landing/sun-saphia/v4/img/logo-mark.webp"})();</script>')

_ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', '..'))
_size = {}


def _big(sha, path):
    k = (sha, path)
    if k not in _size:
        r = subprocess.run(['git', '-C', _ROOT, 'cat-file', '-s', sha + ':' + path], capture_output=True, text=True)
        _size[k] = int(r.stdout.strip() or 0)
    return _size[k] > 20 * 1024 * 1024


EVBAR = ('<div id="evbar" class="evb" role="region" aria-label="Thư mời sự kiện"><style>'
         '#evbar{position:relative!important;inset:auto!important;top:auto!important;left:auto!important;right:auto!important;bottom:auto!important;width:auto!important;z-index:40!important;display:block!important;transform:none!important;border-radius:0!important;margin:0!important;box-shadow:none!important;background:linear-gradient(90deg,#c2410c,#ea580c 55%,#f59e0b)!important;color:#fff!important}'
         '.evb{background:linear-gradient(90deg,#c2410c,#f26b1d 55%,#f59e0b);color:#fff;font-size:14.5px;line-height:1.35}'
         '.evb .w{max-width:1180px;margin:0 auto;padding:9px 46px 9px 16px;display:flex;align-items:center;justify-content:center;gap:10px 16px;flex-wrap:wrap;text-align:center}'
         '.evb b{font-weight:800;letter-spacing:.2px}.evb .q{opacity:.95}.evb .k{background:rgba(0,0,0,.22);border-radius:999px;padding:2px 10px;font-weight:700;font-size:13px}'
         '.evb button.go{background:#fff;color:#c2410c;border:0;border-radius:999px;padding:7px 16px;font-weight:800;font-size:14px;cursor:pointer;font-family:inherit;animation:evp 1.8s infinite}'
         '@keyframes evp{0%,100%{box-shadow:0 0 0 0 rgba(255,255,255,.7)}60%{box-shadow:0 0 0 9px rgba(255,255,255,0)}}'
         '.evb .x{position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;color:#fff;font-size:22px;line-height:1;cursor:pointer;padding:4px 8px}'
         '.evb i{font-style:normal}.evb .m{display:none}'
         '@media(max-width:700px){.evb{font-size:13px}.evb .q,.evb .l{display:none}.evb .m{display:inline}.evb .t{flex:1 1 100%}.evb .w{padding:7px 36px 8px 10px;gap:5px 8px}.evb .k{font-size:12px;padding:2px 8px}.evb button.go{padding:6px 14px;font-size:13px}}'
         '@media(prefers-reduced-motion:reduce){.evb button.go{animation:none}}</style>'
         '<div class="w"><span class="t">🔥 <b>MỞ BÁN 05/12 · 08:30</b><i class="l"> · sự kiện giới thiệu dự án tại</i><i class="m"> ·</i> <b>Royal Lotus Đà Nẵng</b><i class="l"> · Early Bird chiết khấu 3%</i></span>'
         '<span class="q">· Đã có 1.088 booking tại sự kiện Hà Nội</span><span class="k" id="evk"></span>'
         '<button type="button" class="go" data-evreg data-interest="Dải thông báo – giữ suất mở bán 05/12 + Early Bird 3%" data-ev-t="Sự kiện giới thiệu dự án – Nâng tầm phong vị sống" data-ev-d="05/12 · 08:30 · Royal Lotus Đà Nẵng" data-ev-n="Ngày mở bán chính thức">Giữ suất ưu tiên</button></div>'
         '<button type="button" class="x" aria-label="Ẩn thông báo" onclick="this.parentNode.remove();try{sessionStorage.setItem(\'evx0512\',1)}catch(e){}">×</button>'
         '<script>(function(){var b=document.getElementById("evbar"),end=Date.parse("2026-12-05T12:00:00+07:00"),n=Date.now();'
         'try{if(sessionStorage.getItem("evx0512"))n=end}catch(e){}if(n>=end){b.remove();return}'
         'var d=Math.ceil((Date.parse("2026-12-05T00:00:00+07:00")-n)/864e5),k=document.getElementById("evk");'
         'k.textContent=d>1?"Còn "+d+" ngày":d===1?"Ngày mai":"Hôm nay"})();</script></div>')


X360_SHA = '5927be980b7599dcda44062cd2b50736f20ba844'
X360_ASSET_SHA = '0cc1dce3308fc20855dbb17d712623f559400155'   # ảnh + mã 360° (jsDelivr đã có sẵn bản này; repo mới bị jsDelivr chặn 403)
X360 = ('<section class="sec" id="xem-360" style="background:linear-gradient(160deg,#0B2447,#1d4a7a);color:#fff"><div class="wrap">'
        '<style>#xem-360 .x3{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:26px;align-items:center}'
        '#xem-360 .x3p{position:relative;display:block;width:100%;border:0;padding:0;border-radius:16px;overflow:hidden;cursor:pointer;background:#123;box-shadow:0 18px 40px -18px rgba(0,0,0,.6);aspect-ratio:16/9}'
        '#xem-360 .x3p img{width:100%;height:100%;object-fit:cover;display:block}'
        '#xem-360 .x3p b{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);background:#E96118;color:#fff;font-weight:800;font-size:17px;padding:14px 22px;border-radius:999px;box-shadow:0 8px 24px rgba(0,0,0,.35);white-space:nowrap}'
        '#xem-360 .x3p i{position:absolute;left:12px;bottom:10px;font-style:normal;font-size:12px;background:rgba(0,0,0,.45);padding:3px 9px;border-radius:999px}'
        '#xem-360 .ey{color:#FFAA01}#xem-360 h2{color:#fff;margin:6px 0 10px}#xem-360 p,#xem-360 li{color:#d6e2f0;text-align:left!important}#xem-360 ul{margin:0 0 16px;padding-left:18px;line-height:1.7}'
        '#xem-360 .x3b{border:0;border-radius:999px;background:#E96118;color:#fff;font:800 16px/1 inherit;padding:14px 22px;cursor:pointer}'
        '@media(max-width:820px){#xem-360 .x3{grid-template-columns:1fr}#xem-360 .x3p b{font-size:15px;padding:12px 18px}}'
        '#x360{position:fixed;inset:0;z-index:2147483600;background:#0b1220}#x360[hidden]{display:none}#x360 iframe{position:absolute;inset:0;width:100%;height:100%;border:0}'
        '#x360 .xx{position:absolute;top:calc(10px + env(safe-area-inset-top,0px));right:10px;z-index:2;border:0;background:#E96118;color:#fff;font:800 14px/1 inherit;padding:10px 14px;border-radius:999px;box-shadow:0 4px 14px rgba(0,0,0,.3);cursor:pointer}'
        '#x360 .xl{position:absolute;inset:0;display:grid;place-items:center;color:#c7d3e3;font-size:14px}html.x360-on,html.x360-on body{overflow:hidden!important}</style>'
        '<div class="x3"><button type="button" class="x3p" data-x360 aria-label="Mở xem 360° khu đất Sun Saphia">'
        '<img loading="lazy" alt="Ảnh flycam thực tế khu đất Sun Saphia Residence trên trục biển Võ Nguyên Giáp – Trường Sa" src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/' + X360_SHA + '/projects/sun-saphia/360/xem-360-poster.webp">'
        '<b>🛸 Xoay 360° khu đất</b><i>Ảnh flycam thực tế · 21/10/2026</i></button>'
        '<div><span class="ey">360° khu đất thực tế</span><h2 class="dp">Đứng giữa khu đất, <b>nhìn trọn 360°</b></h2>'
        '<ul><li>Flycam thực tế ở độ cao 150 m và 120 m, kéo để xoay mọi hướng</li><li>Nhãn địa danh kèm khoảng cách: biển Sơn Thủy, Ngũ Hành Sơn, cầu Rồng, sân bay, Sơn Trà, Hội An</li>'
        '<li>Bật quy hoạch công viên phía trước, đặt mặt bằng tầng lên khu đất</li><li>Mặt bằng tầng, layout căn và layout căn 3D xem ngay trong khung</li></ul>'
        '<button type="button" class="x3b" data-x360>▶ Mở 360° khu đất</button></div></div></div>'
        '<div id="x360" hidden role="dialog" aria-label="360° khu đất Sun Saphia"><div class="xl">Đang tải ảnh 360°…</div><button type="button" class="xx">✕ Đóng</button></div>'
        '<script>(function(){var P="hiephoangmt-debug/hoang-hiep-crm",S="' + X360_SHA + '",A="' + X360_ASSET_SHA + '",D="/projects/sun-saphia/360/",'
        'J="https://cdn.jsdelivr.net/gh/"+P+"@"+A+D,B=["https://raw.githubusercontent.com/"+P+"/"+S+D,"https://cdn.jsdelivr.net/gh/"+P+"@"+S+D],M=document.getElementById("x360"),f=null,R=document.documentElement;'
        'function get(i){return fetch(B[i]+"xem-360.html").then(function(r){if(!r.ok)throw 0;return r.text()}).then(function(t){return [J,t]})}'
        'function load(){if(f)return;f=document.createElement("iframe");f.title="360° khu đất Sun Saphia";f.setAttribute("allow","fullscreen;gyroscope;accelerometer");'
        'get(0).catch(function(){return get(1)}).then(function(a){f.srcdoc="<!doctype html><html lang=\\"vi\\"><head><meta charset=\\"utf-8\\"><meta name=\\"viewport\\" content=\\"width=device-width,initial-scale=1,viewport-fit=cover\\"><base href=\\""+a[0]+"\\"><style>[hidden]{display:none!important}<\\/style><\\/head><body>"+a[1]+"<\\/body><\\/html>";M.appendChild(f)})'
        '.catch(function(){M.querySelector(".xl").textContent="Chưa tải được 360°, anh/chị thử lại sau ít phút."})}'
        'function op(){load();M.hidden=false;R.classList.add("x360-on");try{if(window.gtag)gtag("event","xem_360_open")}catch(e){}}'
        'function cl(){M.hidden=true;R.classList.remove("x360-on")}'
        'document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-x360]");if(b){e.preventDefault();op()}});'
        'M.querySelector(".xx").onclick=cl;document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!M.hidden)cl()});'
        'if(/#xem-360\\b|[?&]xem=360/.test(location.hash+" "+location.search))setTimeout(op,500)})();</script></section>')


def _x360(h):
    """chèn khối 360° sau mục Vị trí (hoặc trước mục Công viên ở trang Quy hoạch)"""
    if 'id="xem-360"' in h:
        return h
    i = h.find('id="vi-tri"')
    if i > -1:
        j = h.find('</section>', i)
        if j > -1:
            return h[:j + 10] + X360 + h[j + 10:]
    i = h.find('<section class="sec alt" id="cong-vien"')
    if i > -1:
        return h[:i] + X360 + h[i:]
    return h


_EVREG = {}


def _evreg(h):
    """lấy khối popup thư mời (modal #evReg + script) từ trang có mục sự kiện"""
    if 'v' not in _EVREG and '<div id="evReg"' in h:
        a = h.index('<div id="evReg"')
        i = h.index('e.target.closest("[data-evreg]")', a)
        _EVREG['v'] = h[a:h.index('</script>', i) + 9]
    return _EVREG.get('v')


TRACK = '<script src="https://script.google.com/macros/s/AKfycbyChbG-uvItjVlRk7JgLrwpUS6Cgah4nIA6BWHuEwgbXBqSlvAPJNSdZdp6pQ91d_rN/exec?js=1" data-key="kGYgRtNhbHZr" async></script>'

def _event_mode(h):
    """Đến hết 05/12: gom các nút mở popup về một lời mời, thêm form 1 ô sau ảnh đầu trang và sau tiện ích."""
    import parts
    if not parts.EVENT_MODE:
        return h
    h = re.sub(r'(<(a|button)\b[^>]*\bdata-pop\b[^>]*>)(?!🎟)[^<]+(</\2>)', lambda m: m.group(0) if 'data-keep' in m.group(1) else m.group(1) + parts.EV_CTA + m.group(3), h)
    h = h.replace('Nhận <b>bảng giá gốc</b> &amp; mặt bằng căn đẹp', 'Giữ chỗ <b>miễn phí</b> sự kiện 05/12')
    h = h.replace('<li>Gửi qua Zalo ngay khi chủ đầu tư công bố</li><li>Ưu tiên chọn căn view biển trước ngày mở bán</li>', '<li>Nhận thư mời, giỏ căn view đẹp qua Zalo trong 15 phút</li><li>08:30 thứ Bảy 05/12 · Royal Lotus Đà Nẵng</li>')
    h = h.replace('<button class="btn" type="submit">Nhận thông tin ngay</button>', '<button class="btn" type="submit">GIỮ CHỖ QUA ZALO →</button>')
    h = h.replace('<li>Gửi qua Zalo ngay khi chủ đầu tư công bố</li><li>Hướng dẫn chọn căn và đặt chỗ theo quy trình chính thức</li><li>Đăng ký nhận thông tin miễn phí</li>', '<li>Nhận thư mời và giỏ căn view đẹp qua Zalo trong 15 phút</li><li>08:30 thứ Bảy 05/12 · tầng 2 Royal Lotus Đà Nẵng</li><li>Ca sĩ Tùng Dương · 8 giải quay số · không thu tiền giữ chỗ</li>')
    h = h.replace('Bảng giá gốc · gửi qua Zalo', 'Sự kiện 05/12 · còn ít suất')
    for anchor, fid, lab in (('id="tong-quan"', 'q1', 'Web – form nhanh sau ảnh đầu'), ('id="tam-view"', 'q2', 'Web – form nhanh sau tiện ích')):
        i = h.find(anchor)
        if i < 0 or 'data-form="%s"' % lab in h:
            continue
        i = h.rfind('<section', 0, i)
        blk = ('<section class="sec qf"><div class="wrap qfg"><div class="qfi"><img src="https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/3dc938c7fd88f603b074152b5103f2ddce254af1/landing/sun-saphia/v4/img/thu-moi-05-12-540.webp" alt="Thư mời sự kiện giới thiệu Sun Saphia Residence 05/12" loading="lazy" decoding="async">'
               '<div class="qft"><span class="qfe">🎟 Sự kiện 05.12.2026</span><b>Nâng tầm phong vị sống</b><p>08:30 thứ Bảy · tầng 2 Royal Lotus Đà Nẵng</p>'
               '<ul><li>Giỏ căn view biển đẹp nhất</li><li>Bảng giá dự kiến &amp; lịch thanh toán</li><li>Chính sách Early Bird</li><li>Ca sĩ Tùng Dương · 8 giải quay thưởng</li></ul></div></div>'
               + parts.form(fid, lab, h='h2') + '</div></section>')
        if 'qfg{' not in h:
            blk = ('<style>.qfg{max-width:1040px;display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);gap:26px;align-items:stretch}.qfg>*{margin:0!important;max-width:none!important;width:auto!important}'
                   '.qfi{position:relative;border-radius:22px;overflow:hidden;min-height:340px;background:#0A2540;box-shadow:0 26px 50px -30px rgba(10,37,64,.75)}'
                   '.qfi img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 30%}'
                   '.qfi::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,37,64,.15) 0%,rgba(10,37,64,.7) 38%,rgba(10,37,64,.96) 62%)}'
                   '.qft{position:absolute;left:0;right:0;bottom:0;z-index:1;padding:22px 24px;color:#fff;text-align:left}.qfe{display:inline-block;background:#E96118;font-size:12.5px;font-weight:800;padding:5px 11px;border-radius:999px}'
                   '.qft b{display:block;font-size:24px;line-height:1.25;margin:10px 0 4px;color:#F6D58B}.qft p{margin:0 0 10px;font-size:14.5px;color:#DCE6EF}'
                   '.qft ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:6px 12px;font-size:13.5px;line-height:1.4;text-align:left}.qft li::before{content:"✓ ";color:#F6D58B;font-weight:800}'
                   '@media(max-width:760px){.qfg{grid-template-columns:1fr;gap:14px}.qfi{min-height:170px}.qft{padding:14px 16px}.qft b{font-size:20px;margin:8px 0 2px}.qft p{margin:0;font-size:13.5px}.qft ul{display:none}}</style>') + blk
        h = h[:i] + blk + h[i:]
    return h

def finish(h):
    if 'exec?js=1' not in h and '</head>' in h and 'noindex' not in h[:4000]:
        h = h.replace('</head>', TRACK + '\n</head>', 1)
    h = _event_mode(h)
    for a, b in TEXT:
        h = h.replace(a, b)
    h = PAT.sub(lambda m: m.group(0) if _big(m.group(3), m.group(4)) else
                'https://cdn.jsdelivr.net/gh/%s/%s@%s/%s' % (m.group(1), m.group(2), m.group(3), m.group(4)), h)
    if 'id="evbar"' not in h and '</header>' in h:
        h = h.replace('</header>', '</header>' + EVBAR, 1)
    if '</header>' in h and 'dao-tao' not in h[:3000] and 'trinh-chieu' not in h[:3000]:
        h = _x360(h)
    m = _evreg(h)
    if m and 'id="evReg"' not in h and 'id="evbar"' in h and '</body>' in h:
        h = h.replace('</body>', m + '</body>', 1)    # trang con: thêm popup thư mời cho nút "Giữ thư mời"
    if 'jsd-fallback' not in h and '<meta charset="utf-8">' in h:
        h = h.replace('<meta charset="utf-8">', '<meta charset="utf-8">\n' + FB, 1)
    return h
