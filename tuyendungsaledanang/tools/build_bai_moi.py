"""Dựng 10 bài "Nhập môn Sale BĐS" từ bai-src/<slug>.html thành trang tĩnh trong bai/.

Khung (CSS, thanh menu, dự án đang bán, footer, widget liên hệ) lấy từ bài mẫu
lo-trinh-sale-moi-60-ngay-dau.html để mọi bài giống nhau.
Chạy: python3 tools/build_bai_moi.py [slug ...]   (không truyền slug = dựng tất cả)
"""
import html, json, os, re, sys, datetime
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import add_hiep_notes

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
S = 'https://www.tuyendungsaledanang.com'
IMG = 'https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/tuyen-dung-sale-da-nang/tuyendungsaledanang/img/'
TODAY = '2026-11-22'
TODAY_VN = '22/11/2026'

ORDER = [
    ('sale-bat-dong-san-la-gi', 'Sale bất động sản là gì'),
    ('luong-sale-bat-dong-san', 'Sale bất động sản lương bao nhiêu'),
    ('hoa-hong-moi-gioi-bat-dong-san', 'Hoa hồng môi giới bất động sản'),
    ('co-nen-lam-sale-bat-dong-san', 'Có nên làm sale bất động sản'),
    ('chung-chi-moi-gioi-bat-dong-san', 'Chứng chỉ môi giới bất động sản'),
    ('thuat-ngu-bat-dong-san', 'Thuật ngữ bất động sản'),
    ('cach-tim-khach-hang-bat-dong-san', 'Cách tìm khách hàng bất động sản'),
    ('kich-ban-telesale-bat-dong-san', 'Kịch bản telesale bất động sản'),
    ('ky-nang-chot-sale-bat-dong-san', 'Kỹ năng chốt sale bất động sản'),
    ('can-ho-hinh-thanh-trong-tuong-lai', 'Căn hộ hình thành trong tương lai'),
    ('luat-kinh-doanh-bat-dong-san', 'Luật Kinh doanh BĐS 2023 cho người mới'),
]
ON_THI = [
    ('on-thi-chung-chi-moi-gioi-bat-dong-san', 'Cấu trúc kỳ thi và lộ trình ôn 30 ngày'),
    ('on-thi-phap-luat-kinh-doanh-bat-dong-san', 'Pháp luật Kinh doanh BĐS'),
    ('on-thi-phap-luat-dat-dai', 'Pháp luật Đất đai 2024'),
    ('on-thi-phap-luat-nha-o', 'Pháp luật Nhà ở 2023'),
    ('on-thi-hop-dong-dat-coc-cong-chung', 'Hợp đồng, đặt cọc, công chứng'),
    ('on-thi-thue-phi-le-phi-bat-dong-san', 'Thuế, phí, lệ phí'),
    ('on-thi-dau-tu-phong-chong-rua-tien-xu-phat', 'Đầu tư, phòng chống rửa tiền, xử phạt'),
    ('on-thi-thi-truong-dinh-gia-bat-dong-san', 'Thị trường và định giá BĐS'),
    ('on-thi-quy-trinh-moi-gioi-dao-duc', 'Quy trình môi giới và đạo đức nghề'),
    ('on-thi-ky-nang-tu-van-dam-phan', 'Kỹ năng tư vấn và đàm phán'),
]
VIEC_LAM = [
    ('phong-van-sale-bat-dong-san-hoi-gi', 'Phỏng vấn sale BĐS hỏi gì'),
    ('cach-viet-cv-nhan-vien-kinh-doanh-chua-co-kinh-nghiem', 'Viết CV nhân viên kinh doanh khi chưa có kinh nghiệm'),
    ('nhan-vien-kinh-doanh-bat-dong-san-lam-gi', 'Nhân viên kinh doanh BĐS làm gì'),
    ('sinh-vien-moi-ra-truong-nen-lam-gi-o-da-nang', 'Mới ra trường nên làm gì ở Đà Nẵng'),
    ('nu-co-nen-lam-sale-bat-dong-san', 'Nữ có nên làm sale BĐS'),
    ('tim-viec-lam-da-nang-tranh-lua-dao', 'Tìm việc Đà Nẵng, tránh lừa đảo'),
]
HOI_DAP = [
    ('lam-sale-bat-dong-san-bao-lau-co-giao-dich-dau-tien', 'Bao lâu có giao dịch đầu tiên'),
    ('sale-du-an-va-sale-tho-cu-khac-nhau-the-nao', 'Sale dự án và sale thổ cư'),
    ('lam-sale-bat-dong-san-co-mat-tien-khong', 'Làm sale BĐS có mất tiền không'),
    ('ap-luc-sale-bat-dong-san-va-cach-vuot-qua', 'Áp lực sale BĐS và cách vượt qua'),
    ('ky-nang-giao-tiep-cho-nguoi-moi-lam-sale', 'Kỹ năng giao tiếp cho sale mới'),
    ('lo-trinh-thang-tien-sale-bat-dong-san', 'Lộ trình thăng tiến sale BĐS'),
]
KY_NANG = [
    ('chuan-bi-truoc-khi-di-lam-sale-bat-dong-san', 'Đi làm sale BĐS cần chuẩn bị gì'),
    ('cach-xu-ly-tu-choi-khach-hang-bat-dong-san', 'Xử lý từ chối của khách'),
    ('gio-lam-viec-cua-sale-bat-dong-san', 'Giờ làm việc của sale BĐS'),
    ('cach-dan-khach-di-xem-du-an', 'Cách dẫn khách đi xem dự án'),
    ('cach-hen-lich-khach-hang-bat-dong-san', 'Cách hẹn lịch gặp khách'),
    ('sale-bat-dong-san-can-hoc-nhung-gi', 'Sale BĐS mới cần học gì'),
]
MOI_NGAY = [
    ('cach-gioi-thieu-du-an-cho-khach-hang', 'Cách giới thiệu dự án'),
    ('cham-soc-khach-hang-sau-ban-bat-dong-san', 'Chăm sóc khách sau bán'),
    ('quan-ly-khach-hang-crm-cho-sale-bat-dong-san', 'Quản lý khách bằng CRM'),
    ('xay-dung-thuong-hieu-ca-nhan-cho-sale-bat-dong-san', 'Thương hiệu cá nhân cho sale'),
    ('muc-tieu-hang-ngay-cua-sale-bat-dong-san', 'Đặt mục tiêu hằng ngày'),
    ('sai-lam-cua-sale-bat-dong-san-moi', '10 sai lầm của sale mới'),
]
BAN_KHOAN = [
    ('nguoi-huong-noi-co-lam-sale-duoc-khong', 'Hướng nội làm sale được không'),
    ('so-goi-dien-thoai-cho-khach-phai-lam-sao', 'Sợ gọi điện cho khách'),
    ('lam-sale-bat-dong-san-can-bang-cap-gi', 'Làm sale BĐS cần bằng cấp gì'),
    ('ky-nang-dam-phan-trong-ban-bat-dong-san', 'Kỹ năng đàm phán'),
    ('hop-dong-lao-dong-sale-bat-dong-san-can-luu-y-gi', 'Ký hợp đồng cần lưu ý gì'),
    ('lam-viec-nhom-trong-doi-sale-bat-dong-san', 'Làm việc nhóm trong đội sale'),
]
SERIES = {
    'ban-khoan': dict(items=BAN_KHOAN, name='Băn khoăn trước khi vào nghề', crumb='Băn khoăn trước khi vào nghề',
                    lead='6 câu hỏi hay gặp trước khi quyết định làm sale: tính cách, bằng cấp, hợp đồng, làm việc nhóm. Xem thêm chuỗi <a href="https://www.tuyendungsaledanang.com/cach-gioi-thieu-du-an-cho-khach-hang">Làm nghề Sale mỗi ngày</a>.',
                    date=('2026-12-30', '30/12/2026'), mid=('Còn băn khoăn? Hỏi trực tiếp người làm nghề', 'Đào tạo từ đầu · data chia mỗi ngày · lương cứng + hoa hồng · HĐLĐ, BHXH')),
    'moi-ngay': dict(items=MOI_NGAY, name='Làm nghề Sale mỗi ngày', crumb='Làm nghề Sale mỗi ngày',
                    lead='6 bài về việc làm hằng ngày của sale: giới thiệu dự án, quản lý khách, chăm sóc sau bán. Xem thêm chuỗi <a href="https://www.tuyendungsaledanang.com/chuan-bi-truoc-khi-di-lam-sale-bat-dong-san">Kỹ năng nghề Sale</a>.',
                    date=('2026-12-30', '30/12/2026'), mid=('Muốn làm nghề có quy trình, có người kèm?', 'Đào tạo từ đầu · data chia mỗi ngày · lương cứng + hoa hồng · HĐLĐ, BHXH')),
    'ky-nang': dict(items=KY_NANG, name='Kỹ năng nghề Sale', crumb='Kỹ năng nghề Sale',
                    lead='6 bài kỹ năng thực hành cho người mới: chuẩn bị, hẹn lịch, dẫn khách, xử lý từ chối. Xem thêm chuỗi <a href="https://www.tuyendungsaledanang.com/lam-sale-bat-dong-san-bao-lau-co-giao-dich-dau-tien">Hỏi đáp nghề Sale</a>.',
                    date=('2026-12-30', '30/12/2026'), mid=('Muốn luyện kỹ năng có người kèm?', 'Đào tạo từ đầu · data chia mỗi ngày · lương cứng + hoa hồng · HĐLĐ, BHXH')),
    'hoi-dap': dict(items=HOI_DAP, name='Hỏi đáp nghề Sale', crumb='Hỏi đáp nghề Sale',
                    lead='6 câu hỏi người mới hay thắc mắc nhất trước khi vào nghề. Đang tìm việc? Đọc tiếp <a href="https://www.tuyendungsaledanang.com/phong-van-sale-bat-dong-san-hoi-gi">Cẩm nang tìm việc</a>.',
                    date=('2026-12-30', '30/12/2026'), mid=('Muốn hỏi trực tiếp người làm nghề?', 'Đào tạo từ đầu · data chia mỗi ngày · lương cứng + hoa hồng · HĐLĐ, BHXH')),
    'viec-lam': dict(items=VIEC_LAM, name='Cẩm nang tìm việc', crumb='Cẩm nang tìm việc',
                     lead='6 bài cho người đang tìm việc ở Đà Nẵng: chọn việc, viết CV, phỏng vấn và tránh lừa đảo. Muốn hiểu nghề sâu hơn, đọc <a href="https://www.tuyendungsaledanang.com/sale-bat-dong-san-la-gi">chuỗi Nhập môn Sale BĐS</a>.',
                     date=('2026-12-30', '30/12/2026'), mid=('Đang tìm việc ở Đà Nẵng?', 'Không cần kinh nghiệm · đào tạo từ đầu · HĐLĐ, BHYT, BHXH · xét lương 03 tháng')),
    'nhap-mon': dict(items=ORDER, name='Nhập môn Sale BĐS', crumb='Cẩm nang',
                     lead='11 bài từ cơ bản đến kỹ năng và pháp lý, viết cho người mới. Đọc xong chuỗi này, tiếp tục với <a href="https://www.tuyendungsaledanang.com/lo-trinh-sale-moi-60-ngay-dau">lộ trình 60 ngày đầu</a> và <a href="https://www.tuyendungsaledanang.com/on-thi-chung-chi-moi-gioi-bat-dong-san">chuỗi ôn thi chứng chỉ</a>.',
                     mid=('Muốn có người kèm từ ngày đầu?', 'Data phân bổ mỗi ngày · hỗ trợ 50–100% quảng cáo · 03 tháng xét lương')),
    'on-thi': dict(items=ON_THI, name='Ôn thi chứng chỉ môi giới', crumb='Ôn thi chứng chỉ',
                   lead='10 bài ôn theo đúng chuyên đề của đề thi, mỗi bài kèm 20 câu luyện tập. Học xong, làm <a href="https://www.tuyendungsaledanang.com/thi-thu-chung-chi-moi-gioi">đề thi thử 30 câu</a> để kiểm tra.',
                     mid=('Vừa đi làm vừa ôn thi chứng chỉ?', 'Vào đội: có người kèm, được hướng dẫn hồ sơ thi, data phân bổ mỗi ngày')),
}
def series_of(slug):
    for k, v in SERIES.items():
        if slug in [x for x, _ in v['items']]:
            return v
    raise KeyError(slug)

from collections import Counter
QCOUNT = Counter(b['topic'] for b in json.load(open(os.path.join(ROOT, 'bai-src', 'quiz-bank.json'), encoding='utf-8')))
import unicodedata
def tslug(t):
    t = t.replace('đ', 'd').replace('Đ', 'D')
    t = unicodedata.normalize('NFD', t)
    t = ''.join(c for c in t if unicodedata.category(c) != 'Mn').lower()
    return re.sub(r'[^a-z0-9]+', '-', t).strip('-')

# Ảnh thật minh hoạ đúng nội dung từng bài (chèn sau hộp Trả lời nhanh). Bài không có ảnh khớp thì để trống.
FIG = {
    'sale-bat-dong-san-la-gi': ('hop-dau-ngay.jpg', 'Họp đầu ngày 8:30 của đội kinh doanh tại văn phòng 23–25 Nguyễn Phước Lan'),
    'luong-sale-bat-dong-san': ('thu-nhap-khong-tran.png', 'Cấu trúc thu nhập của Pro Sales: lương sàn 7–10 triệu, hoa hồng, thưởng marketing, thưởng nóng'),
    'hoa-hong-moi-gioi-bat-dong-san': ('vinh-danh-2026-11-thuong-nong-mkt.jpg', 'Trao thưởng nóng marketing tại buổi Tổng kết & Vinh danh kinh doanh 02/11/2026'),
    'co-nen-lam-sale-bat-dong-san': ('dao-tao.jpg', 'Buổi đào tạo cho đội kinh doanh tại văn phòng'),
    'cach-tim-khach-hang-bat-dong-san': ('lead-moi-ngay.png', 'Lead từ marketing đầu tổng được chia cho cả đội mỗi ngày'),
    'ky-nang-chot-sale-bat-dong-san': ('ky-ket-casamia-1.jpg', 'Lễ ký kết phân phối dự án Casamia Balanca Hội An'),
}

ref = open(os.path.join(ROOT, 'bai', 'lo-trinh-sale-moi-60-ngay-dau.html'), encoding='utf-8').read()
HEAD_CSS = ref[ref.index('<link href="https://fonts.googleapis.com'):ref.index('</style>')]
CRM = re.search(r'<script src="https://script\.google\.com[^>]*></script>', ref).group(0)
TOPBAR = ref[ref.index('<div class="top">'):ref.index('<header class="hero">')]
TOPBAR = TOPBAR.replace(f'{S}/#dang-ky', f'{S}/ung-tuyen')
PROJECTS = ref[ref.index('<section class="card" id="du-an-dang-ban">'):ref.index('<section class="cta"')]
TAIL = ref[ref.index('<footer'):]

NEW_CSS = '''
.card p,.card li,.card dd,.tldr,.hl,.ex,.note,.goal,.mile li,.it p,.hero p,.cta li,.faq details p,.nw p,.fs{text-align:justify;text-justify:inter-word}
.card td p,.card th,.si span,.more,.formbox p{text-align:left}
.tldr{background:#fff;border:2px solid #f47c20;border-radius:14px;padding:16px 18px;margin:20px 0;font-size:16.5px}
.tldr b:first-child{color:#e06a10}
.byline{display:flex;flex-wrap:wrap;gap:6px 14px;align-items:center;color:#c9d3ea;font-size:14px;margin:18px 0 0}
.byline img{width:34px;height:34px;border-radius:50%;object-fit:cover;object-position:top}
.byline b{color:#fff}
.hl{background:#fff4ea;border:1px solid #ffd2ad;border-radius:12px;padding:14px 16px;margin:14px 0}
.ex{background:#eef3fc;border-left:4px solid #1B2D6B;border-radius:10px;padding:12px 16px;margin:12px 0;font-size:15.5px}
.ex p{margin:6px 0}
.fig img{width:100%;height:auto;border-radius:12px;display:block}
.fig figcaption{font-size:13.5px;color:#6b7896;margin-top:6px}
.midcta{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;background:#0b2a5b;color:#fff;border-radius:14px;padding:16px 18px;margin:24px 0}
.midcta p{margin:0;font-weight:700;font-size:16.5px;flex:1 1 260px}
.midcta p span{display:block;font-weight:500;font-size:14px;color:#d6dff0}
.midcta a{background:#f47c20;color:#fff;text-decoration:none;font-weight:800;padding:12px 18px;border-radius:10px;white-space:nowrap}
.cta .urg{background:rgba(244,124,32,.18);border:1px solid rgba(255,179,122,.5);border-radius:10px;padding:10px 14px;font-size:15px;margin:12px 0 0}
.card table{width:100%;border-collapse:collapse;font-size:15px;display:block;overflow-x:auto}
.card details{border-bottom:1px solid #e3e8f2;padding:10px 0}
.card summary{font-weight:700;cursor:pointer;color:#1B2D6B}
'''


def strip_tags(x):
    return html.unescape(re.sub(r'<[^>]+>', '', x)).strip()


def esc(x):
    return html.escape(x, quote=True)


def build(slug):
    src = open(os.path.join(ROOT, 'bai-src', slug + '.html'), encoding='utf-8').read()
    m = re.search(r'<!--META\s*(\{.*?\})\s*META-->', src, re.S)
    meta = json.loads(m.group(1))
    if len(meta['title']) > 70 and meta['title'].endswith(' | Tuyển Sale Đà Nẵng'):
        meta['title'] = meta['title'][:-len(' | Tuyển Sale Đà Nẵng')]
    body = src[m.end():].strip()
    url = f'{S}/{slug}'
    og = f'{IMG}og-{slug}.jpg'
    SR = series_of(slug)
    TODAY, TODAY_VN = SR.get('date', (globals()['TODAY'], globals()['TODAY_VN']))

    # Mục lục từ các section
    secs = re.findall(r'<section class="card[^"]*" id="([^"]+)">\s*<h2>(.*?)</h2>', body, re.S)
    toc = ''.join(f'<li><a href="#{i}">{esc(strip_tags(h))}</a></li>' for i, h in secs)
    if series_of(slug) is SERIES['on-thi']:
        toc += '<li><a href="#luyen-tap">📝 Luyện tập</a></li>'
    toc += '<li><a href="#hoi-dap">Câu hỏi thường gặp</a></li><li><a href="#ung-tuyen">Ứng tuyển</a></li>'

    # Ảnh minh hoạ sau hộp Trả lời nhanh
    if slug in FIG:
        f, cap = FIG[slug]
        fig = f'<figure class="fig"><img src="{IMG}{f}" alt="{esc(cap)}" loading="lazy" width="1200" height="675"><figcaption>{esc(cap)}</figcaption></figure>'
        body = re.sub(r'(<div class="tldr">.*?</div>)', lambda mm: mm.group(1) + '\n' + fig, body, count=1, flags=re.S)

    # Hộp CTA giữa bài, sau section thứ 2
    mid = (f'<div class="midcta"><p>{SR["mid"][0]}<span>{SR["mid"][1]}</span></p>'
           f'<a href="{S}/ung-tuyen">Gửi hồ sơ 30 giây →</a></div>')
    ends = [mm.end() for mm in re.finditer(r'</section>', body)]
    if len(ends) >= 2:
        body = body[:ends[1]] + '\n' + mid + body[ends[1]:]

    quiz = ''
    if meta.get('quiz_topics'):
        btns = ''.join(f'<a class="ab ab1" href="{S}/thi-thu-chung-chi-moi-gioi#cd-{tslug(t)}">📝 Luyện {min(20, QCOUNT[t])} câu: {esc(t)}</a>' for t in meta['quiz_topics'] if QCOUNT[t])
        quiz = (f'<section class="card" id="luyen-tap"><h2>Luyện ngay <span>câu hỏi chuyên đề</span></h2>'
                f'<p class="lead">Đề tự đảo mỗi lần làm, xem đáp án và giải thích ngay sau mỗi câu.</p><div class="apply">{btns}'
                f'<a class="ab ab4" href="{S}/thi-thu-chung-chi-moi-gioi">🎯 Làm đề thi thử 30 câu (chia đều 2 phần)</a></div></section>\n')
    elif SR is SERIES['on-thi']:
        quiz = (f'<section class="card" id="luyen-tap"><h2>Bắt đầu <span>luyện đề</span></h2>'
                f'<div class="apply"><a class="ab ab1" href="{S}/thi-thu-chung-chi-moi-gioi">📝 Làm đề thi thử 30 câu</a></div></section>\n')
    faq = meta['faq']
    faq_html = '<section class="card faq" id="hoi-dap">\n<h2>Câu hỏi <span>thường gặp</span></h2>\n' + ''.join(
        f'<details><summary>{esc(q)}</summary><p>{a}</p></details>\n' for q, a in faq) + '</section>\n'

    pts = ''.join(f'<li>{p}</li>' for p in meta['cta_points'])
    cta = f'''<section class="cta" id="ung-tuyen">
<h2>{meta['cta_h2']}</h2>
<ul>{pts}</ul>
<div class="formbox apply">
<p style="margin:0 0 12px;font-weight:700;font-size:17px;color:#1B2D6B">Gửi hồ sơ trong 30 giây, không cần CV</p>
<a class="ab ab1" href="{S}/ung-tuyen">📄 Gửi hồ sơ ứng tuyển ngay</a>
<a class="ab ab3" href="https://zalo.me/0904567009" target="_blank" rel="noopener">💬 Chat Zalo với Hiệp</a>
<a class="ab ab2" href="tel:0904567009">📞 Gọi 0904 567 009</a>
<a class="ab ab4" href="mailto:hiephoangmt@gmail.com?subject=CV%20%E1%BB%A9ng%20tuy%E1%BB%83n%20Sale%20%C4%90%C3%A0%20N%E1%BA%B5ng">✉️ Gửi file CV qua email</a>
<p style="font-size:13px;color:#6b7896;margin:10px 0 0">Miễn phí · CV không bắt buộc · Hiệp gọi lại trong ngày · Bảo mật thông tin</p></div>
</section>
'''

    items = []
    for i, (s2, t2) in enumerate(SR['items'], 1):
        if s2 == slug:
            items.append(f'<li><div class="cur"><b>{i}. {esc(t2)} <em>Bạn đang đọc</em></b><span>{esc(meta["series_desc"])}</span></div></li>')
        else:
            items.append(f'<li><div class="si"><b><a href="{S}/{s2}">{i}. {esc(t2)}</a></b><a class="si-go" href="{S}/{s2}">Đọc bài →</a></div></li>')
    series = f'''<section class="card" id="doc-tiep">
<h2>Chuỗi bài <span>{SR['name']}</span></h2>
<p class="lead">{SR['lead']}</p>
<ol class="series">{''.join(items)}</ol>
<p class="more">Muốn học trực tiếp, có người kèm? <a href="{S}/ung-tuyen">Gửi hồ sơ 30 giây</a> · <a href="{S}/#vi-tri">Xem các vị trí đang tuyển</a></p>
</section>
'''

    ld = [{
        '@context': 'https://schema.org', '@type': 'Article', 'headline': meta['h1'], 'description': meta['description'],
        'image': og, 'datePublished': TODAY, 'dateModified': TODAY, 'inLanguage': 'vi',
        'author': {'@type': 'Person', 'name': 'Hoàng Hiệp', 'jobTitle': 'Giám đốc kinh doanh', 'url': S},
        'publisher': {'@type': 'Organization', 'name': 'Tuyển Sale Đà Nẵng', 'url': S, 'logo': {'@type': 'ImageObject', 'url': IMG + 'favicon-tuyen-sale.png'}},
        'mainEntityOfPage': url, 'keywords': meta['keywords'],
    }, {
        '@context': 'https://schema.org', '@type': 'FAQPage',
        'mainEntity': [{'@type': 'Question', 'name': q, 'acceptedAnswer': {'@type': 'Answer', 'text': strip_tags(a)}} for q, a in faq],
    }, {
        '@context': 'https://schema.org', '@type': 'BreadcrumbList', 'itemListElement': [
            {'@type': 'ListItem', 'position': 1, 'name': 'Tuyển Sale Đà Nẵng', 'item': S + '/'},
            {'@type': 'ListItem', 'position': 2, 'name': SR['crumb'], 'item': S + '/#cam-nang'},
            {'@type': 'ListItem', 'position': 3, 'name': meta['h1'], 'item': url}]},
    ]
    ldj = '\n'.join(f'<script type="application/ld+json">{json.dumps(x, ensure_ascii=False)}</script>' for x in ld)

    b1 = meta.get('btn1') or ['#' + secs[0][0], 'Đọc ngay']
    page = f'''<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="ladipage-rules" content="v2">
<title>{esc(meta['title'])}</title>
<meta name="description" content="{esc(meta['description'])}">
{HEAD_CSS}{NEW_CSS}</style>
{CRM}
<meta name="keywords" content="{esc(meta['keywords'])}">
<meta name="author" content="Hoàng Hiệp">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta property="og:url" content="{url}">
<meta property="og:type" content="article">
<meta property="og:image" content="{og}">
<meta property="og:title" content="{esc(meta['title'])}">
<meta property="og:description" content="{esc(meta['description'])}">
<meta property="article:published_time" content="{TODAY}">
<meta property="article:modified_time" content="{TODAY}">
<link rel="icon" href="{IMG}favicon-tuyen-sale.png">
<link rel="apple-touch-icon" href="{IMG}favicon-tuyen-sale.png">
<link rel="canonical" href="{url}">
{ldj}
</head>
<body>
{TOPBAR}<header class="hero"><div class="wrap">
<span class="tag">{esc(meta['tag'])}</span>
<h1>{esc(meta['h1'])}</h1>
<p>{meta['intro']}</p>
<a class="btn" href="{b1[0]}">{esc(b1[1])}</a><a class="btn2" href="{S}/ung-tuyen">Gửi hồ sơ, có người kèm</a>
<div class="byline"><img src="{IMG}hoang-hiep-avatar.jpg" alt="Hoàng Hiệp" width="34" height="34"><span>Viết bởi <b>Hoàng Hiệp</b> · Giám đốc kinh doanh</span><span>Cập nhật {TODAY_VN}</span></div>
</div></header>
<main class="wrap">
<nav class="mluc" id="muc-luc">
<h2>📑 Mục lục</h2>
<ul>{toc}</ul>
</nav>
{body}
{quiz}{faq_html}
{PROJECTS}{cta}
{series}</main>
{TAIL}'''
    page, _ = add_hiep_notes.apply(page, slug)
    out = os.path.join(ROOT, 'bai', slug + '.html')
    open(out, 'w', encoding='utf-8').write(page)
    return out, meta


if __name__ == '__main__':
    slugs = sys.argv[1:] or [s for v in SERIES.values() for s, _ in v['items']]
    for s in slugs:
        if not os.path.exists(os.path.join(ROOT, 'bai-src', s + '.html')):
            print('chưa có', s); continue
        o, m = build(s)
        print('ok', s, len(open(o, encoding='utf-8').read()), 'bytes')
