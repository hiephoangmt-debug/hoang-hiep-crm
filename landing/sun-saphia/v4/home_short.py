"""Trang chủ gọn: chỉ các điểm hấp dẫn nhất + lời mời để lại số; chi tiết nằm ở các trang phụ."""
from parts import RAW, form, MAIN, TEL, TEL_S, ZALO

I = RAW + 'a53fc7a63a3f5ee8fef1ef3b13d74c955561b5ff/landing/sun-saphia/v4/img/'

HOOKS = [
    ('hero-bien', '🌊', 'Căn hộ biển Đà Nẵng giá tốt', 'Mức giá vào hiếm có cho căn hộ mặt biển Sun Group. Giá từng căn chỉ gửi riêng qua Zalo.', 'Nhận bảng giá dự kiến'),
    ('thap-bien-hoang-hon-2', '💳', 'Lịch thanh toán nhẹ nhàng', 'Vốn ban đầu thấp, thanh toán giãn đến khi nhận nhà, có ngân hàng đồng hành.', 'Nhận lịch thanh toán'),
    ('phoi-canh-vi-tri-cham-pa', '🛣️', 'Mặt tiền Võ Nguyên Giáp', 'Trục biển đẹp nhất Đà Nẵng, vài phút đi bộ ra bãi tắm.', 'Xem vị trí căn'),
    ('bien-dem-ban-cong', '🎆', 'View biển và pháo hoa', 'Mở cửa là biển. Có những căn ngắm được pháo hoa DIFF – số lượng rất ít.', 'Nhận căn view đẹp'),
    ('flycam-ngu-hanh-son', '🏝️', 'Giữa dải resort nổi tiếng', 'Hàng xóm là các resort 5 sao nổi tiếng nhất Đà Nẵng.', 'Nhận bảng dòng tiền'),
    ('khoi-de-shop', '🛍️', 'Tầng 1 là shop – không phải đi đâu', 'Mua sắm, ăn uống ngay dưới chân nhà, tiện ích nghỉ dưỡng trong toà.', 'Nhận trọn bộ ảnh'),
]

CSS = ('<style>.hs-h{text-align:center;max-width:760px;margin:0 auto 22px}.hs-h span{color:#E96118;font-weight:800;letter-spacing:.18em;font-size:13px}'
       '.hs-h h2{margin:6px 0 8px;font-size:clamp(28px,4vw,44px);line-height:1.12;color:#0A2540}.hs-h h2 b{color:#E96118}.hs-h p{margin:0;color:#557585;font-size:16px;text-align:center!important}'
       '.hs-g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}'
       '.hs-c{position:relative;border-radius:18px;overflow:hidden;background:#0A2540;color:#fff;min-height:300px;display:flex;flex-direction:column;justify-content:flex-end;box-shadow:0 18px 34px -20px rgba(10,37,64,.6)}'
       '.hs-c img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1.2s}.hs-c:hover img{transform:scale(1.05)}'
       '.hs-c:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,37,64,0) 25%,rgba(10,37,64,.92) 78%)}'
       '.hs-t{position:relative;z-index:1;padding:18px 18px 16px}.hs-t i{font-style:normal;font-size:26px}.hs-t b{display:block;font-size:20px;line-height:1.25;margin:4px 0 6px}'
       '.hs-t p{margin:0 0 12px;font-size:14.5px;line-height:1.5;color:#DCE6EF;text-align:left!important}'
       '.hs-t button{border:0;border-radius:999px;background:#E96118;color:#fff;font:800 14px/1 "Be Vietnam Pro",Arial,sans-serif;padding:10px 14px;cursor:pointer}'
       '.hs-k{position:absolute;top:10px;right:10px;z-index:1;font-size:11px;background:rgba(0,0,0,.45);padding:3px 9px;border-radius:999px}'
       '.hs-sg{display:flex;align-items:center;justify-content:center;gap:10px 22px;flex-wrap:wrap;margin:22px 0 0;padding:14px;border-radius:16px;background:#fff;border:1px solid #eadfcb;font-weight:700;color:#0A2540}'
       '.hs-sg b{color:#E96118}'
       '.hs-pay{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:8px 0 18px}.hs-pay div{background:#fff;border:1px solid #D3EAF2;border-radius:16px;padding:16px;text-align:center}'
       '.hs-pay b{display:block;font-size:28px;color:#E96118;font-weight:800}.hs-pay span{font-size:14px;color:#2B5A7E}'
       '.hs-off{display:grid;grid-template-columns:1.1fr 1fr;gap:28px;align-items:center}.hs-off ul{list-style:none;margin:0;padding:0;display:grid;gap:10px}'
       '.hs-off li{background:#fff;border-radius:14px;padding:12px 14px;font-weight:700;color:#0A2540;box-shadow:0 8px 20px -16px rgba(10,37,64,.5);text-align:left}.hs-off li em{display:block;font-style:normal;font-weight:500;font-size:13.5px;color:#557585}'
       '.hs-l{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.hs-l a{display:block;background:#fff;border:1px solid #eadfcb;border-radius:14px;padding:14px;font-weight:800;color:#0A2540;text-decoration:none}'
       '.hs-l a small{display:block;font-weight:500;color:#557585;margin-top:3px}.hs-l a:hover{border-color:#E96118}'
       '@media(max-width:860px){.hs-g{grid-template-columns:1fr 1fr}.hs-off{grid-template-columns:1fr}.hs-l{grid-template-columns:1fr 1fr}}'
       '@media(max-width:560px){.hs-g{grid-template-columns:1fr}.hs-c{min-height:250px}.hs-pay b{font-size:22px}.hs-pay div{padding:12px 6px}}</style>')


def body(ctx='Trang chủ'):
    cards = ''.join(
        '<div class="hs-c"><img src="%s%s.webp" width="900" height="560" loading="lazy" decoding="async" alt="%s – Sun Saphia Residence"><span class="hs-k">Ảnh minh họa</span>'
        '<div class="hs-t"><i>%s</i><b>%s</b><p>%s</p><button type="button" data-pop data-interest="%s – %s">%s</button></div></div>'
        % (I, img + ('-800' if 'cham-pa' in img else '-900'), t, ic, t, d, ctx, t, cta) for img, ic, t, d, cta in HOOKS)
    s = CSS
    # 1. Điểm hấp dẫn
    s += ('<section class="sec" id="tong-quan"><div class="wrap"><div class="hs-h"><span>VÌ SAO LÀ SUN SAPHIA</span>'
          '<h2>Căn hộ <b>mặt biển</b> Đà Nẵng – giá vào dễ, vị trí không thể nhân bản</h2>'
          '<p>Căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng</p></div>'
          '<div class="hs-g">' + cards + '</div>'
          '<div class="hs-sg"><span>🏢 Chủ đầu tư <b>Sun Group</b></span><span>🎉 <b>1.088</b> booking chỉ trong 1 buổi</span><span>🐦 Early Bird <b>3%</b></span><span>🏗 Công trình cấp I</span></div>'
          '</div></section>')
    # 2. Thanh toán
    s += ('<section class="sec alt" id="tai-chinh"><div class="wrap"><div class="hs-h"><span>LỊCH THANH TOÁN</span>'
          '<h2>Vốn ban đầu <b>bao nhiêu</b> là sở hữu?</h2><p>Con số có thể khiến anh/chị bất ngờ. Bảng tính đúng căn mình chọn chỉ gửi qua Zalo.</p></div>'
          '<div class="hs-pay"><div><b>???</b><span>vốn đến khi nhận nhà</span></div><div><b>Có</b><span>ngân hàng hỗ trợ lãi suất</span></div><div><b>3%%</b><span>chiết khấu Early Bird</span></div></div>'
          '<div class="hs-cf"><div class="hs-cfh"><span>💰 ƯỚC TÍNH DÒNG TIỀN · STUDIO CHO THUÊ NGÀY</span><b>~30 triệu<small>/tháng</small></b><em>~356 triệu/năm sau chi phí vận hành</em></div>'
          '<ul><li><b>2,5tr</b>giá thuê/đêm</li><li><b>60%%</b>công suất lấp đầy</li><li><b>35%%</b>chi phí vận hành</li></ul>'
          '<p>Ước tính theo giả định, không phải cam kết lợi nhuận. Bảng tính đúng căn, đúng tầng gửi qua Zalo.</p></div>'
          '<style>.hs-cf{display:grid;grid-template-columns:1.1fr 1.4fr;gap:10px 18px;align-items:center;margin:0 0 18px;padding:18px 20px;border-radius:18px;background:linear-gradient(135deg,#0A2540,#134A8E);color:#fff}'
          '.hs-cfh span{display:block;font-size:12px;letter-spacing:.12em;color:#FFC27A;font-weight:800}.hs-cfh b{display:block;font-size:clamp(34px,5vw,48px);line-height:1.05;margin:6px 0 2px}.hs-cfh b small{font-size:.45em;font-weight:600;opacity:.85}.hs-cfh em{font-style:normal;color:#DCE6EF;font-size:14px}'
          '.hs-cf ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.hs-cf li{background:rgba(255,255,255,.1);border-radius:12px;padding:10px 6px;text-align:center;font-size:12.5px;color:#DCE6EF}.hs-cf li b{display:block;font-size:20px;color:#fff}'
          '.hs-cf p{grid-column:1/-1;margin:0;font-size:12.5px;color:#9FB8CC;text-align:left!important}@media(max-width:700px){.hs-cf{grid-template-columns:1fr}}</style>'
          '<p style="text-align:center!important"><button type="button" class="btn" data-pop data-interest="%s – lịch thanh toán">Xem con số qua Zalo</button></p>'
          '<p class="src" style="text-align:center!important">Giá và chính sách dự kiến, theo công bố chính thức của chủ đầu tư.</p></div></section>') % ctx
    return s


def offer(ctx='Trang chủ'):
    return ('<section class="sec" id="dang-ky"><div class="wrap"><div class="hs-off"><div><div class="hs-h" style="text-align:left;margin:0 0 14px"><span>ĐỂ LẠI SỐ ZALO – NHẬN NGAY</span>'
            '<h2>3 tài liệu <b>chỉ gửi qua Zalo</b></h2></div><ul>'
            '<li>📋 Bảng giá dự kiến &amp; lịch thanh toán<em>Đúng căn, đúng tầng anh/chị quan tâm</em></li>'
            '<li>🌅 Giỏ căn view biển, view pháo hoa còn trống<em>Căn đẹp được chọn trước tại sự kiện 05/12</em></li>'
            '<li>💰 Bảng dòng tiền cho thuê<em>Giá thuê, lấp đầy, lợi nhuận dự kiến từng loại căn</em></li></ul>'
            '<p style="margin-top:12px">Hoặc nhắn thẳng <a href="' + ZALO + '" target="_blank" rel="noopener"><b>Zalo ' + TEL_S + '</b></a></p></div>'
            + form('cuoi', ctx + ' – form cuối trang', h='h3') + '</div></div></section>')


def links():
    L = [('/bang-gia', 'Bảng giá', 'Giá theo tầng, loại căn'), ('/mat-bang', 'Mặt bằng', 'Bấm từng căn, xem 4D'), ('/tinh-dong-tien', 'Tính dòng tiền', 'Bảng tính cho thuê'),
         ('/quy-hoach', 'Quy hoạch', 'Công viên, trục biển, ga tàu'), ('/cho-thue', 'Cho thuê', 'Giá thuê khu vực'), ('/phap-ly', 'Pháp lý', 'Hồ sơ dự án, đại lý chính thức')]
    return ('<section class="sec alt" id="tim-hieu-them"><div class="wrap"><div class="hs-h"><span>XEM CHI TIẾT</span><h2>Tìm hiểu <b>từng hạng mục</b></h2></div><div class="hs-l">'
            + ''.join('<a href="%s%s">%s<small>%s</small></a>' % (MAIN, p, t, d) for p, t, d in L) + '</div></div></section>')
