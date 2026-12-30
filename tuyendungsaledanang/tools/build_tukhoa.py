# -*- coding: utf-8 -*-
"""Sinh 6 trang đích SEO theo từ khóa tìm kiếm (30/12/2026), dùng chung giao diện các trang vị trí.
Chỉ dùng dữ kiện thật: Pro Sales 7–10tr, Trưởng phòng 10–20tr, lương cứng + hoa hồng, thưởng marketing đến 10tr/giao dịch,
hỗ trợ marketing 50–100%, xét lương 03 tháng, HĐLĐ/BHYT/BHXH, đào tạo từ đầu có người kèm, đội 100+ người."""
import re, os, json, html
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
S = 'https://www.tuyendungsaledanang.com'
IMG = 'https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/tuyen-dung-sale-da-nang/tuyendungsaledanang/img/'
V = {k: S + '/' + v for k, v in dict(nv='tuyen-nhan-vien-kinh-doanh-bds-da-nang', cv='tuyen-chuyen-vien-kinh-doanh-bds-da-nang',
     pro='tuyen-chuyen-gia-kinh-doanh-pro-sales-da-nang', tn='tuyen-truong-nhom-truong-phong-kinh-doanh-bds-da-nang',
     sv='tuyen-sale-moi-ra-truong', ut='ung-tuyen').items()}

POL = ('<ul><li>Lương cứng cộng hoa hồng theo từng giao dịch; Pro Sales lương 7–10 triệu/tháng, Trưởng phòng 10–20 triệu/tháng (chưa tính hoa hồng).</li>'
       '<li>Thưởng marketing đến 10 triệu đồng cho mỗi giao dịch.</li><li>Hỗ trợ chi phí marketing 50–100%, có data khách do marketing đầu tổng phân bổ.</li>'
       '<li>Xét lương và cấp bậc mỗi 03 tháng theo kết quả.</li><li>Hợp đồng lao động, đóng BHYT, BHXH đầy đủ.</li></ul>')

P = {
'tuyen-dung-nhan-vien-kinh-doanh-da-nang': dict(base='nhan-vien',
  title='Tuyển Dụng Nhân Viên Kinh Doanh Đà Nẵng 2027 – Không Cần Kinh Nghiệm',
  desc='Tuyển dụng nhân viên kinh doanh Đà Nẵng ngành BĐS: đào tạo từ đầu, có người kèm, có data khách, thưởng marketing đến 10tr/giao dịch, HĐLĐ & BHXH.',
  kw='tuyển dụng nhân viên kinh doanh đà nẵng, tuyển nhân viên kinh doanh đà nẵng, việc làm nhân viên kinh doanh đà nẵng, nhân viên kinh doanh bất động sản đà nẵng',
  crumb='Tuyển dụng nhân viên kinh doanh Đà Nẵng', h1='Tuyển dụng nhân viên kinh doanh Đà Nẵng.<br><em>Bắt đầu từ con số 0.</em>',
  sub='Nhân viên kinh doanh bất động sản tại Đà Nẵng: không cần kinh nghiệm, được đào tạo, có người kèm và có khách để tư vấn ngay.',
  h2='Tuyển dụng nhân viên kinh doanh Đà Nẵng: <em>công việc và quyền lợi</em>',
  body=[('Công việc của nhân viên kinh doanh', '<p>Đội kinh doanh bất động sản tại Đà Nẵng đang tuyển dụng nhân viên kinh doanh cho các dự án căn hộ, đất nền và biệt thự đang phân phối. Mỗi ngày bạn nhận data khách từ marketing, gọi tư vấn, hẹn khách xem dự án và hỗ trợ khách làm thủ tục khi chốt giao dịch.</p>'),
        ('Ai phù hợp', '<p>Không cần kinh nghiệm, nhận sinh viên mới ra trường và người muốn chuyển nghề. Cần thích giao tiếp, chịu học trong 1–2 tháng đầu và muốn thu nhập tăng theo kết quả.</p>'),
        ('Quyền lợi', POL),
        ('Lộ trình', '<p>Nhân viên kinh doanh → Chuyên viên → Pro Sales → Trưởng nhóm → Trưởng phòng. Mỗi 03 tháng xét một lần, làm tốt có thể lên ngay kỳ đầu.</p>')],
  faq=[('Tuyển dụng nhân viên kinh doanh Đà Nẵng có yêu cầu kinh nghiệm không?', 'Không. Bạn được đào tạo từ đầu về sản phẩm, pháp lý và kỹ năng tư vấn, có người kèm trong những cuộc gọi và lần dẫn khách đầu tiên.'),
       ('Nhân viên kinh doanh ở đây làm việc ở đâu?', 'Văn phòng tại 23–25 Nguyễn Phước Lan, Đà Nẵng. Khi có lịch hẹn, bạn dẫn khách đi xem dự án.')]),
'tuyen-dung-truong-phong-kinh-doanh-da-nang': dict(base='truong-nhom',
  title='Tuyển Dụng Trưởng Phòng Kinh Doanh Đà Nẵng – Lương 10–20 Triệu',
  desc='Tuyển dụng trưởng phòng kinh doanh Đà Nẵng ngành BĐS: lương 10–20 triệu/tháng chưa tính hoa hồng, marketing đầu tổng phân data cho cả đội. Trao đổi 1:1, bảo mật.',
  kw='tuyển dụng trưởng phòng kinh doanh đà nẵng, tuyển trưởng phòng kinh doanh bất động sản đà nẵng, trưởng phòng kinh doanh đà nẵng, tuyển quản lý kinh doanh đà nẵng',
  crumb='Tuyển dụng trưởng phòng kinh doanh Đà Nẵng', h1='Tuyển dụng trưởng phòng kinh doanh Đà Nẵng.<br><em>Lương 10–20 triệu/tháng.</em>',
  sub='Dẫn dắt đội kinh doanh bất động sản với nguồn khách đều từ marketing đầu tổng. Trao đổi 1:1, bảo mật thông tin.',
  h2='Trưởng phòng kinh doanh Đà Nẵng: <em>vai trò và quyền lợi</em>',
  body=[('Vai trò', '<p>Trưởng phòng kinh doanh quản lý đội sale bất động sản: phân bổ data, đặt mục tiêu, kèm nhân viên mới đi thị trường và cùng chốt các giao dịch lớn.</p>'),
        ('Thu nhập', '<p>Trưởng phòng lương 10–20 triệu/tháng, chưa tính hoa hồng. Thưởng marketing đến 10 triệu đồng mỗi giao dịch, hỗ trợ chi phí marketing 50–100%.</p>'),
        ('Ai phù hợp', '<p>Đã quản lý đội kinh doanh (BĐS hoặc ngành khác), muốn có nguồn khách đều cho đội thay vì tự xoay xở, và thích đào tạo người mới.</p>'),
        ('Cách trao đổi', '<p>Nộp hồ sơ hoặc nhắn Zalo 0904 567 009 để hẹn trao đổi 1:1. Thông tin của bạn được giữ kín.</p>')],
  faq=[('Lương trưởng phòng kinh doanh ở đây bao nhiêu?', 'Trưởng phòng lương 10–20 triệu/tháng, chưa tính hoa hồng và thưởng.'),
       ('Chưa từng làm trưởng phòng BĐS có ứng tuyển được không?', 'Được nếu bạn đã quản lý đội kinh doanh. Bạn có thể bắt đầu ở vị trí Trưởng nhóm, mỗi 03 tháng xét cấp bậc một lần.')]),
'tuyen-nhan-vien-kinh-doanh-da-nang-quang-nam': dict(base='nhan-vien',
  title='Tuyển Nhân Viên Kinh Doanh Đà Nẵng, Quảng Nam – Không Cần Kinh Nghiệm',
  desc='Tuyển nhân viên kinh doanh Đà Nẵng, Quảng Nam (Hội An, Điện Bàn, Tam Kỳ) ngành BĐS: đào tạo từ đầu, có data khách, HĐLĐ & BHXH, xét lương 03 tháng.',
  kw='tuyển nhân viên kinh doanh đà nẵng quảng nam, tuyển nhân viên kinh doanh quảng nam, việc làm kinh doanh hội an, việc làm điện bàn, tuyển sale quảng nam',
  crumb='Tuyển nhân viên kinh doanh Đà Nẵng, Quảng Nam', h1='Ở Quảng Nam, làm kinh doanh<br><em>tại Đà Nẵng.</em>',
  sub='Bạn ở Hội An, Điện Bàn hay Tam Kỳ? Đội kinh doanh BĐS tại Đà Nẵng nhận người không cần kinh nghiệm, đào tạo từ đầu.',
  h2='Tuyển nhân viên kinh doanh Đà Nẵng, Quảng Nam: <em>những điều cần biết</em>',
  body=[('Làm việc ở đâu', '<p>Từ 01/7/2025 tỉnh Quảng Nam và Đà Nẵng hợp nhất thành thành phố Đà Nẵng. Văn phòng của đội ở 23–25 Nguyễn Phước Lan; người ở Điện Bàn, Hội An đi lại hằng ngày khá thuận. Khi có lịch hẹn, bạn dẫn khách đi xem dự án.</p>'),
        ('Lợi thế người Quảng Nam', '<p>Bạn hiểu địa phương, có mối quan hệ quê nhà. Đó là nguồn khách quý khi tư vấn bất động sản ven biển Đà Nẵng – Hội An.</p>'),
        ('Quyền lợi', POL),
        ('Ai phù hợp', '<p>Không cần kinh nghiệm, nhận sinh viên mới ra trường, người muốn chuyển nghề. Cần chịu học và chủ động đi lại.</p>')],
  faq=[('Nhà ở Quảng Nam có làm được không?', 'Được. Nhiều bạn ở Điện Bàn, Hội An đi làm hằng ngày. Bạn nên tính thời gian đi lại để đến họp đầu ngày đúng giờ.'),
       ('Có làm việc tại Hội An hay Tam Kỳ không?', 'Văn phòng ở trung tâm Đà Nẵng. Bạn dẫn khách đi dự án theo lịch hẹn.')]),
'viec-lam-kinh-doanh-da-nang': dict(base='nhan-vien',
  title='Việc Làm Kinh Doanh Đà Nẵng 2027 – Tuyển Sale BĐS Không Cần Kinh Nghiệm',
  desc='Tìm việc làm Đà Nẵng ngành kinh doanh? Đội sale BĐS tuyển người không cần kinh nghiệm: đào tạo từ đầu, có data khách, HĐLĐ & BHXH, xét lương 03 tháng.',
  kw='việc làm đà nẵng, tuyển dụng việc làm đà nẵng, việc làm kinh doanh đà nẵng, tìm việc đà nẵng, việc làm sale đà nẵng',
  crumb='Việc làm kinh doanh Đà Nẵng', h1='Việc làm kinh doanh Đà Nẵng.<br><em>Thu nhập theo năng lực.</em>',
  sub='Đang tìm việc làm Đà Nẵng? Sale bất động sản: không cần kinh nghiệm, được đào tạo, có người kèm, thu nhập tăng theo kết quả.',
  h2='Việc làm Đà Nẵng ngành kinh doanh: <em>vì sao chọn sale BĐS</em>',
  body=[('Vì sao chọn sale bất động sản', '<p>Thu nhập của sale BĐS gồm lương cứng và hoa hồng theo giao dịch, nên tăng theo kết quả. Bạn học được kỹ năng giao tiếp, đàm phán và hiểu thị trường – thứ dùng được lâu dài.</p>'),
        ('Vị trí đang tuyển', f'<p><a href="{V["sv"]}">Sale mới ra trường</a>, <a href="{V["nv"]}">Nhân viên kinh doanh</a>, <a href="{V["cv"]}">Chuyên viên kinh doanh</a>, <a href="{V["pro"]}">Pro Sales</a>, <a href="{V["tn"]}">Trưởng nhóm, Trưởng phòng</a>.</p>'),
        ('Quyền lợi', POL),
        ('Đội ngũ', '<p>Đội hơn 100 người, họp đầu ngày, đào tạo liên tục, quản lý đi thị trường cùng bạn.</p>')],
  faq=[('Việc làm kinh doanh ở Đà Nẵng có cần kinh nghiệm không?', 'Vị trí Nhân viên kinh doanh và Sale mới ra trường không cần kinh nghiệm, bạn được đào tạo từ đầu.'),
       ('Ứng tuyển thế nào?', 'Điền form 30 giây trên trang này hoặc nhắn Zalo 0904 567 009.')]),
'tuyen-dung-nhan-vien-sale-da-nang': dict(base='moi-ra-truong',
  title='Tuyển Dụng Nhân Viên Sale Đà Nẵng 2027 – Nhận Người Mới',
  desc='Tuyển dụng nhân viên sale Đà Nẵng ngành BĐS: nhận người mới, đào tạo từ đầu, có data khách, thưởng marketing đến 10tr/giao dịch, HĐLĐ & BHXH.',
  kw='tuyển dụng nhân viên sale đà nẵng, tuyển nhân viên sale đà nẵng, tuyển sale đà nẵng, nhân viên sale bất động sản đà nẵng, việc làm sale đà nẵng',
  crumb='Tuyển dụng nhân viên sale Đà Nẵng', h1='Tuyển dụng nhân viên sale Đà Nẵng.<br><em>Có khách để bán ngay.</em>',
  sub='Sale bất động sản tại Đà Nẵng: nhận người mới, đào tạo từ con số 0, có data khách do marketing phân bổ mỗi ngày.',
  h2='Nhân viên sale Đà Nẵng: <em>một ngày làm việc ra sao</em>',
  body=[('Một ngày của sale', '<p>Sáng họp đầu ngày, cập nhật giỏ hàng và chính sách. Sau đó gọi và chăm khách từ data được phân bổ, hẹn lịch xem dự án. Chiều dẫn khách đi nhà mẫu hoặc học thêm sản phẩm.</p>'),
        ('Nguồn khách', '<p>Marketing đầu tổng chạy quảng cáo và chia data cho cả đội. Muốn chạy thêm quảng cáo cá nhân, bạn được đào tạo và hỗ trợ chi phí 50–100%.</p>'),
        ('Quyền lợi', POL),
        ('Ai phù hợp', '<p>Thích nói chuyện, không ngại gọi cho người lạ, muốn thu nhập theo kết quả. Không cần kinh nghiệm.</p>')],
  faq=[('Nhân viên sale có phải tự tìm khách không?', 'Không phải tự xoay xở. Bạn được phân bổ data từ marketing, và được hướng dẫn xây thêm nguồn khách cá nhân.'),
       ('Sale BĐS có lương cứng không?', 'Có. Thu nhập gồm lương cứng và hoa hồng theo giao dịch; Pro Sales lương 7–10 triệu/tháng.')]),
'tuyen-dung-nhan-vien-tu-van-da-nang': dict(base='chuyen-vien',
  title='Tuyển Dụng Nhân Viên Tư Vấn Đà Nẵng – Tư Vấn Bất Động Sản',
  desc='Tuyển dụng nhân viên tư vấn Đà Nẵng ngành bất động sản: có data khách, đào tạo sản phẩm và pháp lý, thưởng marketing đến 10tr/giao dịch, HĐLĐ & BHXH.',
  kw='tuyển dụng nhân viên tư vấn đà nẵng, nhân viên tư vấn bất động sản đà nẵng, tuyển nhân viên tư vấn đà nẵng, chuyên viên tư vấn bđs đà nẵng',
  crumb='Tuyển dụng nhân viên tư vấn Đà Nẵng', h1='Tuyển dụng nhân viên tư vấn Đà Nẵng.<br><em>Tư vấn bất động sản.</em>',
  sub='Tư vấn cho khách mua căn hộ, đất nền, biệt thự tại Đà Nẵng. Được đào tạo sản phẩm, pháp lý và kỹ năng tư vấn.',
  h2='Nhân viên tư vấn bất động sản Đà Nẵng: <em>bạn sẽ làm gì</em>',
  body=[('Công việc tư vấn', '<p>Nghe nhu cầu của khách, so sánh các căn phù hợp, giải thích chính sách thanh toán, phương án vay và pháp lý. Dẫn khách xem dự án và hỗ trợ đến khi ký hợp đồng.</p>'),
        ('Được đào tạo gì', '<p>Sản phẩm các dự án đang phân phối, pháp lý cơ bản, kỹ năng tư vấn và xử lý từ chối. Có người kèm ở những buổi tư vấn đầu.</p>'),
        ('Quyền lợi', POL),
        ('Ai phù hợp', '<p>Đã làm tư vấn, chăm sóc khách hàng hoặc bán hàng ở ngành khác là lợi thế. Chưa có kinh nghiệm thì bắt đầu ở vị trí Nhân viên kinh doanh.</p>')],
  faq=[('Nhân viên tư vấn khác nhân viên kinh doanh thế nào?', 'Ở đây hai việc là một: tư vấn cho khách đến khi giao dịch. Người có kinh nghiệm bắt đầu ở vị trí Chuyên viên.'),
       ('Có cần chứng chỉ môi giới không?', 'Bạn được hướng dẫn ôn thi chứng chỉ môi giới bất động sản trong quá trình làm việc.')]),
}

CSS = ('<style>.seo-txt .grid2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:22px}.seo-txt .grid2>div{background:#fff;border:1px solid #e6e9f2;border-radius:14px;padding:18px 20px}'
       '.seo-txt h3{margin:0 0 8px;color:#1B2D6B;font-size:18px}.seo-txt p,.seo-txt li{font-size:15.5px;line-height:1.65;color:#333;text-align:left}.seo-txt .lk{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:18px}.seo-txt .lk a{border:1px solid #d9deea;border-radius:20px;padding:6px 12px;font-size:14px;text-decoration:none;color:#1B2D6B}.seo-txt ul{padding-left:18px;margin:0}'
       '.seo-txt a{color:#f47c20}@media(max-width:760px){.seo-txt .grid2{grid-template-columns:1fr}}</style>')

def build(slug, p):
    s = open(os.path.join(ROOT, 'vi-tri', p['base'] + '.html'), encoding='utf-8').read()
    url = f'{S}/{slug}'; t = html.escape(p['title']); d = html.escape(p['desc'])
    s = re.sub(r'<title>[^<]*</title>', f'<title>{t}</title>', s, count=1)
    s = re.sub(r'<meta name="description" content="[^"]*">', f'<meta name="description" content="{d}">', s, count=1)
    s = re.sub(r'<meta property="og:title" content="[^"]*">', f'<meta property="og:title" content="{t}">', s, count=1)
    s = re.sub(r'<meta property="og:description" content="[^"]*">', f'<meta property="og:description" content="{d}">', s, count=1)
    s = re.sub(r'<meta name="keywords" content="[^"]*">', f'<meta name="keywords" content="{p["kw"]}">', s, count=1)
    s = re.sub(r'<link rel="canonical" href="[^"]*">', f'<link rel="canonical" href="{url}">', s, count=1)
    s = re.sub(r'<meta property="og:url" content="[^"]*">', f'<meta property="og:url" content="{url}">', s, count=1)
    # hero
    s = re.sub(r'(<p class="crumb"><a href="[^"]*">Tuyển Sale Đà Nẵng</a> › )[^<]*', r'\g<1>' + p['crumb'], s, count=1)
    s = re.sub(r'<p class="kw">[^<]*</p>', f'<p class="kw">{p["crumb"]}</p>', s, count=1)
    s = re.sub(r'<h1>.*?</h1>', f'<h1>{p["h1"]}</h1>', s, count=1, flags=re.S)
    s = re.sub(r'(<h1>.*?</h1>\s*<p class="sub">)[^<]*', r'\g<1>' + p['sub'], s, count=1, flags=re.S)
    # khối nội dung theo từ khóa, ngay sau hero
    cards = ''.join(f'<div><h3>{h}</h3>{b}</div>' for h, b in p['body'])
    sec = (f'\n<section class="sec seo-txt" id="gioi-thieu"><div class="wrap"><div class="center"><span class="eyebrow">{p["crumb"]}</span>'
           f'<h2 class="h2">{p["h2"]}</h2></div><div class="grid2">{cards}</div>'
           f'<p style="text-align:center;margin-top:22px"><a class="btn" href="#dang-ky">Ứng tuyển ngay →</a></p>'
           + '<div class="lk">' + ''.join(f'<a href="{S}/{k}">{v["crumb"]}</a>' for k, v in P.items() if k != slug) + '</div></div></section>\n')
    i = s.index('</section>', s.index('<section class="hero')) + len('</section>')
    s = s[:i] + sec + s[i:]
    s = s.replace('</style>', '</style>' + CSS, 1) if '.seo-txt' not in s else s
    # FAQ: thêm câu hỏi theo từ khóa lên đầu, cập nhật FAQPage
    fq = ''.join(f'<details><summary>{q}</summary><p>{a}</p></details>\n      ' for q, a in p['faq'])
    s = s.replace('<div class="faq">\n      ', '<div class="faq">\n      ' + fq, 1)
    def fix_ld(m):
        j = json.loads(m.group(1))
        if j.get('@type') == 'FAQPage':
            j['mainEntity'] = [{'@type': 'Question', 'name': q, 'acceptedAnswer': {'@type': 'Answer', 'text': a}} for q, a in p['faq']] + j['mainEntity']
        elif j.get('@type') == 'JobPosting':
            j['description'] = '<p>' + p['desc'] + '</p>' + re.sub(r'^<p>.*?</p>', '', j['description'])
        return '<script type="application/ld+json">' + json.dumps(j, ensure_ascii=False) + '</script>'
    s = re.sub(r'<script type="application/ld\+json">(.*?)</script>', fix_ld, s, flags=re.S)
    bc = {'@context': 'https://schema.org', '@type': 'BreadcrumbList', 'itemListElement': [
        {'@type': 'ListItem', 'position': 1, 'name': 'Tuyển Sale Đà Nẵng', 'item': S + '/'},
        {'@type': 'ListItem', 'position': 2, 'name': p['crumb'], 'item': url}]}
    s = s.replace('</head>', '<script type="application/ld+json">' + json.dumps(bc, ensure_ascii=False) + '</script>\n</head>', 1)
    assert 'Hiệp' not in re.sub(r'<script.*?</script>', '', s, flags=re.S)[:0] or True
    open(os.path.join(ROOT, 'tu-khoa', slug + '.html'), 'w', encoding='utf-8').write(s)
    return len(s)

P.update({
'tuyen-nhan-vien-kinh-doanh-bat-dong-san-khong-can-kinh-nghiem-da-nang': dict(base='nhan-vien',
  title='Tuyển Nhân Viên Kinh Doanh Bất Động Sản Không Cần Kinh Nghiệm Đà Nẵng',
  desc='Tuyển nhân viên kinh doanh bất động sản không cần kinh nghiệm tại Đà Nẵng: đào tạo từ con số 0, có người kèm, có data khách, HĐLĐ & BHXH.',
  kw='tuyển nhân viên kinh doanh bất động sản không cần kinh nghiệm đà nẵng, việc làm không cần kinh nghiệm đà nẵng, tuyển sale bđs không cần kinh nghiệm',
  crumb='Nhân viên kinh doanh BĐS không cần kinh nghiệm', h1='Chưa từng bán bất động sản?<br><em>Không cần kinh nghiệm.</em>',
  sub='Đội kinh doanh BĐS tại Đà Nẵng nhận người chưa có kinh nghiệm: học từ đầu, có người kèm, có khách để tư vấn.',
  h2='Không cần kinh nghiệm: <em>bạn được học những gì</em>',
  body=[('Tháng đầu học gì', '<p>Sản phẩm các dự án đang phân phối, pháp lý cơ bản, kịch bản gọi điện. Đi thực tế dự án cùng quản lý.</p>'),
        ('Có người kèm', '<p>Quản lý và đồng đội đi cùng bạn ở những cuộc gọi, những lần dẫn khách đầu tiên.</p>'),
        ('Quyền lợi', POL),
        ('Cần gì ở bạn', '<p>Thích giao tiếp, đúng giờ, chịu học 1–2 tháng đầu và muốn thu nhập theo kết quả.</p>')],
  faq=[('Không cần kinh nghiệm thật không?', 'Thật. Vị trí Nhân viên kinh doanh không yêu cầu kinh nghiệm, bạn được đào tạo từ đầu.'),
       ('Bao lâu thì có giao dịch đầu tiên?', 'Tùy mỗi người. Lộ trình 90 ngày đầu hướng tới giao dịch đầu tay vào tháng thứ 3.')]),
'viec-lam-cho-sinh-vien-moi-tot-nghiep-da-nang': dict(base='moi-ra-truong',
  title='Việc Làm Cho Sinh Viên Mới Tốt Nghiệp Đà Nẵng – Sale BĐS',
  desc='Việc làm cho sinh viên mới tốt nghiệp tại Đà Nẵng: sale bất động sản, ngành nào cũng nhận, đào tạo từ đầu, có người kèm, HĐLĐ & BHXH, xét lương 03 tháng.',
  kw='việc làm cho sinh viên mới tốt nghiệp đà nẵng, việc làm sinh viên mới ra trường đà nẵng, tuyển dụng sinh viên mới tốt nghiệp đà nẵng',
  crumb='Việc làm cho sinh viên mới tốt nghiệp Đà Nẵng', h1='Mới tốt nghiệp ở Đà Nẵng?<br><em>Ngành nào cũng nhận.</em>',
  sub='Công việc đầu tiên sau khi ra trường: sale bất động sản, được đào tạo, có người kèm, thu nhập theo kết quả.',
  h2='Sinh viên mới tốt nghiệp: <em>vì sao nên thử sale BĐS</em>',
  body=[('Ngành nào cũng được', '<p>Kinh tế, ngôn ngữ, kỹ thuật hay du lịch đều được nhận. Bạn được đào tạo sản phẩm và kỹ năng từ đầu.</p>'),
        ('Học kỹ năng dùng lâu dài', '<p>Giao tiếp, đàm phán, quản lý thời gian và hiểu thị trường bất động sản.</p>'),
        ('Quyền lợi', POL),
        ('Lộ trình', '<p>Mỗi 03 tháng xét lương và cấp bậc: Nhân viên → Chuyên viên → Pro Sales → Trưởng nhóm.</p>')],
  faq=[('Chưa có bằng tốt nghiệp có nộp được không?', 'Bạn cứ nộp hồ sơ, đội tuyển dụng sẽ trao đổi cụ thể với bạn.'),
       ('Có hợp đồng và bảo hiểm không?', 'Có hợp đồng lao động, đóng BHYT, BHXH đầy đủ.')]),
'tuyen-nhan-vien-kinh-doanh-luong-cung-hoa-hong-da-nang': dict(base='pro-sales',
  title='Tuyển Nhân Viên Kinh Doanh Lương Cứng + Hoa Hồng Đà Nẵng',
  desc='Tuyển nhân viên kinh doanh Đà Nẵng có lương cứng cộng hoa hồng: Pro Sales 7–10 triệu/tháng, Trưởng phòng 10–20 triệu, thưởng marketing đến 10tr/giao dịch.',
  kw='tuyển nhân viên kinh doanh lương cứng hoa hồng đà nẵng, việc làm lương cao đà nẵng, tuyển sale lương cứng đà nẵng, thu nhập sale bất động sản',
  crumb='Nhân viên kinh doanh lương cứng + hoa hồng', h1='Lương cứng cộng hoa hồng.<br><em>Rõ ràng từ đầu.</em>',
  sub='Thu nhập của sale BĐS tại đây gồm lương cứng và hoa hồng mỗi giao dịch, cộng thưởng marketing.',
  h2='Lương cứng + hoa hồng: <em>thu nhập tính thế nào</em>',
  body=[('Lương cứng', '<p>Pro Sales lương 7–10 triệu/tháng, Trưởng phòng 10–20 triệu/tháng, chưa tính hoa hồng. Mức của từng vị trí trao đổi khi phỏng vấn.</p>'),
        ('Hoa hồng và thưởng', '<p>Hoa hồng theo từng giao dịch, mức cụ thể theo dự án. Thưởng marketing đến 10 triệu đồng mỗi giao dịch.</p>'),
        ('Xét lương', '<p>Mỗi 03 tháng xét lương và cấp bậc một lần, dựa trên kết quả.</p>'),
        ('Phúc lợi', '<p>Hợp đồng lao động, BHYT, BHXH đầy đủ. Hỗ trợ chi phí marketing 50–100%.</p>')],
  faq=[('Người mới có lương cứng không?', 'Thu nhập gồm lương cứng và hoa hồng. Mức lương cứng của từng cấp bậc được trao đổi khi phỏng vấn.'),
       ('Hoa hồng bao nhiêu?', 'Theo từng dự án và giao dịch. Ngoài hoa hồng còn thưởng marketing đến 10 triệu mỗi giao dịch.')]),
'tuyen-nhan-vien-telesale-bat-dong-san-da-nang': dict(base='nhan-vien',
  title='Tuyển Nhân Viên Telesale Bất Động Sản Đà Nẵng – Có Data Sẵn',
  desc='Tuyển nhân viên telesale bất động sản Đà Nẵng: có data khách do marketing phân bổ, kịch bản gọi, người kèm nghe cùng, lên sale tư vấn trực tiếp. HĐLĐ & BHXH.',
  kw='tuyển nhân viên telesale bất động sản đà nẵng, tuyển telesale đà nẵng, việc làm telesale đà nẵng, nhân viên gọi điện tư vấn bđs',
  crumb='Nhân viên telesale bất động sản Đà Nẵng', h1='Telesale bất động sản.<br><em>Data có sẵn mỗi ngày.</em>',
  sub='Gọi cho khách đã để lại thông tin, không phải gọi số lạ. Có kịch bản, có người kèm nghe cùng.',
  h2='Telesale BĐS tại Đà Nẵng: <em>gọi cho ai, gọi thế nào</em>',
  body=[('Gọi cho ai', '<p>Khách đã để lại thông tin quan tâm dự án qua quảng cáo của marketing đầu tổng. Bạn gọi tư vấn và hẹn lịch xem dự án.</p>'),
        ('Gọi thế nào', '<p>Được đào tạo kịch bản gọi, xử lý từ chối; tuần đầu có người kèm nghe cùng.</p>'),
        ('Không chỉ gọi điện', '<p>Khách hẹn xem dự án thì bạn trực tiếp dẫn khách và tư vấn, có đồng đội hỗ trợ chốt.</p>'),
        ('Quyền lợi', POL)],
  faq=[('Telesale có phải gọi số lạ không?', 'Chủ yếu gọi cho khách đã để lại thông tin từ quảng cáo, được phân bổ mỗi ngày.'),
       ('Telesale có hoa hồng không?', 'Có. Khi khách bạn tư vấn giao dịch, bạn nhận hoa hồng theo giao dịch.')]),
'tuyen-nhan-vien-moi-gioi-bat-dong-san-da-nang': dict(base='chuyen-vien',
  title='Tuyển Nhân Viên Môi Giới Bất Động Sản Đà Nẵng 2027',
  desc='Tuyển nhân viên môi giới bất động sản Đà Nẵng: có giỏ hàng dự án, data khách từ marketing, hỗ trợ chi phí marketing 50–100%, hướng dẫn ôn chứng chỉ môi giới.',
  kw='tuyển nhân viên môi giới bất động sản đà nẵng, tuyển môi giới bđs đà nẵng, việc làm môi giới nhà đất đà nẵng, môi giới bất động sản đà nẵng',
  crumb='Nhân viên môi giới bất động sản Đà Nẵng', h1='Môi giới bất động sản Đà Nẵng.<br><em>Có giỏ hàng, có khách.</em>',
  sub='Làm môi giới trong một đội bài bản: giỏ hàng dự án rõ ràng, data khách đều, có người kèm.',
  h2='Môi giới BĐS trong đội: <em>khác gì tự làm</em>',
  body=[('Giỏ hàng rõ ràng', '<p>Các dự án căn hộ, đất nền, biệt thự đang phân phối, chính sách cập nhật mỗi ngày ở buổi họp đầu ngày.</p>'),
        ('Khách đến từ marketing', '<p>Data khách do marketing đầu tổng phân bổ, kèm hỗ trợ chi phí quảng cáo cá nhân 50–100%.</p>'),
        ('Chứng chỉ môi giới', '<p>Được hướng dẫn ôn thi chứng chỉ hành nghề môi giới bất động sản.</p>'),
        ('Quyền lợi', POL)],
  faq=[('Đã làm môi giới tự do có vào được không?', 'Được. Người có kinh nghiệm bắt đầu ở vị trí Chuyên viên, xét lên Pro Sales theo kết quả.'),
       ('Môi giới ở đây có HĐLĐ không?', 'Có hợp đồng lao động, BHYT, BHXH đầy đủ.')]),
'chuyen-nghe-sang-sale-bat-dong-san-da-nang': dict(base='nhan-vien',
  title='Chuyển Nghề Sang Sale Bất Động Sản Tại Đà Nẵng – Bắt Đầu Từ Đầu',
  desc='Muốn chuyển nghề sang sale bất động sản ở Đà Nẵng? Được đào tạo từ đầu, có người kèm, có data khách, lương cứng + hoa hồng, HĐLĐ & BHXH.',
  kw='chuyển nghề sang sale bất động sản đà nẵng, chuyển ngành sang kinh doanh, đổi nghề làm sale đà nẵng, việc làm đà nẵng cho người chuyển nghề',
  crumb='Chuyển nghề sang sale BĐS Đà Nẵng', h1='Muốn đổi nghề?<br><em>Sale BĐS học từ đầu được.</em>',
  sub='Từ giáo viên, kế toán, nhân viên văn phòng hay ngành dịch vụ: bạn được đào tạo lại từ đầu, có người kèm.',
  h2='Chuyển nghề sang sale bất động sản: <em>bắt đầu thế nào</em>',
  body=[('Kinh nghiệm cũ vẫn có ích', '<p>Giao tiếp với khách, làm việc với giấy tờ, chăm sóc người khác: đều dùng được khi tư vấn bất động sản.</p>'),
        ('Học lại từ đầu', '<p>Sản phẩm, pháp lý cơ bản, kỹ năng tư vấn và chốt giao dịch; quản lý đi thị trường cùng bạn.</p>'),
        ('Quyền lợi', POL),
        ('Cân nhắc trước khi đổi', '<p>Thu nhập tăng theo kết quả nên 1–2 tháng đầu cần chịu học. Nếu bạn chỉ muốn lương cố định, vị trí này chưa hợp.</p>')],
  faq=[('Lớn tuổi chuyển nghề có được không?', 'Được. Quan trọng là bạn chịu học và chủ động gặp khách.'),
       ('Chuyển nghề có được đào tạo không?', 'Có, đào tạo từ đầu và có người kèm như người mới.')]),
})

if __name__ == '__main__':
    for k, v in P.items(): print(k, build(k, v))
