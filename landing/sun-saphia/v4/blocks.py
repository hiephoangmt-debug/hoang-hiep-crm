# Khối nội dung dùng lại giữa các trang (số liệu theo tài liệu Kick-off 23/10/2026 của chủ đầu tư)
from parts import *
import re

def tbl(head, rows, cls=''):
    """Bảng; trên điện thoại tự chuyển thành thẻ xếp dọc (nhãn cột lấy từ data-l)."""
    h = ''.join('<th>%s</th>' % x for x in head) if head else ''
    def cell(i, c):
        return ('<td data-l="%s">%s</td>' % (esc(re.sub('<[^>]+>', '', head[i])), c)) if head and i < len(head) else '<td>%s</td>' % c
    return '<div class="tw"><table class="tbl %s%s">%s<tbody>%s</tbody></table></div>' % (
        cls, ' st' if head else '', ('<thead><tr>%s</tr></thead>' % h) if h else '',
        ''.join('<tr>%s</tr>' % ''.join(cell(i, c) for i, c in enumerate(r)) for r in rows))

OVERVIEW = [
    ('Tên dự án', 'Sun Saphia Residence'),
    ('Đơn vị phát triển', 'Sun Property – thành viên Tập đoàn Sun Group'),
    ('Vị trí', 'Giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, khu Saphia, phường Ngũ Hành Sơn, TP Đà Nẵng'),
    ('Diện tích khu đất', '3.720,1 m²'),
    ('Chiều cao', '30 tầng – 114 m · 2 tầng hầm · căn hộ từ tầng 2 đến tầng 30'),
    ('Tổng số căn', '782 căn'),
    ('Cơ cấu sản phẩm', 'Studio 513 căn (30–31 m²) · 1BR+ 108 căn (50–51 m²) · 2BR 133 căn (60–70 m²)'),
    ('Chiều cao căn hộ', '3,5 m'),
    ('Tiêu chuẩn bàn giao', 'Hoàn thiện cơ bản'),
    ('Pháp lý', 'GCN đăng ký đầu tư mã dự án 2572746483, chứng nhận lần đầu 17/09/2026 · công trình cấp I, niên hạn 100 năm'),
    ('Ngân hàng hỗ trợ', 'Vietcombank · BIDV · NCB'),
    ('Dự kiến mở bán', 'Cuối tháng 11/2026'),
    ('Dự kiến bàn giao', 'Tháng 11/2028'),
]

def overview():
    return tbl(None, OVERVIEW, 'kv')

UNITS = [
    ('Studio', '30–31 m²', '3,8 × 9 m', '513 căn', 'Logia, giường + sofa không gian mở, bếp chữ L, WC tách khu tắm', 'Người trẻ, cặp đôi, cho thuê theo đêm'),
    ('1BR+1', '50–51 m²', '6,2 × 9 m', '108 căn', '1 phòng ngủ + phòng đa năng (có kiểu 2 phòng ngủ 1 vệ sinh)', 'Gia đình nhỏ, làm việc từ xa'),
    ('2BR', '60–70 m²', '7,25 × 9,9 m', '133 căn', '2 phòng ngủ, phòng khách, bếp; có căn góc bo tròn', 'Gia đình, second home'),
]

def units_table():
    return tbl(['Loại căn', 'Diện tích', 'Kích thước', 'Số lượng', 'Bố trí', 'Phù hợp'], [list(u) for u in UNITS]) + '<p class="src">Ba loại căn đã công bố chi tiết: 754 căn; phần còn lại trong tổng 782 căn theo công bố chính thức của chủ đầu tư.</p>'

def units_drawings(base=None):
    """Mặt bằng 3 loại căn. base = thư mục ảnh v4/img: dùng bản mới có sơ đồ vị trí căn trên tầng (tô vàng)."""
    if not base:
        return ('<div class="g3 eqi">'
                + fig('can-studio', 'Mặt bằng căn Studio Sun Saphia Residence 30 m², kích thước 3,8 × 9 m', '<b>Studio</b> · 30–31 m² · 3,8 × 9 m', wm=True)
                + fig('can-1br', 'Mặt bằng căn 1BR+1 Sun Saphia Residence 50 m², kích thước 6,2 × 9 m', '<b>1BR+1</b> · 50–51 m² · 6,2 × 9 m', wm=True)
                + fig('can-2br', 'Mặt bằng căn 2BR góc Sun Saphia Residence 60–70 m², kích thước 7,25 × 9,9 m', '<b>2BR</b> · 60–70 m² · 7,25 × 9,9 m', wm=True)
                + '</div>')
    def one(n, alt, cap, w=960, h=641, srcset=False):
        ss = (' srcset="%smb-%s-900.webp 900w, %smb-%s.webp 1800w" sizes="(max-width:760px) 96vw, 600px"' % (base, n, base, n)) if srcset else ''
        return ('<figure class="fg wm mbc"><img src="%smb-%s.webp"%s width="%d" height="%d" alt="%s" loading="lazy" decoding="async">'
                '<figcaption>%s</figcaption></figure>') % (base, n, ss, w, h, alt, cap)
    return ('<style>.mbg{display:grid;grid-template-columns:1fr 1fr;gap:18px}.mbc img{width:100%;aspect-ratio:1800/1272;object-fit:contain;background:#fff;border-radius:12px}'
            '@media(max-width:760px){.mbg{grid-template-columns:1fr}}</style><div class="mbg">'
            + one('can-studio', 'Mặt bằng căn Studio Sun Saphia Residence 3,8 × 9 m: bếp, giường, sofa, logia, WC tách khu tắm; sơ đồ tầng tô vàng vị trí các căn Studio',
                  '<b>Studio</b> · 30–31 m² · 3,8 × 9 m · <span>chiếm phần lớn 2 cánh tòa</span>')
            + one('1br-plus', 'Layout mặt bằng căn 1BR+ tòa Saphia: phòng khách, bếp và bàn ăn, 2 phòng ngủ, vệ sinh, logia; thông thủy 51,11 m², tim tường 56,42 m²',
                  '<b>1BR+</b> · thông thủy 51,11 m² · tim tường 56,42 m²', 1800, 1272, True)
            + one('2br-a', 'Layout mặt bằng căn 2BR A tòa Saphia (căn góc bo cong): phòng khách, bếp và bàn ăn, 2 phòng ngủ, 2 vệ sinh, logia; thông thủy 67,69 m², tim tường 76,36 m²',
                  '<b>2BR A</b> · thông thủy 67,69 m² · tim tường 76,36 m² · <span>căn góc bo cong</span>', 1800, 1272, True)
            + one('2br-c', 'Layout mặt bằng căn 2BR C tòa Saphia: phòng khách, bếp và bàn ăn, 2 phòng ngủ, 2 vệ sinh, logia; thông thủy 61,31 m², tim tường 68,67 m²',
                  '<b>2BR C</b> · thông thủy 61,31 m² · tim tường 68,67 m² · <span>căn góc bo cong</span>', 1800, 1272, True)
            + '</div><p class="src">Layout mặt bằng tòa Saphia theo tài liệu chủ đầu tư; nội thất minh họa, bàn giao liền tường (fit-out). Ô tô màu trên sơ đồ nhỏ là vị trí căn trên tầng.</p>' + interior(base))

NT = {
    'studio': ('Studio', ['Không gian ngủ và góc làm việc', 'Giường ngủ, tường xanh hoa văn thổ cẩm', 'Bếp gọn và tủ áo', 'Phòng tắm kính, gạch sọc', 'Góc nhìn tổng thể căn Studio']),
    '1br': ('1BR+', ['Phòng ngủ chính view phố biển', 'Bàn ăn và phòng khách', 'Bếp cánh xanh, sàn gạch hoa', 'Phòng tắm gạch sọc cam đất', 'Phòng ngủ phụ (phòng đa năng)']),
    '2br': ('2BR', ['Phòng khách và bàn ăn', 'Bếp chữ L, tủ lạnh âm', 'Phòng ngủ chính', 'Phòng tắm kính', 'Phòng ngủ thứ hai']),
}

def interior(base):
    """Concept nội thất gợi ý của chủ đầu tư – tab theo loại căn (CSS, không cần JS)."""
    tabs = ''.join('<input type="radio" name="ntt" id="ntt-%s"%s><label for="ntt-%s">%s</label>' % (k, ' checked' if i == 0 else '', k, NT[k][0]) for i, k in enumerate(NT))
    pans = ''
    for k, (name, caps) in NT.items():
        pans += '<div class="ntp" data-k="%s">' % k + ''.join(
            '<figure><img src="%snt-%s-%d.webp" srcset="%snt-%s-%d.webp 1x, %snt-%s-%d@2x.webp 2x" alt="Concept nội thất căn %s Sun Saphia Residence: %s (ảnh minh họa của chủ đầu tư)" loading="lazy" decoding="async"><figcaption>%s</figcaption></figure>'
            % (base, k, i, base, k, i, base, k, i, name, c.lower(), c) for i, c in enumerate(caps)) + '</div>'
    css = ('<style>.ntw{margin-top:30px}.ntw h3{margin:0 0 4px;font-family:Fahkwang,serif;font-weight:400;font-size:clamp(22px,2.6vw,30px);color:#0E6E99}.ntw .ntl{margin:0 0 14px;color:#557585;font-size:14.5px}'
           '.ntw input{position:absolute;opacity:0;pointer-events:none}.ntw label{display:inline-block;padding:8px 18px;margin:0 8px 14px 0;border-radius:999px;border:1.5px solid #B9E5EF;background:#fff;color:#0E6E99;font-weight:700;cursor:pointer;font-size:14.5px}'
           '.ntw .ntp{display:none;grid-template-columns:repeat(4,1fr);gap:10px}'
           + ''.join('#ntt-%s:checked~label[for=ntt-%s]{background:#168FC2;border-color:#168FC2;color:#fff}#ntt-%s:checked~.ntps .ntp[data-k=\"%s\"]{display:grid}' % (k, k, k, k) for k in NT) +
           '.ntw figure{margin:0;position:relative;border-radius:12px;overflow:hidden;background:#EAF7FB}.ntw figure img{width:100%;height:100%;aspect-ratio:4/3;object-fit:cover;display:block}'
           '.ntw figure:first-child{grid-column:span 2;grid-row:span 2}.ntw figcaption{position:absolute;left:0;right:0;bottom:0;padding:16px 10px 7px;font-size:12.5px;color:#fff;background:linear-gradient(transparent,rgba(10,40,60,.65));text-align:left}'
           '@media(max-width:760px){.ntw .ntp{grid-template-columns:1fr 1fr}}</style>')
    return ('<div class="ntw">' + css + '<h3>Concept nội thất gợi ý của chủ đầu tư</h3>'
            '<p class="ntl">Căn hộ bàn giao liền tường (đã có điều hòa, bình nóng lạnh, thiết bị vệ sinh, đèn). Nội thất rời, tủ bếp và thiết bị bếp chủ nhà tự chọn – dưới đây là concept chủ đầu tư gợi ý cho từng loại căn.</p>'
            + tabs + '<div class="ntps">' + pans + '</div><p class="src">*Ảnh minh họa – concept nội thất gợi ý theo tài liệu chủ đầu tư, không phải tiêu chuẩn bàn giao.</p></div>')

PRICES = [
    ('The Soleil Đà Nẵng', '5,2–5,5 tỷ', '7,7–7,8 tỷ', '17,5 tỷ', '–'),
    ('Futa Residence Đà Nẵng', '9,1–10,5 tỷ', '10,3–11,5 tỷ', '17,4–17,6 tỷ', '–'),
    ('Nobu Đà Nẵng', '6,3–6,4 tỷ', '10,5–10,6 tỷ', '21,4–21,7 tỷ', '25,9 tỷ'),
    ('The Newtown Diamond', '–', '5,3–5,6 tỷ (1BR+)', '6,8–8,3 tỷ', '10–14 tỷ'),
]

def price_table():
    return tbl(['Dự án ven biển', 'Studio', '1BR', '2BR', '3BR'], [list(p) for p in PRICES]) + \
        '<p class="src">Giá chào bán tham khảo trình bày tại Kick-off 23/10/2026; không phải giá Sun Saphia Residence.</p>'

RENT_MONTH = [
    ('Sam Tower', '–', '15 tr', '23 tr', '–'),
    ('Hilton', '–', '–', '35 tr', '–'),
    ('Filmore', '–', '27 tr', '45 tr', '–'),
    ('Hiyori', '–', '–', '25 tr', '–'),
    ('Mornachy', '–', '14 tr', '20 tr', '35 tr'),
    ('Panoma', '18–20 tr', '24 tr', '35 tr', '–'),
]

def rent_month_table():
    return tbl(['Căn hộ đang cho thuê', 'Studio', '1PN', '2PN', '3PN'], [list(r) for r in RENT_MONTH]) + \
        '<p class="src">Giá thuê theo tháng các tòa căn hộ ven sông Hàn – trung tâm, khảo sát tin đăng (tài liệu Kick-off 23/10/2026).</p>'

def rent_night():
    return ('<div class="kpi"><div><b>2,2–2,9 tr</b><span>Studio view biển / đêm</span><small>giá trung bình ngoài mùa cao điểm</small></div>'
            '<div><b>3,3–3,7 tr</b><span>1BR+ view biển / đêm</span><small>giá trung bình ngoài mùa cao điểm</small></div>'
            '<div><b>81,3%</b><span>Lấp đầy khách sạn Sun Group miền Trung</span><small>năm 2026, từ 70,65% năm 2025</small></div></div>'
            '<p class="src">Tham chiếu giá thuê: Wyndham Soleil Danang, Saha Casa Boutique Hotel Danang, Radisson Hotel Danang (tài liệu Kick-off).</p>')

def occ_chart():
    data = [('Bắc', 57.3, 62.2), ('Trung', 70.65, 81.3), ('Nam', 62.4, 73.2)]
    bars = ''
    for i, (r, a, b) in enumerate(data):
        x = 50 + i * 110
        bars += ('<rect x="%d" y="%.1f" width="34" height="%.1f" rx="4" fill="#FFAA01"/><rect x="%d" y="%.1f" width="34" height="%.1f" rx="4" fill="#E96118"/>'
                 '<text x="%d" y="%.1f" font-size="11" text-anchor="middle" fill="#2B3650">%s%%</text><text x="%d" y="%.1f" font-size="11" text-anchor="middle" fill="#2B3650" font-weight="700">%s%%</text>'
                 '<text x="%d" y="226" font-size="13" text-anchor="middle" fill="#275286" font-weight="700">%s</text>') % (
            x, 205 - a * 1.8, a * 1.8, x + 38, 205 - b * 1.8, b * 1.8, x + 17, 199 - a * 1.8, str(a).replace('.', ','), x + 55, 199 - b * 1.8,
            str(b).replace('.', ','), x + 36, r)
    return ('<figure class="card fill" style="margin:0;display:flex;flex-direction:column;justify-content:center"><svg viewBox="0 0 380 240" role="img" aria-label="Tỷ lệ lấp đầy khách sạn Sun Group theo vùng: Bắc 57,3%% lên 62,2%%, Trung 70,65%% lên 81,3%%, Nam 62,4%% lên 73,2%% (2025 – 2026)" style="width:100%%;height:auto">'
            '<line x1="40" y1="205" x2="370" y2="205" stroke="#D6DEEA"/>%s'
            '<rect x="230" y="8" width="12" height="12" fill="#FFAA01"/><text x="246" y="18" font-size="12" fill="#2B3650">2025</text>'
            '<rect x="292" y="8" width="12" height="12" fill="#E96118"/><text x="308" y="18" font-size="12" fill="#2B3650">2026</text></svg>'
            '<figcaption class="src" style="background:none">Tỷ lệ lấp đầy (OCC) các khách sạn của Sun Group theo vùng, 2025 – 2026</figcaption></figure>') % bars

def rent_case():
    return tbl(['Bài toán minh họa', 'Studio view biển', '1BR view biển'], [
        ['Diện tích · giá tham khảo', '30 m² · 3 tỷ', '50 m² · 4,5 tỷ'],
        ['Giá thuê · lấp đầy', '2,5 tr/đêm · 60%', '3,5 tr/đêm · 60%'],
        ['Doanh thu', '540 triệu/năm', '756 triệu/năm'],
        ['Lợi nhuận thực nhận (65%)', '351 triệu/năm (~29,3 tr/tháng)', '492 triệu/năm (~41 tr/tháng)'],
        ['Tỷ lệ trên giá tham khảo', '11,7%/năm', '10,9%/năm']]) + \
        '<p class="note">Bài toán chủ đầu tư trình bày tại Kick-off với giá giả định, chưa phải giá bán chính thức. Kết quả thực tế phụ thuộc giá mua, mùa vụ, cách vận hành; không phải cam kết lợi nhuận.</p>'

def migration():
    return ('<div class="g3">'
            '<div class="card"><span class="n">DÒNG KHÁCH QUỐC TẾ</span><h3 class="oc">6,88 triệu lượt</h3><p>8 tháng đầu 2026 (+26,3%). Khách Hàn Quốc, Trung Quốc, Đài Loan, Ấn Độ, châu Âu, châu Mỹ đến vì biển đẹp, ẩm thực, chi phí sống thấp. Chuyên gia công nghệ, tài chính, KOL, giáo viên ngoại ngữ ở lại làm việc dài hạn, hình thành cộng đồng cư dân quốc tế.</p></div>'
            '<div class="card"><span class="n">DÒNG DI CƯ TRONG NƯỚC</span><h3 class="oc">15–16 nghìn người/năm</h3><p>Di cư ròng dương liên tục. Cư dân Hà Nội, TP.HCM "đổi phố lấy biển", tránh ô nhiễm – tắc đường – ngập lụt; người về hưu chọn Đà Nẵng an dưỡng; lao động trẻ miền Trung về tìm việc, cho con ăn học.</p></div>'
            '<div class="card"><span class="n">DÒNG DI CƯ SÁP NHẬP</span><h3 class="oc">~3 triệu dân</h3><p>Quy mô dân số mới sau sáp nhập Quảng Nam (từ 1/7/2025). Cán bộ, doanh nghiệp chuyển về trung tâm hành chính mới; trung lưu đưa con về học trường chất lượng cao; đô thị mở rộng, thêm việc làm và kinh doanh.</p></div>'
            '</div><p class="src">Nguồn: Cục Thống kê &amp; Sở VH-TT-DL TP Đà Nẵng (8 tháng 2026) · Nghị quyết 202/2025/QH15 · Báo Đấu thầu (2024) – theo tài liệu Kick-off.</p>')

def tenants():
    return ('<div class="g3">'
            '<article class="card">' + img('thap-dem-resort', 'Sun Saphia Residence về đêm bên chuỗi resort ven biển', 'r') + '<h3 style="margin-top:12px">Người làm việc chuỗi resort</h3><p class="just">Ở gần nơi làm, sống gần biển. Nhân sự chuỗi resort ven biển, kể cả chuyên gia nước ngoài, có nhu cầu thuê trung hạn, ổn định ngay trên cung đường resort.</p></article>'
            '<article class="card">' + img('thap-tren-cao-ngay', 'Toàn cảnh Sun Saphia Residence nhìn từ trên cao ban ngày', 'r') + '<h3 style="margin-top:12px">Cho thuê ngắn ngày kiểu Airbnb</h3><p class="just">Hình thức đang hút khách, lấp đầy cao, hợp với một Đà Nẵng đang đông khách. Thương hiệu Sun Group giúp căn hộ được quan tâm và cho thuê tốt hơn.</p></article>'
            '<article class="card">' + img('khach-du-lich', 'Nhóm khách du lịch trên bãi biển Đà Nẵng lúc hoàng hôn', 'r') + '<h3 style="margin-top:12px">Khách du lịch</h3><p class="just">Thức dậy cùng biển – đó là lý do họ đến. Khách ngày càng ưu tiên căn hộ phía biển; căn hộ mặt biển luôn là lựa chọn đầu tiên khi tìm chỗ ở.</p></article>'
            '</div>')

def timeline():
    return ('<div class="tl"><div><b>17/09/2026</b>Cấp Giấy chứng nhận đăng ký đầu tư</div>'
            '<div><b>17/10/2026</b>Ra mắt thông tin dự án</div>'
            '<div><b>23/10/2026</b>Kick-off "Đón ánh dương – Giao hòa nhịp sống" tại KOI Resorts &amp; Residence</div>'
            '<div class="hot"><b>Cuối 11/2026</b>Sự kiện mở bán (dự kiến) – công bố bảng giá, chính sách</div>'
            '<div><b>2/2027</b>Dự kiến khởi công đường sắt đô thị sân bay – Hội An (giai đoạn 1)</div>'
            '<div><b>11/2028</b>Dự kiến bàn giao căn hộ</div></div>'
            '<p class="note">Các mốc là kế hoạch dự kiến, có thể thay đổi theo công bố của chủ đầu tư và cơ quan nhà nước.</p>')

_BANKS = None
def banks():
    """Logo 3 ngân hàng nhúng thẳng vào trang (không phụ thuộc tải ảnh ngoài)."""
    global _BANKS
    if _BANKS is None:
        import base64, io
        from PIL import Image
        out = ''
        # Chuẩn hóa: chữ chính của 3 logo cao bằng nhau và cùng nằm trên một đường giữa
        spec = (('nh-1', 'Vietcombank', 74, 116), ('nh-2', 'BIDV', 23, 116), ('nh-3', 'NCB', 12, 65))
        # Cân giữa kích thước chữ và kích thước cả logo (trung bình nhân), đặt cùng một đường giữa
        CW, CH, S0 = 330, 120, 56.0
        for f, alt, y0, y1 in spec:
            im = Image.open(SK_DIR + f + '.webp').convert('RGBA')
            k = S0 / (im.height * (y1 - y0 + 1)) ** 0.5
            im = im.resize((round(im.width * k), round(im.height * k)), Image.LANCZOS)
            cy = ((y0 + y1) / 2 * k + im.height / 2) / 2
            cv = Image.new('RGBA', (CW, CH), (255, 255, 255, 0))
            cv.alpha_composite(im, ((CW - im.width) // 2, round(CH / 2 - cy)))
            buf = io.BytesIO(); cv.save(buf, 'WEBP', quality=90, method=6)
            out += '<img src="data:image/webp;base64,%s" alt="%s" width="%d" height="%d">' % (base64.b64encode(buf.getvalue()).decode(), alt, CW, CH)
        _BANKS = '<div class="banks"><span>NGÂN HÀNG HỖ TRỢ</span><div class="bl">' + out + '</div></div>'
    return _BANKS

def legal_box_ads():
    return ('<div class="g2 eq"><div class="txt">'
            '<div class="cap1"><b>Công trình cấp I</b><span>niên hạn sử dụng 100 năm – chuẩn xây dựng cao nhất cho tòa căn hộ 30 tầng</span></div>'
            '<h3>Đã có Giấy chứng nhận đăng ký đầu tư</h3><p>Mã dự án <b>2572746483</b>, do Sở Tài chính TP Đà Nẵng cấp ngày <b>17/09/2026</b>. Chủ đầu tư Sun Property – thành viên Sun Group.</p>'
            '<h3>Ngân hàng hỗ trợ</h3>' + banks() + ''
            '<p class="note" style="margin-top:10px">Chi tiết quyền lợi và hồ sơ pháp lý, đại lý gửi bản đầy đủ và giải thích trực tiếp khi anh/chị cần.</p>'
            '<button type="button" class="btn sm" data-pop data-interest="ADS – nhận hồ sơ pháp lý">Nhận hồ sơ pháp lý</button></div>'
            '<div>%s</div></div>') % fig('gcn-dau-tu-2', 'Giấy chứng nhận đăng ký đầu tư dự án Sun Saphia Residence, mã dự án 2572746483 (đã làm mờ)', 'Trang 1 GCN đăng ký đầu tư (làm mờ)')

def legal_box():
    return ('<div class="g2 eq"><div class="txt">'
            '<h3>Giấy chứng nhận đăng ký đầu tư</h3><p>Mã dự án <b>2572746483</b>, do Sở Tài chính TP Đà Nẵng cấp, chứng nhận lần đầu ngày <b>17/09/2026</b>.</p>'
            '<h3>Thời hạn &amp; quyền sở hữu</h3><p>Ghi trong GCN đăng ký đầu tư cấp 17/09/2026; công trình cấp I, niên hạn sử dụng 100 năm. Đại lý giải thích chi tiết quyền lợi khi ký hợp đồng.</p>'
            '<h3>Ngân hàng hỗ trợ</h3>' + banks() + ''
            '<p class="note" style="margin-top:10px">Tỷ lệ vay, thời gian hỗ trợ lãi suất theo chính sách bán hàng công bố khi mở bán.</p></div>'
            '<div class="g2 gcn" style="gap:12px">%s%s</div></div>') % (
        fig('gcn-dau-tu-2', 'Giấy chứng nhận đăng ký đầu tư dự án Sun Saphia Residence, mã dự án 2572746483 (đã làm mờ)', 'Trang 1 GCN đăng ký đầu tư (làm mờ)'),
        fig('gcn-dau-tu-1', 'Trích GCN đăng ký đầu tư Sun Saphia Residence (đã làm mờ)', 'Trích GCN đăng ký đầu tư'))

def nq278():
    return ('<div class="card"><span class="n">CHÍNH SÁCH MỚI</span><h3 class="oc">Nghị quyết 278/NQ-CP (18/9/2026)</h3>'
            '<ul class="ck"><li>Xác định thời hạn sử dụng chung cư căn cứ theo niên hạn công trình và hồ sơ thiết kế</li>'
            '<li>Làm rõ quyền và nghĩa vụ khi nhà chung cư hết thời hạn sử dụng</li>'
            '<li>Giao cơ quan chức năng bảo đảm quyền lợi người dân, tách bạch quyền sở hữu căn hộ và quyền sử dụng đất</li></ul>'
            '<p><b>Ý nghĩa:</b> giá trị căn hộ có thời hạn đang được định hình lại, thu hẹp khoảng cách với căn hộ sở hữu lâu dài.</p></div>')

def why_cards():
    it = [('01', 'Chính sách giá và bán hàng tốt nhất', 'Chính sách bán hàng và chính sách giá tốt nhất từ chủ đầu tư dành cho giai đoạn đầu.'),
          ('02', 'Chọn căn đẹp nhất', 'Sản phẩm có dòng tiền tốt, hữu hạn, vị trí mặt biển trung tâm. Căn đẹp chỉ có ở đợt đầu.'),
          ('03', 'Chủ đầu tư hỗ trợ lãi suất', 'Mức hỗ trợ lãi suất cao nhất đang áp dụng. Cuối 2028 – đầu 2029 (bàn giao), lãi suất kỳ vọng đã hạ và thị trường đã khác.'),
          ('04', 'Dòng tiền tìm đến trước', 'Khi thị trường quay đầu, sản phẩm giá trị thực, dòng tiền tốt, trung tâm, khan hiếm được tìm đến và tăng giá trước tiên.')]
    return ''.join('<div class="card"><span class="n">%s</span><h3 class="oc">%s</h3><p>%s</p></div>' % x for x in it)

def slogan_box(interest):
    return ('<div class="sbox"><div><span>Chi phí <b>tốt nhất</b></span><i>·</i><span>Lựa chọn <b>đẹp nhất</b></span><i>·</i><span>Tăng giá <b>đầu tiên</b></span></div>'
            '<button type="button" class="btn sm" data-pop data-interest="%s">Đăng ký sớm – ưu tiên chọn căn</button></div>') % esc(interest)

def why_now():
    it = [('01', 'Chính sách giá và bán hàng tốt nhất', 'Chính sách bán hàng và chính sách giá tốt nhất từ chủ đầu tư dành cho giai đoạn đầu.'),
          ('02', 'Chọn căn đẹp nhất', 'Sản phẩm có dòng tiền tốt, hữu hạn, vị trí mặt biển trung tâm. Căn đẹp chỉ có ở đợt đầu.'),
          ('03', 'Chủ đầu tư hỗ trợ lãi suất', 'Mức hỗ trợ lãi suất cao nhất đang áp dụng. Cuối 2028 – đầu 2029 (bàn giao), lãi suất kỳ vọng đã hạ và thị trường đã khác.'),
          ('04', 'Dòng tiền tìm đến trước', 'Khi thị trường quay đầu, sản phẩm giá trị thực, dòng tiền tốt, trung tâm, khan hiếm được tìm đến và tăng giá trước tiên.')]
    return ('<div class="why">' + ''.join('<div class="card"><span class="n">%s</span><h3 class="oc">%s</h3><p>%s</p></div>' % x for x in it)
            + '<div class="box"><span>Chi phí <b>tốt nhất</b></span><span>Lựa chọn <b>đẹp nhất</b></span><span>Tăng giá <b>đầu tiên</b></span></div></div>'
            '<p class="note">Chính sách giá, hỗ trợ lãi suất cụ thể theo công bố chính thức của chủ đầu tư khi mở bán.</p>')


IMG3 = RAW + 'fc04110b48e042d4acb3890ea1d46686aea154f0/landing/sun-saphia/v4/img/'
def rimg(name, alt, pos='50% 50%'):
    u = IMG3 + name
    return ('<img src="%s.webp" srcset="%s-900.webp 900w, %s.webp 1600w" sizes="(max-width: 760px) 100vw, 600px" width="1600" height="900" '
            'alt="%s" style="object-position:%s" loading="lazy" decoding="async">') % (u, u, u, alt, pos)

def views(bien_html=None):
    it = [('view-bien', 'Hướng <b>Biển</b>', 'It can be view from your Home.', 'Không cần đi nghỉ dưỡng, biển đã ở ngay ngoài ban công. Trước mặt là biển Mỹ Khê – Sơn Thủy.', 'View biển Mỹ Khê – Sơn Thủy nhìn từ tầng cao Sun Saphia Residence'),
          ('view-nui-ngu-hanh-son', 'Hướng <b>Núi</b> Ngũ Hành Sơn', 'Một bức tranh treo ngay cửa sổ.', 'Nhìn về Ngũ Hành Sơn – biểu tượng của Đà Nẵng, ngày nào cũng ở trong tầm mắt.', 'Sun Saphia Residence bên bờ biển, hướng nhìn về Ngũ Hành Sơn'),
          ('view-song-han', 'Hướng <b>Sông Hàn</b>', 'Hoàng hôn trên sông Hàn, vé xem miễn phí mỗi chiều.', 'Dòng sông thành phố trong một khung nhìn, cùng với biển và núi.', 'Phối cảnh Sun Saphia Residence nhìn về phía sông Hàn và thành phố'),
          ('view-do-thi-dem', 'Hướng <b>Đô thị</b>', 'Đà Nẵng lên đèn, ngay trước mắt bạn.', 'Thành phố rực sáng về đêm, mà tiếng ồn thì ở lại xa hơn.', 'Sun Saphia Residence về đêm, phía sau là đô thị Đà Nẵng lên đèn')]
    return '<div class="vw">' + ''.join('<article>%s<div><h3>%s</h3><q>%s</q><p class="just">%s</p></div></article>' % ((bien_html if (bien_html and a[0] == 'view-bien') else rimg('hero-bien', 'Biển ngay ngoài ban công – căn hộ cao tầng mặt biển Đà Nẵng lúc hoàng hôn (ảnh minh họa)', '62% 55%') if a[0] == 'view-bien' else rimg('bien-dem-ban-cong', 'Ban công căn hộ nhìn ra biển và công viên lên đèn về đêm (ảnh minh họa)') if a[0] == 'view-do-thi-dem' else img(a[0], a[4])), a[1], a[2], a[3]) for a in it) + '</div>'

def personas():
    it = [('kh-tre-tu-do', 'Khách hàng trẻ tự do', 'Làm điều mình thích, ở nơi mình thích.', 'Không gian linh hoạt để làm việc, đam mê, thể thao biển.', 'Căn Studio, 1BR+ nhỏ gọn; bãi biển cho SUP, kayak, jetski; cho thuê bù chi phí.', 'Làm việc từ đâu cũng được, thì sao không từ Đà Nẵng, cạnh biển?'),
          ('kh-thanh-dat', 'Người thành đạt', 'Thành quả xứng đáng, một nơi chọn cho mình.', 'Second home đẳng cấp cho cả gia đình, thương hiệu uy tín.', 'Sản phẩm của Sun Group, tòa 30 tầng, tầm nhìn sông – núi – biển.', 'Phần thưởng cho mình không cần phải ồn ào, chỉ cần đúng chỗ.'),
          ('kh-nghi-duong-som', 'Người nghỉ dưỡng sớm', 'Nghỉ hưu sớm, sống chậm sớm.', 'Một nơi để sống thong thả, không phải chờ đến tuổi già.', 'Biển trước nhà, chuỗi bãi tắm, tiện ích đủ đầy.', 'Anh chị đã làm đủ lâu rồi, giờ là lúc biển làm việc của biển.'),
          ('kh-lon-tuoi', 'Người lớn tuổi', 'Về với biển, về với sức khỏe.', 'Không khí trong lành, không gian đi bộ, tinh thần thư thái.', 'Biển, công viên, tiện ích sống xung quanh: bệnh viện, siêu thị, trường học.', 'Sức khỏe tinh thần là tài sản lớn nhất của tuổi này.')]
    alts = {'kh-tre-tu-do': 'Nhóm bạn trẻ nhảy lên vui đùa trên bãi biển lúc hoàng hôn',
            'kh-thanh-dat': 'Gia đình vui chơi trên bãi biển, minh họa khách hàng người thành đạt',
            'kh-nghi-duong-som': 'Cha và con dạo biển, minh họa người nghỉ dưỡng sớm',
            'kh-lon-tuoi': 'Mọi người vui vẻ bên biển, minh họa khách hàng lớn tuổi về với biển'}
    return '<div class="ps">' + ''.join(
        '<article>%s<div><h3>%s</h3><p class="k">%s</p><dl><dt>Họ tìm</dt><dd>%s</dd><dt>Saphia có</dt><dd>%s</dd></dl><q>%s</q></div></article>' % (
            (rimg('gia-dinh-ban-cong', 'Gia đình quây quần trên ban công căn hộ nhìn ra biển lúc hoàng hôn (ảnh minh họa)', '68% 80%') if a[0] == 'kh-thanh-dat' else rimg('ong-ba-ban-cong', 'Hai ông bà uống trà trên ban công nhìn ra biển Mỹ Khê và bán đảo Sơn Trà (ảnh minh họa)', '92% 50%') if a[0] == 'kh-lon-tuoi' else img(a[0], alts[a[0]])), a[1], a[2], a[3], a[4], a[5]) for a in it) + '</div>'

def values4():
    return ('<div class="g4 k2">'
            '<div class="card"><h3 class="oc">Sức khỏe</h3><p>Biển, gió, không gian sống xanh</p></div>'
            '<div class="card"><h3 class="oc">Tinh thần</h3><p>Tự do, thư thái, về với thiên nhiên</p></div>'
            '<div class="card"><h3 class="oc">Tiện nghi</h3><p>Tiện ích đủ đầy: trường học, siêu thị, bệnh viện</p></div>'
            '<div class="card"><h3 class="oc">Đầu tư</h3><p>Cho thuê tốt, thương hiệu Sun Group</p></div></div>')

def related(cur):
    it = [('/quy-hoach', 'Quy hoạch quanh dự án', 'Công viên 2,45 ha, trục biển, đường sắt, Ngũ Hành Sơn'),
          ('/vi-sao-sun-group', 'Vì sao căn hộ mặt biển', 'Vì sao Sun Group chọn mặt biển Đà Nẵng'),
          ('/bang-gia', 'Giá Sun Saphia Residence', 'So sánh giá căn hộ mặt biển, vay ngân hàng'),
          ('/mat-bang', 'Mặt bằng & chọn căn', 'Layout tầng mới nhất, Studio, 1BR+, 2BR'),
          ('/phap-ly', 'Pháp lý & tiến độ', 'GCN đầu tư, quyền sở hữu, mốc mở bán'),
          ('/cho-thue', 'Cho thuê & dòng tiền', 'Giá thuê, lấp đầy, nhóm khách thuê'),
          ('/tinh-dong-tien', 'Bảng tính dòng tiền', 'Kéo thanh tính tiền về túi theo căn'),
          ('/', 'Tổng quan dự án', 'Vị trí, tầm nhìn, tiện ích, chân dung khách hàng')]
    it = [x for x in it if x[0] != cur][:4]
    return '<div class="rel">' + ''.join('<a href="%s%s">%s<span>%s</span></a>' % (MAIN, p, t, d) for p, t, d in it) + '</div>'

def more_pages():
    """Cuối trang chủ: thẻ dẫn sang từng trang con (giống trang FourS)."""
    it = [('/bang-gia', '💰', 'Bảng giá', 'Giá dự kiến từng loại căn, so sánh căn hộ mặt biển, vay 70%'),
          ('/mat-bang', '📐', 'Mặt bằng & chọn căn', 'Layout tầng, Studio, 1BR+, 2BR, concept nội thất'),
          ('/phap-ly', '⚖️', 'Pháp lý & tiến độ', 'GCN đầu tư, sổ hồng 50 năm, mốc thi công – bàn giao'),
          ('/quy-hoach', '🏞️', 'Quy hoạch xung quanh', 'Công viên 2,45 ha, trục biển, đường sắt, Ngũ Hành Sơn'),
          ('/cho-thue', '🔑', 'Cho thuê', 'Giá thuê theo đêm, lấp đầy, nhóm khách thuê'),
          ('/tinh-dong-tien', '🧮', 'Bảng tính dòng tiền', 'Tự tính vốn bỏ ra và tiền thuê thu về theo căn')]
    cards = ''.join('<a class="mpc" href="%s%s"><span class="mpi">%s</span><b>%s →</b><span>%s</span></a>' % (MAIN, p, ic, t, d) for p, ic, t, d in it)
    return ('<section class="sec alt" id="tim-hieu-them"><div class="wrap">'
            '<style>#tim-hieu-them .mpg{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:18px}'
            '#tim-hieu-them .mpc{display:flex;flex-direction:column;gap:6px;padding:18px 20px;background:#fff;border:1px solid #D3EAF2;border-radius:16px;text-decoration:none;color:#16485F;box-shadow:0 8px 22px -18px rgba(14,110,153,.55);transition:transform .15s,border-color .15s}'
            '#tim-hieu-them .mpc:hover{transform:translateY(-2px);border-color:#F4A45B}#tim-hieu-them .mpi{font-size:26px;line-height:1}'
            '#tim-hieu-them .mpc b{font-size:17px;color:#0E6E99}#tim-hieu-them .mpc span:last-child{font-size:14px;color:#557585;line-height:1.5}'
            '@media(max-width:760px){#tim-hieu-them .mpg{grid-template-columns:1fr 1fr}}@media(max-width:420px){#tim-hieu-them .mpg{grid-template-columns:1fr}}</style>'
            '<span class="ey">Tìm hiểu thêm</span><h2 class="dp" style="margin:6px 0 0">Xem chi tiết <b>từng hạng mục</b></h2>'
            '<div class="mpg">' + cards + '</div></div></section>')

def cta_block(label, title='Để lại số – <b>nhận đủ thông tin</b> trong 15 phút', sub='Căn view biển tầng cao luôn được chọn trước. Để lại số Zalo, anh/chị nhận bảng giá, căn còn trống và bảng tính dòng tiền đúng căn mình quan tâm – chọn trước, không phải chờ tới ngày sự kiện.'):
    gets = ['Bảng giá gốc từng căn ngay khi chủ đầu tư công bố',
            'Lịch thanh toán 25%% – vay 70%% hỗ trợ lãi suất tới 24 tháng',
            'Danh sách căn view biển còn trống + mặt bằng từng tầng',
            'Thư mời ngày mở bán 05/12 (Đà Nẵng) và ưu đãi Early Bird',
            'Bảng tính cho thuê dài hạn / ngắn hạn theo căn']
    return ('<section class="sec" id="dang-ky"><div class="wrap"><div class="cta ctx">%s<div class="g2"><div>'
            '<span class="ey" style="color:#F2802F">🔥 Ưu tiên cho người đến sớm</span><h2 class="dp">%s</h2>'
            '<p style="margin-top:12px">%s</p>'
            '<div class="ccd"><span class="ccdt">⏳ Còn lại tới ngày mở bán 05/12</span><div class="ccdb"><div><b data-c="d">--</b><small>ngày</small></div><div><b data-c="h">--</b><small>giờ</small></div><div><b data-c="m">--</b><small>phút</small></div><div><b data-c="s">--</b><small>giây</small></div></div></div>'
            '<p class="cgt">Anh/chị nhận ngay qua Zalo – <b>miễn phí</b>:</p><ul class="ck cget">' + ''.join('<li>' + g + '</li>' for g in gets) + '</ul>'
            '<div class="cta2"><a class="btn zl" href="%s" target="_blank" rel="noopener"><span class="hm">Nhắn&nbsp;</span>Zalo %s</a><a class="btn call" href="tel:%s">Gọi ngay</a></div>'
            '<div class="trust"><div><b>Đại lý chính thức</b><span>Sun Property chứng nhận 23/10/2026</span></div><div><b>0 đồng</b><span>Đăng ký không thu bất kỳ khoản nào</span></div><div><b>Bảo mật số</b><span>Chỉ chuyên viên tư vấn liên hệ, không chia sẻ</span></div></div>'
            '</div>%s</div></div></div>'
            '<script>(function(){var EV=[["2026-12-05T08:30:00+07:00","ngày mở bán 05/12"]];'
            'function z(n){return(n<10?"0":"")+n}function t(){var now=Date.now(),T=0,L="";for(var i=0;i<EV.length;i++){var x=Date.parse(EV[i][0]);if(x>now){T=x;L=EV[i][1];break}}'
            'document.querySelectorAll(".ccd").forEach(function(e){if(!T){e.style.display="none";return}var d=(T-now)/1e3,u={d:Math.floor(d/86400),h:Math.floor(d%%86400/3600),m:Math.floor(d%%3600/60),s:Math.floor(d%%60)};'
            'for(var k in u){var b=e.querySelector("[data-c="+k+"]");if(b)b.textContent=k=="d"?u[k]:z(u[k])}var c=e.querySelector(".ccdt");if(c)c.textContent="⏳ Còn lại tới "+L})}t();setInterval(t,1000)})();</script>'
            '</section>') % (
        tiles('tr'), title, sub, ZALO, TEL_S, TEL, form('cuoi', label, title='Nhận bảng giá &amp; giữ suất ưu tiên', note='Chỉ cần số Zalo – chuyên viên gửi tài liệu trong ít phút. Miễn phí, không ràng buộc.', btn='Giữ suất ưu tiên ngay'))

def hero_stats():
    return ('<div class="stats"><div><b>30 tầng</b><span>114 m · 2 hầm</span></div><div><b>782 căn</b><span>Studio · 1BR+ · 2BR</span></div>'
            '<div><b>~300 m</b><span>ra bãi tắm Sơn Thủy</span></div><div><b>3,5 m</b><span>chiều cao tầng mỗi căn</span></div></div>')

def hero_perks():
    return hero_stats() + ('<div class="perk"><b>Đăng ký sớm – nhận trước:</b><span>Bảng giá gốc</span><span>Mặt bằng căn trống</span>'
                           '<span>Chính sách &amp; hỗ trợ lãi suất</span><span>Ưu tiên chọn căn đẹp</span></div>')

def cta_band(title, sub, btn, interest, link=None):
    """Dải kêu gọi giữa trang: nút mở popup đăng ký + Zalo + link sang trang liên quan."""
    lk = ('<a class="lk" href="%s%s">%s →</a>' % (MAIN, link[0], link[1])) if link else ''
    return ('<div class="wrap"><div class="band"><div><b class="bt">%s</b><span>%s</span></div>'
            '<div class="bb"><button type="button" class="btn" data-pop data-interest="%s">%s</button>'
            '<a class="btn zl" href="%s" target="_blank" rel="noopener">Zalo %s</a>%s</div></div></div>') % (
        title, sub, esc(interest), btn, ZALO, TEL_S, lk)

def popup():
    from parts import NHU_CAU_OPTS
    nm = '<input name="name" type="text" autocomplete="name" placeholder="Họ và tên" aria-label="Họ và tên">'
    h = _popup0().replace('@@NM@@', nm)
    return h.replace('aria-label="Số điện thoại / Zalo" required>', 'aria-label="Số điện thoại / Zalo" required><select name="muc_dich" aria-label="Nhu cầu" class="lpsel">' + NHU_CAU_OPTS + '</select>', 1)

def _popup0():
    return ('<div id="leadPop" class="lp" role="dialog" aria-modal="true" aria-labelledby="lp-t" hidden><div class="lpb">'
            '<button type="button" class="lpx" aria-label="Đóng">×</button>'
            '<img src="%sthap-bien-hoang-hon-900.webp" alt="" width="900" height="503" loading="lazy">'
            '<div class="lpc"><b class="ey">Ưu tiên người đăng ký sớm</b><h2 id="lp-t" class="dp">Nhận <b>bảng giá gốc</b> &amp; mặt bằng căn đẹp</h2>'
            '<ul class="ck"><li>Gửi qua Zalo ngay khi chủ đầu tư công bố</li><li>Ưu tiên chọn căn view biển trước ngày mở bán</li><li>Không thu tiền giữ chỗ</li></ul>'
            '<form class="hm-form" id="popForm" data-form="Popup">@@NM@@'
            '<input name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Số điện thoại / Zalo" aria-label="Số điện thoại / Zalo" required>'
            '<button class="btn" type="submit">Nhận thông tin ngay</button></form></div></div></div>'
            '<script>(function(){var p=document.getElementById("leadPop");if(!p)return;var f=document.getElementById("popForm"),base=f.getAttribute("data-form"),shown=false;'
            'var T0=p.querySelector("#lp-t").innerHTML,E0=p.querySelector(".lpc .ey").innerHTML,L0=p.querySelector(".lpc .ck").innerHTML,B0=f.querySelector("button").textContent;'
            'function ev(el){var t=el&&el.getAttribute("data-ev-t"),h=p.querySelector("#lp-t"),e=p.querySelector(".lpc .ey"),l=p.querySelector(".lpc .ck"),bt=f.querySelector("button");'
            'if(!t){h.innerHTML=T0;e.innerHTML=E0;l.innerHTML=L0;bt.textContent=B0;return}function x(s){return String(s||"").replace(/[<>&]/g,"")}'
            'e.innerHTML="📅 Đăng ký tham dự sự kiện";h.innerHTML=x(t)+" <b>"+x(el.getAttribute("data-ev-d"))+"</b>";'
            'l.innerHTML="<li>"+x(el.getAttribute("data-ev-n"))+"</li><li>Chuyên viên gửi thư mời, giờ và địa điểm chính xác qua Zalo</li><li>Giữ chỗ ngồi &amp; tư vấn chọn căn tại sự kiện – miễn phí</li>";bt.textContent="Đăng ký tham dự"}'
            'function op(it,el){ev(el);f.setAttribute("data-form",base+(it?" – "+it:""));p.hidden=false;document.body.classList.add("lp-on");shown=true;'
            'setTimeout(function(){var i=f.querySelector("[name=phone]");if(i&&innerWidth>760)i.focus();},80);}'
            'function cl(){p.hidden=true;document.body.classList.remove("lp-on");}'
            'document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-pop]");if(b){e.preventDefault();op(b.getAttribute("data-interest")||"",b);}'
            'else if(e.target===p||e.target.closest(".lpx"))cl();});document.addEventListener("keydown",function(e){if(e.key==="Escape")cl();});'
            'function once(k){try{if(sessionStorage.getItem(k))return false;sessionStorage.setItem(k,1);}catch(x){}return true;}'
            # Không chồng popup: khách đã để số thì thôi; đang có ô mở khóa 4D hoặc khung chat thì đợi
            'function lead(){try{for(var i=0;i<localStorage.length;i++)if(/^(hhc_sent_|ss4d_ok)/.test(localStorage.key(i)))return true}catch(x){}return false}'
            'function bz(){return document.body.classList.contains("ss4d-gate")||!!document.querySelector(".hhc-b.on")}'
            'function auto(){if(shown||lead()||document.querySelector(".hhc-ok"))return;if(bz()){setTimeout(auto,10000);return}if(once("ssPopT"))op("tự mở sau 45 giây");}/* tắt tự mở: popup chỉ hiện khi khách bấm nút */'
            '})();</script>') % SK
